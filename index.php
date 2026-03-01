<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DayMap — Your Day, Your Map</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/landing.css">
</head>
<body>

<!-- Noise Overlay -->
<div class="noise"></div>

<!-- Navigation -->
<nav class="nav" id="nav">
    <div class="nav-inner">
        <a href="" class="nav-logo">
            <img src="assets/img/logo.png" alt="">
            <span>DayMap</span>
        </a>
        <div class="nav-links">
            <a href="#features">Features</a>
            <a href="#focus">Focus</a>
            <a href="#diary">Diary</a>
            <a href="#calendar">Calendar</a>
            <a href="#rating">Review</a>
            <a href="#track">Progress</a>
        </div>
        <div class="nav-actions">
            <a href="login.php" class="nav-signin">Sign in</a>
            <a href="signup.php" class="nav-cta">Start free</a>
        </div>
        <button class="nav-hamburger" id="navHamburger">
            <span></span><span></span>
        </button>
    </div>
    <div class="nav-mobile" id="navMobile">
        <a href="#features">Features</a>
        <a href="login.php">Sign in</a>
        <a href="signup.php">Get started →</a>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>
        <div class="hero-orb hero-orb-3"></div>
        <div class="hero-grid"></div>
    </div>
    <div class="hero-inner">
        <h1 class="hero-headline">
            Your day,<br>
            <em>mapped</em> in<br>
            both calendars
        </h1>
        <p class="hero-sub">
            DayMap is the only task manager that supports both AD and BS.
            Plan tasks, track goals, log your days, and stay focused —
            all in one place.
        </p>
        <div class="hero-actions">
            <a href="signup.php" class="btn-hero-primary">
                Create free account
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
            <a href="login.php" class="btn-hero-ghost">Sign in</a>
        </div>

    </div>
<div class="hero-visual">
    <div class="mockup">
        <div class="mockup-bar">
            <span class="mockup-dot r"></span>
            <span class="mockup-dot y"></span>
            <span class="mockup-dot g"></span>
            <span class="mockup-title">DayMap — Today</span>
        </div>
        <div class="mockup-body">

            <!-- Sidebar -->
            <div class="mockup-sidebar">
                <div class="mockup-brand">DayMap</div>
                <div class="mockup-tagline">Your Day, Your Map</div>

                <div class="mockup-user">
                    <div class="mockup-avatar">K</div>
                    <div>
                        <div class="mockup-uname">Kripesh</div>
                        <div class="mockup-uemail">kripesh@gmail.com</div>
                    </div>
                </div>

                <div class="mockup-section-label">TASKS</div>

                <div class="mockup-nav-item active">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Today <span class="mockup-badge">4</span>
                </div>
                <div class="mockup-nav-item">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Upcoming
                </div>
                <div class="mockup-nav-item">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="9 11 12 14 22 4"/></svg>
                    Goals
                </div>
                <div class="mockup-nav-item">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/></svg>
                    Reminders <span class="mockup-badge">6</span>
                </div>
                <div class="mockup-nav-item">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Calendar
                </div>
                <div class="mockup-nav-item">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Completed
                </div>

                <div class="mockup-section-label" style="margin-top:6px">PERSONAL</div>

                <div class="mockup-nav-item">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/></svg>
                    Your Diary
                </div>
                <div class="mockup-nav-item">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/></svg>
                    Tags
                </div>
            </div>

            <!-- Main panel -->
            <div class="mockup-main">
                <div class="mockup-page-title">Today</div>

                <!-- Quick-add bar -->
                <div class="mockup-quick-add">
                    <span style="opacity:.4;margin-right:4px">+</span>
                    Add a task for today…
                    <span class="mockup-more-btn">More options</span>
                </div>

                <!-- Task 1: high priority, ECAs tag -->
                <div class="mockup-task2">
                    <div class="mockup-circle"></div>
                    <div class="mockup-task-body2">
                        <div class="mockup-task-title2">Complete the project proposal final draft</div>
                        <div class="mockup-task-meta2">
                            <span class="mockup-pdot p1"></span>
                            <span class="mockup-chip green-chip">ECAs</span>
                            <span class="mockup-date-row">
                                <svg width="7" height="7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                2026-02-24
                            </span>
                            <span class="mockup-bs-badge">12 Falgun 2082 BS</span>
                        </div>
                    </div>
                </div>

                <!-- Task 2: medium priority, Literature tag -->
                <div class="mockup-task2">
                    <div class="mockup-circle"></div>
                    <div class="mockup-task-body2">
                        <div class="mockup-task-title2">Write the essay on Artifical Intelligence</div>
                        <div class="mockup-task-meta2">
                            <span class="mockup-pdot p2"></span>
                            <span class="mockup-chip purple-chip">Literature</span>
                            <span class="mockup-date-row">
                                <svg width="7" height="7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                2026-02-25
                            </span>
                            <span class="mockup-bs-badge">13 Falgun 2082 BS</span>
                        </div>
                    </div>
                </div>

                <!-- Task 3: low priority, Study tag -->
                <div class="mockup-task2">
                    <div class="mockup-circle"></div>
                    <div class="mockup-task-body2">
                        <div class="mockup-task-title2">Prepare slides for tomorrow's presentation
