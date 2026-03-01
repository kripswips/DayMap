<?php

require_once 'includes/auth.php';
require_once 'includes/db.php';
require_login();

$uid      = current_user_id();
$userName = current_user_name();
$initial  = strtoupper($userName[0] ?? 'U');

$stmt = db()->prepare('SELECT email,photo_path,photo_url FROM users WHERE id=? LIMIT 1');
$stmt->execute([$uid]);
$user  = $stmt->fetch();
$email = $user['email'] ?? '';
$avatar= $user['photo_path'] ?? $user['photo_url'] ?? null;

$today = date('Y-m-d');
$stmt2 = db()->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=0 AND due_date=?');
$stmt2->execute([$uid,$today]);
$todayCount = (int)$stmt2->fetchColumn();

$stmt3 = db()->prepare('SELECT COUNT(*) FROM reminders WHERE user_id=? AND is_completed=0 AND reminder_date>=?');
$stmt3->execute([$uid,$today]);
$reminderCount = (int)$stmt3->fetchColumn();

$stmt4 = db()->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0 AND due_date < ?');
$stmt4->execute([$uid,$today]);
$overdueCount = (int)$stmt4->fetchColumn();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — DayMap</title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>

<div class="mobile-topbar">
    <span class="mobile-brand">
        <img src="assets/img/logo.png" alt="" aria-hidden="true">DayMap
    </span>
    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div class="sidebar-brand-name">DayMap</div>
                <div class="sidebar-brand-tagline">Your Day, Your Map</div>
            </div>
            <!-- Dark mode toggle -->
            <button class="dark-toggle" id="darkToggle" title="Toggle dark mode" aria-label="Toggle dark mode">
                <svg id="darkToggleIcon" class="dark-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="sidebar-user" style="cursor:pointer" onclick="loadView('profile')" title="View profile">
        <div class="sidebar-avatar" id="sidebarAvatar">
            <?php if ($avatar): ?>
            <img src="<?= htmlspecialchars($avatar) ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
            <?php else: ?>
            <?= htmlspecialchars($initial) ?>
            <?php endif; ?>
        </div>
        <div>
            <div class="sidebar-user-name" id="sidebarName"><?= htmlspecialchars($userName) ?></div>
            <div class="sidebar-user-email"><?= htmlspecialchars($email) ?></div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Tasks</div>

        <div class="nav-item active" data-view="today">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="12" height="13" rx="1.5"/><line x1="5" y1="1" x2="5" y2="3"/><line x1="11" y1="1" x2="11" y2="3"/><line x1="2" y1="6" x2="14" y2="6"/></svg>
            Today
            <span class="nav-badge" id="todayBadge" style="<?= $todayCount<1?'display:none':'' ?>"><?= $todayCount ?></span>
        </div>

        <div class="nav-item" data-view="upcoming">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="6"/><polyline points="8 5 8 8 10.5 10"/></svg>
            Upcoming
        </div>

        <div class="nav-item" data-view="goals">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="6"/><circle cx="8" cy="8" r="3"/><line x1="8" y1="1" x2="8" y2="2.5"/><line x1="8" y1="13.5" x2="8" y2="15"/><line x1="1" y1="8" x2="2.5" y2="8"/><line x1="13.5" y1="8" x2="15" y2="8"/></svg>
            Goals
        </div>

        <div class="nav-item" data-view="reminders">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 1.5a5 5 0 015 5v3l1 1.5H2L3 9.5v-3a5 5 0 015-5z"/><path d="M6.5 13.5a1.5 1.5 0 003 0"/></svg>
            Reminders
            <span class="nav-badge" id="reminderBadge" style="<?= $reminderCount<1?'display:none':'' ?>"><?= $reminderCount ?></span>
        </div>

        <div class="nav-item" data-view="calendar">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1.5" y="2.5" width="13" height="12" rx="1.5"/><line x1="5" y1="1" x2="5" y2="4"/><line x1="11" y1="1" x2="11" y2="4"/><line x1="1.5" y1="7" x2="14.5" y2="7"/></svg>
            Calendar
        </div>

        <div class="nav-item" data-view="completed">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="1.5 8 5.5 12 14.5 3"/></svg>
            Completed
        </div>

        <div class="sidebar-section-label" style="margin-top:12px">Personal</div>

        <div class="nav-item" data-view="diary">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2h8l2 2v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/><line x1="5" y1="6" x2="11" y2="6"/><line x1="5" y1="9" x2="9" y2="9"/></svg>
            Your Diary
        </div>

        <div class="nav-item" data-view="tags">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 1.5l6 6a1 1 0 010 1.41l-4.59 4.6a1 1 0 01-1.41 0l-6-6V1.5z"/><circle cx="4.5" cy="5" r="1"/></svg>
            Tags
        </div>
    </nav>

    <div class="sidebar-bottom">
        <div class="nav-item" id="sidebarAddTask">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="8" y1="2" x2="8" y2="14"/><line x1="2" y1="8" x2="14" y2="8"/></svg>
            Add task
        </div>
        <a href="logout.php" class="nav-item" style="margin-top:4px">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2H3a1 1 0 00-1 1v10a1 1 0 001 1h3"/><polyline points="11 11 14 8 11 5"/><line x1="14" y1="8" x2="6" y2="8"/></svg>
            Sign out
        </a>
    </div>
