-- ============================================================
--  FLIGHT RESERVATION MANAGEMENT SYSTEM
--  Database Schema + Seed Data
--  Course: Database Management System (4th Semester)
-- ============================================================

CREATE DATABASE IF NOT EXISTS flight_reservation
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE flight_reservation;

-- ============================================================
-- TABLE 1: users
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)        NOT NULL,
    email       VARCHAR(150)        NOT NULL UNIQUE,
    password    VARCHAR(255)        NOT NULL,
    role        ENUM('admin','staff','passenger') NOT NULL DEFAULT 'passenger',
    phone       VARCHAR(20),
    address     TEXT,
    passport_no VARCHAR(30),
    dob         DATE,
    nationality VARCHAR(60),
    created_at  TIMESTAMP           DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP           DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 2: flights
-- ============================================================
CREATE TABLE IF NOT EXISTS flights (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    flight_number  VARCHAR(20)       NOT NULL UNIQUE,
    airline        VARCHAR(100)      NOT NULL,
    origin         VARCHAR(100)      NOT NULL,
    origin_code    VARCHAR(5)        NOT NULL,
    destination    VARCHAR(100)      NOT NULL,
    dest_code      VARCHAR(5)        NOT NULL,
    departure_time DATETIME          NOT NULL,
    arrival_time   DATETIME          NOT NULL,
    aircraft       VARCHAR(80),
    total_seats    INT               NOT NULL DEFAULT 150,
    economy_seats  INT               NOT NULL DEFAULT 120,
    business_seats INT               NOT NULL DEFAULT 30,
    economy_price  DECIMAL(10,2)     NOT NULL,
    business_price DECIMAL(10,2)     NOT NULL,
    status         ENUM('scheduled','boarding','departed','arrived','cancelled','delayed')
                                     NOT NULL DEFAULT 'scheduled',
    created_at     TIMESTAMP         DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 3: seats
-- ============================================================
CREATE TABLE IF NOT EXISTS seats (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    flight_id    INT               NOT NULL,
    seat_number  VARCHAR(5)        NOT NULL,
    class        ENUM('economy','business') NOT NULL DEFAULT 'economy',
    is_available TINYINT(1)        NOT NULL DEFAULT 1,
    FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE,
    UNIQUE KEY unique_seat (flight_id, seat_number)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 4: bookings
-- ============================================================
CREATE TABLE IF NOT EXISTS bookings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT               NOT NULL,
    flight_id   INT               NOT NULL,
    booking_ref VARCHAR(20)       NOT NULL UNIQUE,
    class       ENUM('economy','business') NOT NULL DEFAULT 'economy',
    passengers  INT               NOT NULL DEFAULT 1,
    total_amount DECIMAL(10,2)    NOT NULL,
    status      ENUM('pending','confirmed','cancelled','completed','checked_in')
                                  NOT NULL DEFAULT 'pending',
    booked_at   TIMESTAMP         DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP         DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 5: passengers (per booking)
-- ============================================================
CREATE TABLE IF NOT EXISTS passengers (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    booking_id   INT          NOT NULL,
    name         VARCHAR(100) NOT NULL,
    passport_no  VARCHAR(30),
    dob          DATE,
    nationality  VARCHAR(60),
    meal_pref    ENUM('standard','vegetarian','vegan','halal','kosher') DEFAULT 'standard',
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 6: booking_seats
-- ============================================================
CREATE TABLE IF NOT EXISTS booking_seats (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    booking_id   INT         NOT NULL,
    seat_id      INT         NOT NULL,
    passenger_id INT,
    FOREIGN KEY (booking_id)   REFERENCES bookings(id)   ON DELETE CASCADE,
    FOREIGN KEY (seat_id)      REFERENCES seats(id)      ON DELETE CASCADE,
    FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE 7: payments
-- ============================================================
CREATE TABLE IF NOT EXISTS payments (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    booking_id     INT               NOT NULL,
    amount         DECIMAL(10,2)     NOT NULL,
    method         ENUM('credit_card','debit_card','bank_transfer','cash','online_wallet')
                                     NOT NULL DEFAULT 'credit_card',
    transaction_id VARCHAR(60),
    status         ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
    paid_at        TIMESTAMP         NULL,
    created_at     TIMESTAMP         DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin password: admin123  |  Staff: staff123  |  Passengers: pass123
INSERT INTO users (name, email, password, role, phone, nationality) VALUES
('Super Admin',      'admin@flightres.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',     '+1-555-0100', 'American'),
('Sarah Johnson',    'staff@flightres.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff',     '+1-555-0101', 'American'),
('James Wilson',     'james@email.com',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'passenger', '+1-555-0102', 'British'),
('Aisha Rahman',     'aisha@email.com',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'passenger', '+92-555-0103','Pakistani'),
('Carlos Mendez',    'carlos@email.com',        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'passenger', '+34-555-0104','Spanish');

-- Note: All passwords above are "password" (Laravel default hash for testing)
-- In production use: password_hash('yourpassword', PASSWORD_BCRYPT)

INSERT INTO flights
    (flight_number, airline, origin, origin_code, destination, dest_code, departure_time, arrival_time, aircraft, total_seats, economy_seats, business_seats, economy_price, business_price, status)
VALUES
('FR-101', 'SkyWave Airlines',  'New York',    'JFK', 'London',        'LHR', DATE_ADD(NOW(), INTERVAL 2 DAY),  DATE_ADD(NOW(), INTERVAL 2 DAY  + INTERVAL 7 HOUR),  'Boeing 777',   200, 160, 40,  450.00, 1200.00, 'scheduled'),
('FR-202', 'SkyWave Airlines',  'London',      'LHR', 'Dubai',         'DXB', DATE_ADD(NOW(), INTERVAL 3 DAY),  DATE_ADD(NOW(), INTERVAL 3 DAY  + INTERVAL 7 HOUR),  'Airbus A380',  350, 300, 50,  380.00,  980.00, 'scheduled'),
('FR-303', 'AeroLink',          'Dubai',       'DXB', 'Karachi',       'KHI', DATE_ADD(NOW(), INTERVAL 1 DAY),  DATE_ADD(NOW(), INTERVAL 1 DAY  + INTERVAL 3 HOUR),  'Boeing 737',   150, 130, 20,  210.00,  560.00, 'scheduled'),
('FR-404', 'Pacific Jet',       'Los Angeles', 'LAX', 'Tokyo',         'NRT', DATE_ADD(NOW(), INTERVAL 4 DAY),  DATE_ADD(NOW(), INTERVAL 4 DAY  + INTERVAL 11 HOUR), 'Boeing 787',   230, 190, 40,  620.00, 1800.00, 'scheduled'),
('FR-505', 'EuroAir',           'Paris',       'CDG', 'New York',      'JFK', DATE_ADD(NOW(), INTERVAL 5 DAY),  DATE_ADD(NOW(), INTERVAL 5 DAY  + INTERVAL 8 HOUR),  'Airbus A350',  280, 240, 40,  510.00, 1350.00, 'scheduled'),
('FR-606', 'AeroLink',          'Karachi',     'KHI', 'Islamabad',     'ISB', DATE_ADD(NOW(), INTERVAL 1 DAY),  DATE_ADD(NOW(), INTERVAL 1 DAY  + INTERVAL 1 HOUR),  'ATR 72',        70,  60, 10,   80.00,  200.00, 'scheduled'),
('FR-707', 'SkyWave Airlines',  'New York',    'JFK', 'Los Angeles',   'LAX', DATE_ADD(NOW(), INTERVAL 2 DAY),  DATE_ADD(NOW(), INTERVAL 2 DAY  + INTERVAL 5 HOUR),  'Boeing 737',   150, 126, 24,  199.00,  550.00, 'scheduled'),
('FR-808', 'Pacific Jet',       'Tokyo',       'NRT', 'Sydney',        'SYD', DATE_ADD(NOW(), INTERVAL 6 DAY),  DATE_ADD(NOW(), INTERVAL 6 DAY  + INTERVAL 9 HOUR),  'Airbus A380',  350, 300, 50,  590.00, 1600.00, 'scheduled');