</div>
                        <div class="mockup-task-meta2">
                            <span class="mockup-pdot p3"></span>
                            <span class="mockup-chip blue-chip">Study</span>
                            <span class="mockup-date-row">
                                <svg width="7" height="7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                2026-02-25
                            </span>
                            <span class="mockup-bs-badge">13 Falgun 2082 BS</span>
                        </div>
                    </div>
                </div>

                <!-- Task 4: no tag, no priority -->
                <div class="mockup-task2">
                    <div class="mockup-circle"></div>
                    <div class="mockup-task-body2">
                        <div class="mockup-task-title2">Go for a walk</div>
                        <div class="mockup-task-meta2">
                            <span class="mockup-pdot p4"></span>
                            <span class="mockup-date-row">
                                <svg width="7" height="7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                2026-02-25
                            </span>
                            <span class="mockup-bs-badge">13 Falgun 2082 BS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</section>

<!-- Feature Strip -->
<section class="strip">
    <div class="strip-inner">
        <span class="strip-dot">·</span>
        <span>Tasks</span>
        <span class="strip-dot">·</span>
        <span>Goals</span>
        <span class="strip-dot">·</span>
        <span>Reminders</span>
        <span class="strip-dot">·</span>
        <span>AD &amp; BS Calendar</span>
        <span class="strip-dot">·</span>
        <span>Pomodoro Timer</span>
        <span class="strip-dot">·</span>
        <span>Stopwatch</span>
        <span class="strip-dot">·</span>
        <span>Personal Diary</span>
        <span class="strip-dot">·</span>
        <span>Keep Notes</span>
        <span class="strip-dot">·</span>
        <span>Day Rating</span>
        <span class="strip-dot">·</span>
        <span>Tags &amp; Filters</span>
        <span class="strip-dot">·</span>
        <span>Profile Stats</span>
    </div>
</section>

<!-- Features Grid -->
<section class="features" id="features">
    <div class="features-inner">
        <div class="section-label">What's inside</div>
        <h2 class="section-heading">Everything you need.<br><em>Nothing you don't.</em></h2>

        <div class="feat-grid">

            <!-- Big card: Dual calendar -->
            <div class="feat-card feat-card--big feat-card--calendar" data-reveal>
                <div class="feat-card-content">
                    <div class="feat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <h3>Dual calendar — AD &amp; BS</h3>
                    <p>Every task, reminder, and event shows both Gregorian and Bikram Sambat dates. The full calendar view renders both systems side by side, so you never have to convert manually again.</p>
                    <div class="feat-cal-demo">
                        <div class="feat-cal-row">
                            <span class="feat-cal-ad">May 16, 2025</span>
                            <span class="feat-cal-arrow">→</span>
                            <span class="feat-cal-bs">२०८२ जेठ २</span>
                        </div>
                        <div class="feat-cal-row">
                            <span class="feat-cal-ad">Jun 4, 2025</span>
                            <span class="feat-cal-arrow">→</span>
                            <span class="feat-cal-bs">२०८२ जेठ २१</span>
                        </div>
                        <div class="feat-cal-row">
                            <span class="feat-cal-ad">Jul 17, 2025</span>
                            <span class="feat-cal-arrow">→</span>
                            <span class="feat-cal-bs">२०८२ आषाढ ३२</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tasks -->
            <div class="feat-card" data-reveal>
                <div class="feat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                </div>
                <h3>Tasks &amp; Goals</h3>
                <p>Separate one-off tasks from long-term goals. Set priorities (high, medium, low), due dates in AD or BS, and custom colour tags. Overdue tasks surface automatically.</p>
            </div>

            <!-- Reminders -->
            <div class="feat-card" data-reveal>
                <div class="feat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                </div>
                <h3>Smart Reminders</h3>
                <p>Set reminders for any date with all-day or specific time. Colour-code them, attach tags, and see them overlaid on your calendar alongside tasks.</p>
            </div>

            <!-- Tags -->
            <div class="feat-card" data-reveal>
                <div class="feat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </div>
                <h3>Tags &amp; Filters</h3>
                <p>Create unlimited colour-coded tags and apply them to tasks, goals, reminders, and diary entries. Your personal filing system.</p>
            </div>

            <!-- Completed -->
            <div class="feat-card" data-reveal>
                <div class="feat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3>Completion History</h3>
                <p>Completed tasks are grouped by date with their exact finish timestamp. Auto-cleanup keeps things tidy — nothing stays forever unless you want it to.</p>
            </div>

        </div>
    </div>
