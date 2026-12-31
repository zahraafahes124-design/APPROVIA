
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Performance Metrics | APPROVIA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f6fc;
            color: #19213d;
            min-height: 100vh;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .main {
            flex: 1;
            padding: 38px 45px;
            min-width: 0;
        }

        .eyebrow {
            color: #6558e8;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            margin-bottom: 9px;
        }

        h1 {
            font-size: 30px;
            font-weight: 800;
        }

        .subtitle {
            color: #8991a9;
            font-size: 13px;
            margin-top: 8px;
        }

        .topbar {
            margin-bottom: 30px;
        }

        .form-card {
            background: white;
            border: 1px solid #eceef6;
            border-radius: 18px;
            padding: 32px;
            max-width: 850px;
            box-shadow: 0 10px 35px rgba(35, 40, 90, .04);
            animation: fadeUp .5s ease both;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #424b66;
        }

        input,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e4e7f0;
            border-radius: 10px;
            background: #fbfcff;
            color: #19213d;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus {
            border-color: #6558e8;
            box-shadow: 0 0 0 3px rgba(101, 88, 232, .10);
            background: white;
        }

        .section-title {
            font-size: 15px;
            font-weight: 800;
            margin: 12px 0 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid #edf0f6;
        }

        .hint {
            color: #9299ad;
            font-size: 11px;
            margin-top: 7px;
        }

        .error {
            color: #d14350;
            font-size: 11px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 12px;
        }

        .button {
            display: inline-block;
            border: none;
            background: #6558e8;
            color: white;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .button:hover {
            background: #5144d1;
            transform: translateY(-2px);
        }

        .cancel {
            background: #f0f1f7;
            color: #59617a;
        }

        .cancel:hover {
            background: #e5e7f0;
        }

        .empty-clients {
            background: #fff6df;
            color: #94651a;
            padding: 15px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .empty-clients a {
            color: #6558e8;
            font-weight: 700;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width: 900px) {
            .main {
                padding: 28px 20px;
            }
        }

        @media(max-width: 650px) {
            .layout {
                display: block;
            }

            .main {
                padding: 25px 15px;
            }

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .actions {
                flex-direction: column;
            }

            .actions .button {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    @include('partials.sidebar')

    <main class="main">

        <div class="topbar">
            <div class="eyebrow">ANALYTICS & REPORTING</div>
            <h1>Add Performance Metrics</h1>
            <p class="subtitle">
                Record client and campaign results.
            </p>
        </div>

        <div class="form-card">

            @if($clients->isEmpty())

                <div class="empty-clients">
                    You need to add a client before recording performance metrics.
                    <a href="{{ route('clients.create') }}">Add a client</a>
                </div>

            @else

                <form action="{{ route('performance.store') }}" method="POST">

                    @csrf

                    <h3 class="section-title">Record Information</h3>

                    <div class="form-grid">

                        <div class="field">
                            <label for="client_id">Client *</label>

                            <select name="client_id" id="client_id" required>
                                <option value="">Select Client</option>

                                @foreach($clients as $client)
                                    <option
                                        value="{{ $client->id }}"
                                        {{ old('client_id') == $client->id ? 'selected' : '' }}
                                    >
                                        {{ $client->company_name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('client_id')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="campaign_id">Campaign</label>

                            <select name="campaign_id" id="campaign_id">
                                <option value="">General / No Campaign</option>

                                @foreach($campaigns as $campaign)
                                    <option
                                        value="{{ $campaign->id }}"
                                        {{ old('campaign_id') == $campaign->id ? 'selected' : '' }}
                                    >
                                        {{ $campaign->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('campaign_id')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <h3 class="section-title">Performance Data</h3>

                    <div class="form-grid">

                        <div class="field">
                            <label for="reach">Reach *</label>

                            <input
                                type="number"
                                name="reach"
                                id="reach"
                                min="0"
                                value="{{ old('reach', 0) }}"
                                required
                            >

                            <p class="hint">Number of people reached.</p>

                            @error('reach')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="engagement">Engagement *</label>

                            <input
                                type="number"
                                name="engagement"
                                id="engagement"
                                min="0"
                                value="{{ old('engagement', 0) }}"
                                required
                            >

                            <p class="hint">Likes, comments, shares and interactions.</p>

                            @error('engagement')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="link_clicks">Link Clicks *</label>

                            <input
                                type="number"
                                name="link_clicks"
                                id="link_clicks"
                                min="0"
                                value="{{ old('link_clicks', 0) }}"
                                required
                            >

                            @error('link_clicks')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="conversions">Conversions *</label>

                            <input
                                type="number"
                                name="conversions"
                                id="conversions"
                                min="0"
                                value="{{ old('conversions', 0) }}"
                                required
                            >

                            @error('conversions')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <h3 class="section-title">Reporting Date</h3>

                    <div class="field">
                        <label for="recorded_at">Recorded At *</label>

                        <input
                            type="date"
                            name="recorded_at"
                            id="recorded_at"
                            value="{{ old('recorded_at', date('Y-m-d')) }}"
                            required
                        >

                        @error('recorded_at')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="actions">

                        <button type="submit" class="button">
                            Save Performance Data
                        </button>

                        <a href="{{ route('performance.index') }}" class="button cancel">
                            Cancel
                        </a>

                    </div>

                </form>

            @endif

        </div>

    </main>

</div>

</body>
</html>