</aside>

<!-- MAIN -->
<main class="main">
    <div class="main-header">
        <div>
            <h1 class="main-title" id="mainTitle">Today</h1>
            <div class="main-subtitle" id="mainSubtitle"></div>
        </div>
    </div>

    <div class="main-body">

        <!-- Quick-add bar -->
        <div id="quickAddWrap">
            <form class="quick-add" id="quickAddForm" autocomplete="off">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="var(--text-light)" stroke-width="2" stroke-linecap="round"><line x1="8" y1="2" x2="8" y2="14"/><line x1="2" y1="8" x2="14" y2="8"/></svg>
                <input class="quick-add-input" id="quickInput" name="title" placeholder="Add a task and press Enter…" autocomplete="off">
                <div class="quick-add-divider"></div>
                <button type="button" id="quickMoreOptions" class="btn btn-sm btn-secondary">More options</button>
            </form>
        </div>

        <!-- ── View: Today ── -->
        <div class="view-section" data-view="today">
            <div class="task-list" id="list-today"></div>
            <div id="overdue-section" style="margin-top:24px;display:none">
                <div class="section-header">
                    <span class="section-title" style="color:var(--danger)">
                        <span style="display:inline-flex;align-items:center;gap:5px">
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="8" cy="8" r="6"/><line x1="8" y1="5" x2="8" y2="8"/><circle cx="8" cy="11" r=".5" fill="currentColor"/></svg>
                            Overdue
                        </span>
                    </span>
                    <span class="section-count" id="overdue-count-label"></span>
                </div>
                <div class="task-list" id="list-overdue"></div>
            </div>
        </div>

        <!-- ── View: Upcoming ── -->
        <div class="view-section" data-view="upcoming" style="display:none">
            <div class="task-list" id="list-upcoming"></div>
        </div>

        <!-- ── View: Goals ── -->
        <div class="view-section" data-view="goals" style="display:none">
            <div class="task-list" id="list-goals"></div>
        </div>

        <!-- ── View: Reminders ── -->
        <div class="view-section" data-view="reminders" style="display:none">
            <div id="list-reminders"></div>
        </div>

        <!-- ── View: Calendar ── -->
        <div class="view-section" data-view="calendar" style="display:none">
            <div class="cal-wrap">
                <div class="cal-nav-bar">
                    <button class="cal-nav-btn" id="calPrev" title="Previous month">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="10 3 5 8 10 13"/></svg>
                    </button>
                    <div class="cal-header-center">
                        <div class="cal-month-title" id="calMonthTitle"></div>
                        <div class="cal-month-bs" id="calMonthBS"></div>
                    </div>
                    <button class="cal-nav-btn" id="calNext" title="Next month">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 3 11 8 6 13"/></svg>
                    </button>
                </div>
                <div class="cal-grid">
                    <div class="cal-dow">
                        <div class="cal-dow-cell">Sun</div><div class="cal-dow-cell">Mon</div>
                        <div class="cal-dow-cell">Tue</div><div class="cal-dow-cell">Wed</div>
                        <div class="cal-dow-cell">Thu</div><div class="cal-dow-cell">Fri</div>
                        <div class="cal-dow-cell">Sat</div>
                    </div>
                    <div class="cal-days" id="calDays"></div>
                </div>
            </div>
        </div>

        <!-- ── View: Completed ── -->
        <div class="view-section" data-view="completed" style="display:none">
            <div id="list-completed"></div>
        </div>

        <!-- ── View: Tags ── -->
        <div class="view-section" data-view="tags" style="display:none">
            <div class="card" style="max-width:520px">
                <h3 style="font-size:.95rem;margin-bottom:16px">Your tags</h3>
                <div id="tagManagerList" class="tags-grid"></div>
                <hr style="border:none;border-top:1.5px solid var(--border);margin:16px 0">
                <h4 style="font-size:.85rem;font-weight:600;margin-bottom:12px;color:var(--text-muted)">Create a tag</h4>
                <form id="addTagForm" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
                    <div class="form-group" style="margin:0;flex:1;min-width:140px">
                        <label class="form-label">Name</label>
                        <input class="form-control" id="tagNameInput" placeholder="e.g. Work" maxlength="60" required>
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">Colour</label>
                        <input type="color" id="tagColorInput" value="#6366f1" style="height:38px;width:50px;padding:2px;border:1.5px solid var(--border);border-radius:var(--radius);cursor:pointer">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Add tag</button>
                </form>
            </div>
        </div>

        <!-- ── View: Profile ── -->
        <div class="view-section" data-view="profile" style="display:none">
            <div id="profile-root"></div>
        </div>

        <!-- ── View: Diary ── -->
        <div class="view-section" data-view="diary" style="display:none">
            <div id="diary-root"></div>
        </div>

    </div>
