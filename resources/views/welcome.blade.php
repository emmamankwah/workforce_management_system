<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EN.AR Workforce — One record for every person on the roster</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- ========== NAVBAR ========== --}}
    <x-navbar />

    {{-- ========== HERO ========== --}}
    <section class="hero">
        <div class="wrap hero-layout">
            <div class="hero-copy">
                <span class="eyebrow">EN.AR Limited · Internal system</span>
                <h1>One record for every<br>person on the <em>roster</em>.</h1>
                <p class="lede">Units, positions, leave, and status — kept in one place instead of scattered across spreadsheets. Sign in to see your workspace, whatever your role.</p>
                <div class="hero-ctas">
                    <a href="{{ route('signup') }}" class="btn btn-primary">Create an account</a>
                    <a href="#how" class="btn btn-ghost">See how it works</a>
                </div>
                <p class="hero-note">Access is scoped to your role automatically — no separate setup needed.</p>
            </div>

            <div class="hero-media">
                <div class="hero-media-frame">
                    <img
                        src="{{ asset('images/tech.jpg') }}"
                        alt="EN.AR Limited workforce"
                        class="hero-media-img"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- ========== STATS ========== --}}
    <div class="wrap">
        <div class="stats">
            <div class="stats-row">
                <div class="stat">
                    <div class="num">4</div>
                    <div class="lbl">Role-based views</div>
                </div>
                <div class="stat">
                    <div class="num">8</div>
                    <div class="lbl">Core modules</div>
                </div>
                <div class="stat">
                    <div class="num">1</div>
                    <div class="lbl">Source of truth</div>
                </div>
                <div class="stat">
                    <div class="num">0</div>
                    <div class="lbl">Spreadsheets needed</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== HOW IT WORKS ========== --}}
    <section class="section" id="how">
        <div class="wrap">
            <div class="section-head">
                <div class="section-eyebrow">How it works</div>
                <h2>Three steps from sign-up to a full workforce view.</h2>
                <p class="section-sub">No separate setup for each department — your role decides what you see the moment you're in.</p>
            </div>

            <div class="steps">
                <div class="stepcard" tabindex="0">
                    <div class="stepnum">01</div>
                    <h3>Create your account</h3>
                    <p>Sign up and verify with a one-time code. Your account is linked to your role by HR or an administrator.</p>
                </div>
                <div class="stepcard" tabindex="0">
                    <div class="stepnum">02</div>
                    <h3>Land on your dashboard</h3>
                    <p>Admin, HR, Unit Head, or Staff — you're routed straight to the view built for what you actually need to do.</p>
                </div>
                <div class="stepcard" tabindex="0">
                    <div class="stepnum">03</div>
                    <h3>Manage or request, in one place</h3>
                    <p>Update staff records, review leave, or submit a request yourself — all changes reflect across the system instantly.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== CORE MODULES ========== --}}
    <section class="section section-alt" id="modules">
        <div class="wrap">
            <div class="section-head">
                <div class="section-eyebrow">Core modules</div>
                <h2>Everything HR and unit heads need, cleanly organised.</h2>
                <p class="section-sub">Built around EN.AR Limited's real operational structure — staff records are never hard-deleted and every action is role-scoped.</p>
            </div>

            <div class="modules-grid">
                <div class="module-card">
                    <span class="module-tag">01 · Roster</span>
                    <h3>Staff directory</h3>
                    <p>Centralised profiles with multi-filter search across unit, position, category, employment type, and status.</p>
                </div>
                <div class="module-card">
                    <span class="module-tag">02 · Structure</span>
                    <h3>Units &amp; positions</h3>
                    <p>Group staff into departments, assign unit heads, and keep job titles standardised across the company.</p>
                </div>
                <div class="module-card">
                    <span class="module-tag">03 · Workflow</span>
                    <h3>Leave management</h3>
                    <p>Auto-calculated working-day requests, balance tracking by type, and commented approval queues.</p>
                </div>
                <div class="module-card">
                    <span class="module-tag">04 · Visibility</span>
                    <h3>Workforce analytics</h3>
                    <p>Live headcount breakdowns by status, department, work mode, and staff category on one overview.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== ROLE WORKSPACES ========== --}}
    <section class="section" id="roles">
        <div class="wrap">
            <div class="section-head">
                <div class="section-eyebrow">Role workspaces</div>
                <h2>Four focused views for every level of EN.AR Limited.</h2>
                <p class="section-sub">Explore each workspace directly in preview mode below.</p>
            </div>

            <div class="roles-grid">
                <div class="role-card">
                    <span class="role-tag">Full access</span>
                    <h3>Administrator</h3>
                    <p>Company-wide workforce stats, status donut, department breakdowns, and full module control.</p>
                    <a href="{{ route('dashboard.admin') }}" class="role-card-link">Open Admin view →</a>
                </div>
                <div class="role-card">
                    <span class="role-tag">People ops</span>
                    <h3>HR / Admin Officer</h3>
                    <p>Manage staff records, units, job positions, and review pending leave requests.</p>
                    <a href="{{ route('dashboard.hr') }}" class="role-card-link">Open HR view →</a>
                </div>
                <div class="role-card">
                    <span class="role-tag">Unit scoped</span>
                    <h3>Unit Head</h3>
                    <p>Monitor unit coverage, inspect your team roster, and approve or reject unit leave.</p>
                    <a href="{{ route('dashboard.headunit') }}" class="role-card-link">Open Unit Head view →</a>
                </div>
                <div class="role-card">
                    <span class="role-tag">Self-service</span>
                    <h3>Staff Member</h3>
                    <p>Check leave balances, submit requests with live duration calculation, and update your profile.</p>
                    <a href="{{ route('dashboard.staff') }}" class="role-card-link">Open Staff view →</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== CTA ========== --}}
    <section class="cta-band">
        <div class="wrap">
            <h2>Bring your workforce into one place.</h2>
            <p>Create your account and get routed straight to the dashboard built for your role.</p>
            <div class="cta-actions">
                <a href="{{ route('signup') }}" class="btn btn-primary">Create an account</a>
                <a href="{{ route('login') }}" class="btn btn-ghost">I already have one</a>
            </div>
        </div>
    </section>

    {{-- ========== FOOTER ========== --}}
    <x-footbar />

</body>
</html>
