<?php

namespace Tests\Feature;

use App\Jobs\AnalyzeLead;
use App\Jobs\GenerateDailySalesReport;
use App\Jobs\SendWhatsAppMessage;
use App\Models\Business;
use App\Models\DailySalesReport;
use App\Models\Lead;
use App\Models\User;
use App\Services\OpenAIService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class SaaSWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_business_workspace_and_owner_membership(): void
    {
        $response = $this->post('/register', [
            'name' => 'Asha Patel',
            'business_name' => 'Northstar Learning',
            'industry' => 'coaching',
            'email' => 'asha@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $response->assertRedirect(route('app.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('businesses', [
            'name' => 'Northstar Learning',
            'industry' => 'coaching',
        ]);
        $this->assertDatabaseHas('business_user', [
            'user_id' => auth()->id(),
            'role' => 'owner',
        ]);
    }

    public function test_lead_capture_creates_a_conversation_and_queues_ai_analysis_when_configured(): void
    {
        Queue::fake();
        config(['services.openai.key' => 'configured-test-key']);
        [$user, $business] = $this->createWorkspace('Studio North');

        $response = $this->actingAs($user)->post(route('app.leads.store'), [
            'name' => 'Maya Singh',
            'email' => 'maya@example.test',
            'phone' => '',
            'message' => 'I am interested in the next coaching batch.',
            'source' => 'website',
        ]);

        $lead = Lead::query()->where('business_id', $business->id)->firstOrFail();
        $response->assertRedirect(route('app.leads.show', $lead));
        $this->assertDatabaseHas('conversations', [
            'business_id' => $business->id,
            'lead_id' => $lead->id,
            'channel' => 'website',
        ]);
        $this->assertDatabaseHas('messages', [
            'business_id' => $business->id,
            'sender' => 'customer',
            'body' => 'I am interested in the next coaching batch.',
        ]);
        Queue::assertPushed(AnalyzeLead::class, fn (AnalyzeLead $job) => $job->leadId === $lead->id);
    }

    public function test_a_business_cannot_view_another_business_lead(): void
    {
        [$user, $business] = $this->createWorkspace('Shop One');
        [, $otherBusiness] = $this->createWorkspace('Shop Two');
        $otherLead = $otherBusiness->leads()->create([
            'name' => 'Private Customer',
            'email' => 'private@example.test',
            'source' => 'manual',
        ]);

        $this->actingAs($user)
            ->get(route('app.leads.show', $otherLead))
            ->assertNotFound();

        $this->get(route('app.leads.index'))
            ->assertOk()
            ->assertDontSee('Private Customer');

        $this->assertSame(0, $business->leads()->count());
    }

    public function test_public_enquiry_form_creates_a_lead_for_only_its_business(): void
    {
        Queue::fake();
        config(['services.openai.key' => 'configured-test-key']);
        [, $business] = $this->createWorkspace('Travel North');
        [, $otherBusiness] = $this->createWorkspace('Travel South');

        $this->post(route('public.inquiry.store', $business->slug), [
            'name' => 'Ravi Kumar',
            'email' => 'ravi@example.test',
            'phone' => '',
            'message' => 'I need help planning a family holiday.',
            'company_website' => '',
        ])->assertRedirect(route('public.inquiry', $business->slug));

        $lead = $business->leads()->firstOrFail();
        $this->assertSame('website', $lead->source);
        $this->assertDatabaseHas('conversations', [
            'business_id' => $business->id,
            'lead_id' => $lead->id,
        ]);
        $this->assertSame(0, $otherBusiness->leads()->count());
        Queue::assertPushed(AnalyzeLead::class, fn (AnalyzeLead $job) => $job->leadId === $lead->id);
    }

    public function test_whatsapp_message_is_queued_only_for_a_lead_in_the_current_business(): void
    {
        Queue::fake();
        [$user, $business] = $this->createWorkspace('Travel North');
        $business->whatsappAccount()->create([
            'phone_number_id' => '123456789',
            'access_token' => 'test-access-token',
        ]);
        $lead = $business->leads()->create([
            'name' => 'Ravi Kumar',
            'phone' => '+919876543210',
            'source' => 'manual',
        ]);

        $this->actingAs($user)
            ->post(route('app.messages.store', $lead), ['message' => 'Thanks for your enquiry.'])
            ->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'business_id' => $business->id,
            'body' => 'Thanks for your enquiry.',
            'status' => 'queued',
        ]);
        Queue::assertPushed(SendWhatsAppMessage::class);
    }

    public function test_whatsapp_access_token_is_encrypted_at_rest(): void
    {
        [$user, $business] = $this->createWorkspace('Restaurant North');
        $response = $this->actingAs($user)->put(route('app.settings.whatsapp.update'), [
            'phone_number_id' => 'phone-number-id',
            'business_account_id' => 'business-account-id',
            'access_token' => 'do-not-store-this-in-plain-text',
        ]);

        $response->assertRedirect();
        $storedToken = DB::table('whatsapp_accounts')->where('business_id', $business->id)->value('access_token');

        $this->assertNotSame('do-not-store-this-in-plain-text', $storedToken);
        $this->assertSame('do-not-store-this-in-plain-text', $business->whatsappAccount()->firstOrFail()->access_token);
        $response->assertDontSee('do-not-store-this-in-plain-text');
    }

    public function test_ai_lead_analysis_stores_validated_insights_and_usage(): void
    {
        config(['services.openai.key' => 'configured-test-key']);
        Http::fake([
            'https://api.openai.com/v1/chat/completions' => Http::response($this->openAIResponse([
                'intent_category' => 'sales',
                'priority' => 'hot',
                'lead_score' => 87,
                'summary' => 'Interested in enrolling in the next coaching batch.',
                'suggested_reply' => 'Thanks for your interest. Which subject are you exploring?',
            ])),
        ]);
        [$user, $business] = $this->createWorkspace('Northstar Learning');
        $lead = $business->leads()->create([
            'name' => 'Maya Singh',
            'message' => 'I want to enroll in the next coaching batch.',
            'source' => 'website',
        ]);

        (new AnalyzeLead($lead->id, $user->id))->handle(app(OpenAIService::class));

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'intent_category' => 'sales',
            'priority' => 'hot',
            'lead_score' => 87,
        ]);
        $this->assertDatabaseHas('ai_usage_logs', [
            'business_id' => $business->id,
            'lead_id' => $lead->id,
            'action' => 'lead_analysis',
            'input_tokens' => 120,
            'output_tokens' => 45,
        ]);
    }

    public function test_daily_ai_report_uses_business_scoped_lead_metrics(): void
    {
        config(['services.openai.key' => 'configured-test-key']);
        Http::fake([
            'https://api.openai.com/v1/chat/completions' => Http::response($this->openAIResponse([
                'summary' => 'Two enquiries arrived today and one converted.',
                'recommendation' => 'Follow up with the remaining new lead.',
            ])),
        ]);
        [, $business] = $this->createWorkspace('Northstar Learning');
        [, $otherBusiness] = $this->createWorkspace('Southstar Learning');
        $business->leads()->create(['name' => 'Lead One', 'status' => 'converted', 'source' => 'website']);
        $business->leads()->create(['name' => 'Lead Two', 'status' => 'new', 'source' => 'manual']);
        $otherBusiness->leads()->create(['name' => 'Other Tenant Lead', 'status' => 'converted', 'source' => 'website']);

        (new GenerateDailySalesReport($business->id, today()->toDateString()))->handle(app(OpenAIService::class));

        $report = DailySalesReport::where('business_id', $business->id)->firstOrFail();
        $this->assertSame(2, $report->metrics['new_leads']);
        $this->assertSame(1, $report->metrics['converted_leads']);
        $this->assertEquals(50, $report->metrics['conversion_rate_percent']);
        $this->assertStringContainsString('Follow up with the remaining new lead.', $report->summary);
        $this->assertSame(0, $otherBusiness->dailySalesReports()->count());
    }

    public function test_whatsapp_job_sends_and_records_the_provider_message_id(): void
    {
        config(['services.whatsapp.api_version' => 'v21.0']);
        Http::fake([
            'https://graph.facebook.com/*' => Http::response([
                'messages' => [['id' => 'wamid.test-message-id']],
            ]),
        ]);
        [, $business] = $this->createWorkspace('Travel North');
        $business->whatsappAccount()->create([
            'phone_number_id' => '123456789',
            'access_token' => 'configured-test-token',
        ]);
        $lead = $business->leads()->create([
            'name' => 'Ravi Kumar',
            'phone' => '+91 98765 43210',
            'source' => 'manual',
        ]);
        $conversation = $lead->conversations()->create([
            'business_id' => $business->id,
            'channel' => 'whatsapp',
            'status' => 'open',
        ]);
        $message = $conversation->messages()->create([
            'business_id' => $business->id,
            'sender' => 'business',
            'channel' => 'whatsapp',
            'body' => 'Thanks for your enquiry.',
            'status' => 'queued',
        ]);

        (new SendWhatsAppMessage($message->id))->handle();

        Http::assertSent(fn (Request $request) => $request['to'] === '919876543210');
        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'status' => 'sent',
            'provider_message_id' => 'wamid.test-message-id',
        ]);
    }

    /**
     * @return array{0: User, 1: Business}
     */
    private function createWorkspace(string $name): array
    {
        $user = User::factory()->create();
        $business = Business::create([
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'industry' => 'other',
        ]);
        $business->users()->attach($user, ['role' => 'owner']);

        return [$user, $business];
    }

    private function openAIResponse(array $content): array
    {
        return [
            'id' => 'response-test-id',
            'model' => 'gpt-4o-mini',
            'choices' => [['message' => ['content' => json_encode($content)]]],
            'usage' => ['prompt_tokens' => 120, 'completion_tokens' => 45],
        ];
    }
}