</section>

<!-- Focus Section -->
<section class="focus-section" id="focus">
    <div class="focus-inner">
        <div class="focus-text">
            <div class="section-label light">Deep work</div>
            <h2 class="section-heading light">Built-in focus<br><em>timers</em></h2>
            <p class="focus-desc">Two modes, one goal: get things done. Link any session to a task and watch your logged focus time accumulate over the week.</p>

            <div class="focus-modes">
                <div class="focus-mode">
                    <div class="focus-mode-icon pom">🍅</div>
                    <div>
                        <div class="focus-mode-title">Pomodoro Timer</div>
                        <div class="focus-mode-desc">25-minute focus blocks with short and long breaks. Custom durations supported. Fullscreen mode blocks all distractions.</div>
                    </div>
                </div>
                <div class="focus-mode">
                    <div class="focus-mode-icon sw">⏱</div>
                    <div>
                        <div class="focus-mode-title">Stopwatch</div>
                        <div class="focus-mode-desc">Open-ended timing for flow states. Stop &amp; Save logs the session to your weekly focus total automatically.</div>
                    </div>
                </div>
            </div>

            <div class="focus-stats-row">
                <div class="focus-stat-pill">
                    <span class="focus-stat-num">25m</span>
                    <span>focus blocks</span>
                </div>
                <div class="focus-stat-pill">
                    <span class="focus-stat-num">∞</span>
                    <span>stopwatch</span>
                </div>
                <div class="focus-stat-pill">
                    <span class="focus-stat-num">↗</span>
                    <span>weekly stats</span>
                </div>
            </div>
        </div>

<div class="focus-visual">
    <div class="pom-card">

        <!-- Header: icon + title + Full screen badge -->
        <div class="pom-card-header">
            <span class="pom-card-title">
                <span style="color:#e85d04;font-size:1rem">⏱</span>
                Focus Timer
            </span>
            <span class="pom-fs-badge">Full screen</span>
        </div>

        <!-- Pomodoro / Stopwatch full-width toggle -->
        <div class="pom-tab-toggle">
            <span class="pom-tab-pill active">Pomodoro</span>
            <span class="pom-tab-pill">Stopwatch</span>
        </div>

        <!-- Inner dark card -->
        <div class="pom-inner-card">

            <!-- Current task -->
            <div class="pom-current-label">Current task</div>
            <div class="pom-task-row">
                <span class="pom-task-name">Finish the project proposal</span>
                <span class="pom-select-btn">Select task</span>
            </div>

            <!-- Mode selector: 4 buttons -->
            <div class="pom-mode-btns">
                <span class="pom-mode-btn active">Focus 25m</span>
                <span class="pom-mode-btn">Short 5m</span>
                <span class="pom-mode-btn">Long 15m</span>
                <span class="pom-mode-btn">Custom</span>
            </div>

            <!-- Big timer -->
            <div class="pom-big-timer">25:00</div>

            <!-- Progress bar -->
            <div class="pom-progress-track">
                <div class="pom-progress-fill" style="width:0%"></div>
            </div>

            <!-- Start / Reset -->
            <div class="pom-controls-row">
                <button class="pom-start-btn">Start</button>
                <button class="pom-reset-btn">Reset</button>
            </div>

            <!-- Weekly total -->
            <div class="pom-week-label">This week: 42 min focused</div>

        </div><!-- /.pom-inner-card -->

        <!-- Recent sessions -->
        <div class="pom-sessions-label">RECENT SESSIONS</div>

        <div class="pom-hist-row">
            <span class="pom-hist-dot"></span>
            <span class="pom-hist-badge pom">POM</span>
            <span class="pom-hist-title">Finish the project proposal</span>
            <span class="pom-hist-time">25m 0s</span>
            <span class="pom-hist-date">2026-02-28</span>
        </div>
        <div class="pom-hist-row">
            <span class="pom-hist-dot"></span>
            <span class="pom-hist-badge sw">SW</span>
            <span class="pom-hist-title">Study session</span>
            <span class="pom-hist-time">17m 32s</span>
            <span class="pom-hist-date">2026-02-27</span>
        </div>

    </div>
