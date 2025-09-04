-- Database: kosin_aja

-- Drop existing tables if they exist
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS kost;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Table Users
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    role ENUM('user', 'owner', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table Kost
CREATE TABLE kost (
    kost_id INT PRIMARY KEY AUTO_INCREMENT,
    owner_id INT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    address TEXT NOT NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    city VARCHAR(50),
    area VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(user_id)
);

-- Table Kamar
CREATE TABLE rooms (
    room_id INT PRIMARY KEY AUTO_INCREMENT,
    kost_id INT,
    room_number VARCHAR(10),
    room_type ENUM('single', 'shared') DEFAULT 'single',
    price_monthly DECIMAL(10,2) NOT NULL,
    facilities TEXT,
    size VARCHAR(20),
    status ENUM('available', 'booked', 'maintenance') DEFAULT 'available',
    FOREIGN KEY (kost_id) REFERENCES kost(kost_id)
);

-- Table Booking
CREATE TABLE bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    room_id INT,
    check_in_date DATE NOT NULL,
    duration_months INT DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'paid', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('unpaid', 'paid', 'refunded') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (room_id) REFERENCES rooms(room_id)
);

-- Table Pembayaran
CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'success', 'failed') DEFAULT 'pending',
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id)
);

-- Table Reviews
CREATE TABLE reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    kost_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (kost_id) REFERENCES kost(kost_id)
);

-- Insert sample data for testing
INSERT INTO users (name, email, password, phone, role) VALUES
('Admin User', 'admin@kosinaja.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'admin'),
('Owner User', 'owner@kosinaja.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567891', 'owner'),
('Regular User', 'user@kosinaja.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567892', 'user');

-- Sample kost data
INSERT INTO kost (owner_id, name, description, address, city, area) VALUES
(2, 'Kost Putri Bali', 'Kost eksklusif untuk wanita di pusat kota Denpasar', 'Jalan Raya Denpasar No. 123', 'Denpasar', 'Denpasar'),
(2, 'Kost Pria Ubud', 'Kost nyaman untuk pria di lingkungan tenang Ubud', 'Jalan Ubud No. 45', 'Ubud', 'Ubud');

-- Sample room data
INSERT INTO rooms (kost_id, room_number, room_type, price_monthly, facilities, size) VALUES
(1, '101', 'single', 800000, 'AC, WiFi, Kamar Mandi Dalam', '3x4 meter'),
(1, '102', 'single', 800000, 'AC, WiFi, Kamar Mandi Dalam', '3x4 meter'),
(2, '201', 'shared', 500000, 'WiFi, Kamar Mandi Luar', '3x3 meter');