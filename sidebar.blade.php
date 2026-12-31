

<aside class="app-sidebar">
    <div class="app-logo">APPRO<span>VIA</span></div>

    <div class="app-nav-label">WORKSPACE</div>

    <nav class="app-nav">
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>▦</span> Dashboard
        </a>

        <a href="{{ route('clients.index') }}"
           class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <span>♧</span> Clients
        </a>

        <a href="{{ route('campaigns.index') }}"
           class="{{ request()->routeIs('campaigns.*') ? 'active' : '' }}">
            <span>◈</span> Campaigns
        </a>

        <a href="{{ request()->routeIs('contents.*') ? route('contents.index') : route('contents.index') }}"
           class="{{ request()->routeIs('contents.*') ? 'active' : '' }}">
            <span>▤</span> Content
        </a>

        <a href="{{ route('approvals.index') }}"
           class="{{ request()->routeIs('approvals.*') ? 'active' : '' }}">
            <span>✓</span> Approvals
        </a>

        <a href="{{ route('performance.index') }}"
           class="{{ request()->routeIs('performance.*') ? 'active' : '' }}">
            <span>▥</span> Performance
        </a>
    </nav>
</aside>

<style>
    .app-sidebar {
        width: 245px;
        min-height: 100vh;
        flex-shrink: 0;
        background: #19213d;
        color: white;
        padding: 30px 20px;
    }

    .app-logo {
        font-size: 25px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 45px;
    }

    .app-logo span {
        color: #8e83ff;
    }

    .app-nav-label {
        color: #929bb8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin: 25px 12px 12px;
    }

    .app-nav a {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #c5cbe0;
        text-decoration: none;
        padding: 13px 14px;
        border-radius: 10px;
        margin-bottom: 7px;
        font-size: 13px;
        transition: .25s ease;
    }

    .app-nav a span {
        width: 18px;
        text-align: center;
        font-size: 16px;
    }

    .app-nav a:hover,
    .app-nav a.active {
        background: #6558e8;
        color: white;
        transform: translateX(4px);
    }

    @media(max-width: 650px) {
        .app-sidebar {
            width: 100%;
            min-height: auto;
            padding: 18px;
        }

        .app-logo {
            margin-bottom: 15px;
        }

        .app-nav-label {
            display: none;
        }

        .app-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .app-nav a {
            padding: 9px 11px;
            margin: 0;
            font-size: 11px;
            gap: 6px;
        }
    }
</style>
