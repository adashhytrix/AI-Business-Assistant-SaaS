<?php

namespace App\Jobs;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public int $messageId) {}

    /**
     * @throws ConnectionException
     * @throws RequestException
     */
    public function handle(): void
    {
        $message = Message::with(['conversation.lead', 'conversation.business.whatsappAccount'])
            ->findOrFail($this->messageId);
        $account = $message->conversation->business->whatsappAccount;

        if (! $account) {
            throw new RuntimeException('Connect a WhatsApp Cloud API account before sending messages.');
        }

        $phone = preg_replace('/\D+/', '', (string) $message->conversation->lead->phone);

        if (! $phone || strlen($phone) < 8) {
            throw new RuntimeException('The lead needs a valid international phone number for WhatsApp.');
        }

        $response = Http::withToken($account->access_token)
            ->acceptJson()
            ->timeout(25)
            ->post('https://graph.facebook.com/'.config('services.whatsapp.api_version').'/'.$account->phone_number_id.'/messages', [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $phone,
                'type' => 'text',
                'text' => ['body' => $message->body],
            ])
            ->throw()
            ->json();

        $providerMessageId = data_get($response, 'messages.0.id');

        if (! is_string($providerMessageId)) {
            throw new RuntimeException('WhatsApp did not return a message ID for the send request.');
        }

        $message->update([
            'status' => 'sent',
            'provider_message_id' => $providerMessageId,
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        Message::whereKey($this->messageId)->where('status', 'queued')->update(['status' => 'failed']);
        Log::error('WhatsApp message delivery job failed.', [
            'message_id' => $this->messageId,
            'exception' => $exception?->getMessage(),
        ]);
    }
}
