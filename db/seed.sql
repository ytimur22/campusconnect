-- ============================================================
-- CampusConnect — sample data
-- Every student's password is: password123
-- ============================================================
USE campusconnect;

SET @pw := '$2y$12$Xf6rQWgcEFo5d.186DRzLeugOV756RpSXzUGy.d0zVcrc4eHfw81C';

-- ---------------- Categories ----------------
INSERT INTO category (name, description) VALUES
('Technology', 'Software, hardware, robotics and tech clubs'),
('Arts',       'Music, theatre, painting and creative arts'),
('Sports',     'Athletics, team sports and outdoor activities'),
('Academic',   'Departmental and study-oriented clubs'),
('Social',     'Community, culture and networking'),
('Business',   'Entrepreneurship, finance and career');

-- ---------------- Venues ----------------
INSERT INTO venue (name, building, capacity) VALUES
('Main Auditorium',   'Science Building A', 300),
('Seminar Room 101',  'Engineering Hall',    60),
('Sports Hall',       'Athletics Center',   500),
('Open Air Stage',    'Central Campus',     400),
('Lab 204',           'CS Building',         40),
('Conference Room B', 'Business School',     80);

-- ---------------- Students (20) ----------------
INSERT INTO student (full_name, email, password_hash, major, year) VALUES
('Yusuf Osman Timur',  'yusuf@campus.edu',   @pw, 'Computer Science',     3),
('Elif Demir',         'elif@campus.edu',    @pw, 'Electrical Eng.',      2),
('Mert Kaya',          'mert@campus.edu',    @pw, 'Mechanical Eng.',      4),
('Zeynep Arslan',      'zeynep@campus.edu',  @pw, 'Psychology',           1),
('Ahmet Yilmaz',       'ahmet@campus.edu',   @pw, 'Business Admin.',      3),
('Selin Aydin',        'selin@campus.edu',   @pw, 'Computer Science',     2),
('Can Ozturk',         'can@campus.edu',     @pw, 'Physics',              4),
('Derya Sahin',        'derya@campus.edu',   @pw, 'Fine Arts',            2),
('Burak Celik',        'burak@campus.edu',   @pw, 'Computer Science',     1),
('Aylin Koc',          'aylin@campus.edu',   @pw, 'Economics',            3),
('Emre Dogan',         'emre@campus.edu',    @pw, 'Civil Eng.',           4),
('Naz Yildiz',         'naz@campus.edu',     @pw, 'Molecular Biology',    2),
('Kerem Aksoy',        'kerem@campus.edu',   @pw, 'Computer Science',     3),
('Irem Polat',         'irem@campus.edu',    @pw, 'Industrial Eng.',      1),
('Baris Tekin',        'baris@campus.edu',   @pw, 'Mathematics',          4),
('Ece Kurt',           'ece@campus.edu',     @pw, 'Architecture',         2),
('Onur Aslan',         'onur@campus.edu',    @pw, 'Business Admin.',      3),
('Melis Erdogan',      'melis@campus.edu',   @pw, 'Law',                  2),
('Deniz Yalcin',       'deniz@campus.edu',   @pw, 'Computer Science',     4),
('Cansu Acar',         'cansu@campus.edu',   @pw, 'Sociology',            1);

-- ---------------- Clubs (10) ----------------
INSERT INTO club (name, description, category_id, founded_date) VALUES
('Coding Club',        'Hackathons, workshops and competitive programming.',          1, '2018-09-01'),
('Robotics Society',   'Building robots and competing in national contests.',          1, '2016-03-12'),
('Drama Club',         'Stage plays, improv nights and acting workshops.',             2, '2015-10-05'),
('Music Society',      'Bands, jam sessions and campus concerts.',                     2, '2014-02-20'),
('Basketball Team',    'Inter-faculty basketball league and training.',                3, '2012-11-11'),
('Photography Club',   'Photo walks, exhibitions and editing workshops.',              2, '2019-04-18'),
('Entrepreneurship Hub','Startup pitches, mentorship and networking.',                 6, '2017-09-25'),
('Debate Society',     'Public speaking and competitive debate.',                      4, '2013-01-30'),
('AI Research Group',  'Reading groups and applied ML projects.',                      1, '2020-09-10'),
('Volunteers Network', 'Community service and social responsibility projects.',        5, '2016-05-14'),
('Chess Club',         'Casual and competitive chess for all levels.',                 4, '2024-09-01'),
('Finance & Investing','Stock pitches, markets talk and personal finance.',            6, '2025-02-01');

