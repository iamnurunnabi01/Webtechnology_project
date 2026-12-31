CREATE DATABASE IF NOT EXISTS medicare CHARACTER SET utf8mb4;
USE medicare;

CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL);
CREATE TABLE doctors (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(80) NOT NULL,
  specialization VARCHAR(40) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(100) NOT NULL UNIQUE,
  available_days VARCHAR(30) NOT NULL, consultation_fee DECIMAL(8,2) NOT NULL, status VARCHAR(10) NOT NULL) AUTO_INCREMENT=201;
CREATE TABLE patients (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(80) NOT NULL, age INT NOT NULL,
  gender VARCHAR(10) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(100), address VARCHAR(150)) AUTO_INCREMENT=1001;
CREATE TABLE appointments (id INT AUTO_INCREMENT PRIMARY KEY, patient_id INT NOT NULL, doctor_id INT NOT NULL,
  appointment_date DATE NOT NULL, appointment_time TIME NOT NULL, reason VARCHAR(30) NOT NULL, status VARCHAR(10) NOT NULL,
  FOREIGN KEY (patient_id) REFERENCES patients(id), FOREIGN KEY (doctor_id) REFERENCES doctors(id)) AUTO_INCREMENT=5001;

INSERT INTO users (name, email, password) VALUES ('Admin', 'admin@medicare.test', '$2y$10$L3ec9MWckkted0YhOQk2P.JekP5oxQpwPbbT.PS9alZzLzZTSjO.i');

INSERT INTO doctors (id, full_name, specialization, phone, email, available_days, consultation_fee, status) VALUES
(201, 'Dr. Imran Chowdhury', 'Cardiology', '01700-100001', 'imran@medicare.test', 'Sun,Tue,Thu', 1200, 'Active'),
(202, 'Dr. Salma Khatun', 'Pediatrics', '01700-100002', 'salma@medicare.test', 'Mon,Wed,Sat', 900, 'Active'),
(203, 'Dr. Arif Mahmud', 'Orthopedics', '01700-100003', 'arif@medicare.test', 'Sun,Mon,Wed', 1000, 'Active'),
(204, 'Dr. Rubina Haque', 'Dermatology', '01700-100004', 'rubina@medicare.test', 'Tue,Thu,Sat', 800, 'On leave'),
(205, 'Dr. Nasir Uddin', 'General Medicine', '01700-100005', 'nasir@medicare.test', 'Sun,Mon,Tue,Wed,Thu', 600, 'Active');

INSERT INTO patients (id, full_name, age, gender, phone, email, address) VALUES
(1001, 'Rahim Uddin', 42, 'Male', '01711-000001', 'rahim@example.com', 'Dhanmondi, Dhaka'),
(1002, 'Sultana Akter', 34, 'Female', '01811-000002', 'sultana@example.com', 'Uttara, Dhaka'),
(1003, 'Karim Hossain', 51, 'Male', '01911-000003', 'karim@example.com', 'Mirpur, Dhaka'),
(1004, 'Nusrat Jahan', 25, 'Female', '01611-000004', 'nusrat@example.com', 'Banani, Dhaka'),
(1005, 'Tanvir Ahmed', 58, 'Male', '01511-000005', 'tanvir@example.com', 'Gulshan, Dhaka'),
(1006, 'Farhana Islam', 37, 'Female', '01311-000006', 'farhana@example.com', 'Mohammadpur, Dhaka'),
(1007, 'Mizanur Rahman', 68, 'Male', '01411-000007', 'mizan@example.com', 'Motijheel, Dhaka'),
(1008, 'Ayesha Siddiqua', 29, 'Female', '01711-000008', 'ayesha@example.com', 'Bashundhara, Dhaka');

INSERT INTO appointments (id, patient_id, doctor_id, appointment_date, appointment_time, reason, status) VALUES
(5001, 1001, 201, '2026-12-10', '09:00', 'Follow-up visit', 'Confirmed'),
(5002, 1002, 202, '2026-12-10', '09:30', 'General check-up', 'Pending'),
(5003, 1003, 203, '2026-12-10', '10:30', 'Consultation', 'Completed'),
(5004, 1004, 205, '2026-12-10', '11:00', 'Consultation', 'Pending'),
(5005, 1005, 201, '2026-12-10', '11:30', 'Follow-up visit', 'Confirmed'),
(5006, 1006, 204, '2026-12-11', '10:00', 'Consultation', 'Pending'),
(5007, 1007, 205, '2026-12-11', '12:30', 'General check-up', 'Confirmed'),
(5008, 1008, 202, '2026-12-09', '15:00', 'Consultation', 'Completed'),
(5009, 1002, 203, '2026-12-08', '16:30', 'Consultation', 'Cancelled'),
(5010, 1003, 201, '2026-12-12', '09:30', 'Follow-up visit', 'Pending');

CREATE TABLE IF NOT EXISTS settings (id INT PRIMARY KEY, hospital_name VARCHAR(80) NOT NULL,
  phone VARCHAR(20) NOT NULL, email VARCHAR(100) NOT NULL, address VARCHAR(150));
INSERT IGNORE INTO settings (id, hospital_name, phone, email, address) VALUES
(1, 'MediCare Hospital', '01700-100000', 'info@medicare.test', 'Dhaka');

-- Login roles: admin, patient or doctor. linked_id is the patient or doctor id.
ALTER TABLE users ADD role VARCHAR(10) NOT NULL DEFAULT 'admin', ADD linked_id INT NULL;
