
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | APPROVIA</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f7f7fc;
            color: #252542;
        }

        .layout { display: flex; min-height: 100vh; }

        aside {
            width: 245px;
            flex-shrink: 0;
            background: #fff;
            border-right: 1px solid #eeeef5;
            padding: 28px 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: #6558df;
            margin-bottom: 42px;
        }

        .nav-label {
            color: #a0a0b2;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.3px;
            margin: 25px 10px 12px;
        }

        .nav-item {
            display: block;
            padding: 13px 14px;
            margin: 5px 0;
            border-radius: 10px;
            color: #77778c;
            text-decoration: none;
            font-size: 14px;
            transition: .25s ease;
        }

        .nav-item:hover {
            background: #f7f5ff;
            color: #6558df;
            transform: translateX(4px);
        }

        .nav-item.active {
            background: #f0edff;
            color: #6558df;
            font-weight: bold;
        }

        main { flex: 1; padding: 32px; min-width: 0; }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        h1 { font-size: 27px; margin-bottom: 8px; }

        .subtitle { color: #9292a5; font-size: 14px; }

        .logout {
            border: 1px solid #e8e7f0;
            background: white;
            padding: 11px 17px;
            border-radius: 9px;
            color: #6558df;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
        }

        .logout:hover {
            background: #6558df;
            color: white;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            padding: 30px;
            border-radius: 18px;
            color: white;
            background: linear-gradient(110deg, #6558df, #9273f5);
            margin-bottom: 28px;
            box-shadow: 0 12px 30px #6558df25;
            animation: appear .6s ease both;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: #ffffff16;
            right: -35px;
            top: -85px;
        }

        .welcome h2 { font-size: 23px; margin-bottom: 10px; }

        .welcome p {
            opacity: .9;
            font-size: 14px;
            line-height: 1.7;
        }

        .section-title { font-size: 17px; margin: 28px 0 17px; }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .stat, .panel {
            background: white;
            border: 1px solid #eeeef5;
            border-radius: 15px;
            padding: 22px;
            transition: transform .25s, box-shadow .25s;
            animation: appear .6s ease both;
        }

        .stat:hover, .panel:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px #30305b0d;
        }

        .stat p { color: #9292a5; font-size: 13px; }

        .stat h3 {
            font-size: 29px;
            margin-top: 15px;
            color: #6558df;
        }

        .stat small {
            display: block;
            margin-top: 8px;
            color: #aaaabb;
        }

        .panels {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 18px;
        }

        .panel h3 { font-size: 16px; margin-bottom: 15px; }

        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #f0eff6;
        }

        .activity-item:last-child { border-bottom: 0; }

        .activity-item strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .activity-item small { color: #9292a5; font-size: 12px; }

        .status {
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .pending { background: #fff5df; color: #bd841d; }
        .approved { background: #e8f8ef; color: #26945a; }
        .changes { background: #fff0ed; color: #d46b52; }

        .quick-links { display: grid; gap: 10px; }

        .quick-link {
            display: flex;
            justify-content: space-between;
            padding: 13px;
            background: #f8f7ff;
            border-radius: 10px;
            text-decoration: none;
            color: #6558df;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .quick-link:hover {
            background: #efebff;
            transform: translateX(4px);
        }

        .empty {
            text-align: center;
            padding: 28px 10px;
            color: #aaaabb;
            font-size: 13px;
        }

        @keyframes appear {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 1050px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 650px) {
            .layout { display: block; }
            aside { width: 100%; padding: 18px; }
            .brand { margin-bottom: 15px; }
            main { padding: 20px; }
            .panels { grid-template-columns: 1fr; }
            header { align-items: flex-start; }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside>
        <div class="brand">APPROVIA.</div>

        <div class="nav-label">WORKSPACE</div>
        <a class="nav-item active" href="{{ route('dashboard') }}">▦ Dashboard</a>
        <a class="nav-item" href="{{ route('clients.index') }}">♧ Clients</a>
        <a class="nav-item" href="{{ route('campaigns.index') }}">◈ Campaigns</a>
        <a class="nav-item" href="{{ route('contents.index') }}">▤ Content</a>
        <a class="nav-item" href="{{ route('approvals.index') }}">✓ Approvals</a>

        <div class="nav-label">ANALYTICS</div>
        <a class="nav-item" href="{{ route('performance.index') }}">↗ Performance</a>
    </aside>

    <main>
        <header>
            <div>
                <h1>Dashboard</h1>
                <p class="subtitle">Your agency at a glance.</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit">Log out ↗</button>
            </form>
        </header>

        <section class="welcome">
            <h2>Welcome to APPROVIA, {{ auth()->user()->name }}!</h2>
            <p>
                Manage your clients, organize campaigns, review creative content
                and track the results of your agency's work.
            </p>
        </section>

        <h2 class="section-title">Workspace Overview</h2>

        <section class="stats">
            <div class="stat">
                <p>Total Clients</p>
                <h3>{{ number_format($clientsCount) }}</h3>
                <small>Clients in your workspace</small>
            </div>

            <div class="stat">
                <p>Active Campaigns</p>
                <h3>{{ number_format($activeCampaignsCount) }}</h3>
                <small>Campaigns currently running</small>
            </div>

            <div class="stat">
                <p>Pending Reviews</p>
                <h3>{{ number_format($pendingReviewsCount) }}</h3>
                <small>Content waiting for review</small>
            </div>

            <div class="stat">
                <p>Published Content</p>
                <h3>{{ number_format($publishedContentCount) }}</h3>
                <small>Approved content with publish date reached</small>
            </div>
        </section>

        <h2 class="section-title">Performance Snapshot</h2>

        <section class="stats">
            <div class="stat">
                <p>Total Reach</p>
                <h3>{{ number_format($totalReach) }}</h3>
                <small>Combined client reach</small>
            </div>
        </section>

        <h2 class="section-title">Workspace Activity</h2>

        <section class="panels">
            <div class="panel">
                <h3>Recent Content</h3>

                @forelse($recentContents as $content)
                    <div class="activity-item">
                        <div>
                            <strong>{{ $content->title }}</strong>
                            <small>
                                {{ $content->client?->company_name ?? 'No client' }}
                                · {{ $content->platform }}
                            </small>
                        </div>

                        @if($content->approval_status === 'Approved')
                            <span class="status approved">Approved</span>
                        @elseif($content->approval_status === 'Changes Requested')
                            <span class="status changes">Changes Requested</span>
                        @else
                            <span class="status pending">{{ $content->approval_status }}</span>
                        @endif
                    </div>
                @empty
                    <div class="empty">
                        No content yet. Create your first content item.
                    </div>
                @endforelse
            </div>

            <div class="panel">
                <h3>Quick Actions</h3>

                <div class="quick-links">
                    <a class="quick-link" href="{{ route('clients.create') }}">
                        Add New Client <span>→</span>
                    </a>

                    <a class="quick-link" href="{{ route('campaigns.create') }}">
                        Create Campaign <span>→</span>
                    </a>

                    <a class="quick-link" href="{{ route('contents.create') }}">
                        Create Content <span>→</span>
                    </a>

                    <a class="quick-link" href="{{ route('performance.create') }}">
                        Add Performance Metrics <span>→</span>
                    </a>
                </div>
            </div>
        </section>

    </main>
</div>
</body>
</html>
