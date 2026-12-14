CREATE DATABASE IF NOT EXISTS event_registration CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_registration;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','user') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_users_role(role)
) ENGINE=InnoDB;
CREATE TABLE events (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 event_name VARCHAR(160) NOT NULL,
 description TEXT NOT NULL,
 event_date DATE NOT NULL,
 event_time TIME NOT NULL,
 location VARCHAR(180) NOT NULL,
 max_participants INT UNSIGNED NOT NULL,
 registration_deadline DATE NOT NULL,
 status ENUM('Open','Closed') NOT NULL DEFAULT 'Open',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_events_date_status(event_date,status)
) ENGINE=InnoDB;
CREATE TABLE registrations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 event_id INT UNSIGNED NOT NULL,
 registration_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 status ENUM('Pending','Approved','Rejected','Cancelled') NOT NULL DEFAULT 'Pending',
 UNIQUE KEY uq_user_event(user_id,event_id),
 INDEX idx_registrations_event_status(event_id,status),
 INDEX idx_registrations_user(user_id),
 CONSTRAINT fk_registrations_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_registrations_event FOREIGN KEY(event_id) REFERENCES events(id) ON DELETE CASCADE
) ENGINE=InnoDB;
-- Starter credentials: admin@school.local / Admin123!
-- Change the password after the first login.
INSERT INTO users(full_name,email,password,role) VALUES('System Administrator','admin@school.local','$2b$10$kNjK7wv4CW3MKeSs4hdsm.OlH9xMiureefvnGqbqfmRt93Sf0omNO','admin');
INSERT INTO events(event_name,description,event_date,event_time,location,max_participants,registration_deadline,status) VALUES
('Student Leadership Seminar','A practical seminar on communication, teamwork, and student leadership.','2027-03-20','09:00:00','Main Auditorium',120,'2027-03-15','Open'),
('Science and Innovation Fair','Showcase student projects and explore ideas in science and technology.','2027-04-10','10:00:00','School Gymnasium',200,'2027-04-03','Open'),
('Career Planning Workshop','A guided workshop on career pathways, resumes, and interview preparation.','2027-05-05','13:30:00','Learning Center, Room 2',60,'2027-04-28','Open');
