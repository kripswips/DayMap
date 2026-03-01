<?php

require_once 'includes/auth.php';
require_once 'includes/db.php';

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthenticated']);
    exit;
}

header('Content-Type: application/json');

$uid    = (int) $_SESSION['user_id'];
$action = $_GET['action'] ?? '';
$pdo    = db();

$body = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true) ?: [];
}

/* Helpers */
function taskTags(PDO $pdo, int $taskId): array {
    $s = $pdo->prepare('SELECT t.id,t.name,t.color FROM tags t JOIN task_tags tt ON tt.tag_id=t.id WHERE tt.task_id=?');
    $s->execute([$taskId]); return $s->fetchAll();
}
function reminderTags(PDO $pdo, int $rid): array {
    $s = $pdo->prepare('SELECT t.id,t.name,t.color FROM tags t JOIN reminder_tags rt ON rt.tag_id=t.id WHERE rt.reminder_id=?');
    $s->execute([$rid]); return $s->fetchAll();
}
function diaryTags(PDO $pdo, int $did): array {
    $s = $pdo->prepare('SELECT t.id,t.name,t.color FROM tags t JOIN diary_tags dt ON dt.tag_id=t.id WHERE dt.diary_id=?');
    $s->execute([$did]); return $s->fetchAll();
}
function withTags(PDO $pdo, array $tasks): array {
    foreach ($tasks as &$t) $t['tags'] = taskTags($pdo,(int)$t['id']);
    return $tasks;
}
function withReminderTags(PDO $pdo, array $rems): array {
    foreach ($rems as &$r) $r['tags'] = reminderTags($pdo,(int)$r['id']);
    return $rems;
}
function syncTags(PDO $pdo, int $taskId, array $tagIds): void {
    $pdo->prepare('DELETE FROM task_tags WHERE task_id=?')->execute([$taskId]);
    if ($tagIds) {
        $ins = $pdo->prepare('INSERT IGNORE INTO task_tags(task_id,tag_id) VALUES(?,?)');
        foreach ($tagIds as $tid) $ins->execute([$taskId,(int)$tid]);
    }
}
function syncReminderTags(PDO $pdo, int $rid, array $tagIds): void {
    $pdo->prepare('DELETE FROM reminder_tags WHERE reminder_id=?')->execute([$rid]);
    if ($tagIds) {
        $ins = $pdo->prepare('INSERT IGNORE INTO reminder_tags(reminder_id,tag_id) VALUES(?,?)');
        foreach ($tagIds as $tid) $ins->execute([$rid,(int)$tid]);
    }
}
function syncDiaryTags(PDO $pdo, int $did, array $tagIds): void {
    $pdo->prepare('DELETE FROM diary_tags WHERE diary_id=?')->execute([$did]);
    if ($tagIds) {
        $ins = $pdo->prepare('INSERT IGNORE INTO diary_tags(diary_id,tag_id) VALUES(?,?)');
        foreach ($tagIds as $tid) $ins->execute([$did,(int)$tid]);
    }
}
function taskFields(array $body): array {
    return [
        'title'       => substr(trim($body['title'] ?? ''), 0, 500),
        'description' => trim($body['description'] ?? ''),
        'is_goal'     => isset($body['is_goal']) ? (int)$body['is_goal'] : 0,
        'priority'    => in_array((int)($body['priority'] ?? 4),[1,2,3,4]) ? (int)$body['priority'] : 4,
        'due_date'    => ($body['due_date'] ?? '') !== '' ? $body['due_date'] : null,
        'due_bs'      => ($body['due_bs']   ?? '') !== '' ? $body['due_bs']   : null,
        'tag_ids'     => array_map('intval', $body['tag_ids'] ?? []),
    ];
}
function reminderFields(array $body): array {
    $time   = ($body['reminder_time'] ?? '') !== '' ? $body['reminder_time'] : null;
    $allDay = $time === null ? 1 : (int)($body['all_day'] ?? 0);
    return [
        'title'         => substr(trim($body['title'] ?? ''), 0, 500),
        'description'   => trim($body['description'] ?? ''),
        'reminder_date' => ($body['reminder_date'] ?? '') !== '' ? $body['reminder_date'] : date('Y-m-d'),
        'reminder_bs'   => ($body['reminder_bs']   ?? '') !== '' ? $body['reminder_bs']   : null,
        'all_day'       => $allDay,
        'reminder_time' => $time,
        'color'         => preg_match('/^#[0-9a-fA-F]{6}$/', $body['color'] ?? '') ? $body['color'] : '#6366f1',
        'tag_ids'       => array_map('intval', $body['tag_ids'] ?? []),
    ];
}

