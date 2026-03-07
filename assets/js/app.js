const esc = s => String(s)
    .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

function showToast(msg, type = '') {
    const t = document.createElement('div');
    t.className = 'toast' + (type ? ` toast-${type}` : '');
    t.textContent = msg;
    document.body.appendChild(t);
    requestAnimationFrame(() => requestAnimationFrame(() => t.classList.add('show')));
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 2800);
}
function openModal(id)  { document.getElementById(id)?.classList.add('open'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('open'); }

document.addEventListener('click', e => {
    if (e.target.classList.contains('modal-backdrop')) e.target.classList.remove('open');
    const cm = e.target.closest('[data-close-modal]');
    if (cm) closeModal(cm.dataset.closeModal);
    if (!e.target.closest('.task-context-menu') && !e.target.closest('.task-dots-btn')) {
        closeContextMenu();
    }
});

/* Dark Mode */
(function initDarkMode() {
    const saved = localStorage.getItem('dm_dark') === '1';
    if (saved) document.documentElement.classList.add('dark');
    updateDarkIcon(saved);
})();

function updateDarkIcon(isDark) {
    const icon = document.getElementById('darkToggleIcon');
    if (!icon) return;
    if (isDark) {
        icon.innerHTML = '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>';
    } else {
        icon.innerHTML = '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>';
    }
}

document.getElementById('darkToggle')?.addEventListener('click', () => {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('dm_dark', isDark ? '1' : '0');
    updateDarkIcon(isDark);
});

/* Icons */
const ICONS = {
    check:  `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 8 6.5 12 13.5 4"/></svg>`,
    trash:  `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="2 4 14 4"/><path d="M5 4V3a1 1 0 011-1h4a1 1 0 011 1v1M6 7v5M10 7v5M3 4l1 9a1 1 0 001 1h6a1 1 0 001-1l1-9"/></svg>`,
    edit:   `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 2l3 3-9 9H2v-3z"/></svg>`,
    cal:    `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1.5" y="2.5" width="13" height="12" rx="1.5"/><line x1="5" y1="1" x2="5" y2="4"/><line x1="11" y1="1" x2="11" y2="4"/><line x1="1.5" y1="7" x2="14.5" y2="7"/></svg>`,
    bell:   `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 1.5a5 5 0 015 5v3l1 1.5H2L3 9.5v-3a5 5 0 015-5z"/><path d="M6.5 13.5a1.5 1.5 0 003 0"/></svg>`,
    clock:  `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="6"/><polyline points="8 5 8 8 10.5 10"/></svg>`,
    dots:   `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="8" cy="3.5" r=".8" fill="currentColor"/><circle cx="8" cy="8" r=".8" fill="currentColor"/><circle cx="8" cy="12.5" r=".8" fill="currentColor"/></svg>`,
    timer:  `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="9" r="5.5"/><polyline points="8 6.5 8 9 10 10.5"/><line x1="5.5" y1="1.5" x2="10.5" y2="1.5"/><line x1="8" y1="1.5" x2="8" y2="3.5"/></svg>`,
    tick:   `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="2.5 8.5 6 12 13.5 4"/></svg>`,
    cross:  `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="4" y1="4" x2="12" y2="12"/><line x1="12" y1="4" x2="4" y2="12"/></svg>`,
    warn:   `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 1.5l6.5 11H1.5z"/><line x1="8" y1="6.5" x2="8" y2="9.5"/><circle cx="8" cy="11.5" r=".5" fill="currentColor"/></svg>`,
    pin:    `<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2l1 1-1.5 3.5 1 1-3 3-1-1-3 1.5-1-1 4-4-.5-1.5z"/><line x1="2" y1="14" x2="6" y2="10"/></svg>`,
};

/* API */
async function api(action, body = null) {
    const opts = { headers: { 'Content-Type': 'application/json' } };
    if (body) { opts.method = 'POST'; opts.body = JSON.stringify(body); }
    const res  = await fetch(`api.php?action=${action}`, opts);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const json = await res.json();
    if (json.error) throw new Error(json.error);
    return json;
}

/* State */
let currentView    = 'today';
let allTags        = [];
let calDate        = new Date(); calDate.setDate(1);
let calTaskMap     = {};
let calReminderMap = {};
let calLogMap      = {};

/* Helpers   */
function priorityDot(p) {
    return `<span class="priority-dot p${['','1','2','3','4'][p]||'4'}"></span>`;
}
const P_DOT = {1:{size:6,opacity:1},2:{size:5,opacity:.85},3:{size:4,opacity:.7},4:{size:3,opacity:.5}};

function formatSeconds(sec) {
    if (!sec) return '0m';
    const h = Math.floor(sec/3600);
    const m = Math.floor((sec%3600)/60);
    const s = sec%60;
    if (h > 0) return `${h}h ${m}m`;
    if (m > 0) return s > 0 ? `${m}m ${s}s` : `${m}m`;
    return `${s}s`;
}
function applyDiaryFontColor(color) {
    const title    = document.getElementById('dpTitle');
    const textarea = document.getElementById('dpBody');
    if (title)    title.style.color    = color;
    if (textarea) textarea.style.color = color;
}

/*  Context menu  */
let ctxMenu = null;
function closeContextMenu() { if (ctxMenu) { ctxMenu.remove(); ctxMenu = null; } }
function showContextMenu(x, y, items) {
    closeContextMenu();
    ctxMenu = document.createElement('div');
    ctxMenu.className = 'task-context-menu';
    items.forEach(item => {
        if (item === 'divider') { const d = document.createElement('div'); d.className = 'ctx-divider'; ctxMenu.appendChild(d); return; }
        const el = document.createElement('div');
        el.className = 'ctx-item' + (item.danger ? ' danger' : '');
        el.innerHTML = (item.icon||'') + `<span>${esc(item.label)}</span>`;
        el.addEventListener('click', () => { closeContextMenu(); item.action(); });
        ctxMenu.appendChild(el);
    });
    document.body.appendChild(ctxMenu);
    const vw=window.innerWidth, vh=window.innerHeight, mw=200, mh=items.length*38;
    ctxMenu.style.left = (x+mw>vw ? x-mw : x) + 'px';
    ctxMenu.style.top  = (y+mh>vh ? y-mh : y) + 'px';
}

/*  Task card */
function taskCardHTML(t, opts = {}) {
    const bs    = t.due_date ? NepaliDate.adToBS(t.due_date) : null;
    const bsStr = bs ? NepaliDate.format(bs, 'long') : '';
    const tags  = (t.tags || []).map(tag =>
        `<span class="tag-chip" style="background:${esc(tag.color)}22;color:${esc(tag.color)};border-color:${esc(tag.color)}44">${esc(tag.name)}</span>`
    ).join('');
    const dueBlock = t.due_date ? `
        <span class="task-due">${ICONS.cal} ${t.due_date}</span>
        ${bsStr ? `<span class="due-bs-chip">${esc(bsStr)}</span>` : ''}` : '';
    const goalLabel = t.is_goal
        ? `<span class="tag-chip" style="background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe">Goal</span>` : '';
    
        const deleteWarning = '';

    const completedBlock = opts.showCompleted && t.completed_at
        ? `<span class="task-due">Done: ${t.completed_at.slice(0,10)}</span>` : '';
    const overdueBadge = opts.overdue
        ? `<span class="overdue-badge">${ICONS.warn} Overdue</span>` : '';

    return `
    <div class="task-item${t.is_goal?' is-goal':''}${opts.done?' done':''}${opts.overdue?' overdue-task':''}" data-id="${t.id}">
        ${!opts.done
            ? `<div class="task-check" data-id="${t.id}" title="Mark complete">${ICONS.check}</div>`
            : '<div style="width:18px"></div>'}
        <div class="task-body">
            <div class="task-title${opts.done?' completed-text':''}">${esc(t.title)}</div>
            ${t.description?`<div class="task-desc">${esc(t.description)}</div>`:''}
            <div class="task-meta">
                ${priorityDot(t.priority)}${goalLabel}${tags}${overdueBadge}${dueBlock}${completedBlock}
            </div>
            ${deleteWarning}
        </div>
        <div class="task-actions">
            ${!opts.done ? `<button class="task-dots-btn dots-menu" data-id="${t.id}" data-title="${esc(t.title)}" title="More options">${ICONS.dots}</button>` : ''}
            <button class="task-action-btn edit-task"          data-id="${t.id}" title="Edit">${ICONS.edit}</button>
            <button class="task-action-btn delete delete-task" data-id="${t.id}" title="Delete">${ICONS.trash}</button>
        </div>
    </div>`;
}

/*  Reminder card  */
function reminderCardHTML(r) {
    const bs    = r.reminder_date ? NepaliDate.adToBS(r.reminder_date) : null;
    const bsStr = bs ? NepaliDate.format(bs, 'long') : '';
    const tags  = (r.tags || []).map(tag =>
        `<span class="tag-chip" style="background:${esc(tag.color)}22;color:${esc(tag.color)};border-color:${esc(tag.color)}44">${esc(tag.name)}</span>`
    ).join('');
    const timeStr = r.all_day == 1
        ? '<span class="reminder-time-badge all-day">All day</span>'
        : `<span class="reminder-time-badge">${ICONS.clock} ${r.reminder_time ? r.reminder_time.slice(0,5) : ''}</span>`;
    return `
    <div class="task-item reminder-item" data-id="${r.id}">
        <div class="reminder-icon-col"><span class="reminder-color-dot" style="background:${esc(r.color||'#6366f1')}"></span></div>
        <div class="task-body">
            <div class="task-title">${esc(r.title)}</div>
            ${r.description?`<div class="task-desc">${esc(r.description)}</div>`:''}
            <div class="task-meta">
                ${timeStr}${tags}
                <span class="task-due">${ICONS.cal} ${r.reminder_date}</span>
                ${bsStr?`<span class="due-bs-chip">${esc(bsStr)}</span>`:''}
            </div>
        </div>
        <div class="task-actions">
            <button class="task-action-btn edit-reminder" data-id="${r.id}" title="Edit">${ICONS.edit}</button>
            <button class="task-action-btn delete delete-reminder" data-id="${r.id}" title="Delete">${ICONS.trash}</button>
        </div>
    </div>`;
}

/*  Render helpers  */
function renderTaskList(containerId, tasks, opts = {}) {
    const el = document.getElementById(containerId);
    if (!el) return;
    if (!tasks.length) {
        el.innerHTML = `<div class="empty-state">
            <div class="empty-state-title">Nothing here</div>
            <div class="empty-state-sub">${opts.emptyMsg || 'Add a task to get started.'}</div>
        </div>`; return;
    }
    el.innerHTML = tasks.map(t => taskCardHTML(t, opts)).join('');
    bindTaskActions(el);
}

function bindTaskActions(container) {
    container.querySelectorAll('.task-check').forEach(btn => {
        btn.addEventListener('click', async () => {
            const item = btn.closest('.task-item');
            item.classList.add('completing');
            try {
                await api('complete_task', { id: btn.dataset.id });
                setTimeout(() => loadView(currentView), 350);
                showToast('Task completed ✓');
                updateTodayBadge();
            } catch { showToast('Error completing task','error'); item.classList.remove('completing'); }
        });
    });
    container.querySelectorAll('.delete-task').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (!confirm('Delete this task?')) return;
            try { await api('delete_task',{id:btn.dataset.id}); btn.closest('.task-item').remove(); showToast('Task deleted'); updateTodayBadge(); }
            catch { showToast('Error deleting task','error'); }
        });
    });
    container.querySelectorAll('.edit-task').forEach(btn => {
        btn.addEventListener('click', () => openEditModal(btn.dataset.id));
    });
    container.querySelectorAll('.dots-menu').forEach(btn => {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            const id = btn.dataset.id, title = btn.dataset.title;
            const rect = btn.getBoundingClientRect();
            showContextMenu(rect.left, rect.bottom + 4, [
                { icon: ICONS.edit,  label: 'Edit task',    action: () => openEditModal(id) },
                { icon: ICONS.timer, label: 'Start Pomodoro', action: () => startPomodoroFromTask(id, title) },
                { icon: ICONS.timer, label: 'Start Pomodoro (fullscreen)', action: () => startPomodoroFromTask(id, title, true) },
                { icon: ICONS.timer, label: 'Start Stopwatch', action: () => startStopwatchFromTask(id, title) },
                'divider',
                { icon: ICONS.trash, label: 'Delete task', danger: true, action: async () => {
                    if (!confirm('Delete this task?')) return;
                    try { await api('delete_task',{id}); loadView(currentView); showToast('Task deleted'); updateTodayBadge(); }
                    catch { showToast('Error deleting task','error'); }
                }},
            ]);
        });
    });
}

