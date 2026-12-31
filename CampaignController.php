<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::with('client')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('campaigns.index', compact('campaigns'));
    }

    public function create(): View
    {
        $clients = Client::where('user_id', auth()->id())
            ->orderBy('company_name')
            ->get();

        return view('campaigns.create', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'platform' => ['required', 'in:Instagram,Facebook,TikTok'],
            'budget' => ['required', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:Planning,Active,Completed'],
            'description' => ['nullable', 'string'],
        ]);

        $client = Client::where('user_id', auth()->id())
            ->findOrFail($validated['client_id']);

        $validated['user_id'] = auth()->id();

        Campaign::create($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    public function edit(Campaign $campaign): View
    {
        $this->authorizeCampaign($campaign);

        $clients = Client::where('user_id', auth()->id())
            ->orderBy('company_name')
            ->get();

        return view('campaigns.edit', compact('campaign', 'clients'));
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $this->authorizeCampaign($campaign);

        $validated = $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'platform' => ['required', 'in:Instagram,Facebook,TikTok'],
            'budget' => ['required', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:Planning,Active,Completed'],
            'description' => ['nullable', 'string'],
        ]);

        Client::where('user_id', auth()->id())
            ->findOrFail($validated['client_id']);

        $campaign->update($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign updated successfully!');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->authorizeCampaign($campaign);

        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }

    private function authorizeCampaign(Campaign $campaign): void
    {
        abort_unless($campaign->user_id === auth()->id(), 403);
    }
}