// Route

try { switch ($action) {

/* Task list views */
case 'inbox':
    $s = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0 ORDER BY priority ASC,created_at DESC');
    $s->execute([$uid]);
    echo json_encode(['tasks' => withTags($pdo,$s->fetchAll())]); break;

case 'today':
    $today = date('Y-m-d');
    $s = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0 AND due_date=? ORDER BY priority ASC');
    $s->execute([$uid,$today]);
    echo json_encode(['tasks' => withTags($pdo,$s->fetchAll())]); break;

case 'overdue':
    $today = date('Y-m-d');
    $s = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0 AND due_date < ? ORDER BY due_date ASC, priority ASC');
    $s->execute([$uid,$today]);
    echo json_encode(['tasks' => withTags($pdo,$s->fetchAll())]); break;

case 'upcoming':
    $tomorrow = date('Y-m-d',strtotime('+1 day'));
    $s = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0 AND due_date>=? ORDER BY due_date ASC,priority ASC');
    $s->execute([$uid,$tomorrow]);
    echo json_encode(['tasks' => withTags($pdo,$s->fetchAll())]); break;

case 'completed':
    $s = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND is_completed=1 ORDER BY completed_at DESC');
    $s->execute([$uid]);
    echo json_encode(['tasks' => withTags($pdo,$s->fetchAll())]); break;

case 'goals':
    $s = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND is_goal=1 AND is_completed=0 ORDER BY priority ASC,created_at DESC');
    $s->execute([$uid]);
    echo json_encode(['tasks' => withTags($pdo,$s->fetchAll())]); break;

case 'reminders':
    $s = $pdo->prepare('SELECT * FROM reminders WHERE user_id=? AND is_completed=0 ORDER BY reminder_date ASC,reminder_time ASC,created_at DESC');
    $s->execute([$uid]);
    echo json_encode(['reminders' => withReminderTags($pdo,$s->fetchAll())]); break;

case 'calendar_month':
    $year  = (int)($_GET['year']  ?? date('Y'));
    $month = (int)($_GET['month'] ?? date('n'));
    $from  = sprintf('%04d-%02d-01',$year,$month);
    $to    = date('Y-m-t',strtotime($from));
    $today = date('Y-m-d');

    // Active (incomplete) tasks due this month
    $s = $pdo->prepare('SELECT id,title,due_date,is_goal,priority,is_completed,completed_at FROM tasks WHERE user_id=? AND is_completed=0 AND due_date BETWEEN ? AND ?');
    $s->execute([$uid,$from,$to]);
    $activeTasks = $s->fetchAll();
    foreach ($activeTasks as &$t) $t['tags'] = taskTags($pdo,(int)$t['id']);

    // Completed tasks — show on their due_date (if set) so they appear on the
    // day they were originally scheduled, or on completed_at date as fallback.
    // Only show within the 30-day retention window.
    $cutoff = date('Y-m-d', strtotime('-30 days'));
    $sc = $pdo->prepare(
        'SELECT id, title,
                COALESCE(due_date, DATE(completed_at)) AS due_date,
                is_goal, priority, is_completed, completed_at
         FROM tasks
         WHERE user_id=? AND is_completed=1
           AND completed_at >= ?
           AND COALESCE(due_date, DATE(completed_at)) BETWEEN ? AND ?'
    );
    $sc->execute([$uid, $cutoff, $from, $to]);
    $completedTasks = $sc->fetchAll();
    foreach ($completedTasks as &$t) $t['tags'] = taskTags($pdo,(int)$t['id']);

    // Merge: active first, then completed
    $tasks = array_merge($activeTasks, $completedTasks);

    // Reminders
    $sr = $pdo->prepare(
        'SELECT r.id,r.title,r.reminder_date as due_date,r.all_day,r.reminder_time,r.color,t.color as tag_color
         FROM reminders r
         LEFT JOIN reminder_tags rt ON rt.reminder_id=r.id
         LEFT JOIN tags t ON t.id=rt.tag_id
         WHERE r.user_id=? AND r.is_completed=0 AND r.reminder_date BETWEEN ? AND ?
         ORDER BY r.reminder_date ASC,r.reminder_time ASC'
    );
    $sr->execute([$uid,$from,$to]);

    // Daily logs
    $sl = $pdo->prepare('SELECT log_date, rating, note FROM daily_logs WHERE user_id=? AND log_date BETWEEN ? AND ?');
    $sl->execute([$uid,$from,$to]);
    $logs = [];
    foreach ($sl->fetchAll() as $l) $logs[$l['log_date']] = $l;

    echo json_encode(['tasks'=>$tasks,'reminders'=>$sr->fetchAll(),'logs'=>$logs]); break;

case 'get_task':
    $id = (int)($_GET['id']??0);
    $s  = $pdo->prepare('SELECT * FROM tasks WHERE id=? AND user_id=? LIMIT 1');
    $s->execute([$id,$uid]);
    $t  = $s->fetch();
    if (!$t) { echo json_encode(['task'=>null]); break; }
    $t['tags'] = taskTags($pdo,$id);
    $ps = $pdo->prepare('SELECT COALESCE(SUM(elapsed_sec),0) as total_sec, COUNT(*) as session_count FROM pomodoro_sessions WHERE user_id=? AND task_id=?');
    $ps->execute([$uid,$id]);
    $pomRow = $ps->fetch();
    $t['pom_total_sec']     = (int)$pomRow['total_sec'];
    $t['pom_session_count'] = (int)$pomRow['session_count'];
    echo json_encode(['task'=>$t]); break;

case 'get_reminder':
    $id = (int)($_GET['id']??0);
    $s  = $pdo->prepare('SELECT * FROM reminders WHERE id=? AND user_id=? LIMIT 1');
    $s->execute([$id,$uid]);
    $r  = $s->fetch();
    if (!$r) { echo json_encode(['reminder'=>null]); break; }
    $r['tags'] = reminderTags($pdo,$id);
    echo json_encode(['reminder'=>$r]); break;

/* Task mutations */
case 'add_task':
    $f = taskFields($body);
    if ($f['title']==='') { echo json_encode(['error'=>'Title required']); break; }
    $ins = $pdo->prepare('INSERT INTO tasks(user_id,title,description,is_goal,priority,due_date,due_bs,is_completed) VALUES(?,?,?,?,?,?,?,0)');
    $ins->execute([$uid,$f['title'],$f['description'],$f['is_goal'],$f['priority'],$f['due_date'],$f['due_bs']]);
    $newId = (int)$pdo->lastInsertId();
    syncTags($pdo,$newId,$f['tag_ids']);
    echo json_encode(['success'=>true,'id'=>$newId]); break;

case 'update_task':
    $id = (int)($body['id']??0);
    $f  = taskFields($body);
    $c  = $pdo->prepare('SELECT id FROM tasks WHERE id=? AND user_id=? LIMIT 1');
    $c->execute([$id,$uid]);
    if (!$c->fetch()) { echo json_encode(['error'=>'Not found']); break; }
    $pdo->prepare('UPDATE tasks SET title=?,description=?,is_goal=?,priority=?,due_date=?,due_bs=? WHERE id=?')
        ->execute([$f['title'],$f['description'],$f['is_goal'],$f['priority'],$f['due_date'],$f['due_bs'],$id]);
    syncTags($pdo,$id,$f['tag_ids']);
    echo json_encode(['success'=>true]); break;

case 'complete_task':
    $id = (int)($body['id']??0);
    $pdo->prepare('UPDATE tasks SET is_completed=1,completed_at=NOW() WHERE id=? AND user_id=?')->execute([$id,$uid]);
    echo json_encode(['success'=>true]); break;

case 'delete_task':
    $id = (int)($body['id']??0);
    $pdo->prepare('DELETE FROM tasks WHERE id=? AND user_id=?')->execute([$id,$uid]);
    echo json_encode(['success'=>true]); break;

case 'cleanup':
    // Keep completed tasks for 30 days, then permanently delete
    $cutoff = date('Y-m-d H:i:s', strtotime('-30 days'));
    $del = $pdo->prepare('DELETE FROM tasks WHERE user_id=? AND is_completed=1 AND completed_at <= ?');
    $del->execute([$uid, $cutoff]);
    echo json_encode(['success'=>true,'deleted'=>$del->rowCount()]); break;

/* Reminder mutations */
case 'add_reminder':
    $f = reminderFields($body);
    if ($f['title']==='') { echo json_encode(['error'=>'Title required']); break; }
    $ins = $pdo->prepare('INSERT INTO reminders(user_id,title,description,reminder_date,reminder_bs,all_day,reminder_time,color,is_completed) VALUES(?,?,?,?,?,?,?,?,0)');
    $ins->execute([$uid,$f['title'],$f['description'],$f['reminder_date'],$f['reminder_bs'],$f['all_day'],$f['reminder_time'],$f['color']]);
    $newId = (int)$pdo->lastInsertId();
    syncReminderTags($pdo,$newId,$f['tag_ids']);
    echo json_encode(['success'=>true,'id'=>$newId]); break;

case 'update_reminder':
    $id = (int)($body['id']??0);
    $f  = reminderFields($body);
    $c  = $pdo->prepare('SELECT id FROM reminders WHERE id=? AND user_id=? LIMIT 1');
    $c->execute([$id,$uid]);
    if (!$c->fetch()) { echo json_encode(['error'=>'Not found']); break; }
    $pdo->prepare('UPDATE reminders SET title=?,description=?,reminder_date=?,reminder_bs=?,all_day=?,reminder_time=?,color=? WHERE id=?')
        ->execute([$f['title'],$f['description'],$f['reminder_date'],$f['reminder_bs'],$f['all_day'],$f['reminder_time'],$f['color'],$id]);
    syncReminderTags($pdo,$id,$f['tag_ids']);
    echo json_encode(['success'=>true]); break;

case 'complete_reminder':
    $id = (int)($body['id']??0);
    $pdo->prepare('UPDATE reminders SET is_completed=1 WHERE id=? AND user_id=?')->execute([$id,$uid]);
    echo json_encode(['success'=>true]); break;

case 'delete_reminder':
    $id = (int)($body['id']??0);
    $pdo->prepare('DELETE FROM reminders WHERE id=? AND user_id=?')->execute([$id,$uid]);
    echo json_encode(['success'=>true]); break;

// Tags
case 'get_tags':
    $s = $pdo->prepare('SELECT * FROM tags WHERE user_id=? ORDER BY name ASC');
    $s->execute([$uid]);
    echo json_encode(['tags'=>$s->fetchAll()]); break;

case 'add_tag':
    $name  = substr(trim($body['name']??''),0,60);
    $color = preg_match('/^#[0-9a-fA-F]{6}$/',$body['color']??'') ? $body['color'] : '#6366f1';
    if ($name==='') { echo json_encode(['error'=>'Name required']); break; }
    $pdo->prepare('INSERT INTO tags(user_id,name,color) VALUES(?,?,?)')->execute([$uid,$name,$color]);
    echo json_encode(['success'=>true,'id'=>(int)$pdo->lastInsertId()]); break;

case 'delete_tag':
    $id = (int)($body['id']??0);
    $pdo->prepare('DELETE FROM tags WHERE id=? AND user_id=?')->execute([$id,$uid]);
    echo json_encode(['success'=>true]); break;

/* Profile */
case 'profile':
    $s = $pdo->prepare('SELECT id,name,email,photo_path,photo_url FROM users WHERE id=? LIMIT 1');
    $s->execute([$uid]);
    $u = $s->fetch();
    $u['avatar'] = $u['photo_path'] ?? $u['photo_url'] ?? null;
    echo json_encode(['profile'=>$u]); break;

case 'update_profile':
    $name = substr(trim($body['name']??''),0,100);
    if ($name==='') { echo json_encode(['error'=>'Name required']); break; }
    $pdo->prepare('UPDATE users SET name=? WHERE id=?')->execute([$name,$uid]);
    $_SESSION['user_name'] = $name;
    if (isset($body['photo_url'])) {
        $url = trim($body['photo_url']);
        if ($url && !filter_var($url,FILTER_VALIDATE_URL)) { echo json_encode(['error'=>'Invalid URL']); break; }
        $pdo->prepare('UPDATE users SET photo_url=?,photo_path=NULL WHERE id=?')->execute([$url?:null,$uid]);
    }
    echo json_encode(['success'=>true]); break;

/* Profile stats */
case 'profile_stats':
    $today      = date('Y-m-d');
    $yesterday  = date('Y-m-d',strtotime('-1 day'));
    $weekStart  = date('Y-m-d',strtotime('monday this week'));
    $lastWeekStart = date('Y-m-d',strtotime('monday last week'));
    $lastWeekEnd   = date('Y-m-d',strtotime('sunday last week'));
    $monthStart = date('Y-m-01');
    $monthEnd   = date('Y-m-t');

    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0 AND due_date=?');
    $s->execute([$uid,$today]); $todayCount = (int)$s->fetchColumn();

    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0 AND due_date < ?');
    $s->execute([$uid,$today]); $overdueCount = (int)$s->fetchColumn();

    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=0 AND is_goal=0');
    $s->execute([$uid]); $activeTasks = (int)$s->fetchColumn();
    $overduePercent = $activeTasks > 0 ? round(($overdueCount / $activeTasks) * 100) : 0;

    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=1 AND DATE(completed_at)=?');
    $s->execute([$uid,$yesterday]); $yDone = (int)$s->fetchColumn();
    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date=?');
    $s->execute([$uid,$yesterday]); $yTotal = (int)$s->fetchColumn();

    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=1 AND DATE(completed_at)>=?');
    $s->execute([$uid,$weekStart]); $weekDone = (int)$s->fetchColumn();

    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=1 AND DATE(completed_at) BETWEEN ? AND ?');
    $s->execute([$uid,$lastWeekStart,$lastWeekEnd]); $lastWeekDone = (int)$s->fetchColumn();
    $weekTrend = $weekDone - $lastWeekDone;

    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=? AND is_completed=1');
    $s->execute([$uid]); $allDone = (int)$s->fetchColumn();
    $s = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE user_id=?');
    $s->execute([$uid]); $allTotal = (int)$s->fetchColumn();
    $completionRate = $allTotal > 0 ? round(($allDone/$allTotal)*100) : 0;

    $s = $pdo->prepare('SELECT rating FROM daily_logs WHERE user_id=? AND log_date BETWEEN ? AND ? AND rating IS NOT NULL');
    $s->execute([$uid,$monthStart,$monthEnd]);
    $ratings = $s->fetchAll(PDO::FETCH_COLUMN);
    $ticks   = count(array_filter($ratings, fn($r) => $r >= 4.5));
    $crosses = count(array_filter($ratings, fn($r) => $r < 4.5));

    $s = $pdo->prepare('SELECT COALESCE(SUM(elapsed_sec),0) FROM pomodoro_sessions WHERE user_id=? AND session_date>=?');
    $s->execute([$uid,$weekStart]); $pomSecWeek = (int)$s->fetchColumn();

    $s = $pdo->prepare('SELECT COUNT(*) FROM pomodoro_sessions WHERE user_id=? AND completed=1');
    $s->execute([$uid]); $focusSessions = (int)$s->fetchColumn();

    $s = $pdo->prepare('SELECT AVG(elapsed_sec) FROM pomodoro_sessions WHERE user_id=? AND elapsed_sec > 0');
    $s->execute([$uid]); $avgSecRaw = $s->fetchColumn();
    $avgSessionSec = $avgSecRaw ? (int)round($avgSecRaw) : 0;

    echo json_encode([
        'today_count'      => $todayCount,
        'overdue_count'    => $overdueCount,
        'overdue_percent'  => $overduePercent,
        'yesterday'        => ['done'=>$yDone,'total'=>$yTotal],
        'week_done'        => $weekDone,
        'last_week_done'   => $lastWeekDone,
        'week_trend'       => $weekTrend,
        'all_done'         => $allDone,
        'all_total'        => $allTotal,
        'completion_rate'  => $completionRate,
        'month_ticks'      => $ticks,
        'month_crosses'    => $crosses,
        'pom_sec_week'     => $pomSecWeek,
        'focus_sessions'   => $focusSessions,
        'avg_session_sec'  => $avgSessionSec,
        'month_label'      => date('F Y'),
    ]); break;

/* Daily log */
case 'get_daily_log':
    $date = $_GET['date'] ?? date('Y-m-d');
    $s    = $pdo->prepare('SELECT * FROM daily_logs WHERE user_id=? AND log_date=? LIMIT 1');
    $s->execute([$uid,$date]);
    echo json_encode(['log'=>$s->fetch()?:null]); break;

case 'save_daily_log':
    $date   = $body['date']   ?? date('Y-m-d');
    $rating = isset($body['rating']) && $body['rating'] !== '' ? round((float)$body['rating'],1) : null;
    $note   = trim($body['note'] ?? '');
    if ($rating !== null) $rating = max(0, min(10, $rating));
    $pdo->prepare(
        'INSERT INTO daily_logs(user_id,log_date,rating,note) VALUES(?,?,?,?)
         ON DUPLICATE KEY UPDATE rating=VALUES(rating),note=VALUES(note),updated_at=NOW()'
    )->execute([$uid,$date,$rating,$note]);
    echo json_encode(['success'=>true]); break;

case 'daily_logs_month':
    $year  = (int)($_GET['year']  ?? date('Y'));
    $month = (int)($_GET['month'] ?? date('n'));
    $from  = sprintf('%04d-%02d-01',$year,$month);
    $to    = date('Y-m-t',strtotime($from));
    $s     = $pdo->prepare('SELECT log_date,rating,note FROM daily_logs WHERE user_id=? AND log_date BETWEEN ? AND ? ORDER BY log_date ASC');
    $s->execute([$uid,$from,$to]);
    $logs = [];
    foreach ($s->fetchAll() as $l) $logs[$l['log_date']] = $l;
    echo json_encode(['logs'=>$logs]); break;

// Pomodoro
case 'add_pomodoro':
    $taskId    = isset($body['task_id']) && $body['task_id'] ? (int)$body['task_id'] : null;
    $taskTitle = substr(trim($body['task_title']??''),0,500) ?: null;
    $duration  = max(1,(int)($body['duration_min']??25));
    $elapsed   = max(0,(int)($body['elapsed_sec']??0));
    $completed = isset($body['completed']) ? (int)$body['completed'] : ($elapsed >= $duration*60 ? 1 : 0);
    $date      = $body['session_date'] ?? date('Y-m-d');
    $startedAt = $body['started_at']   ?? null;
    $endedAt   = $body['ended_at']     ?? null;
    $timerType = in_array($body['timer_type']??'', ['stopwatch','pomodoro']) ? $body['timer_type'] : 'pomodoro';
    $pdo->prepare(
        'INSERT INTO pomodoro_sessions(user_id,task_id,task_title,duration_min,elapsed_sec,completed,session_date,started_at,ended_at,timer_type)
         VALUES(?,?,?,?,?,?,?,?,?,?)'
    )->execute([$uid,$taskId,$taskTitle,$duration,$elapsed,$completed,$date,$startedAt,$endedAt,$timerType]);
    echo json_encode(['success'=>true,'id'=>(int)$pdo->lastInsertId()]); break;

case 'pomodoro_history':
    $limit = min(50,(int)($_GET['limit']??20));
    $s = $pdo->prepare('SELECT * FROM pomodoro_sessions WHERE user_id=? ORDER BY created_at DESC LIMIT ?');
    $s->execute([$uid,$limit]);
    echo json_encode(['sessions'=>$s->fetchAll()]); break;

case 'task_pomodoro_time':
    $taskId = (int)($_GET['task_id']??0);
    $s = $pdo->prepare('SELECT COALESCE(SUM(elapsed_sec),0) as total_sec, COUNT(*) as session_count FROM pomodoro_sessions WHERE user_id=? AND task_id=?');
    $s->execute([$uid,$taskId]);
    $row = $s->fetch();
    echo json_encode(['total_sec'=>(int)$row['total_sec'],'session_count'=>(int)$row['session_count']]); break;

/* Diary */
case 'get_diary':
    $s = $pdo->prepare('SELECT * FROM diary_entries WHERE user_id=? ORDER BY pinned DESC, updated_at DESC');
    $s->execute([$uid]);
    $entries = $s->fetchAll();
    foreach ($entries as &$e) $e['tags'] = diaryTags($pdo,(int)$e['id']);
    echo json_encode(['entries'=>$entries]); break;

case 'get_diary_entry':
    $id = (int)($_GET['id']??0);
    $s  = $pdo->prepare('SELECT * FROM diary_entries WHERE id=? AND user_id=? LIMIT 1');
    $s->execute([$id,$uid]);
    $e  = $s->fetch();
    if (!$e) { echo json_encode(['entry'=>null]); break; }
    $e['tags'] = diaryTags($pdo,$id);
    echo json_encode(['entry'=>$e]); break;

case 'add_diary':
    $title  = substr(trim($body['title']??''),0,500) ?: null;
    $bodyTx = trim($body['body']??'');
    $color  = preg_match('/^#[0-9a-fA-F]{6}$/',$body['color']??'') ? $body['color'] : '#ffffff';
    $fontColor = preg_match('/^#[0-9a-fA-F]{6}$/',$body['font_color']??'') ? $body['font_color'] : '#111827';
    $pinned = isset($body['pinned']) ? (int)$body['pinned'] : 0;
    if ($bodyTx==='') { echo json_encode(['error'=>'Body required']); break; }
    $pdo->prepare('INSERT INTO diary_entries(user_id,title,body,color,font_color,pinned) VALUES(?,?,?,?,?,?)')->execute([$uid,$title,$bodyTx,$color,$fontColor,$pinned]);
    $newId = (int)$pdo->lastInsertId();
    syncDiaryTags($pdo,$newId,array_map('intval',$body['tag_ids']??[]));
    echo json_encode(['success'=>true,'id'=>$newId]); break;

case 'update_diary':
    $id     = (int)($body['id']??0);
    $title  = substr(trim($body['title']??''),0,500) ?: null;
    $bodyTx = trim($body['body']??'');
    $color  = preg_match('/^#[0-9a-fA-F]{6}$/',$body['color']??'') ? $body['color'] : '#ffffff';
    $fontColor = preg_match('/^#[0-9a-fA-F]{6}$/',$body['font_color']??'') ? $body['font_color'] : '#111827';
    $pinned = isset($body['pinned']) ? (int)$body['pinned'] : 0;
    $c = $pdo->prepare('SELECT id FROM diary_entries WHERE id=? AND user_id=? LIMIT 1');
    $c->execute([$id,$uid]);
    if (!$c->fetch()) { echo json_encode(['error'=>'Not found']); break; }
    $pdo->prepare('UPDATE diary_entries SET title=?,body=?,color=?,font_color=?,pinned=?,updated_at=NOW() WHERE id=?')->execute([$title,$bodyTx,$color,$fontColor,$pinned,$id]);
    syncDiaryTags($pdo,$id,array_map('intval',$body['tag_ids']??[]));
    echo json_encode(['success'=>true]); break;

case 'delete_diary':
    $id = (int)($body['id']??0);
    $pdo->prepare('DELETE FROM diary_entries WHERE id=? AND user_id=?')->execute([$id,$uid]);
    echo json_encode(['success'=>true]); break;

case 'pin_diary':
    $id     = (int)($body['id']??0);
    $pinned = (int)($body['pinned']??0);
    $pdo->prepare('UPDATE diary_entries SET pinned=? WHERE id=? AND user_id=?')->execute([$pinned,$id,$uid]);
    echo json_encode(['success'=>true]); break;

default:
    http_response_code(400);
    echo json_encode(['error'=>'Unknown action']);

}} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
}
