-- Cokaliong Online Booking System Database Schema
-- Surigao–Cebu Route
-- Date: 2026-05-28

CREATE DATABASE IF NOT EXISTS cokaliong_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cokaliong_booking;

-- ============================================
-- 1. PASSENGERS TABLE
-- ============================================
CREATE TABLE passengers (
    passenger_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(50) NOT NULL,
    province VARCHAR(50) NOT NULL,
    date_registered DATE NOT NULL DEFAULT (CURDATE())
);

INSERT INTO passengers (first_name, last_name, contact_number, email, address, city, province, date_registered) VALUES
('Juan', 'Dela Cruz', '09171234567', 'juan.delacruz@email.com', '123 Mabini St', 'Surigao', 'Surigao del Norte', '2026-01-15'),
('Maria', 'Clara', '09182345678', 'maria.clara@email.com', '456 Rizal Ave', 'Surigao', 'Surigao del Norte', '2026-01-20'),
('Pedro', 'Penduko', '09193456789', 'pedro.penduko@email.com', '789 Bonifacio St', 'Cebu', 'Cebu', '2026-02-05'),
('Ana', 'Santos', '09204567890', 'ana.santos@email.com', '101 Luna St', 'Cebu', 'Cebu', '2026-02-10'),
('Jose', 'Rizal', '09215678901', 'jose.rizal@email.com', '202 Aguinaldo St', 'Surigao', 'Surigao del Norte', '2026-02-15'),
('Gabriela', 'Silang', '09226789012', 'gabriela.silang@email.com', '303 Mabini Ave', 'Butuan', 'Agusan del Norte', '2026-03-01'),
('Andres', 'Bonifacio', '09237890123', 'andres.bonifacio@email.com', '404 Rizal St', 'Cebu', 'Cebu', '2026-03-05'),
('Melchora', 'Aquino', '09248901234', 'melchora.aquino@email.com', '505 Bonifacio Ave', 'Surigao', 'Surigao del Norte', '2026-03-10'),
('Emilio', 'Aguinaldo', '09259012345', 'emilio.aguinaldo@email.com', '606 Mabini St', 'Davao', 'Davao del Sur', '2026-03-15'),
('Apolinario', 'Mabini', '09260123456', 'apolinario.mabini@email.com', '707 Luna Ave', 'Cebu', 'Cebu', '2026-03-20'),
('Gregoria', 'de Jesus', '09271234567', 'gregoria.dejesus@email.com', '808 Aguinaldo St', 'Surigao', 'Surigao del Norte', '2026-04-01'),
('Antonio', 'Luna', '09282345678', 'antonio.luna@email.com', '909 Rizal Ave', 'Cebu', 'Cebu', '2026-04-05');

-- ============================================
-- 2. VESSELS TABLE
-- ============================================
CREATE TABLE vessels (
    vessel_id INT AUTO_INCREMENT PRIMARY KEY,
    vessel_name VARCHAR(100) NOT NULL,
    capacity INT NOT NULL,
    vessel_type VARCHAR(50) NOT NULL,
    status ENUM('Active','Maintenance','Inactive') NOT NULL DEFAULT 'Active'
);

INSERT INTO vessels (vessel_name, capacity, vessel_type, status) VALUES
('M/V Filipinas Cebu', 800, 'Passenger RORO', 'Active'),
('M/V Filipinas Surigao', 750, 'Passenger RORO', 'Active'),
('M/V Filipinas Davao', 600, 'Passenger RORO', 'Active'),
('M/V Filipinas Butuan', 450, 'Passenger RORO', 'Active'),
('M/V Filipinas Iligan', 550, 'Passenger RORO', 'Active'),
('M/V Filipinas Ozamis', 400, 'Passenger RORO', 'Maintenance'),
('M/V Filipinas Masbate', 650, 'Passenger RORO', 'Active'),
('M/V Filipinas Iloilo', 700, 'Passenger RORO', 'Active'),
('M/V Filipinas Bohol', 500, 'Passenger RORO', 'Active'),
('M/V Filipinas Leyte', 480, 'Passenger RORO', 'Active'),
('M/V Filipinas Cagayan', 720, 'Passenger RORO', 'Active'),
('M/V Filipinas Nasipit', 380, 'Passenger RORO', 'Inactive');