</main>
</div>

<!-- ADD / EDIT TASK MODAL -->
<div class="modal-backdrop" id="addTaskModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Add task</span>
            <button class="modal-close" data-close-modal="addTaskModal">&times;</button>
        </div>
        <form id="addTaskForm" novalidate>
            <input type="hidden" id="addTaskId">
            <div class="form-group">
                <label class="form-label" for="addTitle">Title <span style="color:var(--danger)">*</span></label>
                <input class="form-control" id="addTitle" name="title" placeholder="What needs to be done?" required maxlength="500">
            </div>
            <div class="form-group">
                <label class="form-label" for="addDesc">Description</label>
                <textarea class="form-control" id="addDesc" name="description" rows="2" placeholder="Optional notes…"></textarea>
            </div>
            <!-- Pomodoro time display (shown when editing a task that has sessions) -->
            <div id="taskPomInfo" style="display:none;margin-bottom:12px">
                <div style="background:var(--primary-light);border:1.5px solid var(--primary-mid);border-radius:var(--radius);padding:10px 14px;font-size:.82rem;color:var(--primary)">
                    <span id="taskPomIcon">🍅</span>
                    <strong id="taskPomTime"></strong> focused on this task across <span id="taskPomSessions"></span>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label" for="addPriority">Priority</label>
                    <select class="form-control" id="addPriority" name="priority">
                        <option value="4">None</option>
                        <option value="1">High</option>
                        <option value="2">Medium</option>
                        <option value="3">Low</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label" for="addIsGoal">Type</label>
                    <select class="form-control" id="addIsGoal" name="is_goal">
                        <option value="0">Task</option>
                        <option value="1">Goal</option>
                    </select>
                </div>
            </div>
            <div class="form-group" style="margin-top:12px">
                <label class="form-label" for="addDueDate">Due date (AD)</label>
                <input class="form-control" type="date" id="addDueDate" name="due_date">
                <div id="bsPreview" style="font-size:.78rem;color:var(--primary);margin-top:4px;font-weight:500"></div>
            </div>
            <div class="form-group">
                <label class="form-label">Tags</label>
                <div id="addTagsContainer" style="display:flex;flex-wrap:wrap;gap:4px;padding:6px 0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="addTaskModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save task</button>
            </div>
        </form>
    </div>
</div>

<!-- ADD / EDIT REMINDER MODAL -->
<div class="modal-backdrop" id="addReminderModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Add reminder</span>
            <button class="modal-close" data-close-modal="addReminderModal">&times;</button>
        </div>
        <form id="addReminderForm" novalidate>
            <input type="hidden" id="addReminderId">
            <div class="form-group">
                <label class="form-label" for="reminderTitle">Title <span style="color:var(--danger)">*</span></label>
                <input class="form-control" id="reminderTitle" placeholder="Reminder title…" required maxlength="500">
            </div>
            <div class="form-group">
                <label class="form-label" for="reminderDesc">Description</label>
                <textarea class="form-control" id="reminderDesc" rows="2" placeholder="Optional details…"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label" for="reminderDate">Date (AD) <span style="color:var(--danger)">*</span></label>
                    <input class="form-control" type="date" id="reminderDate">
                    <div id="reminderBsPreview" style="font-size:.78rem;color:var(--primary);margin-top:4px;font-weight:500"></div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="form-label">Dot color</label>
                    <input type="color" id="reminderColor" value="#6366f1" style="height:38px;width:100%;padding:2px;border:1.5px solid var(--border);border-radius:var(--radius);cursor:pointer">
                </div>
            </div>
            <div class="form-group" style="margin-top:12px">
                <label class="form-label">Time</label>
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                    <label style="display:inline-flex;align-items:center;gap:6px;font-size:.85rem;cursor:pointer">
                        <input type="radio" name="reminderAllDay" id="rdAllDay" value="1" checked> All day
                    </label>
                    <label style="display:inline-flex;align-items:center;gap:6px;font-size:.85rem;cursor:pointer">
                        <input type="radio" name="reminderAllDay" id="rdSpecificTime" value="0"> Specific time
                    </label>
                </div>
                <div id="reminderTimeWrap" style="display:none;margin-top:8px">
                    <input class="form-control" type="time" id="reminderTime">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tags</label>
                <div id="reminderTagsContainer" style="display:flex;flex-wrap:wrap;gap:4px;padding:6px 0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="addReminderModal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save reminder</button>
            </div>
        </form>
    </div>
