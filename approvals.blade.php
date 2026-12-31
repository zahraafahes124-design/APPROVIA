
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approvals | APPROVIA</title>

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

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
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
            grid-template-columns: repeat(3, 1fr);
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
            font-size: 29px;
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
            min-width: 850px;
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

        tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: #fafaff;
        }

        .content-title {
            color: #19213d;
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pending {
            color: #b7791f;
            background: #fff6df;
        }

        .approved {
            color: #16845b;
            background: #e4f8ef;
        }

        .changes {
            color: #bd4a55;
            background: #fff0f0;
        }

        .edit-btn {
            color: #6558e8;
            text-decoration: none;
            font-weight: 700;
            font-size: 12px;
        }

        .edit-btn:hover {
            text-decoration: underline;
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

        @media(max-width: 900px) {
            .sidebar {
                width: 200px;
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
                grid-template-columns: 1fr;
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
            <a href="{{ route('approvals.index') }}" class="active">Approvals</a>
        </nav>

    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <div class="eyebrow">CONTENT MANAGEMENT</div>
                <h1>Approvals</h1>
                <p class="subtitle">
                    Review content and track approval progress.
                </p>
            </div>

            <a href="{{ route('contents.create') }}" class="button">
                + Create Content
            </a>
        </div>

        <section class="stats">

            <div class="stat-card">
                <p>Pending Review</p>
                <h2>{{ $contents->where('approval_status', 'Pending Review')->count() }}</h2>
            </div>

            <div class="stat-card">
                <p>Approved</p>
                <h2>{{ $contents->where('approval_status', 'Approved')->count() }}</h2>
            </div>

            <div class="stat-card">
                <p>Changes Requested</p>
                <h2>{{ $contents->where('approval_status', 'Changes Requested')->count() }}</h2>
            </div>

        </section>

        <section class="table-card">

            <div class="table-heading">
                <h2>Content Review Board</h2>
                <span>{{ $contents->count() }} items</span>
            </div>

            @if($contents->count() > 0)

                <div class="table-wrap">

                    <table>
                        <thead>
                            <tr>
                                <th>Content</th>
                                <th>Client</th>
                                <th>Platform</th>
                                <th>Type</th>
                                <th>Publish Date</th>
                                <th>Status</th>
                                <th>Feedback</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($contents as $content)

                                <tr>
                                    <td class="content-title">
                                        {{ $content->title }}
                                    </td>

                                    <td>
                                        {{ $content->client->company_name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $content->platform }}
                                    </td>

                                    <td>
                                        {{ $content->content_type }}
                                    </td>

                                    <td>
                                        {{ $content->publish_date?->format('M d, Y') ?? 'Not scheduled' }}
                                    </td>

                                    <td>
                                        @if($content->approval_status === 'Approved')
                                            <span class="badge approved">Approved</span>
                                        @elseif($content->approval_status === 'Changes Requested')
                                            <span class="badge changes">Changes Requested</span>
                                        @else
                                            <span class="badge pending">Pending Review</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $content->feedback ?: '—' }}
                                    </td>

                                    <td>
                                        <a href="{{ route('contents.edit', $content) }}" class="edit-btn">
                                            Review / Edit
                                        </a>
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>

            @else

                <div class="empty">
                    <h3>No content to review yet</h3>
                    <p>Create content first, then manage its approval status here.</p>

                    <a href="{{ route('contents.create') }}" class="button">
                        Create First Content
                    </a>
                </div>

            @endif

        </section>

    </main>

</div>

</body>
</html>