-- ============================================
-- 3. ACCOMMODATIONS TABLE
-- ============================================
CREATE TABLE accommodations (
    accommodation_id INT AUTO_INCREMENT PRIMARY KEY,
    accommodation_type VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    capacity_per_room INT NOT NULL DEFAULT 1
);

INSERT INTO accommodations (accommodation_type, price, description, capacity_per_room) VALUES
('Economy', 450.00, 'Standard reclining seat with shared restroom access', 1),
('Tourist', 750.00, 'Comfortable seat with personal TV and meal service', 1),
('Business Class', 1200.00, 'Spacious seat with lounge access and priority boarding', 1),
('Suite Room', 2500.00, 'Private room with double bed, TV, and en-suite bathroom', 2),
('Family Room', 3200.00, 'Large private room with 4 beds, TV, and en-suite bathroom', 4),
('VIP Suite', 5000.00, 'Luxury suite with queen bed, living area, and premium dining', 2),
('Economy Plus', 650.00, 'Upgraded economy seat with extra legroom and blanket', 1),
('Student Fare', 350.00, 'Discounted economy seat for students with valid ID', 1),
('Senior Citizen', 360.00, 'Discounted economy seat for senior citizens (20% off)', 1),
('Tourist Deluxe', 950.00, 'Premium tourist seat with window view and extra baggage', 1),
('Cabin for 2', 1800.00, 'Small private cabin with 2 single beds', 2),
('Cabin for 4', 2800.00, 'Private cabin with 2 bunk beds', 4);

-- ============================================
-- 4. SCHEDULES TABLE
-- ============================================
CREATE TABLE schedules (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    vessel_id INT NOT NULL,
    route_from VARCHAR(50) NOT NULL DEFAULT 'Surigao',
    route_to VARCHAR(50) NOT NULL DEFAULT 'Cebu',
    departure_date DATE NOT NULL,
    departure_time TIME NOT NULL,
    arrival_date DATE NOT NULL,
    arrival_time TIME NOT NULL,
    status ENUM('Scheduled','Departed','Arrived','Cancelled') NOT NULL DEFAULT 'Scheduled',
    FOREIGN KEY (vessel_id) REFERENCES vessels(vessel_id) ON DELETE CASCADE
);

INSERT INTO schedules (vessel_id, route_from, route_to, departure_date, departure_time, arrival_date, arrival_time, status) VALUES
(1, 'Surigao', 'Cebu', '2026-05-30', '20:00:00', '2026-05-31', '04:00:00', 'Scheduled'),
(2, 'Surigao', 'Cebu', '2026-05-31', '20:00:00', '2026-06-01', '04:00:00', 'Scheduled'),
(3, 'Cebu', 'Surigao', '2026-05-30', '22:00:00', '2026-05-31', '06:00:00', 'Scheduled'),
(1, 'Surigao', 'Cebu', '2026-06-01', '20:00:00', '2026-06-02', '04:00:00', 'Scheduled'),
(4, 'Surigao', 'Cebu', '2026-05-28', '19:00:00', '2026-05-29', '03:00:00', 'Departed'),
(5, 'Cebu', 'Surigao', '2026-05-29', '21:00:00', '2026-05-30', '05:00:00', 'Scheduled'),
(7, 'Surigao', 'Cebu', '2026-06-02', '20:00:00', '2026-06-03', '04:00:00', 'Scheduled'),
(8, 'Cebu', 'Surigao', '2026-06-01', '22:00:00', '2026-06-02', '06:00:00', 'Scheduled'),
(9, 'Surigao', 'Cebu', '2026-06-03', '20:00:00', '2026-06-04', '04:00:00', 'Scheduled'),
(10, 'Cebu', 'Surigao', '2026-06-03', '21:00:00', '2026-06-04', '05:00:00', 'Scheduled'),
(11, 'Surigao', 'Cebu', '2026-06-04', '20:00:00', '2026-06-05', '04:00:00', 'Scheduled'),
(1, 'Surigao', 'Cebu', '2026-05-28', '20:00:00', '2026-05-29', '04:00:00', 'Departed');