</div>
    </div>
</section>

<!-- Diary -->
<section class="diary-section" id="diary">
    <div class="diary-inner">
        <div class="diary-visual">
            <div class="sticky-grid">
                <div class="sticky yellow">
                    <div class="sticky-date">May 14</div>
                    <div class="sticky-title">Weekly reflection</div>
                    <div class="sticky-body">Great week overall. Did a lot of things that I wanted to complete. Had a great talk with the CEO of Anthropic.</div>
                    <div class="sticky-tag" style="background:#fef08a22;color:#854d0e">Work</div>
                </div>
                <div class="sticky pink" style="transform:rotate(1.5deg) translateY(12px)">
                    <div class="sticky-date">May 12</div>
                    <div class="sticky-title">Book notes</div>
                    <div class="sticky-body">Maharani book is so lit. The dialect is really interesting to navigate in text and the world is so familiar yet new and fresh like a flower.</div>
                    <div class="sticky-tag" style="background:#fce7f322;color:#9d174d">Personal</div>
                </div>
                <div class="sticky blue" style="transform:rotate(-1deg) translateY(-8px)">
                    <div class="sticky-date">May 10</div>
                    <div class="sticky-body">Just heard the new NaamSujal project "Mamafication". Such a wild mixtape, and so fresh sound. It's about time, innit.</div>
                    <div class="sticky-tag" style="background:#dbeafe22;color:#1e40af">Diary</div>
                </div>
                <div class="sticky mint" style="transform:rotate(0.5deg)">
                    <div class="sticky-date">May 8</div>
                    <div class="sticky-title">Projects</div>
                    <div class="sticky-body">Finally built a focus and productivity webapp. So excited to use it. I needed it, specially the BS and AD calender integration. </div>
                </div>
            </div>
        </div>
        <div class="diary-text">
            <div class="section-label">Personal notes</div>
            <h2 class="section-heading">A diary that<br><em>sticks</em></h2>
            <p class="diary-desc">Write anything : reflections, ideas, book notes, meeting summaries. Notes live as colourful sticky cards you can pin, tag, and search. Choose your paper colour and font colour for each note.</p>
            <ul class="diary-features">
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    10 paper colours + 8 font colours
                </li>
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    Pin important notes to the top
                </li>
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    Tag entries for easy filtering
                </li>
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    Masonry grid; beautiful at any size
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- Calender -->
<section class="cal-section" id="calendar">
    <div class="cal-inner">
        <div class="cal-text">
            <div class="section-label">Plan ahead</div>
            <h2 class="section-heading">Your calendar,<br><em>both systems</em></h2>
            <p class="cal-desc">Every date on the calendar shows both AD and BS side by side. Click any day to instantly add a task or reminder — no switching views, no manual conversion.</p>
            <ul class="cal-features">
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    AD &amp; BS date shown on every cell
                </li>
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    Month name shown in both systems (e.g. Falgun – Chaitra)
                </li>
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    Click any day → add Task or Reminder instantly
                </li>
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    Dot indicators show tasks &amp; reminders at a glance
                </li>
                <li>
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>
                    Day rating ✓/✗ overlaid directly on calendar days
                </li>
            </ul>
        </div>
        <div class="cal-visual">
            <div class="cal-mockup">
                <div class="cal-mockup-header">
                    <button class="cal-nav-btn">‹</button>
                    <div class="cal-mockup-title">
                        <div class="cal-month-ad">March 2026</div>
                        <div class="cal-month-bs">Falgun – Chaitra 2082 BS</div>
                    </div>
                    <button class="cal-nav-btn">›</button>
                </div>
                <div class="cal-mockup-grid">
                    <div class="cal-dow">SUN</div><div class="cal-dow">MON</div><div class="cal-dow">TUE</div>
                    <div class="cal-dow">WED</div><div class="cal-dow">THU</div><div class="cal-dow">FRI</div><div class="cal-dow">SAT</div>

                    <div class="cal-day"><span class="cal-ad">1</span><span class="cal-bs bs-accent">FALGUN 17</span><span class="cal-dot green"></span></div>
                    <div class="cal-day"><span class="cal-ad">2</span><span class="cal-bs">18</span></div>
                    <div class="cal-day"><span class="cal-ad">3</span><span class="cal-bs">19</span></div>
                    <div class="cal-day"><span class="cal-ad">4</span><span class="cal-bs">20</span></div>
                    <div class="cal-day"><span class="cal-ad">5</span><span class="cal-bs">21</span></div>
                    <div class="cal-day"><span class="cal-ad">6</span><span class="cal-bs">22</span></div>
                    <div class="cal-day"><span class="cal-ad">7</span><span class="cal-bs">23</span></div>

                    <div class="cal-day"><span class="cal-ad">8</span><span class="cal-bs">24</span></div>
                    <div class="cal-day"><span class="cal-ad">9</span><span class="cal-bs">25</span><span class="cal-dot red"></span></div>
                    <div class="cal-day cal-today"><span class="cal-ad">10</span><span class="cal-bs">26</span></div>
                    <div class="cal-day"><span class="cal-ad">11</span><span class="cal-bs">27</span><span class="cal-dot red"></span></div>
                    <div class="cal-day"><span class="cal-ad">12</span><span class="cal-bs">28</span></div>
                    <div class="cal-day"><span class="cal-ad">13</span><span class="cal-bs">29</span><span class="cal-dot red"></span></div>
                    <div class="cal-day"><span class="cal-ad">14</span><span class="cal-bs">30</span></div>

                    <div class="cal-day"><span class="cal-ad">15</span><span class="cal-bs bs-accent">CHAITRA 1</span><span class="cal-dot green"></span></div>
                    <div class="cal-day"><span class="cal-ad">16</span><span class="cal-bs">2</span></div>
                    <div class="cal-day"><span class="cal-ad">17</span><span class="cal-bs">3</span></div>
                    <div class="cal-day"><span class="cal-ad">18</span><span class="cal-bs">4</span></div>
                    <div class="cal-day"><span class="cal-ad">19</span><span class="cal-bs">5</span></div>
                    <div class="cal-day"><span class="cal-ad">20</span><span class="cal-bs">6</span></div>
                    <div class="cal-day"><span class="cal-ad">21</span><span class="cal-bs">7</span></div>
                </div>
                <!-- Popup -->
                <div class="cal-popup">
                    <div class="cal-popup-header">
                        <div>
                            <div class="cal-popup-date">Tue, Mar 10</div>
                            <div class="cal-popup-bs">· 26 Falgun 2082 BS</div>
                        </div>
                        <span class="cal-popup-x">×</span>
                    </div>
                    <div class="cal-popup-btns">
                        <button class="cal-popup-btn">+ Task</button>
                        <button class="cal-popup-btn">+ Reminder</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rating -->
