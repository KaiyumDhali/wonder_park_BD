<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Scoped to .rv-app so nothing here can collide with existing site CSS (assets55/style.css, responsive.css, etc). */
        .rv-app {
            --rv-ink: #171b1a;
            --rv-ink-soft: #4b5451;
            --rv-paper: #f5f6f3;
            --rv-panel: #ffffff;
            --rv-line: #e2e5e0;
            --rv-teal: #0f5c5c;
            --rv-teal-deep: #0a3f3f;
            --rv-gold: #c8952a;
            --rv-good: #1f7a4d;
            --rv-bad: #b8493a;
            --rv-good-bg: #e8f4ec;
            --rv-bad-bg: #fbeae7;
            --rv-radius-lg: 18px;
            --rv-radius-sm: 10px;

            margin: 0;
            background: var(--rv-paper);
            color: var(--rv-ink);
            font-family: 'Inter', -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .rv-app *, .rv-app *::before, .rv-app *::after { box-sizing: border-box; }

        .rv-app h1, .rv-app h2, .rv-app h3, .rv-app h4 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 500;
            margin: 0;
            color: var(--rv-ink);
        }

        .rv-app a { text-decoration: none; color: inherit; }

        /* ---------- Header ---------- */
        .rv-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 16px 28px;
            background: var(--rv-panel);
            border-bottom: 1px solid var(--rv-line);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .rv-logo-wrap { display: flex; align-items: center; gap: 14px; }
        .rv-logo img { max-height: 34px; display: block; }
        .rv-menu-toggle {
            width: 22px; height: 22px; cursor: pointer; display: none;
            border: none; background: transparent; padding: 0; color: var(--rv-ink);
        }
        .rv-menu-toggle svg { width: 22px; height: 22px; }

        .rv-searchbar {
            flex: 1;
            max-width: 420px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--rv-paper);
            border: 1px solid var(--rv-line);
            border-radius: 999px;
            padding: 8px 16px;
        }

        .rv-searchbar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: var(--rv-ink);
        }

        .rv-searchbar svg { width: 16px; height: 16px; color: var(--rv-ink-soft); flex-shrink: 0; }

        .rv-header-actions { display: flex; align-items: center; gap: 18px; }

        .rv-bell { position: relative; width: 20px; height: 20px; color: var(--rv-ink-soft); }
        .rv-bell svg { width: 20px; height: 20px; }
        .rv-bell .rv-dot {
            position: absolute; top: -2px; right: -2px;
            width: 8px; height: 8px; border-radius: 50%; background: var(--rv-gold);
            border: 1.5px solid var(--rv-panel);
        }

        .rv-avatar img {
            width: 36px; height: 36px; border-radius: 50%; object-fit: cover;
            border: 1px solid var(--rv-line); display: block;
        }

        /* ---------- Layout ---------- */
        .rv-shell { display: flex; align-items: stretch; min-height: calc(100vh - 67px); }

        .rv-sidebar {
            width: 236px;
            background: var(--rv-teal-deep);
            flex-shrink: 0;
        }

        .rv-nav-list { padding: 20px 14px; display: flex; flex-direction: column; gap: 4px; list-style: none; margin: 0; }

        .rv-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--rv-radius-sm);
            color: rgba(245, 246, 243, 0.72);
            transition: background 0.15s ease, color 0.15s ease;
        }

        .rv-nav-item h4 {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 14.5px;
            color: inherit;
        }

        .rv-nav-item svg { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.9; }

        .rv-nav-item:hover { background: rgba(245, 246, 243, 0.08); color: #fff; }
        .rv-nav-item.is-active { background: var(--rv-teal); color: #fff; }

        .rv-main { flex: 1; padding: 28px 32px 60px; min-width: 0; }

        .rv-searchbar-mobile { display: none; }

        /* ---------- Hero stat ---------- */
        .rv-hero {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 28px;
        }

        .rv-hero-figure { display: flex; align-items: baseline; gap: 14px; }

        .rv-hero-number {
            font-family: 'Fraunces', serif;
            font-size: 64px;
            line-height: 1;
            font-weight: 500;
            color: var(--rv-teal-deep);
        }

        .rv-hero-copy { flex: 1; min-width: 220px; }
        .rv-hero-copy h1 { font-size: 26px; margin-bottom: 4px; }
        .rv-hero-copy p { margin: 0; color: var(--rv-ink-soft); font-size: 14.5px; max-width: 42ch; }

        .rv-hero-scale { font-size: 15px; color: var(--rv-ink-soft); }

        /* ---------- Chart row ---------- */
        .rv-charts-row {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            gap: 18px;
            margin-bottom: 34px;
        }

        .rv-card {
            background: var(--rv-panel);
            border: 1px solid var(--rv-line);
            border-radius: var(--rv-radius-lg);
            padding: 22px 22px 14px;
        }

        .rv-card h6 {
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 13.5px;
            color: var(--rv-ink-soft);
            margin: 0 0 14px;
            text-align: left;
        }

        .rv-card canvas { max-height: 220px; }

        /* ---------- Reviews section ---------- */
        .rv-section-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--rv-line);
            padding-bottom: 12px;
        }

        .rv-section-title { font-size: 21px; }

        .rv-view-link {
            font-family: 'Inter', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--rv-teal);
            border-bottom: 1px solid var(--rv-teal);
            padding-bottom: 1px;
        }

        .rv-table-wrap {
            overflow-x: auto;
            background: var(--rv-panel);
            border: 1px solid var(--rv-line);
            border-radius: var(--rv-radius-lg);
        }

        .rv-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Inter', sans-serif;
            font-size: 13.5px;
        }

        .rv-table thead th {
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            color: var(--rv-ink-soft);
            padding: 14px 16px;
            border-bottom: 1px solid var(--rv-line);
            white-space: nowrap;
        }

        .rv-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--rv-line);
            vertical-align: top;
        }

        .rv-table tbody tr:last-child td { border-bottom: none; }
        .rv-table tbody tr:hover { background: rgba(15, 92, 92, 0.035); }

        .rv-table tbody td b { font-weight: 600; }
        .rv-table tbody td small { color: var(--rv-ink-soft); font-size: 12px; display: block; margin-top: 1px; }

        .rv-note { color: var(--rv-bad) !important; font-size: 12px; display: block; margin-top: 2px; }

        .rv-star-on { color: var(--rv-gold); }
        .rv-star-off { color: #dcdfda; }

        .rv-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .rv-pill-yes { background: var(--rv-good-bg); color: var(--rv-good); }
        .rv-pill-no { background: var(--rv-bad-bg); color: var(--rv-bad); }

        @media (max-width: 1100px) {
            .rv-charts-row { grid-template-columns: 1fr; }
        }

        @media (max-width: 860px) {
            .rv-sidebar { display: none; }
            .rv-searchbar { display: none; }
            .rv-main { padding: 20px; }
            .rv-hero-number { font-size: 48px; }
        }
    </style>
</head>

<body>
    <div class="rv-app">
        <header class="rv-header">
            <div class="rv-logo-wrap">
                <div class="rv-logo">
                    @if($company_logo_one)
                    <img src="{{ asset('storage/images/company/' . basename($company_logo_one)) }}" alt="Company Logo">
                    @endif
                </div>
                <button type="button" class="rv-menu-toggle" id="rvMenuToggle" aria-label="Toggle menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
            </div>

            <div class="rv-searchbar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Search reviews" />
            </div>

            <div class="rv-header-actions">
                <div class="rv-bell">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="rv-dot"></span>
                </div>
                <div class="rv-avatar">
                    <img src="https://media.geeksforgeeks.org/wp-content/uploads/20221210180014/profile-removebg-preview.png" alt="Profile" />
                </div>
            </div>
        </header>

        <div class="rv-shell">
            <aside class="rv-sidebar" id="rvSidebar">
                <ul class="rv-nav-list">
                    <li>
                        <a href="{{ route('review.report.dashboard') }}"
                            class="rv-nav-item {{ request()->routeIs('review.report.dashboard') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                            <h4>Dashboard</h4>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('review.report') }}"
                            class="rv-nav-item {{ request()->routeIs('review.report') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg>
                            <h4>Report</h4>
                        </a>
                    </li>
                </ul>
            </aside>

            <main class="rv-main">
                <div class="rv-searchbar-mobile"></div>

                <!-- HERO -->
                <div class="rv-hero">
                    <div class="rv-hero-figure">
                        <div class="rv-hero-number">{{ number_format((($avgBehaviour ?? 0) + ($avgFacility ?? 0) + ($avgService ?? 0) + ($avgPrice ?? 0)) / 4, 1) }}</div>
                        <div class="rv-hero-scale">/ 5</div>
                    </div>
                    <div class="rv-hero-copy">
                        <h1>Overall guest rating</h1>
                        <p>Averaged across behaviour, facility, service and pricing from every review submitted.</p>
                    </div>
                </div>

                <!-- CHARTS -->
                <div class="rv-charts-row">
                    <div class="rv-card">
                        <h6>Ratings overview</h6>
                        <canvas id="ratingChart"></canvas>
                    </div>
                    <div class="rv-card">
                        <h6>Would visit again</h6>
                        <canvas id="visitChart"></canvas>
                    </div>
                    <div class="rv-card">
                        <h6>Would recommend</h6>
                        <canvas id="recommendChart"></canvas>
                    </div>
                </div>

                <!-- RECENT REVIEWS -->
                <div class="rv-section-header">
                    <h1 class="rv-section-title">Recent Reviews</h1>
                    <a href="{{ route('review.report') }}" class="rv-view-link">View All</a>
                </div>

                <div class="rv-table-wrap">
                    <table class="rv-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Behaviour</th>
                                <th>Facility</th>
                                <th>Service</th>
                                <th>Pricing</th>
                                <th>Visit Again</th>
                                <th>Recommend</th>
                                <th>Notes</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $key => $review)
                            <tr>
                                <td>{{ $key+1 }}</td>

                                <td>
                                    <b>{{ $review->name }}</b>
                                    <small>{{ $review->email }}</small>
                                    <small>{{ $review->address }}</small>
                                </td>

                                <td>{{ $review->mobile }}</td>

                                <!-- Behaviour Rating -->
                                <td>
                                    @for($i=1;$i<=5;$i++)
                                        @if($i <= $review->behaviour_rating)
                                            <span class="rv-star-on">★</span>
                                        @else
                                            <span class="rv-star-off">★</span>
                                        @endif
                                    @endfor
                                    @if($review->behaviour_note)
                                    <small class="rv-note">{{ $review->behaviour_note }}</small>
                                    @endif
                                </td>

                                <!-- Facility Rating -->
                                <td>
                                    @for($i=1;$i<=5;$i++)
                                        @if($i <= $review->facility_rating)
                                            <span class="rv-star-on">★</span>
                                        @else
                                            <span class="rv-star-off">★</span>
                                        @endif
                                    @endfor
                                    @if($review->facility_note)
                                    <small class="rv-note">{{ $review->facility_note }}</small>
                                    @endif
                                </td>

                                <!-- Service Rating -->
                                <td>
                                    @for($i=1;$i<=5;$i++)
                                        @if($i <= $review->service_rating)
                                            <span class="rv-star-on">★</span>
                                        @else
                                            <span class="rv-star-off">★</span>
                                        @endif
                                    @endfor
                                    @if($review->service_note)
                                    <small class="rv-note">{{ $review->service_note }}</small>
                                    @endif
                                </td>

                                <!-- Pricing -->
                                <td>
                                    @for($i=1;$i<=5;$i++)
                                        @if($i <= $review->price_rating)
                                            <span class="rv-star-on">★</span>
                                        @else
                                            <span class="rv-star-off">★</span>
                                        @endif
                                    @endfor
                                    @if($review->price_note)
                                    <small class="rv-note">{{ $review->price_note }}</small>
                                    @endif
                                </td>

                                <!-- Visit Again -->
                                <td>
                                    @if($review->visit_again == 'yes')
                                        <span class="rv-pill rv-pill-yes">Yes</span>
                                    @elseif($review->visit_again == 'no')
                                        <span class="rv-pill rv-pill-no">No</span>
                                        @if($review->visit_reason)
                                        <small class="rv-note">{{ $review->visit_reason }}</small>
                                        @endif
                                    @endif
                                </td>

                                <!-- Recommend -->
                                <td>
                                    @if($review->recommend == 'yes')
                                        <span class="rv-pill rv-pill-yes">Yes</span>
                                    @elseif($review->recommend == 'no')
                                        <span class="rv-pill rv-pill-no">No</span>
                                        @if($review->recommend_reason)
                                        <small class="rv-note">{{ $review->recommend_reason }}</small>
                                        @endif
                                    @endif
                                </td>

                                <!-- Notes -->
                                <td>
                                    @if($review->note)
                                    {{ $review->note }}
                                    @endif
                                </td>

                                <td>{{ date('d M Y', strtotime($review->created_at)) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.getElementById('rvMenuToggle')?.addEventListener('click', function () {
            document.getElementById('rvSidebar').classList.toggle('is-open');
        });

        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#4b5451';

        // Ratings Chart
        new Chart(document.getElementById('ratingChart'), {
            type: 'bar',
            data: {
                labels: ['Behaviour', 'Facility', 'Service', 'Pricing'],
                datasets: [{
                    label: 'Average Rating',
                    data: [
                        {{ $avgBehaviour ?? 0 }},
                        {{ $avgFacility ?? 0 }},
                        {{ $avgService ?? 0 }},
                        {{ $avgPrice ?? 0 }}
                    ],
                    backgroundColor: ['#0f5c5c', '#c8952a', '#5c8a8a', '#e0c07a'],
                    borderRadius: 8,
                    maxBarThickness: 60
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 5, grid: { color: '#eceee9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Visit Again Chart
        new Chart(document.getElementById('visitChart'), {
            type: 'doughnut',
            data: {
                labels: ['Yes', 'No'],
                datasets: [{
                    data: [{{ $visitYes }}, {{ $visitNo }}],
                    backgroundColor: ['#0f5c5c', '#e2c9b0'],
                    borderWidth: 0
                }]
            },
            options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14 } } }, cutout: '68%' }
        });

        // Recommend Chart
        new Chart(document.getElementById('recommendChart'), {
            type: 'doughnut',
            data: {
                labels: ['Yes', 'No'],
                datasets: [{
                    data: [{{ $recommendYes }}, {{ $recommendNo }}],
                    backgroundColor: ['#c8952a', '#e2c9b0'],
                    borderWidth: 0
                }]
            },
            options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14 } } }, cutout: '68%' }
        });
    </script>
</body>

</html>