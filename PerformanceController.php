<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Client;
use App\Models\PerformanceMetric;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerformanceController extends Controller
{
    public function index(): View
    {
        $metrics = PerformanceMetric::with(['client', 'campaign'])
            ->where('user_id', auth()->id())
            ->latest('recorded_at')
            ->get();

        $totals = [
            'reach' => $metrics->sum('reach'),
            'engagement' => $metrics->sum('engagement'),
            'link_clicks' => $metrics->sum('link_clicks'),
            'conversions' => $metrics->sum('conversions'),
        ];

        return view('performance.index', compact('metrics', 'totals'));
    }

    public function create(): View
    {
        $clients = Client::where('user_id', auth()->id())
            ->orderBy('company_name')
            ->get();

        $campaigns = Campaign::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('performance.create', compact('clients', 'campaigns'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'campaign_id' => ['nullable', 'integer', 'exists:campaigns,id'],
            'reach' => ['required', 'integer', 'min:0'],
            'engagement' => ['required', 'integer', 'min:0'],
            'link_clicks' => ['required', 'integer', 'min:0'],
            'conversions' => ['required', 'integer', 'min:0'],
            'recorded_at' => ['required', 'date'],
        ]);

        Client::where('user_id', auth()->id())
            ->findOrFail($validated['client_id']);

        if (!empty($validated['campaign_id'])) {
            Campaign::where('user_id', auth()->id())
                ->where('client_id', $validated['client_id'])
                ->findOrFail($validated['campaign_id']);
        }

        $validated['user_id'] = auth()->id();

        PerformanceMetric::create($validated);

        return redirect()->route('performance.index')
            ->with('success', 'Performance metrics saved successfully!');
    }
}