<section class="rating-section" id="rating">
    <div class="rating-inner">
        <div class="section-label">Daily reflection</div>
        <h2 class="section-heading center">How was your day?<br><em>Now you'll know.</em></h2>
        <p class="rating-sub">Rate each day 0–10, add a note, and DayMap tracks your emotional trend over time. Good days get a ✓, tough days get a ✗, visible right on your calendar.</p>

        <div class="rating-demo">
            <div class="rating-card">
                <div class="rating-card-header">Rate your day</div>
                <div class="rating-slider-demo">
                    <div class="rating-track">
                        <div class="rating-fill" style="width:80%"></div>
                        <div class="rating-thumb" style="left:80%"></div>
                    </div>
                </div>
                <div class="rating-value">8.0 / 10</div>
                <div class="rating-emoji-big">😊</div>
                <div class="rating-note">"Cleared my task list. Good focus session. Team lunch was great."</div>
            </div>
            <div class="rating-calendar-strip">
                <div class="rating-cal-label">This month on your calendar</div>
                <div class="rating-days">
                    <div class="rating-day"><span class="rday-num">12</span><span class="rday-icon good">✓</span></div>
                    <div class="rating-day"><span class="rday-num">13</span><span class="rday-icon bad">✗</span></div>
                    <div class="rating-day"><span class="rday-num">14</span><span class="rday-icon good">✓</span></div>
                    <div class="rating-day"><span class="rday-num">15</span><span class="rday-icon good">✓</span></div>
                    <div class="rating-day today"><span class="rday-num">16</span><span class="rday-icon empty">·</span></div>
                </div>
                <div class="rating-month-stats">
                    <div class="rms-item good"><span>12</span> good days</div>
                    <div class="rms-item bad"><span>4</span> tough days</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="stats-section" id="track">
    <div class="stats-inner">
        <div class="stats-text">
            <div class="section-label">Your profile</div>
            <h2 class="section-heading">Track your<br><em>momentum</em></h2>
            <p class="stats-desc">Your profile dashboard surfaces the numbers that matter — completion rates, focus time, overdue %, weekly trends, and good vs tough days at a glance.</p>
            <div class="stats-list">
                <div class="stats-list-item">Tasks completed today &amp; yesterday</div>
                <div class="stats-list-item">Weekly completion trend vs last week</div>
                <div class="stats-list-item">Overall completion rate with progress bar</div>
                <div class="stats-list-item">Overdue % warning card</div>
                <div class="stats-list-item">Total focus minutes this week</div>
                <div class="stats-list-item">Good days vs tough days this month</div>
            </div>
        </div>
        <div class="stats-visual">
            <div class="stats-grid-demo">
                <div class="sgd-card">
                    <div class="sgd-val">7</div>
                    <div class="sgd-label">Tasks today</div>
                </div>
                <div class="sgd-card">
                    <div class="sgd-val">5<span>/6</span></div>
                    <div class="sgd-label">Done yesterday</div>
                    <div class="sgd-bar"><div class="sgd-fill" style="width:83%;background:#16a34a"></div></div>
                </div>
                <div class="sgd-card">
                    <div class="sgd-val">23</div>
                    <div class="sgd-label">Done this week</div>
                    <div class="sgd-trend up">▲ +5 vs last week</div>
                </div>
                <div class="sgd-card">
                    <div class="sgd-val">76%</div>
                    <div class="sgd-label">Completion rate</div>
                    <div class="sgd-bar"><div class="sgd-fill" style="width:76%;background:#4f46e5"></div></div>
                </div>
                <div class="sgd-card danger">
                    <div class="sgd-val red">8%</div>
                    <div class="sgd-label red">Overdue %</div>
                    <div class="sgd-sublabel">2 tasks overdue</div>
                </div>
                <div class="sgd-card">
                    <div style="display:flex;gap:12px">
                        <div><div class="sgd-val green">12</div><div class="sgd-label">Good days</div></div>
                        <div><div class="sgd-val red">4</div><div class="sgd-label">Tough days</div></div>
                    </div>
                </div>
                <div class="sgd-card focus-card" style="grid-column:span 2">
                    <div style="display:flex;gap:20px;justify-content:center">
                        <div style="text-align:center"><div class="sgd-val orange">14</div><div class="sgd-label">Focus sessions</div></div>
                        <div style="text-align:center"><div class="sgd-val orange">28m</div><div class="sgd-label">Avg session</div></div>
                        <div style="text-align:center"><div class="sgd-val orange">392m</div><div class="sgd-label">Focused this week</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="cta-bg">
        <div class="cta-orb cta-orb-1"></div>
        <div class="cta-orb cta-orb-2"></div>
    </div>
    <div class="cta-inner">
        <div class="cta-badge">Free forever</div>
        <h2 class="cta-heading">Ready to map<br>your days?</h2>
        <p class="cta-sub">Join and manage your tasks, focus, and diary in one clean place. <br>Control your habits and life.</p>
        <a href="signup.php" class="btn-hero-primary large">
            Create free account
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <img src="assets/img/logo.png" alt="" aria-hidden="true">
            <span>DayMap</span>
        </div>
        <div class="footer-tagline">Your day, your map. Made by Kripesh Raj Sharma in LAMP Stack</div>
        <div class="footer-links">
            <a href="login.php">Sign in</a>
            <a href="signup.php">Sign up</a>
        </div>
        <div class="footer-copy">DayMap &copy; <?php echo date('Y'); ?></div>
    </div>
</footer>

<script src="assets/js/landing.js"></script>
</body>
</html>