-- ---------------- Memberships ----------------
-- Each club has at least one organizer.
INSERT INTO membership (student_id, club_id, role, joined_at) VALUES
-- Coding Club (1)
(1, 1, 'organizer', '2023-09-15'),
(6, 1, 'member',    '2023-10-01'),
(9, 1, 'member',    '2024-02-10'),
(13,1, 'member',    '2023-11-20'),
(19,1, 'member',    '2024-01-05'),
-- Robotics Society (2)
(3, 2, 'organizer', '2022-09-10'),
(2, 2, 'member',    '2023-03-01'),
(11,2, 'member',    '2023-09-21'),
(13,2, 'member',    '2024-02-15'),
-- Drama Club (3)
(8, 3, 'organizer', '2022-10-01'),
(4, 3, 'member',    '2024-09-10'),
(18,3, 'member',    '2023-10-12'),
(20,3, 'member',    '2024-09-15'),
-- Music Society (4)
(8, 4, 'organizer', '2022-02-01'),
(7, 4, 'member',    '2023-05-10'),
(16,4, 'member',    '2023-09-09'),
(10,4, 'member',    '2024-03-03'),
-- Basketball Team (5)
(5, 5, 'organizer', '2021-11-11'),
(3, 5, 'member',    '2022-12-01'),
(11,5, 'member',    '2023-01-15'),
(17,5, 'member',    '2023-10-10'),
-- Photography Club (6)
(16,6, 'organizer', '2021-04-18'),
(8, 6, 'member',    '2022-05-20'),
(4, 6, 'member',    '2024-09-12'),
-- Entrepreneurship Hub (7)
(5, 7, 'organizer', '2021-09-25'),
(10,7, 'member',    '2022-10-01'),
(17,7, 'member',    '2023-02-14'),
(15,7, 'member',    '2023-11-30'),
-- Debate Society (8)
(18,8, 'organizer', '2022-01-30'),
(15,8, 'member',    '2023-03-22'),
(20,8, 'member',    '2024-09-18'),
-- AI Research Group (9)
(1, 9, 'organizer', '2023-09-10'),
(13,9, 'member',    '2023-10-15'),
(19,9, 'member',    '2024-01-20'),
(6, 9, 'member',    '2024-02-01'),
(12,9, 'member',    '2024-03-10'),
-- Volunteers Network (10)
(20,10,'organizer', '2022-05-14'),
(4, 10,'member',    '2024-09-20'),
(12,10,'member',    '2023-06-01'),
(14,10,'member',    '2024-02-22'),
-- Chess Club (11) — newly founded, no events yet
(15,11,'organizer', '2024-09-01'),
(7, 11,'member',    '2024-10-05'),
(14,11,'member',    '2024-11-12'),
-- Finance & Investing (12) — newly founded, no events yet
(10,12,'organizer', '2025-02-01'),
(5, 12,'member',    '2025-02-10'),
(17,12,'member',    '2025-03-01');

-- ---------------- Events (18) ----------------
-- Mix of past (for 'attended'/'completed') and upcoming events.
INSERT INTO event (club_id, venue_id, category_id, title, description, event_date, start_time, capacity, status) VALUES
(1, 5, 1, 'Intro to Git & GitHub',        'Hands-on version control workshop for beginners.', '2026-03-10', '14:00:00', 40, 'completed'),
(1, 2, 1, 'Spring Hackathon 2026',        '24-hour hackathon with prizes.',                   '2026-07-05', '09:00:00', 60, 'scheduled'),
(1, 5, 1, 'Competitive Programming 101',  'Algorithms and problem solving session.',          '2026-06-25', '16:00:00', 40, 'scheduled'),
(2, 2, 1, 'Build Your First Robot',       'Arduino-based robotics workshop.',                 '2026-04-02', '13:00:00', 30, 'completed'),
(2, 1, 1, 'Robotics Demo Day',            'Showcase of student robotics projects.',           '2026-07-12', '11:00:00', 200,'scheduled'),
(3, 1, 2, 'Improv Night',                 'Open improv comedy night, all welcome.',           '2026-05-20', '19:00:00', 120,'completed'),
(3, 4, 2, 'Spring Stage Play: Hamlet',    'Annual stage production.',                          '2026-06-28', '20:00:00', 300,'scheduled'),
(4, 4, 2, 'Campus Open Mic',              'Perform your music on the open air stage.',         '2026-05-30', '18:30:00', 200,'completed'),
(4, 1, 2, 'End of Year Concert',          'Live bands and student performers.',               '2026-07-15', '19:30:00', 300,'scheduled'),
(5, 3, 3, 'Inter-Faculty Tournament',     'Knockout basketball tournament.',                   '2026-06-18', '10:00:00', 300,'scheduled'),
(5, 3, 3, 'Skills Training Camp',         'Drills and conditioning for members.',              '2026-04-15', '17:00:00', 50, 'completed'),
(6, 4, 2, 'Sunset Photo Walk',            'Golden-hour photography around campus.',            '2026-06-22', '18:00:00', 30, 'scheduled'),
(6, 6, 2, 'Editing Masterclass',          'Lightroom and post-processing basics.',             '2026-03-28', '15:00:00', 40, 'completed'),
(7, 6, 6, 'Startup Pitch Night',          'Pitch your idea to mentors and investors.',         '2026-07-08', '18:00:00', 80, 'scheduled'),
(7, 6, 6, 'Resume & Career Workshop',     'Build a standout CV with industry mentors.',        '2026-04-22', '14:00:00', 80, 'completed'),
(8, 2, 4, 'Public Speaking Bootcamp',     'Overcome stage fright and structure arguments.',    '2026-06-30', '13:00:00', 60, 'scheduled'),
(9, 5, 1, 'Intro to Machine Learning',    'From linear regression to neural nets.',            '2026-06-26', '15:00:00', 40, 'scheduled'),
(10,4, 5, 'Campus Clean-Up Day',          'Volunteer to keep our campus green.',               '2026-05-12', '09:00:00', 150,'completed');

