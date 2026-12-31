
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance | APPROVIA</title>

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

        .sidebar {
            width: 245px;
            background: #19213d;
            color: white;
            padding: 30px 20px;
            flex-shrink: 0;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 45px;
        }

        .logo span {
            color: #8e83ff;
        }

        .nav-label {
            color: #929bb8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .nav a {
            display: block;
            color: #c5cbe0;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: .25s ease;
        }

        .nav a:hover,
        .nav a.active {
            background: #6558e8;
            color: white;
            transform: translateX(4px);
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .button {
            display: inline-block;
            background: #6558e8;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
            white-space: nowrap;
        }

        .button:hover {
            background: #5144d1;
            transform: translateY(-2px);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #eceef6;
            border-radius: 16px;
            padding: 22px;
            transition: .25s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(35, 40, 90, .07);
        }

        .stat-card p {
            color: #9299ad;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-card h2 {
            font-size: 27px;
            margin-top: 12px;
        }

        .table-card {
            background: white;
            border: 1px solid #eceef6;
            border-radius: 16px;
            padding: 25px;
            overflow: hidden;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 12px;
        }

        .table-heading h2 {
            font-size: 17px;
        }

        .table-heading span {
            color: #9299ad;
            font-size: 12px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            text-align: left;
            color: #9299ad;
            font-size: 10px;
            letter-spacing: 1px;
            padding: 14px 12px;
            border-bottom: 1px solid #edf0f6;
            text-transform: uppercase;
        }

        td {
            padding: 17px 12px;
            border-bottom: 1px solid #f0f1f7;
            font-size: 12px;
            color: #59617a;
        }

        tbody tr:hover {
            background: #fafaff;
        }

        .client-name {
            color: #19213d;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            padding: 65px 20px;
        }

        .empty h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .empty p {
            color: #9299ad;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .success {
            background: #e4f8ef;
            color: #16845b;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 28px 20px;
            }
        }

        @media(max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .logo {
                margin-bottom: 15px;
            }

            .nav-label {
                display: none;
            }

            .nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav a {
                padding: 9px 11px;
                margin: 0;
                font-size: 11px;
            }

            .main {
                padding: 25px 15px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">APPRO<span>VIA</span></div>

        <div class="nav-label">WORKSPACE</div>

        <nav class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('clients.index') }}">Clients</a>
            <a href="{{ route('campaigns.index') }}">Campaigns</a>
            <a href="{{ route('contents.index') }}">Content</a>
            <a href="{{ route('approvals.index') }}">Approvals</a>
            <a href="{{ route('performance.index') }}" class="active">Performance</a>
        </nav>

    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <div class="eyebrow">ANALYTICS & REPORTING</div>
                <h1>Performance</h1>
                <p class="subtitle">
                    Track client results and campaign performance.
                </p>
            </div>

            <a href="{{ route('performance.create') }}" class="button">
                + Add Metrics
            </a>
        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <section class="stats">

            <div class="stat-card">
                <p>Total Reach</p>
                <h2>{{ number_format($totals['reach']) }}</h2>
            </div>

            <div class="stat-card">
                <p>Total Engagement</p>
                <h2>{{ number_format($totals['engagement']) }}</h2>
            </div>

            <div class="stat-card">
                <p>Link Clicks</p>
                <h2>{{ number_format($totals['link_clicks']) }}</h2>
            </div>

            <div class="stat-card">
                <p>Conversions</p>
                <h2>{{ number_format($totals['conversions']) }}</h2>
            </div>

        </section>

        <section class="table-card">

            <div class="table-heading">
                <h2>Performance Records</h2>
                <span>{{ $metrics->count() }} records</span>
            </div>

            @if($metrics->count() > 0)

                <div class="table-wrap">

                    <table>
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Campaign</th>
                                <th>Reach</th>
                                <th>Engagement</th>
                                <th>Link Clicks</th>
                                <th>Conversions</th>
                                <th>Recorded At</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($metrics as $metric)

                                <tr>
                                    <td class="client-name">
                                        {{ $metric->client->company_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $metric->campaign->name ?? 'General' }}
                                    </td>

                                    <td>
                                        {{ number_format($metric->reach) }}
                                    </td>

                                    <td>
                                        {{ number_format($metric->engagement) }}
                                    </td>

                                    <td>
                                        {{ number_format($metric->link_clicks) }}
                                    </td>

                                    <td>
                                        {{ number_format($metric->conversions) }}
                                    </td>

                                    <td>
                                        {{ $metric->recorded_at->format('M d, Y') }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>

            @else

                <div class="empty">
                    <h3>No performance data yet</h3>
                    <p>Add your first metrics record to start tracking results.</p>

                    <a href="{{ route('performance.create') }}" class="button">
                        Add First Metrics
                    </a>
                </div>

            @endif

        </section>

    </main>

</div>

</body>
</html>
