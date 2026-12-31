-- Only for a database that was imported before the Settings page was added
USE medicare;

CREATE TABLE IF NOT EXISTS settings (id INT PRIMARY KEY, hospital_name VARCHAR(80) NOT NULL,
  phone VARCHAR(20) NOT NULL, email VARCHAR(100) NOT NULL, address VARCHAR(150));
INSERT IGNORE INTO settings (id, hospital_name, phone, email, address) VALUES
(1, 'MediCare Hospital', '01700-100000', 'info@medicare.test', 'Dhaka');
