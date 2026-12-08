USE focusflow;

INSERT INTO users (name, email, password_hash)
VALUES ('Demo Student', 'demo@example.com', '$2y$10$GIN2T.o3Inyo.n2NCX06CO6m7xOZMsPCPg2aTWqr/.9uP77Gz7hTW');
SET @uid = LAST_INSERT_ID();

INSERT INTO courses (user_id, name, code, semester) VALUES (@uid, 'Data Structures', 'CSE 201', 'Fall 2026');
SET @c1 = LAST_INSERT_ID();
INSERT INTO courses (user_id, name, code, semester) VALUES (@uid, 'Database Systems', 'CSE 305', 'Fall 2026');
SET @c2 = LAST_INSERT_ID();
INSERT INTO courses (user_id, name, code, semester) VALUES (@uid, 'Numerical Analysis', 'MAT 311', 'Fall 2026');
SET @c3 = LAST_INSERT_ID();

INSERT INTO tasks (user_id, course_id, title, description, type, priority, deadline, is_completed) VALUES
(@uid, @c1, 'Linked list assignment',   'Implement insert, delete and reverse.',            'assignment', 'high',   TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY),  '23:59:00'), 0),
(@uid, @c2, 'ER diagram submission',    'Draw the ER diagram for the library system.',      'assignment', 'medium', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 3 DAY),  '18:00:00'), 0),
(@uid, @c3, 'Midterm exam',             'Chapters 1 to 5: root finding and interpolation.', 'exam',       'high',   TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 6 DAY),  '10:00:00'), 0),
(@uid, @c1, 'Quiz 2: Stacks and queues','',                                                  'exam',       'medium', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 9 DAY),  '09:00:00'), 0),
(@uid, @c2, 'SQL practice sheet',       'Joins and subqueries, 15 questions.',              'assignment', 'low',    TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 12 DAY), '23:59:00'), 0),
(@uid, @c3, 'Lab report: Newton method','Include the convergence table.',                   'assignment', 'medium', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 15 DAY), '17:00:00'), 0),
(@uid, @c1, 'Read chapter 4: Trees',    '',                                                  'other',      'low',    TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 20 DAY), '12:00:00'), 0),
(@uid, @c2, 'Normalization worksheet',  '',                                                  'assignment', 'medium', TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY),  '23:59:00'), 0),
(@uid, @c1, 'Big-O worksheet',          '',                                                  'assignment', 'low',    TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY),  '23:59:00'), 1),
(@uid, @c3, 'Bisection method homework','',                                                  'assignment', 'medium', TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY),  '23:59:00'), 1),
(@uid, @c2, 'Install MySQL and XAMPP',  '',                                                  'other',      'low',    TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 9 DAY),  '12:00:00'), 1);

INSERT INTO study_sessions (user_id, course_id, topic, start_time, end_time, status, actual_minutes) VALUES
(@uid, @c1, 'Linked list practice',   TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '18:00:00'), TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '19:30:00'), 'completed', 90),
(@uid, @c2, 'ER diagram drafting',    TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '16:00:00'), TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '17:00:00'), 'completed', 60),
(@uid, @c3, 'Root finding revision',  TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 3 DAY), '20:00:00'), TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 3 DAY), '22:00:00'), 'completed', 105),
(@uid, @c1, 'Stacks and queues',      TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '10:00:00'), TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 5 DAY), '11:30:00'), 'completed', 80),
(@uid, @c2, 'SQL joins',              TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:30:00'), 'planned', NULL),
(@uid, @c3, 'Interpolation problems', TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 2 DAY), '15:00:00'), TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 2 DAY), '17:00:00'), 'planned', NULL);

INSERT INTO notes (user_id, course_id, title, content, resource_url) VALUES
(@uid, @c1, 'Tree traversal cheat sheet', 'Inorder: left, node, right.\nPreorder: node, left, right.\nPostorder: left, right, node.', 'https://visualgo.net/en/bst'),
(@uid, @c2, 'Normal forms in one minute', '1NF: no repeating groups.\n2NF: no partial dependencies.\n3NF: no transitive dependencies.', NULL);

INSERT INTO study_goals (user_id, title, target_hours, period_start, period_end, is_achieved) VALUES
(@uid, 'Weekly study goal', 8.00, DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 6 DAY), 0),
(@uid, 'Midterm prep',      20.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 DAY), 0);
