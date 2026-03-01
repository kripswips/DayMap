-- Login Mail : demo@gmail.com
-- Login Password: password

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `photo_path`, `photo_url`) VALUES
(1, 'Kripesh Raj Sharma', 'demo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', DATE_SUB(NOW(), INTERVAL 36 DAY), NULL, NULL);

INSERT INTO `tags` (`id`, `user_id`, `name`, `color`) VALUES
(1, 1, 'School',   '#4f46e5'),
(2, 1, 'Physics',  '#dc2626'),
(3, 1, 'Maths',    '#d97706'),
(4, 1, 'Personal', '#16a34a'),
(5, 1, 'Chill',    '#0891b2');


INSERT INTO `tasks` (`id`,`user_id`,`title`,`description`,`is_goal`,`priority`,`due_date`,`due_bs`,`is_completed`,`completed_at`,`created_at`) VALUES

(1,  1, 'Finish Thermodynamics notes', 'Chapter 13 from Pradeep — entropy and laws', 0, 1, DATE_SUB(CURDATE(),INTERVAL 35 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '09:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 36 DAY)),
(2,  1, 'Do 20 pushups before dinner', NULL, 0, 4, DATE_SUB(CURDATE(),INTERVAL 35 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '18:45:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 36 DAY)),
(3,  1, 'Chemistry assignment — redox reactions', 'Submit to sir by Friday', 0, 2, DATE_SUB(CURDATE(),INTERVAL 34 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 34 DAY)+INTERVAL '14:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 35 DAY)),
(4,  1, 'Watch 3Blue1Brown — derivatives', 'For extra intuition before class', 0, 3, DATE_SUB(CURDATE(),INTERVAL 33 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 33 DAY)+INTERVAL '20:10:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 34 DAY)),
(5,  1, 'Recharge phone balance', NULL, 0, 4, DATE_SUB(CURDATE(),INTERVAL 33 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 33 DAY)+INTERVAL '11:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 34 DAY)),
(6,  1, 'Read 30 pages of Sherlock Holmes', 'Just for fun, no pressure', 0, 4, DATE_SUB(CURDATE(),INTERVAL 32 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 32 DAY)+INTERVAL '21:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 33 DAY)),
(7,  1, 'Make flashcards for organic chemistry', 'IUPAC naming + functional groups', 0, 2, DATE_SUB(CURDATE(),INTERVAL 31 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '16:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 32 DAY)),
(8,  1, 'Write short intro for SEE result post', 'For bro graduating — write congrats caption', 0, 4, DATE_SUB(CURDATE(),INTERVAL 31 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '19:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 32 DAY)),
(9,  1, 'Solve 10 integration problems', 'From Aryal — definite integrals section', 0, 1, DATE_SUB(CURDATE(),INTERVAL 29 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '10:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 30 DAY)),
(10, 1, 'Tidy up study table', 'It has been a mess for a week lol', 0, 4, DATE_SUB(CURDATE(),INTERVAL 28 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 28 DAY)+INTERVAL '12:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 29 DAY)),
(11, 1, 'Revise wave optics', 'Diffraction and interference — last chapter', 0, 2, DATE_SUB(CURDATE(),INTERVAL 27 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 27 DAY)+INTERVAL '15:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 28 DAY)),
(12, 1, 'Call didi in Pokhara', 'Haven''t talked in 2 weeks', 0, 3, DATE_SUB(CURDATE(),INTERVAL 26 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 26 DAY)+INTERVAL '17:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 27 DAY)),
(13, 1, 'Prepare for Biology practical test', 'Osmosis + plant cell diagrams', 0, 1, DATE_SUB(CURDATE(),INTERVAL 25 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '08:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 26 DAY)),
(14, 1, 'Download offline maps for Nagarkot hike', NULL, 0, 4, DATE_SUB(CURDATE(),INTERVAL 24 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 24 DAY)+INTERVAL '20:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 25 DAY)),
(15, 1, 'Submit fee for IOE entrance prep class', '15 days batch — pay before Jestha 15', 0, 1, DATE_SUB(CURDATE(),INTERVAL 23 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 23 DAY)+INTERVAL '11:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 24 DAY)),
(16, 1, 'Watch Interstellar again (it is for physics ok)', NULL, 0, 4, DATE_SUB(CURDATE(),INTERVAL 22 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 22 DAY)+INTERVAL '21:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 23 DAY)),
(17, 1, 'Practice vector problems from past papers', '2078 and 2079 Board Q sets', 0, 2, DATE_SUB(CURDATE(),INTERVAL 21 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '09:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 22 DAY)),
(18, 1, 'Buy new notebook for maths', 'A4 size — the Surya brand one', 0, 4, DATE_SUB(CURDATE(),INTERVAL 20 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 20 DAY)+INTERVAL '14:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)),
(19, 1, 'Finish Chapter 7 — Gravitation', 'Kepler laws + orbital velocity derivations', 0, 1, DATE_SUB(CURDATE(),INTERVAL 19 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 19 DAY)+INTERVAL '16:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 20 DAY)),
(20, 1, 'Nap and do nothing for an hour', 'Seriously needed lol', 0, 4, DATE_SUB(CURDATE(),INTERVAL 18 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 18 DAY)+INTERVAL '13:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 18 DAY)),
(21, 1, 'Chemistry model test — prep', 'Narayan sir said come prepared for full syllabus', 0, 1, DATE_SUB(CURDATE(),INTERVAL 17 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '07:45:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 18 DAY)),
(22, 1, 'Update Spotify playlist — study lo-fi', NULL, 0, 4, DATE_SUB(CURDATE(),INTERVAL 16 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 16 DAY)+INTERVAL '22:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)),
(23, 1, 'Do math past paper 2079 full set', '3 hours timed — sit properly', 0, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '10:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 16 DAY)),
(24, 1, 'Read notes on electromagnetic induction', 'Faraday + Lenz law', 0, 2, DATE_SUB(CURDATE(),INTERVAL 14 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 14 DAY)+INTERVAL '14:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)),
(25, 1, 'Go for evening walk with Sailesh dai', NULL, 0, 4, DATE_SUB(CURDATE(),INTERVAL 13 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 13 DAY)+INTERVAL '17:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 14 DAY)),
(26, 1, 'Mock test — IOE entrance format', '1 hour, 40 MCQ', 0, 1, DATE_SUB(CURDATE(),INTERVAL 12 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '09:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 13 DAY)),
(27, 1, 'Fix sleep schedule — sleep by 11pm', NULL, 0, 3, DATE_SUB(CURDATE(),INTERVAL 11 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 11 DAY)+INTERVAL '23:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)),
(28, 1, 'Revise Probability — combinations', 'Binomial theorem too if time', 0, 2, DATE_SUB(CURDATE(),INTERVAL 10 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 10 DAY)+INTERVAL '15:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 11 DAY)),
(29, 1, 'Clean up phone storage', '18GB used lol — delete old screenshots', 0, 4, DATE_SUB(CURDATE(),INTERVAL 9 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 9 DAY)+INTERVAL '20:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 10 DAY)),
(30, 1, 'Make revision sheet for Chapter 1-5 Physics', 'One-page summary per chapter', 0, 2, DATE_SUB(CURDATE(),INTERVAL 7 DAY), NULL, 1, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '16:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 8 DAY)),
(31, 1, 'Solve 15 MCQs from physics past papers', 'Focus on optics and modern physics', 0, 1, CURDATE(), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 2 DAY)),
(32, 1, 'Revise Complex Numbers chapter', 'Argand plane + De Moivre theorem', 0, 2, CURDATE(), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 2 DAY)),
(33, 1, 'Message Pratik about group study Saturday', NULL, 0, 4, CURDATE(), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 1 DAY)),
(34, 1, 'Read one chapter of The Myth of Sisyphus', 'Just before bed, chill read', 0, 4, CURDATE(), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 1 DAY)),
(35, 1, 'Biology diagram practice — heart and nephron', 'These come every year in board', 0, 2, DATE_ADD(CURDATE(),INTERVAL 1 DAY), NULL, 0, NULL, NOW()-INTERVAL 6 HOUR),
(36, 1, 'Full mock test — Chemistry', '3 hour sitting, NEB format', 0, 1, DATE_ADD(CURDATE(),INTERVAL 2 DAY), NULL, 0, NULL, NOW()-INTERVAL 5 HOUR),
(37, 1, 'Buy Vitamin C tablets from pharmacy', NULL, 0, 4, DATE_ADD(CURDATE(),INTERVAL 2 DAY), NULL, 0, NULL, NOW()-INTERVAL 4 HOUR),
(38, 1, 'Finish reading Maharani', 'Been on page 120 for 2 weeks now', 0, 4, DATE_ADD(CURDATE(),INTERVAL 5 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 3 DAY)),
(39, 1, 'Make a rough schedule for NEB prep', 'Month-wise topic targets', 0, 2, DATE_ADD(CURDATE(),INTERVAL 3 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 1 DAY)),
(40, 1, 'Revise Electrochemistry — cell potential stuff', 'Nernst equation is always confusing', 0, 2, DATE_ADD(CURDATE(),INTERVAL 4 DAY), NULL, 0, NULL, NOW()-INTERVAL 2 HOUR),
(41, 1, 'Write a short poem or journal entry', 'No reason, just feel like it', 0, 4, DATE_ADD(CURDATE(),INTERVAL 6 DAY), NULL, 0, NULL, NOW()-INTERVAL 1 HOUR),
(42, 1, 'Submit Computer Science assignment', 'Flowchart + pseudocode for sorting', 0, 1, DATE_SUB(CURDATE(),INTERVAL 5 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 7 DAY)),
(43, 1, 'Email IOE preparation center for schedule', NULL, 0, 3, DATE_SUB(CURDATE(),INTERVAL 3 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 5 DAY)),
(44, 1, 'Return Suman''s physics book', 'Has been in my bag for 2 weeks sorry bro', 0, 4, DATE_SUB(CURDATE(),INTERVAL 2 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 4 DAY)),
(45, 1, 'Score above 85% in NEB Physics', NULL, 1, 1, DATE_ADD(CURDATE(),INTERVAL 60 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 30 DAY)),
(46, 1, 'Get into IOE Pulchowk Campus', 'Civil or Computer Engineering', 1, 1, DATE_ADD(CURDATE(),INTERVAL 120 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 30 DAY)),
(47, 1, 'Finish The Myth of Sisyphus before Dashain', NULL, 1, 3, DATE_ADD(CURDATE(),INTERVAL 45 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 15 DAY)),
(48, 1, 'Exercise at least 3 times a week for a month', NULL, 1, 3, DATE_ADD(CURDATE(),INTERVAL 30 DAY), NULL, 0, NULL, DATE_SUB(NOW(),INTERVAL 10 DAY));


INSERT INTO `task_tags` (`task_id`, `tag_id`) VALUES
(1,1),(1,2),   -- Thermodynamics: School, Physics
(3,1),         -- Chemistry assignment: School
(4,3),         -- 3B1B: Maths
(6,5),         -- Sherlock: Chill
(7,1),         -- Flashcards: School
(9,3),         -- Integration: Maths
(11,2),        -- Wave optics: Physics
(13,1),        -- Biology: School
(15,1),        -- Fee: School
(17,2),(17,3), -- Vectors: Physics, Maths
(19,2),        -- Gravitation: Physics
(21,1),        -- Chem model: School
(23,3),        -- Math past paper: Maths
(24,2),        -- EM induction: Physics
(26,1),        -- IOE mock: School
(28,3),        -- Probability: Maths
(30,2),        -- Physics summary: Physics
(31,2),        -- MCQ: Physics
(32,3),        -- Complex numbers: Maths
(34,5),        -- The Myth of Sisyphus: Chill
(35,1),        -- Bio diagram: School
(36,1),        -- Chem mock: School
(38,5),        -- Maharani: Chill
(39,1),        -- Schedule: School
(40,1),        -- Electrochemistry: School
(42,1),        -- CS assignment: School
(45,2),        -- Goal: Physics
(46,1),        -- Goal: School
(47,5),        -- Goal: Chill
(48,4);        -- Goal: Personal

INSERT INTO `reminders` (`id`,`user_id`,`title`,`description`,`reminder_date`,`reminder_bs`,`all_day`,`reminder_time`,`color`,`is_completed`,`created_at`) VALUES
(1, 1, 'IOE Entrance Prep batch starts', 'Morning batch — 6:30 AM, Koteshwor center', DATE_ADD(CURDATE(),INTERVAL 3 DAY),  NULL, 0, '06:15:00', '#4f46e5', 0, DATE_SUB(NOW(),INTERVAL 10 DAY)),
(2, 1, 'Didi birthday', 'Don''t forget to call!! and maybe send something', DATE_ADD(CURDATE(),INTERVAL 8 DAY),  NULL, 1, NULL, '#ec4899', 0, DATE_SUB(NOW(),INTERVAL 15 DAY)),
(3, 1, 'NEB Practical exam registration', 'Check notice board or school website', DATE_ADD(CURDATE(),INTERVAL 12 DAY), NULL, 0, '10:00:00', '#dc2626', 0, DATE_SUB(NOW(),INTERVAL 5 DAY)),
(4, 1, 'Group study at Pratik''s house', 'Bring physics notes and past papers', DATE_ADD(CURDATE(),INTERVAL 1 DAY),  NULL, 0, '14:00:00', '#16a34a', 0, DATE_SUB(NOW(),INTERVAL 2 DAY)),
(5, 1, 'Nagarkot hike with friends', 'Pack water + snacks — leave by 5am', DATE_ADD(CURDATE(),INTERVAL 15 DAY), NULL, 0, '04:45:00', '#0891b2', 0, DATE_SUB(NOW(),INTERVAL 8 DAY)),
(6, 1, 'Doctor appointment — annual checkup', 'Bir Hospital, bring school card', DATE_ADD(CURDATE(),INTERVAL 20 DAY), NULL, 0, '11:30:00', '#d97706', 0, DATE_SUB(NOW(),INTERVAL 3 DAY)),
(7, 1, 'Last date for IOE application form', 'Check Tribhuvan University notice for exact date', DATE_ADD(CURDATE(),INTERVAL 35 DAY), NULL, 1, NULL, '#dc2626', 0, DATE_SUB(NOW(),INTERVAL 1 DAY));

INSERT INTO `reminder_tags` (`reminder_id`, `tag_id`) VALUES
(1, 1),  -- IOE batch: School
(3, 1),  -- NEB registration: School
(4, 2),  -- Group study: Physics
(5, 5),  -- Hike: Chill
(7, 1);  -- IOE form: School


INSERT INTO `diary_entries` (`id`,`user_id`,`title`,`body`,`color`,`font_color`,`pinned`,`created_at`,`updated_at`) VALUES

(1, 1, 'First entry — why I made this account',
'Found this app through a YouTube video and thought let me try it. Usually I just write stuff in my copy but I always lose it. Maybe this will help me stay more organized before NEB. Let''s see how it goes.',
'#fef9c3', '#111827', 0, DATE_SUB(NOW(),INTERVAL 36 DAY), DATE_SUB(NOW(),INTERVAL 36 DAY)),

(2, 1, 'Had a rough day',
'Couldn''t focus at all today. Sat down to study thermodynamics at 10am and ended up on YouTube till 1pm watching random stuff. Then felt bad about it. Finally did like 1 hour of actual work at night. Better than nothing I guess. Tomorrow will be better.',
'#fce7f3', '#111827', 0, DATE_SUB(NOW(),INTERVAL 33 DAY), DATE_SUB(NOW(),INTERVAL 33 DAY)),

(3, 1, 'Nagarkot plan is happening!!',
'Confirmed with the boys — Pratik, Rohan and Suman are all in. Going in about 2 weeks. So excited honestly. Need to get my bag sorted. Also told mama and she was okay with it which is big.',
'#d1fae5', '#111827', 0, DATE_SUB(NOW(),INTERVAL 28 DAY), DATE_SUB(NOW(),INTERVAL 28 DAY)),

(4, 1, 'Actually productive Saturday',
'Did a full 3 hour math session in the morning, solved like 25 integration problems. Had momo with family at lunch. Helped bua with some computer stuff in the evening. Honestly a really nice day. This is the kind of Saturday I want more of.',
'#dbeafe', '#111827', 1, DATE_SUB(NOW(),INTERVAL 22 DAY), DATE_SUB(NOW(),INTERVAL 22 DAY)),

(5, 1, NULL,
'Physics teacher sir said my wave optics notes are really good today. That was unexpected haha. Small thing but felt nice.',
'#ffffff', '#111827', 0, DATE_SUB(NOW(),INTERVAL 19 DAY), DATE_SUB(NOW(),INTERVAL 19 DAY)),

(6, 1, 'Overthinking again at midnight',
'Can''t sleep. Thinking about whether IOE is even the right choice or if I should go for something else. Also scared I''m not studying enough. Everyone around me seems more prepared. I know comparison is bad but it''s hard not to. Need to just focus on my own pace.',
'#ede9fe', '#111827', 0, DATE_SUB(NOW(),INTERVAL 14 DAY), DATE_SUB(NOW(),INTERVAL 14 DAY)),

(7, 1, 'Good week overall',
'Finished three chapters, went to prep class regularly, didn''t skip any days. Feeling more confident about chemistry. Maths is still the weak spot. Going to start doing 10 problems every single day from now on — even on off days.',
'#d1fae5', '#111827', 0, DATE_SUB(NOW(),INTERVAL 8 DAY), DATE_SUB(NOW(),INTERVAL 8 DAY)),

(8, 1, 'Maharani thoughts',
'Reading Maharani slowly. There''s something about the way it talks about grief and identity that just sits with you. Reading about characters carrying so much weight quietly — hits different when you''re in class 12 and everything feels uncertain. Keeping this in mind.',
'#fef9c3', '#111827', 1, DATE_SUB(NOW(),INTERVAL 4 DAY), DATE_SUB(NOW(),INTERVAL 4 DAY)),

(9, 1, 'Random thoughts before sleep',
'Sometimes I wonder if I''m studying for myself or just because everyone expects me to go to IOE. But then I think about it more and I do actually like engineering type stuff. So maybe both is fine. Just need to stop second guessing everything.',
'#ffffff', '#111827', 0, DATE_SUB(NOW(),INTERVAL 2 DAY), DATE_SUB(NOW(),INTERVAL 2 DAY));

INSERT INTO `diary_tags` (`diary_id`, `tag_id`) VALUES
(1, 4),  -- Personal
(4, 4),  -- Personal + productive
(6, 4),  -- Personal
(7, 1),  -- School
(8, 5);  -- Chill


INSERT INTO `pomodoro_sessions` (`id`,`user_id`,`task_id`,`task_title`,`duration_min`,`elapsed_sec`,`completed`,`session_date`,`started_at`,`ended_at`,`created_at`,`timer_type`) VALUES

(1,  1, 1,  'Finish Thermodynamics notes',       25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 35 DAY), DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '09:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '09:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '09:25:00' HOUR_SECOND, 'pomodoro'),
(2,  1, 1,  'Finish Thermodynamics notes',       25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 35 DAY), DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '09:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '09:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 35 DAY)+INTERVAL '09:55:00' HOUR_SECOND, 'pomodoro'),
(3,  1, 9,  'Solve 10 integration problems',     25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 29 DAY), DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '10:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '10:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '10:25:00' HOUR_SECOND, 'pomodoro'),
(4,  1, 9,  'Solve 10 integration problems',     25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 29 DAY), DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '10:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '10:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '10:55:00' HOUR_SECOND, 'pomodoro'),
(5,  1, 13, 'Prepare for Biology practical test', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 25 DAY), DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '08:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '08:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '08:25:00' HOUR_SECOND, 'pomodoro'),
(6,  1, 17, 'Practice vector problems',          25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 21 DAY), DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '09:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '09:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '09:25:00' HOUR_SECOND, 'pomodoro'),
(7,  1, 21, 'Chemistry model test prep',         25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 17 DAY), DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '07:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '07:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '07:25:00' HOUR_SECOND, 'pomodoro'),
(8,  1, 21, 'Chemistry model test prep',         25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 17 DAY), DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '07:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '07:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '07:55:00' HOUR_SECOND, 'pomodoro'),
(9,  1, 23, 'Math past paper 2079 full set',     25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '10:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '10:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '10:25:00' HOUR_SECOND, 'pomodoro'),
(10, 1, 23, 'Math past paper 2079 full set',     25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '10:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '10:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '10:55:00' HOUR_SECOND, 'pomodoro'),
(11, 1, 23, 'Math past paper 2079 full set',     25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '11:05:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '11:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '11:30:00' HOUR_SECOND, 'pomodoro'),
(12, 1, 24, 'Read notes on EM induction',        25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 14 DAY), DATE_SUB(NOW(),INTERVAL 14 DAY)+INTERVAL '14:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 14 DAY)+INTERVAL '14:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 14 DAY)+INTERVAL '14:25:00' HOUR_SECOND, 'pomodoro'),
(13, 1, 26, 'Mock test IOE format',              25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 12 DAY), DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '09:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '09:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '09:25:00' HOUR_SECOND, 'pomodoro'),
(14, 1, 28, 'Revise Probability',                25, 1320, 1, DATE_SUB(CURDATE(),INTERVAL 10 DAY), DATE_SUB(NOW(),INTERVAL 10 DAY)+INTERVAL '15:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 10 DAY)+INTERVAL '15:22:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 10 DAY)+INTERVAL '15:22:00' HOUR_SECOND, 'pomodoro'),
(15, 1, 30, 'Make revision sheet Physics Ch 1-5', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 7 DAY),  DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '16:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '16:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '16:25:00' HOUR_SECOND, 'pomodoro'),
(16, 1, 30, 'Make revision sheet Physics Ch 1-5', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 7 DAY),  DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '16:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '16:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '16:55:00' HOUR_SECOND, 'pomodoro'),
-- stopwatch sessions
(17, 1, 19, 'Finish Chapter 7 Gravitation',       0, 3620, 1, DATE_SUB(CURDATE(),INTERVAL 19 DAY), DATE_SUB(NOW(),INTERVAL 19 DAY)+INTERVAL '15:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 19 DAY)+INTERVAL '16:00:20' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 19 DAY)+INTERVAL '16:00:20' HOUR_SECOND, 'stopwatch'),
(18, 1, 11, 'Revise wave optics',                  0, 2700, 1, DATE_SUB(CURDATE(),INTERVAL 27 DAY), DATE_SUB(NOW(),INTERVAL 27 DAY)+INTERVAL '14:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 27 DAY)+INTERVAL '14:45:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 27 DAY)+INTERVAL '14:45:00' HOUR_SECOND, 'stopwatch'),
-- recent session (today — incomplete, he got distracted)
(19, 1, 31, 'Solve 15 MCQs physics',              25,  840, 0, CURDATE(),                          NOW()-INTERVAL 2 HOUR,                                             NOW()-INTERVAL '01:46:00' HOUR_SECOND,                                             NOW()-INTERVAL '01:46:00' HOUR_SECOND, 'pomodoro');


INSERT INTO `daily_logs` (`id`,`user_id`,`log_date`,`rating`,`note`,`created_at`,`updated_at`) VALUES
(1,  1, DATE_SUB(CURDATE(),INTERVAL 35 DAY), 6.0, 'First day using the app. Studied some thermodynamics. Not bad.',                                                    DATE_SUB(NOW(),INTERVAL 35 DAY), DATE_SUB(NOW(),INTERVAL 35 DAY)),
(2,  1, DATE_SUB(CURDATE(),INTERVAL 34 DAY), 7.5, 'Finished chemistry assignment. Had good tea in the evening. Pretty okay day.',                                       DATE_SUB(NOW(),INTERVAL 34 DAY), DATE_SUB(NOW(),INTERVAL 34 DAY)),
(3,  1, DATE_SUB(CURDATE(),INTERVAL 33 DAY), 3.5, 'Wasted most of the day. Couldn''t focus. Felt bad but at least wrote in diary.',                                    DATE_SUB(NOW(),INTERVAL 33 DAY), DATE_SUB(NOW(),INTERVAL 33 DAY)),
(4,  1, DATE_SUB(CURDATE(),INTERVAL 32 DAY), 6.5, 'Made flashcards and read Sherlock. Balanced day.',                                                                   DATE_SUB(NOW(),INTERVAL 32 DAY), DATE_SUB(NOW(),INTERVAL 32 DAY)),
(5,  1, DATE_SUB(CURDATE(),INTERVAL 31 DAY), 7.0, 'Wrote for didi and studied well. Good mood overall.',                                                                DATE_SUB(NOW(),INTERVAL 31 DAY), DATE_SUB(NOW(),INTERVAL 31 DAY)),
(6,  1, DATE_SUB(CURDATE(),INTERVAL 30 DAY), 4.0, 'Sunday — mostly rested. Guilty about not studying more.',                                                           DATE_SUB(NOW(),INTERVAL 30 DAY), DATE_SUB(NOW(),INTERVAL 30 DAY)),
(7,  1, DATE_SUB(CURDATE(),INTERVAL 29 DAY), 8.0, 'Two pomodoros of maths! Integration felt clearer. Happy.',                                                           DATE_SUB(NOW(),INTERVAL 29 DAY), DATE_SUB(NOW(),INTERVAL 29 DAY)),
(8,  1, DATE_SUB(CURDATE(),INTERVAL 28 DAY), 6.0, 'Tidied room + confirmed Nagarkot plan. Productive in a different way.',                                              DATE_SUB(NOW(),INTERVAL 28 DAY), DATE_SUB(NOW(),INTERVAL 28 DAY)),
(9,  1, DATE_SUB(CURDATE(),INTERVAL 27 DAY), 7.0, 'Revised wave optics. Called didi — she is doing great.',                                                             DATE_SUB(NOW(),INTERVAL 27 DAY), DATE_SUB(NOW(),INTERVAL 27 DAY)),
(10, 1, DATE_SUB(CURDATE(),INTERVAL 26 DAY), 5.5, 'Average day. Nothing special.',                                                                                      DATE_SUB(NOW(),INTERVAL 26 DAY), DATE_SUB(NOW(),INTERVAL 26 DAY)),
(11, 1, DATE_SUB(CURDATE(),INTERVAL 25 DAY), 7.5, 'Bio practical prep went well. Feeling ready for the test.',                                                          DATE_SUB(NOW(),INTERVAL 25 DAY), DATE_SUB(NOW(),INTERVAL 25 DAY)),
(12, 1, DATE_SUB(CURDATE(),INTERVAL 24 DAY), 8.5, 'Paid IOE fees. Downloaded maps. Felt organized for once.',                                                           DATE_SUB(NOW(),INTERVAL 24 DAY), DATE_SUB(NOW(),INTERVAL 24 DAY)),
(13, 1, DATE_SUB(CURDATE(),INTERVAL 23 DAY), 6.0, 'Normal day. Went to prep class. Had good lunch.',                                                                    DATE_SUB(NOW(),INTERVAL 23 DAY), DATE_SUB(NOW(),INTERVAL 23 DAY)),
(14, 1, DATE_SUB(CURDATE(),INTERVAL 22 DAY), 9.0, 'Best Saturday in a while. Full maths session + momo + relaxed evening. This is the life.',                          DATE_SUB(NOW(),INTERVAL 22 DAY), DATE_SUB(NOW(),INTERVAL 22 DAY)),
(15, 1, DATE_SUB(CURDATE(),INTERVAL 21 DAY), 7.0, 'Vectors done. Feeling on top of things.',                                                                            DATE_SUB(NOW(),INTERVAL 21 DAY), DATE_SUB(NOW(),INTERVAL 21 DAY)),
(16, 1, DATE_SUB(CURDATE(),INTERVAL 20 DAY), 5.0, 'Went to buy notebook, ended up wandering around Asan for 2 hours. No regrets.',                                     DATE_SUB(NOW(),INTERVAL 20 DAY), DATE_SUB(NOW(),INTERVAL 20 DAY)),
(17, 1, DATE_SUB(CURDATE(),INTERVAL 19 DAY), 7.0, 'Gravitation chapter done! Sir liked my notes too. Good day.',                                                        DATE_SUB(NOW(),INTERVAL 19 DAY), DATE_SUB(NOW(),INTERVAL 19 DAY)),
(18, 1, DATE_SUB(CURDATE(),INTERVAL 18 DAY), 5.5, 'Nap was 3 hours long lol. But still studied at night.',                                                             DATE_SUB(NOW(),INTERVAL 18 DAY), DATE_SUB(NOW(),INTERVAL 18 DAY)),
(19, 1, DATE_SUB(CURDATE(),INTERVAL 17 DAY), 8.0, 'Model test went surprisingly well. 2 pomodoros at 7am, impressive for me.',                                          DATE_SUB(NOW(),INTERVAL 17 DAY), DATE_SUB(NOW(),INTERVAL 17 DAY)),
(20, 1, DATE_SUB(CURDATE(),INTERVAL 16 DAY), 6.5, 'Made Spotify playlist and studied. Very chill evening.',                                                             DATE_SUB(NOW(),INTERVAL 16 DAY), DATE_SUB(NOW(),INTERVAL 16 DAY)),
(21, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), 9.0, 'Full math past paper. 3 pomodoros. Hard but satisfying. Best study day this month.',                                 DATE_SUB(NOW(),INTERVAL 15 DAY), DATE_SUB(NOW(),INTERVAL 15 DAY)),
(22, 1, DATE_SUB(CURDATE(),INTERVAL 14 DAY), 4.5, 'Was overthinking at night. Hard to sleep. But studied in the day at least.',                                         DATE_SUB(NOW(),INTERVAL 14 DAY), DATE_SUB(NOW(),INTERVAL 14 DAY)),
(23, 1, DATE_SUB(CURDATE(),INTERVAL 13 DAY), 7.0, 'Evening walk with Sailesh dai. Good conversation. Felt recharged.',                                                  DATE_SUB(NOW(),INTERVAL 13 DAY), DATE_SUB(NOW(),INTERVAL 13 DAY)),
(24, 1, DATE_SUB(CURDATE(),INTERVAL 12 DAY), 8.0, 'IOE mock test done. Results were decent. Fixed sleep plan — sleeping by 11.',                                        DATE_SUB(NOW(),INTERVAL 12 DAY), DATE_SUB(NOW(),INTERVAL 12 DAY)),
(25, 1, DATE_SUB(CURDATE(),INTERVAL 11 DAY), 6.0, 'Slept by 11 actually! Small win.',                                                                                  DATE_SUB(NOW(),INTERVAL 11 DAY), DATE_SUB(NOW(),INTERVAL 11 DAY)),
(26, 1, DATE_SUB(CURDATE(),INTERVAL 10 DAY), 7.5, 'Probability revision done. Cleaned phone. Productive but relaxed day.',                                              DATE_SUB(NOW(),INTERVAL 10 DAY), DATE_SUB(NOW(),INTERVAL 10 DAY)),
(27, 1, DATE_SUB(CURDATE(),INTERVAL 9 DAY),  6.0, 'Deleted 4GB from phone. Started Maharani again. Good evening.',                                                    DATE_SUB(NOW(),INTERVAL 9 DAY),  DATE_SUB(NOW(),INTERVAL 9 DAY)),
(28, 1, DATE_SUB(CURDATE(),INTERVAL 8 DAY),  3.0, 'Worst day in 2 weeks. Headache. Didn''t study at all. Just rested.',                                               DATE_SUB(NOW(),INTERVAL 8 DAY),  DATE_SUB(NOW(),INTERVAL 8 DAY)),
(29, 1, DATE_SUB(CURDATE(),INTERVAL 7 DAY),  8.5, 'Back on track. Two pomodoros for revision sheet. Feeling motivated again.',                                          DATE_SUB(NOW(),INTERVAL 7 DAY),  DATE_SUB(NOW(),INTERVAL 7 DAY)),
(30, 1, DATE_SUB(CURDATE(),INTERVAL 6 DAY),  6.5, 'Normal Wednesday. Went to prep class. Had sel roti at home — good.',                                                DATE_SUB(NOW(),INTERVAL 6 DAY),  DATE_SUB(NOW(),INTERVAL 6 DAY)),
(31, 1, DATE_SUB(CURDATE(),INTERVAL 5 DAY),  4.0, 'Forgot CS assignment. Felt a bit stressed. Will submit tomorrow.',                                                   DATE_SUB(NOW(),INTERVAL 5 DAY),  DATE_SUB(NOW(),INTERVAL 5 DAY)),
(32, 1, DATE_SUB(CURDATE(),INTERVAL 4 DAY),  7.5, 'Read Maharani for an hour before bed. That quote hit hard. Good night.',                                            DATE_SUB(NOW(),INTERVAL 4 DAY),  DATE_SUB(NOW(),INTERVAL 4 DAY)),
(33, 1, DATE_SUB(CURDATE(),INTERVAL 3 DAY),  5.5, 'Okay day. Missed the email to IOE center. Added as overdue. No big deal.',                                          DATE_SUB(NOW(),INTERVAL 3 DAY),  DATE_SUB(NOW(),INTERVAL 3 DAY)),
(34, 1, DATE_SUB(CURDATE(),INTERVAL 2 DAY),  7.0, 'Wrote in diary late at night. Feeling more okay about the future. One day at a time.',                              DATE_SUB(NOW(),INTERVAL 2 DAY),  DATE_SUB(NOW(),INTERVAL 2 DAY)),
(35, 1, DATE_SUB(CURDATE(),INTERVAL 1 DAY),  8.0, 'Good study session yesterday. Messaged Pratik. Group study is set. Feeling ready.',                                 DATE_SUB(NOW(),INTERVAL 1 DAY),  DATE_SUB(NOW(),INTERVAL 1 DAY));

COMMIT;


INSERT INTO `pomodoro_sessions` (`id`,`user_id`,`task_id`,`task_title`,`duration_min`,`elapsed_sec`,`completed`,`session_date`,`started_at`,`ended_at`,`created_at`,`timer_type`) VALUES

(20, 1, 3,  'Chemistry assignment — redox reactions',  25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 34 DAY), DATE_SUB(NOW(),INTERVAL 34 DAY)+INTERVAL '13:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 34 DAY)+INTERVAL '13:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 34 DAY)+INTERVAL '13:25:00' HOUR_SECOND, 'pomodoro'),
(21, 1, 7,  'Make flashcards for organic chemistry',   25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 31 DAY), DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '15:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '15:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '15:25:00' HOUR_SECOND, 'pomodoro'),
(22, 1, 7,  'Make flashcards for organic chemistry',   25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 31 DAY), DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '15:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '15:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 31 DAY)+INTERVAL '15:55:00' HOUR_SECOND, 'pomodoro'),
(23, 1, 11, 'Revise wave optics',                      25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 27 DAY), DATE_SUB(NOW(),INTERVAL 27 DAY)+INTERVAL '14:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 27 DAY)+INTERVAL '14:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 27 DAY)+INTERVAL '14:55:00' HOUR_SECOND, 'pomodoro'),
(24, 1, 13, 'Prepare for Biology practical test',      25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 25 DAY), DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '08:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '08:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '08:55:00' HOUR_SECOND, 'pomodoro'),
(25, 1, 13, 'Prepare for Biology practical test',      25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 25 DAY), DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '09:05:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '09:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 25 DAY)+INTERVAL '09:30:00' HOUR_SECOND, 'pomodoro'),
(26, 1, 17, 'Practice vector problems from past papers', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 21 DAY), DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '09:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '09:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '09:55:00' HOUR_SECOND, 'pomodoro'),
(27, 1, 17, 'Practice vector problems from past papers', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 21 DAY), DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '10:05:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '10:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '10:30:00' HOUR_SECOND, 'pomodoro'),
(28, 1, 21, 'Chemistry model test — prep',             25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 17 DAY), DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '08:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '08:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '08:25:00' HOUR_SECOND, 'pomodoro'),
(29, 1, 23, 'Do math past paper 2079 full set',        25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '11:35:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '12:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '12:00:00' HOUR_SECOND, 'pomodoro'),
(30, 1, 23, 'Do math past paper 2079 full set',        25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '12:10:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '12:35:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '12:35:00' HOUR_SECOND, 'pomodoro'),
(31, 1, 24, 'Read notes on electromagnetic induction', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 14 DAY), DATE_SUB(NOW(),INTERVAL 14 DAY)+INTERVAL '14:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 14 DAY)+INTERVAL '14:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 14 DAY)+INTERVAL '14:55:00' HOUR_SECOND, 'pomodoro'),
(32, 1, 26, 'Mock test — IOE entrance format',         25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 12 DAY), DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '09:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '09:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '09:55:00' HOUR_SECOND, 'pomodoro'),
(33, 1, 26, 'Mock test — IOE entrance format',         25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 12 DAY), DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '10:05:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '10:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '10:30:00' HOUR_SECOND, 'pomodoro'),
(34, 1, 28, 'Revise Probability — combinations',       25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 10 DAY), DATE_SUB(NOW(),INTERVAL 10 DAY)+INTERVAL '15:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 10 DAY)+INTERVAL '15:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 10 DAY)+INTERVAL '15:55:00' HOUR_SECOND, 'pomodoro'),
(35, 1, 30, 'Make revision sheet for Chapter 1-5 Physics', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 7 DAY), DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '17:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '17:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '17:25:00' HOUR_SECOND, 'pomodoro'),
(36, 1, 30, 'Make revision sheet for Chapter 1-5 Physics', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 7 DAY), DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '17:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '17:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '17:55:00' HOUR_SECOND, 'pomodoro'),
(37, 1, 32, 'Revise Complex Numbers chapter',          25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 3 DAY),  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '10:00:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '10:25:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '10:25:00' HOUR_SECOND,  'pomodoro'),
(38, 1, 32, 'Revise Complex Numbers chapter',          25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 3 DAY),  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '10:30:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '10:55:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '10:55:00' HOUR_SECOND,  'pomodoro'),
(39, 1, 40, 'Revise Electrochemistry — cell potential stuff', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 2 DAY), DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '15:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '15:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '15:25:00' HOUR_SECOND, 'pomodoro'),
(40, 1, 40, 'Revise Electrochemistry — cell potential stuff', 25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 2 DAY), DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '15:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '15:55:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '15:55:00' HOUR_SECOND, 'pomodoro'),
(41, 1, 39, 'Make a rough schedule for NEB prep',      25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 1 DAY),  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '11:00:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '11:25:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '11:25:00' HOUR_SECOND,  'pomodoro'),
(42, 1, 39, 'Make a rough schedule for NEB prep',      25, 1500, 1, DATE_SUB(CURDATE(),INTERVAL 1 DAY),  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '11:35:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '12:00:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '12:00:00' HOUR_SECOND,  'pomodoro'),
(43, 1, 9,  'Solve 10 integration problems',           0, 5400, 1, DATE_SUB(CURDATE(),INTERVAL 29 DAY), DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '11:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '12:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 29 DAY)+INTERVAL '12:30:00' HOUR_SECOND, 'stopwatch'),
(44, 1, 21, 'Chemistry model test — prep',             0, 4800, 1, DATE_SUB(CURDATE(),INTERVAL 17 DAY), DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '08:30:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '09:50:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 17 DAY)+INTERVAL '09:50:00' HOUR_SECOND, 'stopwatch'),
(45, 1, 23, 'Do math past paper 2079 full set',        0, 7200, 1, DATE_SUB(CURDATE(),INTERVAL 15 DAY), DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '13:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '15:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 15 DAY)+INTERVAL '15:00:00' HOUR_SECOND, 'stopwatch'),
(46, 1, 26, 'Mock test — IOE entrance format',         0, 3600, 1, DATE_SUB(CURDATE(),INTERVAL 12 DAY), DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '11:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '12:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 12 DAY)+INTERVAL '12:00:00' HOUR_SECOND, 'stopwatch'),
(47, 1, 30, 'Make revision sheet for Chapter 1-5 Physics', 0, 5100, 1, DATE_SUB(CURDATE(),INTERVAL 7 DAY), DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '18:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '19:25:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 7 DAY)+INTERVAL '19:25:00' HOUR_SECOND, 'stopwatch'),
(48, 1, 32, 'Revise Complex Numbers chapter',          0, 4200, 1, DATE_SUB(CURDATE(),INTERVAL 3 DAY),  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '11:00:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '12:10:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 3 DAY)+INTERVAL '12:10:00' HOUR_SECOND,  'stopwatch'),
(49, 1, 40, 'Revise Electrochemistry — cell potential stuff', 0, 3900, 1, DATE_SUB(CURDATE(),INTERVAL 2 DAY), DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '16:00:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '17:05:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 2 DAY)+INTERVAL '17:05:00' HOUR_SECOND, 'stopwatch'),
(50, 1, 39, 'Make a rough schedule for NEB prep',      0, 2700, 1, DATE_SUB(CURDATE(),INTERVAL 1 DAY),  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '12:15:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '13:00:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 1 DAY)+INTERVAL '13:00:00' HOUR_SECOND,  'stopwatch'),
(51, 1, NULL, 'Free study session',                    0, 6300, 1, DATE_SUB(CURDATE(),INTERVAL 5 DAY),  DATE_SUB(NOW(),INTERVAL 5 DAY)+INTERVAL '14:00:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 5 DAY)+INTERVAL '15:45:00' HOUR_SECOND,  DATE_SUB(NOW(),INTERVAL 5 DAY)+INTERVAL '15:45:00' HOUR_SECOND,  'stopwatch'),
(52, 1, 17, 'Practice vector problems from past papers', 0, 4500, 1, DATE_SUB(CURDATE(),INTERVAL 21 DAY), DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '10:35:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '11:50:00' HOUR_SECOND, DATE_SUB(NOW(),INTERVAL 21 DAY)+INTERVAL '11:50:00' HOUR_SECOND, 'stopwatch');