function bindReminderActions(container) {
    container.querySelectorAll('.delete-reminder').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (!confirm('Delete this reminder?')) return;
            try { await api('delete_reminder',{id:btn.dataset.id}); btn.closest('.task-item').remove(); showToast('Reminder deleted'); updateReminderBadge(); }
            catch { showToast('Error deleting reminder','error'); }
        });
    });
    container.querySelectorAll('.edit-reminder').forEach(btn => {
        btn.addEventListener('click', () => openEditReminderModal(btn.dataset.id));
    });
}

/* View loading */
async function loadView(view) {
    currentView = view;
    document.querySelectorAll('.nav-item[data-view]').forEach(el =>
        el.classList.toggle('active', el.dataset.view === view));
    document.querySelectorAll('.view-section').forEach(el =>
        el.style.display = el.dataset.view === view ? '' : 'none');

    const titles = {today:'Today',upcoming:'Upcoming',completed:'Completed',
                    calendar:'Calendar',goals:'Goals',reminders:'Reminders',
                    tags:'Tags',profile:'Your Profile',diary:'Your Diary'};
    const titleEl = document.getElementById('mainTitle');
    if (titleEl) titleEl.textContent = titles[view] || view;
    const subEl = document.getElementById('mainSubtitle');
    if (subEl) subEl.textContent = '';

    const qa = document.getElementById('quickAddWrap');
    const hideQA = ['completed','calendar','tags','reminders','profile','diary'].includes(view);
    if (qa) qa.style.display = hideQA ? 'none' : '';
    const qi = document.getElementById('quickInput');
    if (qi) qi.placeholder = view==='today' ? 'Add a task for today…'
                           : view==='goals' ? 'Add a goal and press Enter…'
                           : 'Add a task and press Enter…';

    if (view === 'calendar')  { renderCalendar(); return; }
    if (view === 'tags')      { loadTags(); return; }
    if (view === 'profile')   { loadProfileView(); return; }
    if (view === 'diary')     { loadDiaryView(); return; }
    if (view === 'reminders') {
        try { const data = await api('reminders'); renderRemindersList(data.reminders||[]); }
        catch { showToast('Failed to load reminders','error'); }
        return;
    }

    try {
        const data = await api(view);
        if (view === 'completed') { renderCompleted(data.tasks||[]); }
        else {
            renderTaskList(`list-${view}`, data.tasks||[], {
                emptyMsg: view==='today' ? 'No tasks due today.' : view==='upcoming' ? 'No upcoming tasks.' : view==='goals' ? 'No goals yet.' : '',
            });
        }
        if (view === 'today') { updateTodayBadge(data.tasks); loadOverdueTasks(); }
    } catch(e) { console.error(e); showToast('Failed to load','error'); }
}

/* Overdue tasks */
async function loadOverdueTasks() {
    try {
        const data  = await api('overdue');
        const tasks = data.tasks || [];
        const section = document.getElementById('overdue-section');
        const list    = document.getElementById('list-overdue');
        const countEl = document.getElementById('overdue-count-label');
        if (!section || !list) return;
        if (!tasks.length) { section.style.display = 'none'; return; }
        section.style.display = '';
        if (countEl) countEl.textContent = `${tasks.length} task${tasks.length===1?'':'s'}`;
        list.innerHTML = tasks.map(t => taskCardHTML(t, { overdue: true })).join('');
        bindTaskActions(list);
    } catch {}
}

/* Reminders list ─ */
function renderRemindersList(reminders) {
    const el = document.getElementById('list-reminders');
    if (!el) return;
    if (!reminders.length) {
        el.innerHTML = `<div class="reminders-empty-wrap">
            <div class="reminders-empty-icon">${ICONS.bell}</div>
            <div class="empty-state-title">No reminders yet</div>
            <div class="empty-state-sub">Set a reminder to stay on top of important moments.</div>
            <button class="btn btn-primary" style="margin-top:16px" onclick="openAddReminderModal()">Add reminder</button>
        </div>`; return;
    }
    const today = getNPTDateStr();
    const tomorrow = (()=>{ const t=new Date(new Date().getTime()+(345-new Date().getTimezoneOffset())*60000+86400000); return `${t.getUTCFullYear()}-${String(t.getUTCMonth()+1).padStart(2,"0")}-${String(t.getUTCDate()).padStart(2,"0")}`; })();
    const groups   = {};
    reminders.forEach(r => { const k=r.reminder_date||'Unknown'; (groups[k]=groups[k]||[]).push(r); });
    el.innerHTML = `<div class="reminders-add-bar"><button class="btn btn-primary btn-sm" onclick="openAddReminderModal()">+ Add reminder</button></div>`
        + Object.keys(groups).sort().map(dateKey => {
        const bs  = dateKey!=='Unknown' ? NepaliDate.adToBS(dateKey) : null;
        const bsl = bs ? `<span class="bs-date">/ ${NepaliDate.format(bs,'long')}</span>` : '';
        const label = dateKey===today?'Today':dateKey===tomorrow?'Tomorrow':dateKey==='Unknown'?'No date'
            : new Date(dateKey+'T00:00:00').toLocaleDateString('en-US',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
        const isPast = dateKey<today && dateKey!=='Unknown';
        return `<div class="completed-group${isPast?' past-group':''}">
            <div class="completed-group-date">${isPast?'<span class="overdue-dot"></span>':''}${label} ${bsl}</div>
            <div class="task-list">${groups[dateKey].map(r=>reminderCardHTML(r)).join('')}</div>
        </div>`;
    }).join('');
    bindReminderActions(el);
}

/* Completed view ─ */
function renderCompleted(tasks) {
    const el = document.getElementById('list-completed');
    if (!el) return;
    if (!tasks.length) { el.innerHTML = `<div class="empty-state"><div class="empty-state-title">No completed tasks yet</div></div>`; return; }
    const groups = {};
    tasks.forEach(t => { const k=t.completed_at?t.completed_at.slice(0,10):'Unknown'; (groups[k]=groups[k]||[]).push(t); });
    el.innerHTML = Object.keys(groups).sort((a,b)=>b.localeCompare(a)).map(dateKey => {
        const bs  = dateKey!=='Unknown' ? NepaliDate.adToBS(dateKey) : null;
        const bsl = bs ? `<span class="bs-date">/ ${NepaliDate.format(bs,'long')}</span>` : '';
        const label = dateKey==='Unknown' ? 'Date unknown' : new Date(dateKey+'T00:00:00').toLocaleDateString('en-US',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
        return `<div class="completed-group"><div class="completed-group-date">${label} ${bsl}</div>
            <div class="task-list">${groups[dateKey].map(t=>taskCardHTML(t,{done:true,showCompleted:true})).join('')}</div></div>`;
    }).join('');
    el.querySelectorAll('.delete-task').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (!confirm('Permanently delete this task?')) return;
            try { await api('delete_task',{id:btn.dataset.id}); btn.closest('.task-item').remove(); showToast('Deleted'); }
            catch { showToast('Error','error'); }
        });
    });
    el.querySelectorAll('.edit-task').forEach(btn => {
        btn.addEventListener('click', () => openEditModal(btn.dataset.id));
    });
}

/* Quick-add bar */
function initQuickAdd() {
    const form = document.getElementById('quickAddForm');
    if (!form) return;
    let isSubmitting = false;
    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (isSubmitting) return;
        const input = document.getElementById('quickInput');
        const title = input.value.trim();
        if (!title) return;
        isSubmitting = true;
        const today = getNPTDateStr();
        const body  = { title, priority:4, is_goal: currentView==='goals'?1:0 };
        if (currentView==='today') { body.due_date=today; const bs=NepaliDate.adToBS(today); if(bs) body.due_bs=NepaliDate.format(bs); }
        try { await api('add_task',body); input.value=''; await loadView(currentView); showToast(currentView==='goals'?'Goal added':'Task added'); }
        catch(err) { console.error(err); showToast('Error adding task','error'); }
        finally { isSubmitting=false; }
    });
    const moreBtn = document.getElementById('quickMoreOptions');
    if (moreBtn) {
        moreBtn.addEventListener('click', () => {
            const input = document.getElementById('quickInput');
            const typed = input.value.trim();
            openAddTaskModal();
            if (typed) { document.getElementById('addTitle').value=typed; input.value=''; }
        });
    }
}

/* Badge */
async function updateTodayBadge(tasksArg) {
    let count;
    if (tasksArg !== undefined) count = tasksArg.length;
    else { try { count=(await api('today')).tasks?.length||0; } catch { return; } }
    const badge = document.getElementById('todayBadge');
    if (!badge) return;
    badge.textContent = count||''; badge.style.display = count?'':'none';
}
async function updateReminderBadge() {
    try {
        const count=(await api('reminders')).reminders?.length||0;
        const badge=document.getElementById('reminderBadge');
        if (!badge) return;
        badge.textContent=count||''; badge.style.display=count?'':'none';
    } catch {}
}

/* Calendar─ */
const AD_MONTHS=['January','February','March','April','May','June','July','August','September','October','November','December'];

