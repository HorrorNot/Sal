-- СОЗДАНИЕ БАЗЫ (по желанию, можно убрать если уже есть)
CREATE DATABASE IF NOT EXISTS yabudukushac
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE yabudukushac;

-- ТАБЛИЦА ПОЛЬЗОВАТЕЛЕЙ
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ТАБЛИЦА БРОНИРОВАНИЙ
DROP TABLE IF EXISTS bookings;
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    booking_datetime DATETIME NOT NULL,
    guests TINYINT NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    status ENUM('Новое', 'Посещение состоялось', 'Отменено') NOT NULL DEFAULT 'Новое',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL,
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
);

-- ТАБЛИЦА ОТЗЫВОВ
DROP TABLE IF EXISTS reviews;
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL UNIQUE,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_booking FOREIGN KEY (booking_id)
        REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
);

-- АДМИНИСТРАТОР (логин admin, пароль restaurant)
INSERT INTO users (login, password_hash, first_name, last_name, phone, email, role)
VALUES (
    'admin',
    '$2y$10$4AfBiM7OJjZ9cGsSV3qu4u1ayVwC7au2fStkj7fbZI9WFDSPrywWq', -- это password_hash('restaurant')
    'Администратор',
    'Системы',
    '+7(999)-999-99-99',
    'admin@restaurant.ru',
    'admin'
);
