<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Business $business */
        $business = $request->attributes->get('business');

        return view('app.reports.index', [
            'business' => $business,
            'reports' => $business->dailySalesReports()->latest('report_date')->paginate(15),
            'aiConfigured' => (bool) config('services.openai.key'),
        ]);
    }
}