/* Nepal time is UTC+5:45 — always use this for "today" comparisons */
function getNPTDateStr() {
    const now = new Date();
    // Offset Nepal = +5h 45m = 345 minutes
    const nptMs = now.getTime() + (345 - now.getTimezoneOffset()) * 60000;
    const npt   = new Date(nptMs);
    const y = npt.getUTCFullYear();
    const m = String(npt.getUTCMonth() + 1).padStart(2, '0');
    const d = String(npt.getUTCDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}
const TODAY_STR = getNPTDateStr();

async function loadCalendarMonth() {
    const year=calDate.getFullYear(), month=calDate.getMonth()+1;
    try {
        const data = await api(`calendar_month&year=${year}&month=${month}`);
        calTaskMap={}; calReminderMap={}; calLogMap={};
        (data.tasks||[]).forEach(t => { if(!t.due_date) return; (calTaskMap[t.due_date]=calTaskMap[t.due_date]||[]).push(t); });
        const seen=new Set();
        (data.reminders||[]).forEach(r => {
            const k=`${r.due_date}_${r.id}`; if(seen.has(k)) return; seen.add(k);
            (calReminderMap[r.due_date]=calReminderMap[r.due_date]||[]).push(r);
        });
        calLogMap = data.logs || {};
    } catch { calTaskMap={}; calReminderMap={}; calLogMap={}; }
    renderCalGrid();
}

function renderCalendar() { renderCalGrid(); loadCalendarMonth(); }

function renderCalGrid() {
    const year=calDate.getFullYear(), month=calDate.getMonth();
    const daysInAD=new Date(year,month+1,0).getDate();
    const bsMonthsSeen=[];
    for (let d=1;d<=daysInAD;d++) {
        const adStr=`${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const bs=NepaliDate.adToBS(adStr);
        if (bs) { const key=`${bs.year}/${bs.month}`; if(!bsMonthsSeen.find(x=>`${x.year}/${x.month}`===key)) bsMonthsSeen.push(bs); }
    }
    document.getElementById('calMonthTitle').textContent=`${AD_MONTHS[month]} ${year}`;
    const bsF=bsMonthsSeen[0], bsL=bsMonthsSeen[bsMonthsSeen.length-1];
    document.getElementById('calMonthBS').textContent=!bsF?'':
        (!bsL||(bsF.year===bsL.year&&bsF.month===bsL.month))?`${bsF.monthName} ${bsF.year} BS`
        :bsF.year===bsL.year?`${bsF.monthName} – ${bsL.monthName} ${bsL.year} BS`
        :`${bsF.monthName} ${bsF.year} – ${bsL.monthName} ${bsL.year} BS`;

    const firstDay=new Date(year,month,1).getDay();
    let html='', prevBSMonth=null;
    for(let i=0;i<firstDay;i++) html+='<div class="cal-day empty"></div>';

    for(let d=1;d<=daysInAD;d++) {
        const adStr=`${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const bs=NepaliDate.adToBS(adStr);
        const tasks=calTaskMap[adStr]||[];
        const rems=calReminderMap[adStr]||[];
        const log=calLogMap[adStr]||null;
        const isPast = adStr < TODAY_STR;
        const isToday = adStr === TODAY_STR;

        const taskDots=tasks.slice(0,4).map(t=>{
            const tagColor=t.tags&&t.tags[0]?t.tags[0].color:'#4f46e5';
            const p=Math.min(Math.max(Number(t.priority)||4,1),4);
            const dd=P_DOT[p];
            return `<span class="cal-task-dot${t.is_goal?' goal':''}" style="background:${esc(tagColor)};width:${dd.size}px;height:${dd.size}px;opacity:${dd.opacity}" title="${esc(t.title)}"></span>`;
        }).join('');
        const remDots=rems.slice(0,3).map(r=>
            `<span class="cal-reminder-dot" style="background:${esc(r.color||r.tag_color||'#6366f1')}" title="${esc(r.title)}${r.all_day!=1&&r.reminder_time?' · '+r.reminder_time.slice(0,5):''}"></span>`
        ).join('');
        const allDots=taskDots+remDots;

        let bsLabel='';
        if(bs){
            const bsKey=`${bs.year}/${bs.month}`;
            if(bsKey!==prevBSMonth){bsLabel=`<span class="cal-day-bs-month">${bs.monthName}</span>`;prevBSMonth=bsKey;}
            bsLabel+=`<span class="cal-day-bs">${bs.day}</span>`;
        }

        // Rating icon — only show for past days & today
        let ratingIcon='';
        if (log && log.rating !== null && log.rating !== undefined && (isPast || isToday)) {
            const isGood = parseFloat(log.rating) >= 4.5;
            ratingIcon = `<span class="cal-day-rating ${isGood?'tick':'cross'}" data-date="${adStr}" title="${isGood?'Good day':'Bad day'} · ${log.rating}/10">${isGood?ICONS.tick:ICONS.cross}</span>`;
        }

        // Only past & today days get the "rate" ability indicator
        const rateIndicator = (isPast || isToday) && !log
            ? `<span class="cal-day-rate-hint" title="Rate this day">·</span>` : '';

        html+=`<div class="cal-day${adStr===TODAY_STR?' today':''}${allDots?' has-events':''}${isPast?' past-day':''}" data-date="${adStr}" data-past="${isPast?'1':'0'}" data-today="${isToday?'1':'0'}" title="${adStr}${bs?' / '+NepaliDate.format(bs,'long'):''}">
            <span class="cal-day-ad">${d}</span>
            ${bsLabel}
            ${ratingIcon}
            ${allDots?`<div class="cal-day-tasks">${allDots}</div>`:''}
        </div>`;
    }

    document.getElementById('calDays').innerHTML=html;

    document.querySelectorAll('.cal-day:not(.empty)').forEach(cell => {
        cell.addEventListener('click', e => {
            if (e.target.closest('.cal-day-rating')) {
                const date = e.target.closest('.cal-day-rating').dataset.date;
                showCalLogPopup(cell, date, calLogMap[date]);
                return;
            }
            const date    = cell.dataset.date;
            const tasks   = calTaskMap[date]    || [];
            const rems    = calReminderMap[date] || [];
            const log     = calLogMap[date]      || null;
            const isPast  = cell.dataset.past  === '1';
            const isToday = cell.dataset.today === '1';
            // Always open popup — never jump straight to log modal
            showCalPopup(cell, date, tasks, rems, log, isPast || isToday);
        });
    });

    document.querySelectorAll('.cal-day-rating').forEach(icon => {
        icon.addEventListener('click', e => e.stopPropagation());
    });
}

/* Calendar day popup ─ */
function showCalPopup(cell, dateStr, tasks, rems, log, canRate) {
    const popup   = document.getElementById('calPopup');
    const bs      = NepaliDate.adToBS(dateStr);
    const bsStr   = bs ? ` · ${NepaliDate.format(bs, 'long')}` : '';
    const isToday = dateStr === TODAY_STR;
    const dayLbl  = isToday
        ? 'Today'
        : new Date(dateStr + 'T00:00:00').toLocaleDateString('en-US', {
              weekday: 'short', month: 'short', day: 'numeric'
          });
    document.getElementById('calPopupDate').innerHTML =
        `${dayLbl}<span class="cal-popup-bs">${esc(bsStr)}</span>`;

    const _past  = dateStr < TODAY_STR;
    const _today = dateStr === TODAY_STR;

    // Split tasks: active/overdue vs completed
    const today       = TODAY_STR;
    const activeTasks    = tasks.filter(t => !t.is_completed || t.is_completed == 0);
    const overdueTasks   = activeTasks.filter(t => t.due_date && t.due_date < today);
    const normalTasks    = activeTasks.filter(t => !t.due_date || t.due_date >= today);
    const completedTasks = tasks.filter(t => t.is_completed == 1);

    let body = '';

    /* Regular active tasks ─ */
    if (normalTasks.length) {
        body += `<div class="cal-popup-section-label">Tasks</div>`;
        body += normalTasks.map(t => {
            const tagColor = t.tags && t.tags[0] ? t.tags[0].color : '#4f46e5';
            return `<div class="cal-popup-item">
                <span class="cal-task-dot" style="background:${esc(tagColor)};flex-shrink:0;margin-top:3px"></span>
                <span>${esc(t.title)}</span>
            </div>`;
        }).join('');
    }

    /* Overdue tasks  */
    if (overdueTasks.length) {
        body += `<div class="cal-popup-section-label" style="color:var(--danger);margin-top:${normalTasks.length ? 10 : 0}px">Overdue</div>`;
        body += overdueTasks.map(t => {
            const tagColor = t.tags && t.tags[0] ? t.tags[0].color : '#4f46e5';
            return `<div class="cal-popup-item" style="opacity:.85">
                <span class="cal-task-dot" style="background:var(--danger);flex-shrink:0;margin-top:3px"></span>
                <span style="color:var(--danger)">${esc(t.title)}</span>
            </div>`;
        }).join('');
    }

    /* Completed tasks */
    if (completedTasks.length) {
        const prevCount = normalTasks.length + overdueTasks.length;
        body += `<div class="cal-popup-section-label" style="color:var(--success);margin-top:${prevCount ? 10 : 0}px">Completed</div>`;
        body += completedTasks.map(t => `<div class="cal-popup-item" style="opacity:.7">
            <span style="display:inline-flex;align-items:center;justify-content:center;width:8px;height:8px;flex-shrink:0;margin-top:3px;color:var(--success)">${ICONS.check}</span>
            <span style="text-decoration:line-through;color:var(--text-muted)">${esc(t.title)}</span>
        </div>`).join('');
    }

    /* Reminders  */
    if (rems.length) {
        const prevCount = normalTasks.length + overdueTasks.length + completedTasks.length;
        body += `<div class="cal-popup-section-label" style="margin-top:${prevCount ? 10 : 0}px">Reminders</div>`;
        body += rems.map(r => `<div class="cal-popup-item">
            <span class="cal-reminder-dot" style="background:${esc(r.color || '#6366f1')};flex-shrink:0;margin-top:3px"></span>
            <div>
                <div>${esc(r.title)}</div>
                <div style="font-size:.72rem;color:var(--text-muted);margin-top:1px">${r.all_day != 1 && r.reminder_time ? r.reminder_time.slice(0, 5) : 'All day'}</div>
                ${r.description ? `<div style="font-size:.72rem;color:var(--text-light)">${esc(r.description)}</div>` : ''}
            </div>
        </div>`).join('');
    }

    /* Daily log — only shown when already rated  */
    const hasLog = log && log.rating !== null && log.rating !== undefined;
    if (hasLog && (_past || _today)) {
        const isGood = parseFloat(log.rating) >= 4.5;
        const anyContent = normalTasks.length || overdueTasks.length || completedTasks.length || rems.length;
        body += `<div class="cal-log-section"${anyContent ? '' : ' style="border-top:none;padding-top:6px"'}>
            <div class="cal-popup-section-label">Day Log</div>
            <span class="cal-log-rating-badge ${isGood ? 'good' : 'bad'}">${isGood ? ICONS.tick : ICONS.cross} ${log.rating}/10</span>
            ${log.note ? `<div class="cal-log-note">${esc(log.note)}</div>` : ''}
        </div>`;
    }

    const hasContent = body.length > 0;
    const noTopBorder = !hasContent ? ' style="border-top:none;padding-top:0;margin-top:0"' : '';

    /* Action buttons */
    let actionsHTML = '';

    if (_past) {
        if (hasLog) {
            // Already rated → "Edit Rating" (secondary, understated — log is already visible above)
            actionsHTML = `
            <div class="cal-popup-actions">
                <button class="btn btn-sm btn-primary"
                    onclick="openDailyLogModal('${dateStr}');document.getElementById('calPopup').style.display='none'">
                    Edit Rating
                </button>
            </div>`;
        } else {
            // Not yet rated → prominent "+ Rate & Log"
            actionsHTML = `
            <div class="cal-popup-actions"${noTopBorder}>
                <button class="btn btn-sm btn-secondary"
                    onclick="openDailyLogModal('${dateStr}');document.getElementById('calPopup').style.display='none'">
                    + Rate &amp; Log
                </button>
            </div>`;
        }
    } else if (_today) {
        actionsHTML = `
        <div class="cal-popup-actions"${noTopBorder}>
            <button class="btn btn-sm btn-secondary"
                onclick="openAddTaskModal({due_date:'${dateStr}'})">+ Task</button>
            <button class="btn btn-sm btn-secondary"
                onclick="openAddReminderModal({reminder_date:'${dateStr}'})">+ Reminder</button>
            <button class="btn btn-sm btn-primary"
                onclick="openDailyLogModal('${dateStr}')">
                ${hasLog ? 'Edit Rating' : '+ Rate &amp; Log'}
            </button>
        </div>`;
    } else {
        // Future
        actionsHTML = `
        <div class="cal-popup-actions"${noTopBorder}>
            <button class="btn btn-sm btn-secondary"
                onclick="openAddTaskModal({due_date:'${dateStr}'});document.getElementById('calPopup').style.display='none'">+ Task</button>
            <button class="btn btn-sm btn-secondary"
                onclick="openAddReminderModal({reminder_date:'${dateStr}'});document.getElementById('calPopup').style.display='none'">+ Reminder</button>
        </div>`;
    }

    /* Render */
    document.getElementById('calPopupBody').innerHTML = body + actionsHTML;

    /* Position ─ */
    popup.style.display   = 'block';
    popup.style.opacity   = '0';
    popup.style.transform = 'translateY(4px)';
    requestAnimationFrame(() => {
        const pw = popup.offsetWidth, ph = popup.offsetHeight;
        const cr = cell.getBoundingClientRect();
        const sy = window.scrollY, sx = window.scrollX;
        const vw = window.innerWidth, vh = window.innerHeight;
        let top  = cr.bottom + sy + 6;
        let left = cr.left   + sx;
        if (left + pw > vw + sx - 12) left = vw + sx - pw - 12;
        if (left < sx + 12)           left = sx + 12;
        if (top  + ph > vh + sy - 12) top  = cr.top + sy - ph - 6;
        popup.style.top       = top  + 'px';
        popup.style.left      = left + 'px';
        popup.style.opacity   = '1';
        popup.style.transform = 'translateY(0)';
    });
}



function showCalLogPopup(cell, dateStr, log) {
    const isPast  = dateStr < TODAY_STR;
    const isToday = dateStr === TODAY_STR;
    showCalPopup(cell, dateStr, [], [], log, isPast || isToday);
}

document.getElementById('calPopupClose')?.addEventListener('click',()=>{ document.getElementById('calPopup').style.display='none'; });
document.addEventListener('click', e=>{
    const popup=document.getElementById('calPopup');
    if(!popup||popup.style.display==='none') return;
    if(!popup.contains(e.target)&&!e.target.closest('.cal-day')) popup.style.display='none';
});
document.addEventListener('click', e=>{
    if(e.target.closest('#calPrev')){ calDate.setMonth(calDate.getMonth()-1); document.getElementById('calPopup').style.display='none'; renderCalendar(); }
    if(e.target.closest('#calNext')){ calDate.setMonth(calDate.getMonth()+1); document.getElementById('calPopup').style.display='none'; renderCalendar(); }
});

/* Add/edit task modal  */
function openAddTaskModal(prefill={}) {
    document.getElementById('addTaskForm').reset();
    document.getElementById('addTaskId').value='';
    document.getElementById('taskPomInfo').style.display='none';
    const today = getNPTDateStr();
    const dueDate=prefill.due_date||(currentView==='today'?today:'');
    if(dueDate){document.getElementById('addDueDate').value=dueDate; showBSPreview(dueDate);}
    const isGoal=prefill.is_goal!==undefined?prefill.is_goal:(currentView==='goals'?1:0);
    document.getElementById('addIsGoal').value=isGoal;
    const mt=document.querySelector('#addTaskModal .modal-title');
    if(mt) mt.textContent=isGoal?'Add goal':'Add task';
    renderTagCheckboxes('addTagsContainer',[]);
    openModal('addTaskModal');
    document.getElementById('addTitle').focus();
}
function showBSPreview(adStr){
    const el=document.getElementById('bsPreview'); if(!el) return;
    const bs=adStr?NepaliDate.adToBS(adStr):null;
    el.textContent=bs?NepaliDate.format(bs,'long'):'';
}
async function openEditModal(taskId){
    try{
        const {task:t}=await api(`get_task&id=${taskId}`); if(!t) return;
        document.getElementById('addTaskId').value=t.id;
        document.getElementById('addTitle').value=t.title;
        document.getElementById('addDesc').value=t.description||'';
        document.getElementById('addPriority').value=t.priority;
        document.getElementById('addIsGoal').value=t.is_goal;
        document.getElementById('addDueDate').value=t.due_date||'';
        showBSPreview(t.due_date||'');
        renderTagCheckboxes('addTagsContainer',(t.tags||[]).map(tg=>tg.id));
        const mt=document.querySelector('#addTaskModal .modal-title');
        if(mt) mt.textContent=t.is_goal==1?'Edit goal':'Edit task';

        // Show pomodoro time if any
        const pomInfo = document.getElementById('taskPomInfo');
        if (t.pom_total_sec && t.pom_total_sec > 0) {
            document.getElementById('taskPomTime').textContent = formatSeconds(t.pom_total_sec);
            document.getElementById('taskPomSessions').textContent = `${t.pom_session_count} session${t.pom_session_count===1?'':'s'}`;
            pomInfo.style.display = '';
        } else {
            pomInfo.style.display = 'none';
        }

        openModal('addTaskModal');
    } catch { showToast('Could not load task','error'); }
}
let savingTask=false;
document.getElementById('addTaskForm')?.addEventListener('submit', async e=>{
    e.preventDefault(); if(savingTask) return; savingTask=true;
    const fd=new FormData(e.target);
    const body={
        title:(fd.get('title')||'').trim(), description:(fd.get('description')||'').trim(),
        priority:fd.get('priority')||'4', is_goal:fd.get('is_goal')||'0',
        due_date:fd.get('due_date')||null,
        tag_ids:[...document.querySelectorAll('#addTagsContainer input[type=checkbox]:checked')].map(cb=>cb.value),
    };
    if(!body.title){savingTask=false;return;}
    if(body.due_date){const bs=NepaliDate.adToBS(body.due_date); body.due_bs=bs?NepaliDate.format(bs):null;}
    const id=document.getElementById('addTaskId').value;
    if(id) body.id=id;
    try{ await api(id?'update_task':'add_task',body); closeModal('addTaskModal'); loadView(currentView); updateTodayBadge(); showToast(id?'Task updated':'Task added'); }
    catch(err){ console.error(err); showToast('Error saving task','error'); }
    finally{ savingTask=false; }
});
document.getElementById('addDueDate')?.addEventListener('input',e=>showBSPreview(e.target.value));

/* Add/edit reminder modal  */
function openAddReminderModal(prefill={}){
    document.getElementById('addReminderForm').reset();
    document.getElementById('addReminderId').value='';
    const today = getNPTDateStr();
    const date=prefill.reminder_date||today;
    document.getElementById('reminderDate').value=date;
    document.getElementById('reminderColor').value='#6366f1';
    showReminderBSPreview(date);
    document.getElementById('rdAllDay').checked=true;
    document.getElementById('reminderTimeWrap').style.display='none';
    document.getElementById('reminderTime').value='';
    const mt=document.querySelector('#addReminderModal .modal-title');
    if(mt) mt.textContent='Add reminder';
    renderTagCheckboxes('reminderTagsContainer',[]);
    const cp = document.getElementById('calPopup');
    if (cp) cp.style.display='none';
    openModal('addReminderModal');
    document.getElementById('reminderTitle').focus();
}
async function openEditReminderModal(reminderId){
    try{
        const {reminder:r}=await api(`get_reminder&id=${reminderId}`); if(!r) return;
        document.getElementById('addReminderId').value=r.id;
        document.getElementById('reminderTitle').value=r.title;
        document.getElementById('reminderDesc').value=r.description||'';
        document.getElementById('reminderDate').value=r.reminder_date||'';
        document.getElementById('reminderColor').value=r.color||'#6366f1';
        showReminderBSPreview(r.reminder_date||'');
        if(r.all_day==1){
            document.getElementById('rdAllDay').checked=true;
            document.getElementById('reminderTimeWrap').style.display='none';
            document.getElementById('reminderTime').value='';
        } else {
            document.getElementById('rdSpecificTime').checked=true;
            document.getElementById('reminderTimeWrap').style.display='';
            document.getElementById('reminderTime').value=r.reminder_time?r.reminder_time.slice(0,5):'';
        }
        renderTagCheckboxes('reminderTagsContainer',(r.tags||[]).map(tg=>tg.id));
        const mt=document.querySelector('#addReminderModal .modal-title');
        if(mt) mt.textContent='Edit reminder';
        openModal('addReminderModal');
    } catch { showToast('Could not load reminder','error'); }
}
function showReminderBSPreview(adStr){
    const el=document.getElementById('reminderBsPreview'); if(!el) return;
    const bs=adStr?NepaliDate.adToBS(adStr):null;
    el.textContent=bs?NepaliDate.format(bs,'long'):'';
}
document.querySelectorAll('input[name="reminderAllDay"]').forEach(r=>
    r.addEventListener('change',()=>{
        const spec=document.getElementById('rdSpecificTime').checked;
        document.getElementById('reminderTimeWrap').style.display=spec?'':'none';
        if(!spec) document.getElementById('reminderTime').value='';
    })
);
document.getElementById('reminderDate')?.addEventListener('input',e=>showReminderBSPreview(e.target.value));
let savingReminder=false;
document.getElementById('addReminderForm')?.addEventListener('submit', async e=>{
    e.preventDefault(); if(savingReminder) return; savingReminder=true;
    const isAllDay=document.getElementById('rdAllDay').checked;
    const body={
        title:document.getElementById('reminderTitle').value.trim(),
        description:document.getElementById('reminderDesc').value.trim(),
        reminder_date:document.getElementById('reminderDate').value,
        color:document.getElementById('reminderColor').value,
        all_day:isAllDay?1:0,
        reminder_time:isAllDay?null:(document.getElementById('reminderTime').value||null),
        tag_ids:[...document.querySelectorAll('#reminderTagsContainer input[type=checkbox]:checked')].map(cb=>cb.value),
    };
    if(!body.title||!body.reminder_date){savingReminder=false;return;}
    const bs=NepaliDate.adToBS(body.reminder_date);
    body.reminder_bs=bs?NepaliDate.format(bs):null;
    const id=document.getElementById('addReminderId').value;
    if(id) body.id=id;
    try{
        await api(id?'update_reminder':'add_reminder',body);
        closeModal('addReminderModal');
        if(currentView==='reminders') loadView('reminders');
        if(currentView==='calendar') loadCalendarMonth();
        updateReminderBadge();
        showToast(id?'Reminder updated':'Reminder set');
    }
    catch(err){ console.error(err); showToast('Error saving reminder','error'); }
    finally{ savingReminder=false; }
});

/* Tags─ */
async function loadTags(){
    try{ const data=await api('get_tags'); allTags=data.tags||[]; renderTagManager(); } catch {}
}
function renderTagCheckboxes(containerId, selectedIds){
    const el=document.getElementById(containerId); if(!el) return;
    if(!allTags.length){el.innerHTML='<span style="font-size:.8rem;color:var(--text-light)">No tags yet — create in Tags view</span>';return;}
    const sel=selectedIds.map(String);
    el.innerHTML=allTags.map(tag=>`
        <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;font-size:.82rem;margin-right:8px;margin-bottom:4px">
            <input type="checkbox" value="${tag.id}" ${sel.includes(String(tag.id))?'checked':''}>
            <span class="tag-chip" style="background:${esc(tag.color)}22;color:${esc(tag.color)};border-color:${esc(tag.color)}44">${esc(tag.name)}</span>
        </label>`).join('');
}
function renderTagManager(){
    const el=document.getElementById('tagManagerList'); if(!el) return;
    if(!allTags.length){el.innerHTML='<div style="font-size:.85rem;color:var(--text-muted)">No tags yet.</div>';return;}
    el.innerHTML=allTags.map(tag=>`<div class="tag-manage-item" data-id="${tag.id}">
        <span class="tag-color-dot" style="background:${esc(tag.color)}"></span>
        <span class="tag-name">${esc(tag.name)}</span>
        <button class="tag-delete-btn" data-id="${tag.id}">&times;</button>
    </div>`).join('');
    el.querySelectorAll('.tag-delete-btn').forEach(btn=>
        btn.addEventListener('click', async ()=>{
            if(!confirm('Delete this tag?')) return;
            try{ await api('delete_tag',{id:btn.dataset.id}); loadTags(); showToast('Tag deleted'); }
            catch{ showToast('Error','error'); }
        })
    );
}
document.getElementById('addTagForm')?.addEventListener('submit', async e=>{
    e.preventDefault();
    const name=document.getElementById('tagNameInput').value.trim();
    const color=document.getElementById('tagColorInput').value;
    if(!name) return;
    try{ await api('add_tag',{name,color}); document.getElementById('tagNameInput').value=''; loadTags(); showToast('Tag created'); }
    catch{ showToast('Error','error'); }
});

/* Daily Log Modal  */
function openDailyLogModal(date) {
    const today = getNPTDateStr();
    const targetDate = date || today;
    if (targetDate > today) { showToast('You can only rate past days or today', 'error'); return; }
    document.getElementById('dlDate').value = targetDate;
    const titleEl = document.getElementById('dailyLogModalTitle');
    if (titleEl) {
        titleEl.textContent = targetDate === today ? 'Rate your day'
            : new Date(targetDate+'T00:00:00').toLocaleDateString('en-US',{weekday:'long',month:'long',day:'numeric'});
    }
    const cp = document.getElementById('calPopup');
    if (cp) cp.style.display='none';

    api(`get_daily_log&date=${targetDate}`).then(data=>{
        const log = data.log;
        const slider = document.getElementById('dlRating');
        const note   = document.getElementById('dlNote');
        if (log) {
            if (log.rating !== null) slider.value = log.rating;
            note.value = log.note || '';
        } else {
            slider.value = 5; note.value = '';
        }
        updateRatingDisplay(slider.value);
    }).catch(()=>{});
    openModal('dailyLogModal');
}

function updateRatingDisplay(val) {
    const v = parseFloat(val);
    const display = document.getElementById('dlRatingDisplay');
    const emoji   = document.getElementById('dlRatingEmoji');
    if (display) display.textContent = `${v.toFixed(1)} / 10`;
    if (emoji) emoji.textContent = v >= 8.5 ? '🤩' : v >= 7 ? '😊' : v >= 5 ? '🙂' : v >= 3 ? '😕' : '😞';
}
document.getElementById('dlRating')?.addEventListener('input', e => updateRatingDisplay(e.target.value));
document.getElementById('saveDailyLog')?.addEventListener('click', async () => {
    const date   = document.getElementById('dlDate').value;
    const rating = document.getElementById('dlRating').value;
    const note   = document.getElementById('dlNote').value.trim();
    try {
        await api('save_daily_log', { date, rating, note });
        closeModal('dailyLogModal');
        showToast('Day logged ✓');
        if (currentView === 'calendar') loadCalendarMonth();
        if (currentView === 'profile')  loadProfileView();
    } catch { showToast('Error saving log','error'); }
});

/* Profile View */
async function loadProfileView() {
    const root = document.getElementById('profile-root');
    if (!root) return;
    root.innerHTML = '<div style="color:var(--text-muted);padding:40px;text-align:center">Loading…</div>';
    try {
        const [profData, statsData, pomData] = await Promise.all([
            api('profile'), api('profile_stats'), api('pomodoro_history&limit=5'),
        ]);
        const p    = profData.profile;
        const s    = statsData;
        const poms = pomData.sessions || [];
        const today = getNPTDateStr();
        const todayLog = await api(`get_daily_log&date=${today}`);
        renderProfileView(root, p, s, poms, todayLog.log);
    } catch(e) {
        console.error(e);
        root.innerHTML = '<div style="color:var(--danger);padding:40px;text-align:center">Failed to load profile</div>';
    }
}

function renderProfileView(root, p, s, poms, todayLog) {
    const avatar = p.avatar;
    const avatarHTML = avatar
        ? `<img src="${esc(avatar)}" alt="" style="width:100%;height:100%;object-fit:cover">`
        : `<span>${esc((p.name||'U')[0].toUpperCase())}</span>`;

    const yPct    = s.yesterday.total > 0 ? Math.round((s.yesterday.done/s.yesterday.total)*100) : 0;
    const pomMin  = Math.floor(s.pom_sec_week/60);
    const avgMin  = Math.floor(s.avg_session_sec/60);
    const avgSec  = s.avg_session_sec % 60;

    // Weekly trend
    const trendVal = s.week_trend;
    const trendHTML = trendVal > 0
        ? `<span style="color:var(--success);font-size:.78rem;font-weight:600">▲ +${trendVal} vs last week</span>`
        : trendVal < 0
        ? `<span style="color:var(--danger);font-size:.78rem;font-weight:600">▼ ${trendVal} vs last week</span>`
        : `<span style="color:var(--text-muted);font-size:.78rem">— same as last week</span>`;

    // Today's log
    const logHTML = todayLog
        ? (() => {
            const isGood = parseFloat(todayLog.rating) >= 4.5;
            return `<div class="daily-log-today">
                <div style="font-size:.75rem;font-weight:700;color:var(--primary);letter-spacing:.06em;text-transform:uppercase;margin-bottom:8px">Today's Log</div>
                <div class="dl-today-rating">${todayLog.rating}<small>/10</small>
                    <span style="font-size:1.4rem;margin-left:6px">${parseFloat(todayLog.rating)>=8.5?'🤩':parseFloat(todayLog.rating)>=7?'😊':parseFloat(todayLog.rating)>=5?'🙂':parseFloat(todayLog.rating)>=3?'😕':'😞'}</span>
                    <span style="margin-left:auto;font-size:.8rem">${isGood?'<span style="color:var(--success)">✓ Good day</span>':'<span style="color:var(--danger)">✗ Tough day</span>'}</span>
                </div>
                ${todayLog.note?`<div class="dl-today-note">"${esc(todayLog.note)}"</div>`:''}
                <button class="btn btn-sm btn-secondary" style="margin-top:10px" onclick="openDailyLogModal(null)">Edit log</button>
            </div>`;
          })()
        : `<div class="daily-log-today" style="background:var(--surface2);border-color:var(--border)">
            <div style="font-size:.85rem;color:var(--text-muted);margin-bottom:10px">You haven't rated today yet.</div>
            <button class="btn btn-sm btn-primary" onclick="openDailyLogModal(null)">Rate your day</button>
          </div>`;

    // Pomodoro sessions
    const pomSessionsHTML = poms.length ? poms.map(ps => {
        const mins = Math.floor(ps.elapsed_sec/60), secs = ps.elapsed_sec%60;
        // Show stopwatch badge if it's a stopwatch session
        const typeBadge = ps.timer_type === 'stopwatch'
            ? `<span style="font-size:.65rem;background:#e0f2fe;color:#0369a1;padding:1px 5px;border-radius:4px;font-weight:600">SW</span>`
            : `<span style="font-size:.65rem;background:#fef3c7;color:#92400e;padding:1px 5px;border-radius:4px;font-weight:600">POM</span>`;
        return `<div class="pom-session-entry">
            <span class="pom-session-dot${ps.completed?'':' incomplete'}"></span>
            ${typeBadge}
            <span style="flex:1">${esc(ps.task_title||'Free session')}</span>
            <span>${mins}m ${secs}s</span>
            <span style="color:var(--text-light);font-size:.72rem">${ps.session_date}</span>
        </div>`;
    }).join('') : '<div style="font-size:.82rem;color:var(--text-light);text-align:center;padding:12px 0">No sessions yet</div>';

    root.innerHTML = `
    <div class="profile-grid">

      <!-- LEFT: Stats + Daily log -->
      <div style="display:flex;flex-direction:column;gap:16px">

        <!-- Activity Stats (FIRST) -->
        <div class="profile-card">
          <div style="font-size:.9rem;font-weight:700;margin-bottom:14px;display:flex;align-items:center;gap:6px">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Activity &amp; Stats
          </div>
          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-value">${s.today_count}</div>
              <div class="stat-label">Tasks today</div>
              ${s.overdue_count>0?`<div style="font-size:.7rem;color:var(--danger);margin-top:4px;font-weight:600">+${s.overdue_count} overdue</div>`:''}
            </div>
            <div class="stat-card">
              <div class="stat-value">${s.yesterday.done}<span style="font-size:1rem;font-weight:400;color:var(--text-muted)">/${s.yesterday.total}</span></div>
              <div class="stat-label">Completed yesterday</div>
              <div class="stat-bar-wrap">
                <div class="stat-bar-bg"><div class="stat-bar-fill" style="width:${yPct}%;background:${yPct>=80?'var(--success)':yPct>=50?'var(--warning)':'var(--danger)'}"></div></div>
                <div class="stat-bar-label">${yPct}%</div>
              </div>
            </div>
            <div class="stat-card">
              <div class="stat-value">${s.week_done}</div>
              <div class="stat-label">Done this week</div>
              <div style="margin-top:6px">${trendHTML}</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">${s.completion_rate}%</div>
              <div class="stat-label">Completion rate</div>
              <div class="stat-bar-wrap">
                <div class="stat-bar-bg"><div class="stat-bar-fill" style="width:${s.completion_rate}%;background:${s.completion_rate>=70?'var(--success)':s.completion_rate>=40?'var(--warning)':'var(--danger)'}"></div></div>
                <div class="stat-bar-label">${s.all_done} of ${s.all_total} tasks</div>
              </div>
            </div>
            <div class="stat-card" style="border-color:#fca5a5;background:#fff5f5">
              <div class="stat-value" style="color:var(--danger)">${s.overdue_percent}%</div>
              <div class="stat-label" style="color:var(--danger)">Overdue %</div>
              <div class="stat-bar-label">${s.overdue_count} active task${s.overdue_count===1?'':'s'} overdue</div>
            </div>
            <div class="stat-card">
              <div style="display:flex;gap:8px">
                <div style="flex:1">
                  <div class="stat-value" style="color:var(--success)">${s.month_ticks}</div>
                  <div class="stat-label">Good days</div>
                </div>
                <div style="flex:1">
                  <div class="stat-value" style="color:var(--danger)">${s.month_crosses}</div>
                  <div class="stat-label">Tough days</div>
                </div>
              </div>
              <div class="stat-bar-label" style="margin-top:4px">${s.month_label}</div>
            </div>
          </div>
        </div>

        <!-- Daily log -->
        <div class="profile-card">${logHTML}</div>

      </div>

      <!-- RIGHT: Pomodoro + Identity -->
      <div style="display:flex;flex-direction:column;gap:16px">

        <!-- Focus stats banner — combined pomodoro + stopwatch -->
        <div class="profile-card" style="padding:14px 20px">
          <div style="display:flex;gap:16px;flex-wrap:wrap">
            <div style="flex:1;min-width:100px;text-align:center">
              <div style="font-size:1.8rem;font-weight:700;color:#e85d04">${s.focus_sessions}</div>
              <div style="font-size:.75rem;color:var(--text-muted);font-weight:500">Focus sessions</div>
            </div>
            <div style="width:1px;background:var(--border)"></div>
            <div style="flex:1;min-width:100px;text-align:center">
              <div style="font-size:1.8rem;font-weight:700;color:#e85d04">${avgMin > 0 ? avgMin+'m' : '—'}</div>
              <div style="font-size:.75rem;color:var(--text-muted);font-weight:500">Avg session length</div>
            </div>
            <div style="width:1px;background:var(--border)"></div>
            <div style="flex:1;min-width:100px;text-align:center">
              <div style="font-size:1.8rem;font-weight:700;color:#e85d04">${pomMin > 0 ? pomMin+'m' : '—'}</div>
              <div style="font-size:.75rem;color:var(--text-muted);font-weight:500">Focused this week</div>
            </div>
          </div>
        </div>

        <!-- Pomodoro timer -->
        <div class="profile-card">
          <div class="pom-section-title">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e85d04" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="13" r="8"/><polyline points="12 9 12 13 14.5 15.5"/><line x1="9.5" y1="2.5" x2="14.5" y2="2.5"/><line x1="12" y1="2.5" x2="12" y2="5"/></svg>
            Focus Timer
            <button class="btn btn-sm btn-secondary" style="margin-left:auto;font-size:.72rem" id="pomFsBtn" onclick="openActiveFsMode()">Full screen</button>
          </div>

          <!-- Tab toggle -->
          <div class="pom-tab-toggle" id="pomTabToggle">
            <button class="pom-tab-btn active" id="tabPomodoro" onclick="switchTimerTab('pomodoro')">Pomodoro</button>
            <button class="pom-tab-btn" id="tabStopwatch" onclick="switchTimerTab('stopwatch')">Stopwatch</button>
          </div>

          <!-- POMODORO PANEL -->
          <div class="pom-inline" id="pomPanel">
             <div class="pom-task-label">Current task</div>
            <div class="pom-task-title" id="pomTaskTitle" style="display:flex;align-items:center;justify-content:space-between;gap:8px">
              <span id="pomTaskTitleText">${POM.taskTitle || 'No task selected'}</span>
              <button class="btn btn-sm btn-secondary" style="font-size:.72rem;flex-shrink:0" onclick="openTaskPicker('pomodoro')">Select task</button>
            </div>
            <div class="pom-mode-tabs">
              <div class="pom-mode-tab active" data-dur="25" onclick="setPomMode(this,25,'Focus')">Focus 25m</div>
              <div class="pom-mode-tab" data-dur="5"  onclick="setPomMode(this,5,'Short break')">Short 5m</div>
              <div class="pom-mode-tab" data-dur="15" onclick="setPomMode(this,15,'Long break')">Long 15m</div>
              <div class="pom-mode-tab" data-dur="0"  onclick="setPomMode(this,0,'Custom')">Custom</div>
            </div>
            <div id="pomCustomWrap" style="display:none;margin-bottom:12px;gap:8px;align-items:center">
              <input class="form-control" type="number" id="pomCustomMin" min="1" max="120" value="30" placeholder="Minutes" style="flex:1">
              <button class="btn btn-sm btn-primary" onclick="applyCustomTimer()">Set</button>
            </div>
            <div class="pom-timer-display" id="pomTimerDisplay">25:00</div>
            <div class="pom-progress-bg"><div class="pom-progress-fill" id="pomProgressFill" style="width:0%"></div></div>
            <div class="pom-controls">
              <button class="pom-btn pom-btn-primary" id="pomStartStop" onclick="pomToggle()">Start</button>
              <button class="pom-btn pom-btn-sec" onclick="pomReset()">Reset</button>
            </div>
            <div class="pom-week-total">This week: ${pomMin > 0 ? `${pomMin} min focused` : 'No sessions yet'}</div>
            <div class="pom-session-log">
              <div class="pom-session-log-title">Recent sessions</div>
              <div class="pom-history-list">${pomSessionsHTML}</div>
            </div>
          </div>

          <!-- STOPWATCH PANEL -->
          <div class="pom-inline" id="swPanel" style="display:none">
            <!-- Task selector for stopwatch -->
            <div class="pom-task-label">Current task</div>
            <div class="pom-task-title" id="swTaskTitle" style="cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:8px">
              <span id="swTaskTitleText">No task selected</span>
              <button class="btn btn-sm btn-secondary" style="font-size:.72rem;flex-shrink:0" onclick="openTaskPicker('stopwatch')">Select task</button>
            </div>
            <div class="sw-display-wrap">
              <div class="sw-big-display" id="swDisplay">00:00</div>
              <div class="sw-status" id="swStatus">Ready</div>
            </div>
            <div class="pom-progress-bg" style="margin-bottom:20px">
              <div class="pom-progress-fill" id="swProgressFill" style="width:0%;background:#10b981;transition:width 1s linear"></div>
            </div>
            <div class="pom-controls">
              <button class="pom-btn pom-btn-primary" id="swStartStopBtn" onclick="swToggle()">Start</button>
              <button class="pom-btn pom-btn-sec" onclick="swStop()">Stop &amp; Save</button>
            </div>
            <div class="sw-elapsed-label" id="swElapsedLabel"></div>
          </div>
        </div>

        <!-- Identity / photo (LAST) -->
        <div class="profile-card">
          <div style="font-size:.88rem;font-weight:700;margin-bottom:14px;color:var(--text-muted)">Your account</div>
          <div class="profile-avatar-wrap">
            <div class="profile-avatar-img" id="profileAvatarDisplay">${avatarHTML}</div>
            <label class="profile-change-photo" for="profilePhotoUpload">Change photo</label>
            <input type="file" id="profilePhotoUpload" accept="image/*" style="display:none" onchange="uploadProfilePhoto(this)">
            <div style="font-size:.72rem;color:var(--text-light)">or</div>
            <div style="display:flex;gap:6px;width:100%">
              <input class="form-control" id="profilePhotoUrl" placeholder="Paste image URL…" style="font-size:.78rem;flex:1">
              <button class="btn btn-sm btn-secondary" onclick="saveProfilePhotoUrl()">Set</button>
            </div>
          </div>
          <div class="form-group" style="margin-bottom:10px;margin-top:12px">
            <label class="form-label">Display name</label>
            <div style="display:flex;gap:8px">
              <input class="form-control" id="profileNameInput" value="${esc(p.name||'')}" style="flex:1">
              <button class="btn btn-sm btn-primary" onclick="saveProfileName()">Save</button>
            </div>
          </div>
          <div style="font-size:.8rem;color:var(--text-muted)">${esc(p.email||'')}</div>
        </div>

      </div>
    </div>`;

    // Init custom wrap display correctly
    const cw = document.getElementById('pomCustomWrap');
    if (cw) cw.style.display = 'none';

    pomInitInline();
}

/* Profile: save name ─ */
async function saveProfileName() {
    const name = document.getElementById('profileNameInput')?.value.trim();
    if (!name) return;
    try { await api('update_profile', { name }); showToast('Name updated'); document.getElementById('sidebarName').textContent = name; }
    catch { showToast('Error updating name','error'); }
}

/* Profile: photo upload */
async function uploadProfilePhoto(input) {
    if (!input.files || !input.files[0]) return;
    const fd = new FormData();
    fd.append('photo', input.files[0]);
    try {
        const res  = await fetch('profile_upload.php', { method:'POST', body: fd });
        const data = await res.json();
        if (data.error) throw new Error(data.error);
        updateAvatarDisplay(data.url);
        showToast('Photo updated');
    } catch(e) { showToast(e.message||'Upload failed','error'); }
}
async function saveProfilePhotoUrl() {
    const url = document.getElementById('profilePhotoUrl')?.value.trim();
    if (!url) return;
    try {
        const fd = new FormData(); fd.append('photo_url', url);
        const res  = await fetch('profile_upload.php', { method:'POST', body: fd });
        const data = await res.json();
        if (data.error) throw new Error(data.error);
        updateAvatarDisplay(url);
        showToast('Photo updated');
    } catch(e) { showToast(e.message||'Error','error'); }
}
function updateAvatarDisplay(url) {
    const disp = document.getElementById('profileAvatarDisplay');
    if (disp) disp.innerHTML = `<img src="${esc(url)}" alt="" style="width:100%;height:100%;object-fit:cover">`;
    const sidebarAv = document.getElementById('sidebarAvatar');
    if (sidebarAv) sidebarAv.innerHTML = `<img src="${esc(url)}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%">`;
}

const SW = {
    running: false,
    elapsed: 0,   
    startTs: null, 
    interval: null,
    taskId: null,
    taskTitle: null,
    sessionStart: null,
};
function swElapsedSec() {
    if (SW.running && SW.startTs !== null) {
        return Math.floor((SW.elapsed + (Date.now() - SW.startTs)) / 1000);
    }
    return Math.floor(SW.elapsed / 1000);
}
let _activeTimerTab = 'pomodoro';

function switchTimerTab(tab) {
    _activeTimerTab = tab;
    const pomPanel  = document.getElementById('pomPanel');
    const swPanel   = document.getElementById('swPanel');
    const tabPom    = document.getElementById('tabPomodoro');
    const tabSw     = document.getElementById('tabStopwatch');
    const fsBtn     = document.getElementById('pomFsBtn');
    if (!pomPanel || !swPanel) return;
    if (tab === 'pomodoro') {
        pomPanel.style.display = '';
        swPanel.style.display  = 'none';
        tabPom?.classList.add('active');
        tabSw?.classList.remove('active');
        if (fsBtn) fsBtn.onclick = () => openPomodoroFullscreen();
    } else {
        pomPanel.style.display = 'none';
        swPanel.style.display  = '';
        tabPom?.classList.remove('active');
        tabSw?.classList.add('active');
        if (fsBtn) fsBtn.onclick = () => openStopwatchFullscreen();
        swUpdateUI();
    }
}

function openActiveFsMode() {
    if (_activeTimerTab === 'stopwatch') openStopwatchFullscreen();
    else openPomodoroFullscreen();
}

function openStopwatchFullscreen() {
    const overlay = document.getElementById('pomodoroOverlay');
    if (!overlay) return;
    const fsTask = document.getElementById('pomFsTask');
    const fsMode = document.getElementById('pomFsMode');
    if (fsTask) fsTask.textContent = SW.taskTitle || 'Stopwatch';
    if (fsMode) fsMode.textContent = 'Stopwatch';
    _swFsMode = true;
    overlay.style.display = 'flex';
    swUpdateUI();
}

let _swFsMode = false;

/* Open a simple task picker modal for the stopwatch */
async function openTaskPicker(target = 'stopwatch') {
    try {
        // Fetch today + upcoming tasks to pick from
        const [td, up] = await Promise.all([api('today'), api('upcoming')]);
        const tasks = [...(td.tasks||[]), ...(up.tasks||[])];
        // Deduplicate by id
        const seen = new Set();
        const unique = tasks.filter(t => { if (seen.has(t.id)) return false; seen.add(t.id); return true; });

        // Build a small popup
        let existing = document.getElementById('swTaskPickerPopup');
        if (existing) existing.remove();

        const popup = document.createElement('div');
        popup.id = 'swTaskPickerPopup';
        popup.style.cssText = `
            position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);
            background:var(--surface);border:1.5px solid var(--border);
            border-radius:var(--radius-lg);padding:20px;
            width:360px;max-width:92vw;max-height:70vh;
            display:flex;flex-direction:column;gap:12px;
            box-shadow:var(--shadow-lg);z-index:1000;
        `;
        popup.innerHTML = `
            <div style="display:flex;align-items:center;justify-content:space-between">
                <span style="font-weight:600;font-size:.95rem">Select a task for stopwatch</span>
                <button onclick="this.closest('#swTaskPickerPopup').remove()" style="font-size:1.2rem;color:var(--text-muted);background:none;border:none;cursor:pointer">&times;</button>
            </div>
            <button class="btn btn-sm btn-secondary sw-task-pick" data-id="" data-title=""
                style="justify-content:flex-start;text-align:left">
                No task (free session)
            </button>
            ${unique.map(t => `
                <button class="btn btn-sm btn-secondary sw-task-pick"
                    data-id="${t.id}" data-title="${esc(t.title)}"
                    style="justify-content:flex-start;text-align:left;white-space:normal">
                    ${esc(t.title)}
                </button>`).join('')}
        `;
        document.body.appendChild(popup);

        popup.querySelectorAll('.sw-task-pick').forEach(btn => {
            btn.addEventListener('click', () => {
                const id    = btn.dataset.id    || null;
                const title = btn.dataset.title || null;
                if (target === 'pomodoro') {
                    POM.taskId    = id;
                    POM.taskTitle = title;
                    const el = document.getElementById('pomTaskTitleText');
                    if (el) el.textContent = title || 'No task selected';
                    const fsTask = document.getElementById('pomFsTask');
                    if (fsTask && !_swFsMode) fsTask.textContent = title || '';
                } else {
                    SW.taskId    = id;
                    SW.taskTitle = title;
                    const el = document.getElementById('swTaskTitleText');
                    if (el) el.textContent = title || 'No task selected';
                    const fsTask = document.getElementById('pomFsTask');
                    if (fsTask && _swFsMode) fsTask.textContent = title || 'Stopwatch';
                }
                popup.remove();
            });
        });

        // Close on outside click
        setTimeout(() => {
            document.addEventListener('click', function handler(e) {
                if (!popup.contains(e.target)) { popup.remove(); document.removeEventListener('click', handler); }
            });
        }, 50);
    } catch(e) {
        console.error(e);
        showToast('Could not load tasks', 'error');
    }
}

function swToggle() {
    if (SW.running) {
        // Pause: accumulate elapsed ms
        SW.elapsed += Date.now() - SW.startTs;
        SW.startTs = null;
        clearInterval(SW.interval);
        SW.running = false;
    } else {
        if (!SW.sessionStart) SW.sessionStart = new Date().toISOString();
        SW.startTs = Date.now();
        SW.running = true;
        SW.interval = setInterval(() => { swUpdateUI(); }, 500);
    }
    swUpdateUI();
}

async function swStop() {
    const elapsedSec = swElapsedSec();
    if (elapsedSec < 5) {
        swReset();
        return;
    }
    clearInterval(SW.interval);
    SW.running = false;

    const endedAt = new Date().toISOString();
    try {
        await api('add_pomodoro', {
            task_id:      SW.taskId,
            task_title:   SW.taskTitle || 'Stopwatch session',
            duration_min: Math.round(elapsedSec / 60) || 1,
            elapsed_sec:  elapsedSec,
            session_date: getNPTDateStr(),
            started_at:   SW.sessionStart || endedAt,
            ended_at:     endedAt,
            timer_type:   'stopwatch',
            completed:    1,
        });
        showToast(`Stopwatch session saved — ${formatSeconds(elapsedSec)} logged ✓`);
        if (currentView === 'profile') loadProfileView();
    } catch(e) {
        console.error('Could not save stopwatch session:', e);
        showToast('Session could not be saved', 'error');
    }

    swReset();
}

function swReset() {
    clearInterval(SW.interval);
    SW.running      = false;
    SW.elapsed      = 0;
    SW.startTs      = null;
    SW.sessionStart = null;
    _swFsMode       = false;
    swUpdateUI();
}

function swUpdateUI() {
    const totalSec = swElapsedSec();
    const h = Math.floor(totalSec / 3600);
    const m = Math.floor((totalSec % 3600) / 60);
    const s = totalSec % 60;
    const timeStr = h > 0
        ? `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`
        : `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;

    const disp = document.getElementById('swDisplay');
    if (disp) disp.textContent = timeStr;

    const status = document.getElementById('swStatus');
    if (status) status.textContent = SW.running ? 'Running' : totalSec > 0 ? 'Paused' : 'Ready';

    const btn = document.getElementById('swStartStopBtn');
    if (btn) btn.textContent = SW.running ? 'Pause' : totalSec > 0 ? 'Resume' : 'Start';

    const elapsed = document.getElementById('swElapsedLabel');
    if (elapsed && totalSec > 0) elapsed.textContent = `Elapsed: ${formatSeconds(totalSec)}`;
    else if (elapsed) elapsed.textContent = '';

    // Progress bar — loops every 60s visually
    const prog = document.getElementById('swProgressFill');
    if (prog) prog.style.width = ((totalSec % 60) / 60 * 100) + '%';

    // Fullscreen sync
    if (_swFsMode) {
        const fst = document.getElementById('pomFsTimer');
        const fsb = document.getElementById('pomFsBar');
        const fss = document.getElementById('pomFsStartStop');
        const fsr = document.getElementById('pomFsReset');
        if (fst) fst.textContent = timeStr;
        if (fsb) fsb.style.width = ((totalSec % 60) / 60 * 100) + '%';
        if (fss) {
            fss.textContent = SW.running ? 'Pause' : totalSec > 0 ? 'Resume' : 'Start';
            fss.onclick = swToggle;
        }
        if (fsr) {
            fsr.textContent = 'Stop & Save';
            fsr.onclick = () => {
                swStop();
                document.getElementById('pomodoroOverlay').style.display = 'none';
            };
        }
    }
}

/* Start stopwatch from task context menu */
function startStopwatchFromTask(taskId, taskTitle) {
    SW.taskId    = taskId;
    SW.taskTitle = taskTitle;
    swReset();   // clear any previous elapsed but keep task
    SW.taskId    = taskId;   // re-set after reset
    SW.taskTitle = taskTitle;
    loadView('profile');
    setTimeout(() => {
        switchTimerTab('stopwatch');
        const titleEl = document.getElementById('swTaskTitleText');
        if (titleEl) titleEl.textContent = taskTitle;
    }, 450);
}

// Pomodoro Engine — uses Date.now() so hosting throttle can't slow it down
const POM = {
    taskId: null, taskTitle: null,
    totalSec: 25*60,
    elapsed: 0,     // accumulated ms at last pause
    startTs: null,  // Date.now() when last resumed
    running: false, interval: null,
    modeName: 'Focus', sessionStart: null, sessions: 0,
};
function pomElapsedSec() {
    if (POM.running && POM.startTs !== null) {
        return Math.floor((POM.elapsed + (Date.now() - POM.startTs)) / 1000);
    }
    return Math.floor(POM.elapsed / 1000);
}

function pomSecondsLeft() { return Math.max(0, POM.totalSec - pomElapsedSec()); }
function pomFormatTime(sec) {
    const m=Math.floor(sec/60), s=sec%60;
    return `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
}
function pomUpdateUI() {
    const left = pomSecondsLeft();
    const pct  = POM.totalSec > 0 ? ((pomElapsedSec()/POM.totalSec)*100) : 0;
    const td=document.getElementById('pomTimerDisplay'), pf=document.getElementById('pomProgressFill'), ss=document.getElementById('pomStartStop');
    if (td) td.textContent = pomFormatTime(left);
    if (pf) pf.style.width = pct+'%';
    if (ss) ss.textContent = POM.running ? 'Pause' : (pomElapsedSec()>0 ? 'Resume' : 'Start');
    const fst=document.getElementById('pomFsTimer'), fsb=document.getElementById('pomFsBar'), fss=document.getElementById('pomFsStartStop');
    if (fst) fst.textContent = pomFormatTime(left);
    if (fsb) fsb.style.width = pct+'%';
    if (fss) fss.textContent = POM.running ? 'Pause' : (pomElapsedSec()>0 ? 'Resume' : 'Start');
    const dotsEl=document.getElementById('pomFsSessions');
    if (dotsEl) dotsEl.innerHTML = Array.from({length:Math.max(4,POM.sessions+1)},(_,i)=>
        `<div class="pom-fs-dot${i<POM.sessions?' done':''}"></div>`).join('');
}
function pomInitInline() {
    if (!POM.running) pomReset(true); else pomUpdateUI();
    swUpdateUI();
    switchTimerTab(_activeTimerTab);
}
function setPomMode(el, dur, name) {
    document.querySelectorAll('.pom-mode-tab').forEach(t=>t.classList.remove('active'));
    el.classList.add('active');
    POM.modeName = name;
    const customWrap = document.getElementById('pomCustomWrap');
    if (dur === 0) {
        if (customWrap) customWrap.style.display = 'flex';
    } else {
        if (customWrap) customWrap.style.display = 'none';
        POM.totalSec = dur * 60;
        pomReset(true);
    }
    const modeEl = document.getElementById('pomFsMode');
    if (modeEl) modeEl.textContent = name;
}

function applyCustomTimer() {
    const input = document.getElementById('pomCustomMin');
    const mins  = parseInt(input?.value || 30);
    if (!mins || mins < 1) return;
    POM.totalSec = mins * 60;
    pomReset(true);
    showToast(`Custom timer set: ${mins} min`);
}

function pomReset(silent) {
    clearInterval(POM.interval);
    POM.running = false; POM.elapsed = 0; POM.startTs = null; POM.sessionStart = null;
    pomUpdateUI();
}
function pomToggle() {
    if (POM.running) {
        // Pause: accumulate elapsed ms
        POM.elapsed += Date.now() - POM.startTs;
        POM.startTs = null;
        clearInterval(POM.interval);
        POM.running = false;
    } else {
        if (!POM.sessionStart) POM.sessionStart = new Date().toISOString();
        POM.startTs = Date.now();
        POM.running = true;
        POM.interval = setInterval(() => {
            pomUpdateUI();
            if (pomElapsedSec() >= POM.totalSec) {
                clearInterval(POM.interval); POM.running = false; pomSessionComplete();
            }
        }, 500);
    }
    pomUpdateUI();
}
async function pomSessionComplete() {
    POM.sessions++;
    const endedAt = new Date().toISOString();
    try {
        await api('add_pomodoro', {
            task_id:      POM.taskId,
            task_title:   POM.taskTitle||'Free session',
            duration_min: Math.round(POM.totalSec/60),
            elapsed_sec:  pomElapsedSec(),
            session_date: getNPTDateStr(),
            started_at:   POM.sessionStart,
            ended_at:     endedAt,
            timer_type:   'pomodoro',
            completed:    1,
        });
    } catch(e) { console.warn('Could not save pomodoro session:', e); }
    POM.sessionStart = null;
    pomUpdateUI();
    // Bell
    try {
        const ctx=new (window.AudioContext||window.webkitAudioContext)();
        const osc=ctx.createOscillator(), gain=ctx.createGain();
        osc.connect(gain); gain.connect(ctx.destination);
        osc.frequency.value=880; gain.gain.setValueAtTime(0.4,ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001,ctx.currentTime+1.5);
        osc.start(); osc.stop(ctx.currentTime+1.5);
    } catch {}
    const addMore = confirm(`"${POM.taskTitle||'Session'}" complete!\n\n${Math.floor(POM.totalSec/60)} minutes logged.\n\nAdd more time?`);
    if (addMore) {
        const minsStr=prompt('How many more minutes?','5');
        const mins=parseInt(minsStr);
        if (mins && mins>0) { POM.totalSec=mins*60; POM.elapsed=0; POM.startTs=null; POM.sessionStart=new Date().toISOString(); pomUpdateUI(); pomToggle(); }
    } else {
        if (POM.taskId) {
            const markDone = confirm('Mark this task as complete?');
            if (markDone) {
                try {
                    await api('complete_task',{id:POM.taskId});
                    showToast('Task marked complete ✓'); updateTodayBadge();
                    if (currentView !== 'profile') loadView(currentView);
                    POM.taskId=null; POM.taskTitle=null;
                    const ttEl=document.getElementById('pomTaskTitle'); if(ttEl) ttEl.textContent='No task selected';
                    const fsTask=document.getElementById('pomFsTask'); if(fsTask) fsTask.textContent='';
                } catch { showToast('Error completing task','error'); }
            }
        }
        pomReset(true);
        if (currentView==='profile') loadProfileView();
    }
}

/* Start pomodoro from task  */
function startPomodoroFromTask(taskId, taskTitle, fullscreen) {
    POM.taskId=taskId; POM.taskTitle=taskTitle; pomReset(true);
    if (fullscreen) { openPomodoroFullscreen(); }
    else {
        loadView('profile');
        setTimeout(() => {
            const ttEl=document.getElementById('pomTaskTitle'); if(ttEl) ttEl.textContent=taskTitle;
            const fsTask=document.getElementById('pomFsTask'); if(fsTask) fsTask.textContent=taskTitle;
        }, 400);
    }
}

/* Fullscreen pomodoro  */
function openPomodoroFullscreen() {
    const overlay=document.getElementById('pomodoroOverlay'); if(!overlay) return;
    const fsTask=document.getElementById('pomFsTask'); if(fsTask) fsTask.textContent=POM.taskTitle||'';
    const fsMode=document.getElementById('pomFsMode'); if(fsMode) fsMode.textContent=POM.modeName||'Focus';
    overlay.style.display='flex'; pomUpdateUI();
}
document.getElementById('pomFsClose')?.addEventListener('click',()=>{
    _swFsMode = false;
    document.getElementById('pomodoroOverlay').style.display='none';
    // Restore FS reset button to pomodoro behaviour
    const fsr = document.getElementById('pomFsReset');
    if (fsr) { fsr.textContent = 'Reset'; fsr.onclick = () => pomReset(false); }
    const fss = document.getElementById('pomFsStartStop');
    if (fss) { fss.onclick = pomToggle; }
});
document.getElementById('pomFsStartStop')?.addEventListener('click', pomToggle);
document.getElementById('pomFsReset')?.addEventListener('click', ()=>pomReset(false));

/* Diary View ─ */
async function loadDiaryView() {
    const root = document.getElementById('diary-root');
    if (!root) return;
    root.innerHTML = '<div style="color:var(--text-muted);padding:40px;text-align:center">Loading…</div>';
    try {
        const data = await api('get_diary');
        renderDiaryView(root, data.entries || []);
    } catch(e) {
        root.innerHTML = '<div style="color:var(--danger);padding:40px;text-align:center">Failed to load diary</div>';
    }
}

function renderDiaryView(root, entries) {
    const pinned   = entries.filter(e => e.pinned == 1);
    const unpinned = entries.filter(e => e.pinned != 1);

    root.innerHTML = `
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <div>
            <div style="font-size:.82rem;color:var(--text-muted)">${entries.length} note${entries.length===1?'':'s'}</div>
        </div>
        <button class="btn btn-primary" id="diaryNewBtn">+ New note</button>
    </div>
    ${!entries.length ? `<div class="empty-state">
        <div style="font-size:2.5rem;margin-bottom:12px;opacity:.2">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
        </div>
        <div class="empty-state-title">Your diary is empty</div>
        <div class="empty-state-sub">Capture thoughts, ideas, and memories as sticky notes.</div>
        <button class="btn btn-primary" style="margin-top:16px" id="diaryEmptyNewBtn">Write your first note</button>
    </div>` : `
    ${pinned.length ? `<div style="font-size:.7rem;font-weight:700;color:var(--text-muted);letter-spacing:.08em;text-transform:uppercase;margin-bottom:10px;display:flex;align-items:center;gap:6px"><svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 2l1 1-1.5 3.5 1 1-3 3-1-1-3 1.5-1-1 4-4-.5-1.5z"/><line x1="2" y1="14" x2="6" y2="10"/></svg> Pinned</div>
    <div class="diary-grid" id="diaryPinnedGrid">${pinned.map(diaryCardHTML).join('')}</div>
    <div style="height:20px"></div>` : ''}
    <div class="diary-grid" id="diaryMainGrid">${unpinned.map(diaryCardHTML).join('')}</div>`}`;

    root.querySelector('#diaryNewBtn')?.addEventListener('click', () => openDiaryWritingPad());
    root.querySelector('#diaryEmptyNewBtn')?.addEventListener('click', () => openDiaryWritingPad());

    root.querySelectorAll('.diary-card').forEach(card => {
        card.addEventListener('click', e => {
            if (e.target.closest('button')) return;
            openDiaryWritingPad(card.dataset.id);
        });
        card.querySelector('.diary-edit-btn')?.addEventListener('click', e => {
            e.stopPropagation();
            openDiaryWritingPad(card.dataset.id);
        });
        card.querySelector('.diary-delete-btn')?.addEventListener('click', async e => {
            e.stopPropagation();
            if (!confirm('Delete this note?')) return;
            try { await api('delete_diary',{id:card.dataset.id}); loadDiaryView(); showToast('Note deleted'); }
            catch { showToast('Error','error'); }
        });
        card.querySelector('.diary-pin-btn')?.addEventListener('click', async e => {
            e.stopPropagation();
            const isPinned = card.dataset.pinned === '1';
            try { await api('pin_diary',{id:card.dataset.id,pinned:isPinned?0:1}); loadDiaryView(); }
            catch { showToast('Error','error'); }
        });
    });
}

function diaryCardHTML(entry) {
    const tags = (entry.tags||[]).map(tag =>
        `<span class="tag-chip" style="background:${esc(tag.color)}22;color:${esc(tag.color)};border-color:${esc(tag.color)}44;font-size:.68rem">${esc(tag.name)}</span>`
    ).join('');
    const dt = new Date(entry.updated_at||entry.created_at);
    const dateStr = dt.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
    const bodyPreview = entry.body.length > 220 ? entry.body.slice(0,220) + '…' : entry.body;
    const pinIcon = entry.pinned == 1
        ? `<button class="diary-pin-btn diary-btn-icon" title="Unpin" style="color:var(--primary)"><svg viewBox="0 0 16 16" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 2l1 1-1.5 3.5 1 1-3 3-1-1-3 1.5-1-1 4-4-.5-1.5z"/><line x1="2" y1="14" x2="6" y2="10"/></svg></button>`
        : `<button class="diary-pin-btn diary-btn-icon" title="Pin"><svg viewBox="0 0 16 16" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 2l1 1-1.5 3.5 1 1-3 3-1-1-3 1.5-1-1 4-4-.5-1.5z"/><line x1="2" y1="14" x2="6" y2="10"/></svg></button>`;

    return `<div class="diary-card" data-id="${entry.id}" data-pinned="${entry.pinned}" style="background:${esc(entry.color||'#ffffff')}">
        <div class="diary-card-header">
            <span class="diary-card-date">${dateStr}</span>
            <div class="diary-card-actions">
                ${pinIcon}
                <button class="diary-edit-btn diary-btn-icon" title="Edit"><svg viewBox="0 0 16 16" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 2l3 3-9 9H2v-3z"/></svg></button>
                <button class="diary-delete-btn diary-btn-icon" title="Delete"><svg viewBox="0 0 16 16" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="2 4 14 4"/><path d="M5 4V3a1 1 0 011-1h4a1 1 0 011 1v1M6 7v5M10 7v5M3 4l1 9a1 1 0 001 1h6a1 1 0 001-1l1-9"/></svg></button>
            </div>
        </div>
        ${entry.title ? `<div class="diary-card-title">${esc(entry.title)}</div>` : ''}
        <div class="diary-card-body">${esc(bodyPreview).replace(/\n/g,'<br>')}</div>
        ${tags ? `<div class="diary-card-tags">${tags}</div>` : ''}
    </div>`;
}

/* Diary Writing Pad */
let selectedDiaryColor     = '#ffffff';
let selectedDiaryFontColor = '#111827';

const DIARY_COLORS = [
    '#ffffff','#fef9c3','#fce7f3','#dbeafe','#d1fae5',
    '#ede9fe','#ffedd5','#f1f5f9','#fecaca','#bbf7d0'
];
const DIARY_COLOR_NAMES = [
    'White','Yellow','Pink','Blue','Mint',
    'Lavender','Peach','Slate','Rose','Sage'
];
const FONT_COLORS = [
    { hex: '#111827', label: 'Default',  darkCheck: true  },
    { hex: '#e4e9f2', label: 'Light',    darkCheck: false },
    { hex: '#dc2626', label: 'Red',      darkCheck: false },
    { hex: '#2563eb', label: 'Blue',     darkCheck: false },
    { hex: '#16a34a', label: 'Green',    darkCheck: false },
    { hex: '#d97706', label: 'Amber',    darkCheck: false },
    { hex: '#7c3aed', label: 'Purple',   darkCheck: false },
    { hex: '#64748b', label: 'Slate',    darkCheck: true  },
];

function openDiaryWritingPad(entryId) {
    const root = document.getElementById('diary-root');
    if (!root) return;

    const swatchHTML = DIARY_COLORS.map((c, i) =>
        `<button class="dp-swatch${c === selectedDiaryColor ? ' active' : ''}"
            data-color="${c}" title="${DIARY_COLOR_NAMES[i]}"
            style="background:${c}"></button>`
    ).join('');

    const fontSwatchHTML = FONT_COLORS.map(fc =>
        `<button class="df-swatch${fc.hex === selectedDiaryFontColor ? ' active' : ''}"
            data-color="${fc.hex}"
            ${fc.darkCheck ? 'data-dark-check' : ''}
            title="${fc.label}"
            style="background:${fc.hex}"></button>`
    ).join('');

    root.innerHTML = `
    <div class="diary-pad" id="diaryPad">
      <div class="diary-pad-toolbar">
        <button class="diary-pad-back" id="diaryPadBack">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
          All notes
        </button>
        <div class="diary-pad-actions">
          <label class="diary-pad-pin-label">
            <input type="checkbox" id="dpPinned"> Pin
          </label>
          <button class="btn btn-sm btn-secondary" id="dpCancelBtn">Cancel</button>
          <button class="btn btn-sm btn-primary" id="dpSaveBtn">Save note</button>
        </div>
      </div>

      <div class="diary-pad-body" id="diaryPadBody">
        <input type="hidden" id="dpEntryId" value="${entryId || ''}">

         <div class="diary-pad-paper" id="diaryPadPaper">

          <!-- Font colour picker — top-right corner -->
          <div class="diary-pad-font-picker-corner">
            <span class="diary-pad-font-color-label">Font</span>
            <div class="df-swatches" id="dpFontColorPicker">${fontSwatchHTML}</div>
          </div>

          <input class="diary-pad-title" id="dpTitle" placeholder="Title" autocomplete="off">
          <textarea class="diary-pad-textarea" id="dpBody" placeholder="Write your thoughts…" rows="14"></textarea>

          <div class="diary-pad-bottom-bar">
            <div class="diary-pad-tags" id="dpTagsContainer"></div>

            <div class="diary-pad-color-row">
              <span class="diary-pad-color-label">Paper</span>
              <div class="dp-swatches" id="dpColorPicker">${swatchHTML}</div>
            </div>
          </div>
        </div>
      </div>
    </div>`;

    const paper = document.getElementById('diaryPadPaper');
    paper.style.background = selectedDiaryColor;
    applyDiaryFontColor(selectedDiaryFontColor);

    renderTagCheckboxes('dpTagsContainer', []);

    if (entryId) {
        api(`get_diary_entry&id=${entryId}`).then(data => {
            const e = data.entry; if (!e) return;
            document.getElementById('dpTitle').value    = e.title || '';
            document.getElementById('dpBody').value     = e.body  || '';
            document.getElementById('dpPinned').checked = e.pinned == 1;

            selectedDiaryColor = e.color || '#ffffff';
            paper.style.background = selectedDiaryColor;
            document.querySelectorAll('.dp-swatch').forEach(sw =>
                sw.classList.toggle('active', sw.dataset.color === selectedDiaryColor));

            selectedDiaryFontColor = e.font_color || '#111827';
            applyDiaryFontColor(selectedDiaryFontColor);
            document.querySelectorAll('.df-swatch').forEach(sw =>
                sw.classList.toggle('active', sw.dataset.color === selectedDiaryFontColor));

            renderTagCheckboxes('dpTagsContainer', (e.tags||[]).map(t => t.id));
        }).catch(() => {});
    }

    document.getElementById('dpBody').focus();

    document.getElementById('dpColorPicker').addEventListener('click', e => {
        const swatch = e.target.closest('.dp-swatch');
        if (!swatch) return;
        selectedDiaryColor = swatch.dataset.color;
        document.querySelectorAll('.dp-swatch').forEach(sw =>
            sw.classList.toggle('active', sw === swatch));
        paper.style.background = selectedDiaryColor;
    });

    document.getElementById('dpFontColorPicker').addEventListener('click', e => {
        const swatch = e.target.closest('.df-swatch');
        if (!swatch) return;
        selectedDiaryFontColor = swatch.dataset.color;
        document.querySelectorAll('.df-swatch').forEach(sw =>
            sw.classList.toggle('active', sw === swatch));
        applyDiaryFontColor(selectedDiaryFontColor);
    });

    const goBack = () => {
        selectedDiaryColor     = '#ffffff';
        selectedDiaryFontColor = '#111827';
        loadDiaryView();
    };
    document.getElementById('diaryPadBack').addEventListener('click', goBack);
    document.getElementById('dpCancelBtn').addEventListener('click', goBack);

    document.getElementById('dpSaveBtn').addEventListener('click', async () => {
        const id       = document.getElementById('dpEntryId').value;
        const title    = document.getElementById('dpTitle').value.trim();
        const body     = document.getElementById('dpBody').value.trim();
        const pinned   = document.getElementById('dpPinned').checked ? 1 : 0;
        const tagIds   = [...document.querySelectorAll('#dpTagsContainer input[type=checkbox]:checked')].map(cb => cb.value);
        if (!body) { showToast('Write something first', 'error'); return; }
        try {
            const payload = {
                title, body,
                color:      selectedDiaryColor,
                font_color: selectedDiaryFontColor,
                pinned,
                tag_ids: tagIds
            };
            if (id) { payload.id = id; await api('update_diary', payload); showToast('Note updated'); }
            else    {                   await api('add_diary',    payload); showToast('Note saved');   }
            selectedDiaryColor     = '#ffffff';
            selectedDiaryFontColor = '#111827';
            loadDiaryView();
        } catch { showToast('Error saving note', 'error'); }
    });
}

function openDiaryModal(entryId) {
    openDiaryWritingPad(entryId);
}

/* Na */
document.querySelectorAll('.nav-item[data-view]').forEach(item =>
    item.addEventListener('click', () => { if(item.dataset.view) loadView(item.dataset.view); })
);
document.getElementById('sidebarAddTask')?.addEventListener('click', () => {
    if (currentView==='reminders') openAddReminderModal();
    else if (currentView==='diary') openDiaryModal();
    else openAddTaskModal();
});

/* Boot─ */
document.addEventListener('DOMContentLoaded', () => {
    loadTags();
    initQuickAdd();
    loadView('today');
    updateTodayBadge();
    updateReminderBadge();
    api('cleanup').catch(()=>{});
});
