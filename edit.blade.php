
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Content | APPROVIA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Inter, sans-serif; background: #f5f6fc; color: #19213d; }
        .layout { display: flex; min-height: 100vh; }
        aside { width: 245px; background: white; padding: 30px 20px; border-right: 1px solid #ececf4; }
        .logo { font-size: 25px; font-weight: 800; color: #6558e8; margin-bottom: 40px; }
        .nav a { display: block; padding: 13px 15px; margin: 7px 0; color: #747b91; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; }
        .nav a:hover, .nav a.active { background: #efedff; color: #6558e8; }
        main { flex: 1; padding: 38px; }
        h1 { font-size: 27px; margin-bottom: 8px; }
        .muted { color: #8b90a3; font-size: 13px; margin-bottom: 28px; }
        .panel { background: white; border-radius: 16px; padding: 28px; max-width: 850px; box-shadow: 0 5px 25px #20264d08; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .field { margin-bottom: 20px; }
        label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 9px; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #e3e5ef; border-radius: 9px; font: inherit; font-size: 13px; outline: none; background: white; }
        input:focus, select:focus, textarea:focus { border-color: #6558e8; box-shadow: 0 0 0 3px #6558e81a; }
        textarea { min-height: 110px; resize: vertical; }
        .error { color: #d44e4e; font-size: 12px; margin-top: 6px; }
        .actions { display: flex; gap: 12px; margin-top: 10px; }
        .btn { background: #6558e8; color: white; border: 0; padding: 13px 20px; border-radius: 9px; font-weight: 700; cursor: pointer; text-decoration: none; font-size: 13px; }
        .cancel { background: #f0f0f5; color: #555d74; }
        @media(max-width: 750px) {
            aside { width: 75px; padding: 25px 8px; }
            .logo { font-size: 13px; }
            .nav a { font-size: 0; text-align: center; padding: 14px 3px; }
            main { padding: 22px 14px; }
            .grid { grid-template-columns: 1fr; gap: 0; }
            .panel { padding: 20px; }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside>
        <div class="logo">APPROVIA.</div>
        <nav class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('clients.index') }}">Clients</a>
            <a href="{{ route('campaigns.index') }}">Campaigns</a>
            <a class="active" href="{{ route('contents.index') }}">Content</a>
            <a href="{{ route('contents.index') }}">Approvals</a>
            <a href="{{ route('contents.index') }}">Performance</a>
        </nav>
    </aside>

    <main>
        <h1>Edit Content</h1>
        <p class="muted">Update content details and approval information.</p>

        <section class="panel">
            <form method="POST" action="{{ route('contents.update', $content) }}">
                @csrf
                @method('PUT')

                <div class="grid">
                    <div class="field">
                        <label>Client *</label>
                        <select name="client_id" required>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id', $content->client_id) == $client->id)>
                                    {{ $client->company_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label>Campaign</label>
                        <select name="campaign_id">
                            <option value="">No Campaign</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}" @selected(old('campaign_id', $content->campaign_id) == $campaign->id)>
                                    {{ $campaign->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('campaign_id') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label>Content Title *</label>
                        <input type="text" name="title" value="{{ old('title', $content->title) }}" required>
                        @error('title') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label>Platform *</label>
                        <select name="platform" required>
                            @foreach(['Instagram', 'Facebook', 'TikTok'] as $platform)
                                <option value="{{ $platform }}" @selected(old('platform', $content->platform) == $platform)>{{ $platform }}</option>
                            @endforeach
                        </select>
                        @error('platform') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label>Content Type *</label>
                        <select name="content_type" required>
                            @foreach(['Post', 'Story', 'Reel', 'Ad'] as $type)
                                <option value="{{ $type }}" @selected(old('content_type', $content->content_type) == $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('content_type') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label>Publish Date</label>
                        <input type="date" name="publish_date" value="{{ old('publish_date', $content->publish_date?->format('Y-m-d')) }}">
                        @error('publish_date') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="field">
                    <label>Design URL</label>
                    <input type="url" name="design_url" value="{{ old('design_url', $content->design_url) }}">
                    @error('design_url') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label>Caption / Description</label>
                    <textarea name="caption">{{ old('caption', $content->caption) }}</textarea>
                    @error('caption') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label>Approval Status *</label>
                    <select name="approval_status" required>
                        @foreach(['Pending Review', 'Changes Requested', 'Approved'] as $status)
                            <option value="{{ $status }}" @selected(old('approval_status', $content->approval_status) == $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                    @error('approval_status') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label>Feedback / Notes</label>
                    <textarea name="feedback">{{ old('feedback', $content->feedback) }}</textarea>
                    @error('feedback') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="actions">
                    <button class="btn" type="submit">Update Content</button>
                    <a class="btn cancel" href="{{ route('contents.index') }}">Cancel</a>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
