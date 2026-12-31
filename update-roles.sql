-- Import once if the database was made before the Sign up page was added
USE medicare;
ALTER TABLE users ADD role VARCHAR(10) NOT NULL DEFAULT 'admin', ADD linked_id INT NULL;