</div>


<!-- CALENDAR DAY DETAIL POPUP  -->
<div class="cal-popup" id="calPopup" style="display:none">
    <div class="cal-popup-header">
        <span class="cal-popup-date" id="calPopupDate"></span>
        <button class="cal-popup-close" id="calPopupClose">&times;</button>
    </div>
    <div class="cal-popup-body" id="calPopupBody"></div>
</div>

<!-- POMODORO FULLSCREEN OVERLAY  -->
<div id="pomodoroOverlay" class="pom-overlay" style="display:none">
    <div class="pom-fs-card">
        <button class="pom-fs-close" id="pomFsClose" title="Exit fullscreen">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3"/></svg>
        </button>
        <div class="pom-fs-task" id="pomFsTask"></div>
        <div class="pom-fs-mode" id="pomFsMode">Focus</div>
        <div class="pom-fs-timer" id="pomFsTimer">25:00</div>
        <div class="pom-fs-progress">
            <div class="pom-fs-progress-bar" id="pomFsBar"></div>
        </div>
        <div class="pom-fs-controls">
            <button class="pom-fs-btn" id="pomFsStartStop">Start</button>
            <button class="pom-fs-btn" id="pomFsReset">Reset</button>
        </div>
        <div class="pom-fs-sessions" id="pomFsSessions"></div>
    </div>
</div>

<!-- DAILY LOG MODAL -->
<div class="modal-backdrop" id="dailyLogModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title" id="dailyLogModalTitle">Rate your day</span>
            <button class="modal-close" data-close-modal="dailyLogModal">&times;</button>
        </div>
        <div style="padding:4px 0 12px">
            <input type="hidden" id="dlDate">
            <div class="form-group">
                <label class="form-label">Rating (0 – 10)</label>
                <div class="rating-stars-wrap">
                    <input type="range" id="dlRating" min="0" max="10" step="0.5" value="5" class="rating-slider">
                    <div class="rating-display" id="dlRatingDisplay">5.0 / 10</div>
                    <div class="rating-emoji" id="dlRatingEmoji">😊</div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Note for the day</label>
                <textarea class="form-control" id="dlNote" rows="4" placeholder="How was your day? What did you accomplish?"></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" data-close-modal="dailyLogModal">Cancel</button>
            <button class="btn btn-primary" id="saveDailyLog">Save</button>
        </div>
    </div>
</div>

<script src="assets/js/nepali-date.js"></script>
<script src="assets/js/app.js"></script>
<script>
(function () {
    const hamburger = document.getElementById('hamburger');
    const sidebar   = document.querySelector('.sidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    if (!hamburger || !sidebar || !overlay) return;

    function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('visible'); hamburger.classList.add('open'); hamburger.setAttribute('aria-expanded','true'); document.body.style.overflow='hidden'; }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('visible'); hamburger.classList.remove('open'); hamburger.setAttribute('aria-expanded','false'); document.body.style.overflow=''; }

    hamburger.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
    overlay.addEventListener('click', closeSidebar);
    document.querySelectorAll('.nav-item, .sidebar-bottom a').forEach(item => {
        item.addEventListener('click', () => { if (window.innerWidth<=768) setTimeout(closeSidebar,120); });
    });
    let touchStartX = 0;
    sidebar.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, {passive:true});
    sidebar.addEventListener('touchend',   e => { if (e.changedTouches[0].clientX - touchStartX < -60) closeSidebar(); }, {passive:true});
    window.addEventListener('resize', () => { if (window.innerWidth > 768) closeSidebar(); });
})();
</script>
</body>
</html>
