<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Client;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        $contents = Content::with(['client', 'campaign'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('contents.index', compact('contents'));
    }

    public function approvals(): View
    {
        $contents = Content::with('client')
            ->where('user_id', auth()->id())
            ->whereIn('approval_status', [
                'Pending Review',
                'Changes Requested',
                'Approved'
            ])
            ->latest()
            ->get();

        return view('contents.approvals', compact('contents'));
    }

    public function create(): View
    {
        $clients = Client::where('user_id', auth()->id())
            ->orderBy('company_name')
            ->get();

        $campaigns = Campaign::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('contents.create', compact('clients', 'campaigns'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateContent($request);

        Client::where('user_id', auth()->id())
            ->findOrFail($validated['client_id']);

        if (!empty($validated['campaign_id'])) {
            Campaign::where('user_id', auth()->id())
                ->where('client_id', $validated['client_id'])
                ->findOrFail($validated['campaign_id']);
        }

        $validated['user_id'] = auth()->id();

        Content::create($validated);

        return redirect()->route('contents.index')
            ->with('success', 'Content created successfully!');
    }

    public function edit(Content $content): View
    {
        $this->authorizeContent($content);

        $clients = Client::where('user_id', auth()->id())
            ->orderBy('company_name')
            ->get();

        $campaigns = Campaign::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('contents.edit', compact(
            'content',
            'clients',
            'campaigns'
        ));
    }

    public function update(Request $request, Content $content): RedirectResponse
    {
        $this->authorizeContent($content);

        $validated = $this->validateContent($request);

        Client::where('user_id', auth()->id())
            ->findOrFail($validated['client_id']);

        if (!empty($validated['campaign_id'])) {
            Campaign::where('user_id', auth()->id())
                ->where('client_id', $validated['client_id'])
                ->findOrFail($validated['campaign_id']);
        }

        $content->update($validated);

        return redirect()->route('contents.index')
            ->with('success', 'Content updated successfully!');
    }

    public function destroy(Content $content): RedirectResponse
    {
        $this->authorizeContent($content);

        $content->delete();

        return redirect()->route('contents.index')
            ->with('success', 'Content deleted successfully!');
    }

    private function validateContent(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'campaign_id' => ['nullable', 'integer', 'exists:campaigns,id'],
            'title' => ['required', 'string', 'max:255'],
            'platform' => ['required', 'in:Instagram,Facebook,TikTok'],
            'content_type' => ['required', 'in:Post,Story,Reel,Ad'],
            'caption' => ['nullable', 'string'],
            'design_url' => ['nullable', 'url', 'max:255'],
            'publish_date' => ['nullable', 'date'],
            'approval_status' => [
                'required',
                'in:Pending Review,Changes Requested,Approved'
            ],
            'feedback' => ['nullable', 'string'],
        ]);
    }

    private function authorizeContent(Content $content): void
    {
        abort_unless($content->user_id === auth()->id(), 403);
    }
}