-- ---------------- Registrations ----------------
-- Past events get 'attended', upcoming get 'registered'; one cancellation.
INSERT INTO registration (student_id, event_id, status) VALUES
-- Event 1 (Intro to Git, completed)
(6,1,'attended'),(9,1,'attended'),(13,1,'attended'),(19,1,'attended'),(2,1,'attended'),(11,1,'registered'),
-- Event 2 (Hackathon, upcoming)
(1,2,'registered'),(6,2,'registered'),(9,2,'registered'),(13,2,'registered'),(19,2,'registered'),(12,2,'registered'),(3,2,'registered'),
-- Event 3 (CP 101, upcoming)
(6,3,'registered'),(9,3,'registered'),(13,3,'registered'),(1,3,'registered'),
-- Event 4 (Build a Robot, completed)
(2,4,'attended'),(11,4,'attended'),(13,4,'attended'),(3,4,'attended'),
-- Event 5 (Robotics Demo Day, upcoming)
(2,5,'registered'),(11,5,'registered'),(13,5,'registered'),(1,5,'registered'),(6,5,'registered'),
-- Event 6 (Improv Night, completed)
(4,6,'attended'),(18,6,'attended'),(20,6,'attended'),(8,6,'attended'),(7,6,'attended'),
-- Event 7 (Hamlet, upcoming)
(4,7,'registered'),(18,7,'registered'),(20,7,'registered'),(16,7,'registered'),(10,7,'registered'),(15,7,'registered'),
-- Event 8 (Open Mic, completed)
(7,8,'attended'),(16,8,'attended'),(10,8,'attended'),(8,8,'attended'),(4,8,'cancelled'),
-- Event 9 (End of Year Concert, upcoming)
(7,9,'registered'),(16,9,'registered'),(10,9,'registered'),(8,9,'registered'),(20,9,'registered'),(4,9,'registered'),(18,9,'registered'),
-- Event 10 (Basketball Tournament, upcoming)
(5,10,'registered'),(3,10,'registered'),(11,10,'registered'),(17,10,'registered'),
-- Event 11 (Training Camp, completed)
(3,11,'attended'),(11,11,'attended'),(17,11,'attended'),(5,11,'attended'),
-- Event 12 (Photo Walk, upcoming)
(16,12,'registered'),(8,12,'registered'),(4,12,'registered'),
-- Event 13 (Editing Masterclass, completed)
(16,13,'attended'),(8,13,'attended'),(4,13,'attended'),
-- Event 14 (Startup Pitch, upcoming)
(5,14,'registered'),(10,14,'registered'),(17,14,'registered'),(15,14,'registered'),(1,14,'registered'),
-- Event 15 (Resume Workshop, completed)
(5,15,'attended'),(10,15,'attended'),(17,15,'attended'),(15,15,'attended'),
-- Event 16 (Public Speaking, upcoming)
(18,16,'registered'),(15,16,'registered'),(20,16,'registered'),
-- Event 17 (Intro to ML, upcoming)
(1,17,'registered'),(13,17,'registered'),(19,17,'registered'),(6,17,'registered'),(12,17,'registered'),
-- Event 18 (Clean-Up Day, completed)
(20,18,'attended'),(4,18,'attended'),(12,18,'attended'),(14,18,'attended');

-- ---------------- Announcements ----------------
INSERT INTO announcement (club_id, title, body) VALUES
(1, 'Hackathon registration is open!', 'Sign up now for the Spring Hackathon 2026. Teams of up to 4.'),
(1, 'Weekly sessions resume', 'Our competitive programming sessions are back every Thursday.'),
(2, 'New robotics kits arrived', 'We received 10 new Arduino kits — first come first served.'),
(3, 'Auditions for Hamlet', 'Auditions next week. Sign up at the Drama Club desk.'),
(4, 'Looking for a drummer', 'Our campus band needs a drummer for the End of Year Concert.'),
(7, 'Mentor office hours', 'Book a 1:1 with our startup mentors before Pitch Night.'),
(9, 'ML reading group', 'This month we are reading the Transformers paper. Join us!'),
(10,'Volunteers needed', 'Campus Clean-Up Day needs 50 more volunteers.');