-- ============================================
-- 5. BOOKINGS TABLE
-- ============================================
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    passenger_id INT NOT NULL,
    schedule_id INT NOT NULL,
    booking_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    payment_method ENUM('GCash','Maya','Cash','Credit Card') NOT NULL DEFAULT 'GCash',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('Pending','Confirmed','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
    qr_code VARCHAR(255),
    FOREIGN KEY (passenger_id) REFERENCES passengers(passenger_id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES schedules(schedule_id) ON DELETE CASCADE
);

INSERT INTO bookings (passenger_id, schedule_id, booking_date, payment_method, total_amount, status, qr_code) VALUES
(1, 1, '2026-05-20 10:30:00', 'GCash', 900.00, 'Confirmed', 'QR-20260520-001'),
(2, 1, '2026-05-21 14:15:00', 'Maya', 2500.00, 'Confirmed', 'QR-20260521-002'),
(3, 2, '2026-05-22 09:00:00', 'GCash', 450.00, 'Confirmed', 'QR-20260522-003'),
(4, 3, '2026-05-23 16:45:00', 'Cash', 1200.00, 'Confirmed', 'QR-20260523-004'),
(5, 4, '2026-05-24 11:20:00', 'Maya', 3200.00, 'Confirmed', 'QR-20260524-005'),
(6, 5, '2026-05-25 08:30:00', 'GCash', 750.00, 'Confirmed', 'QR-20260525-006'),
(7, 6, '2026-05-26 13:00:00', 'Credit Card', 5000.00, 'Confirmed', 'QR-20260526-007'),
(8, 7, '2026-05-27 10:00:00', 'GCash', 650.00, 'Pending', 'QR-20260527-008'),
(9, 8, '2026-05-28 15:30:00', 'Maya', 1800.00, 'Confirmed', 'QR-20260528-009'),
(10, 9, '2026-05-28 09:15:00', 'GCash', 950.00, 'Confirmed', 'QR-20260528-010'),
(11, 10, '2026-05-28 11:45:00', 'Cash', 2800.00, 'Confirmed', 'QR-20260528-011'),
(12, 11, '2026-05-28 14:00:00', 'GCash', 450.00, 'Pending', 'QR-20260528-012');

-- ============================================
-- 6. TICKET DETAILS TABLE
-- ============================================
CREATE TABLE ticket_details (
    ticket_detail_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    accommodation_id INT NOT NULL,
    passenger_count INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (accommodation_id) REFERENCES accommodations(accommodation_id) ON DELETE CASCADE
);

INSERT INTO ticket_details (booking_id, accommodation_id, passenger_count, unit_price, subtotal) VALUES
(1, 1, 2, 450.00, 900.00),
(2, 4, 1, 2500.00, 2500.00),
(3, 1, 1, 450.00, 450.00),
(4, 3, 1, 1200.00, 1200.00),
(5, 5, 1, 3200.00, 3200.00),
(6, 2, 1, 750.00, 750.00),
(7, 6, 1, 5000.00, 5000.00),
(8, 7, 1, 650.00, 650.00),
(9, 11, 1, 1800.00, 1800.00),
(10, 10, 1, 950.00, 950.00),
(11, 12, 1, 2800.00, 2800.00),
(12, 1, 1, 450.00, 450.00);

-- ============================================
-- REQUIRED SAMPLE QUERIES (for Reports)
-- ============================================

-- 4. Display all vessels with a capacity over 500
-- SELECT * FROM vessels WHERE capacity > 500;

-- 5. Count the total number of passengers registered
-- SELECT COUNT(*) AS total_passengers FROM passengers;

-- 6. List all passengers living in "Surigao"
-- SELECT * FROM passengers WHERE city = 'Surigao';

-- 7. Display accommodations that cost less than 1000 pesos
-- SELECT * FROM accommodations WHERE price < 1000;

-- 8. Show all bookings made on a specific date
-- SELECT * FROM bookings WHERE DATE(booking_date) = '2026-05-28';

-- 9. List all vessels alphabetically
-- SELECT * FROM vessels ORDER BY vessel_name ASC;

-- 10. Show the different cities passengers are coming from (No duplicates)
-- SELECT DISTINCT city FROM passengers;
