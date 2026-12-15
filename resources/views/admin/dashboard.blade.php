<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oxy Mission — Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-logo"></div>
                <span>Oxy Mission</span>
            </div>

            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-item active">
                    <span class="nav-icon">⊞</span> Overview
                </a>
                <a href="{{ route('users.index') }}" class="nav-item">
                    <span class="nav-icon">👥</span> CRUD Account
                </a>
                <a href="{{ route('foto3d.index') }}" class="nav-item">
                    <span class="nav-icon">🧊</span> CRUD Foto 3D
                </a>
                <a href="{{ route('items.index') }}" class="nav-item">
                    <span class="nav-icon">📦</span> AR Markers
                </a>
            </nav>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-item logout-btn">
                        <span class="nav-icon">↪</span> Log out
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- TOPBAR -->
            <header class="topbar">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="globalSearch" placeholder="Search markers, 3D models, scan logs...">
                </div>

                <div class="topbar-profile">
                    <div class="avatar">FM</div>
                    <span class="admin-name">{{ Auth::user()->name ?? 'Fierjy Mayva' }}</span>
                    <button class="icon-btn" title="Notifications">🔔</button>
                    <button class="icon-btn" title="Messages">💬</button>
                </div>
            </header>

            <!-- GRID UTAMA ATAS -->
            <section class="dashboard-top-grid">
                <!-- KARTU GRAFIK BESAR (KIRI) -->
                <div class="card card-main-chart">
                    <div class="card-header">
                        <div>
                            <p class="card-subtitle">Total AR interactions</p>
                            <div class="metric-row">
                                <h2 class="metric-value">{{ $stats['total_scans'] }}</h2>
                                <span class="badge badge-up">{{ $stats['scans_growth'] }} ↗</span>
                            </div>
                        </div>
                        <div class="chart-controls">
                            <span class="legend"><i class="dot orange"></i> AR Scans</span>
                            <span class="legend"><i class="dot gold"></i> Quiz Done</span>
                            <span class="date-pill">📅 Jan 2026 - Dec 2026 ⌄</span>
                        </div>
                    </div>
                    <div class="canvas-holder large">
                        <canvas id="mainAreaChart"></canvas>
                    </div>
                </div>

                <!-- KOLOM TENGAH (2 GRAFIK KECIL) -->
                <div class="middle-stack">
                    <div class="card">
                        <p class="card-subtitle">📊 Active learning score</p>
                        <div class="metric-row">
                            <h3 class="metric-value-sm">{{ $stats['active_modules'] }}</h3>
                            <span class="badge badge-up">{{ $stats['modules_growth'] }} ↗</span>
                        </div>
                        <div class="canvas-holder small">
                            <canvas id="profitBarChart"></canvas>
                        </div>
                        <div class="card-footer-link">
                            <span>Last 12 months</span>
                            <a href="{{ route('items.index') }}">View report</a>
                        </div>
                    </div>

                    <div class="card">
                        <p class="card-subtitle">⏱ Total sessions</p>
                        <div class="metric-row">
                            <h3 class="metric-value-sm">{{ $stats['live_sessions'] }}</h3>
                            <span class="badge badge-up">{{ $stats['sessions_growth'] }} ↗</span>
                        </div>
                        <div class="canvas-holder small">
                            <canvas id="sessionLineChart"></canvas>
                        </div>
                        <div class="card-footer-link">
                            <span><span class="badge badge-up">● Live</span> 10k visitors</span>
                            <a href="{{ route('items.index') }}">View report</a>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN (4 KPI MINI) -->
                <div class="right-kpi-stack">
                    <div class="card kpi-mini">
                        <div class="kpi-top">
                            <span>👁 Pageviews</span>
                            <span>•••</span>
                        </div>
                        <div class="metric-row">
                            <h3>{{ $stats['pageviews'] }}</h3>
                            <span class="badge badge-up">{{ $stats['pageviews_growth'] }} ↗</span>
                        </div>
                    </div>

                    <div class="card kpi-mini">
                        <div class="kpi-top">
                            <span>👤 Monthly users</span>
                            <span>•••</span>
                        </div>
                        <div class="metric-row">
                            <h3>{{ $stats['monthly_users'] }}</h3>
                            <span class="badge badge-down">{{ $stats['users_growth'] }} ↘</span>
                        </div>
                    </div>

                    <div class="card kpi-mini">
                        <div class="kpi-top">
                            <span>➕ New sign ups</span>
                            <span>•••</span>
                        </div>
                        <div class="metric-row">
                            <h3>{{ $stats['new_signups'] }}</h3>
                            <span class="badge badge-up">{{ $stats['signups_growth'] }} ↗</span>
                        </div>
                    </div>

                    <div class="card kpi-mini">
                        <div class="kpi-top">
                            <span>⭐ Active 3D Markers</span>
                            <span>•••</span>
                        </div>
                        <div class="metric-row">
                            <h3>{{ $stats['ar_markers'] }}</h3>
                            <span class="badge badge-up">{{ $stats['markers_growth'] }} ↗</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- GRID BAWAH -->
            <section class="dashboard-bottom-grid">
                <!-- USERS BY REGION + DOT WORLD MAP -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <p class="card-subtitle">Users by region</p>
                            <div class="metric-row">
                                <h3 class="metric-value-sm">12.4 K</h3>
                                <span class="badge badge-up">+28.5% ↗</span>
                            </div>
                        </div>
                        <button class="btn-export">Export ↓</button>
                    </div>

                    <div class="region-map-layout">
                        <div class="region-bars">
                            @foreach($regions as $region)
                            <div class="region-item">
                                <div class="region-label">
                                    <span>{{ $region['name'] }}</span>
                                    <span>{{ $region['percent'] }}%</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width: {{ $region['percent'] }}%"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="dot-map-wrapper">
                            <svg viewBox="0 0 360 180" class="dot-world-map">
                                <defs>
                                    <pattern id="dotGrid" width="5" height="5" patternUnits="userSpaceOnUse">
                                        <circle cx="2" cy="2" r="1.1" fill="#4b4b52" />
                                    </pattern>
                                </defs>
                                <path d="M35,35 L95,30 L110,65 L75,90 L45,75 Z M95,105 L125,110 L115,160 L90,155 Z M165,30 L225,25 L235,65 L175,70 Z M170,78 L215,78 L210,140 L175,135 Z M235,35 L315,35 L325,85 L250,90 Z M275,115 L325,115 L320,150 L275,148 Z" fill="url(#dotGrid)" />
                                <circle cx="72" cy="58" r="5" class="map-pulse" />
                                <circle cx="192" cy="48" r="5" class="map-pulse" />
                                <circle cx="190" cy="112" r="5" class="map-pulse" />
                                <circle cx="282" cy="78" r="6" class="map-pulse active-node" />
                                <circle cx="298" cy="132" r="5" class="map-pulse" />
                            </svg>
                        </div>

                        <div class="region-highlight">
                            <div class="ring-circle">
                                <strong>1.86 K</strong>
                                <small>Bandung</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RECENT AR SCANS TABLE -->
                <div class="card">
                    <div class="card-header">
                        <p class="card-subtitle">Recent AR scans</p>
                        <span class="date-pill">📅 Dec 2026 ⌄</span>
                    </div>

                    <table class="dark-table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" checked class="custom-check"></th>
                                <th>Scan ID</th>
                                <th>📅 Date</th>
                                <th>☑ Status</th>
                                <th>Module</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentLogs as $index => $log)
                            <tr>
                                <td><input type="checkbox" {{ $index % 3 === 0 ? 'checked' : '' }} class="custom-check"></td>
                                <td class="code-col">{{ $log['code'] }}</td>
                                <td>{{ $log['date'] }}</td>
                                <td>
                                    <span class="status-pill {{ $log['status'] === 'Verified' ? 'verified' : 'pending' }}">
                                        • {{ $log['status'] }}
                                    </span>
                                </td>
                                <td>{{ $log['module'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        window.oxyChartData = @json($chartData);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/admin-dashboard.js') }}"></script>
</body>
</html>