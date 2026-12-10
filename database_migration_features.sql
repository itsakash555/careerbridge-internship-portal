-- Back up your database first. Run this SQL ONCE only.
ALTER TABLE users ADD COLUMN cv_file VARCHAR(255) NULL AFTER bio;
ALTER TABLE internships MODIFY status ENUM('pending','approved','rejected','closed','active') NOT NULL DEFAULT 'pending';
UPDATE internships SET status='approved' WHERE status='active';
