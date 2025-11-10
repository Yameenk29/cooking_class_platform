CREATE DATABASE cooking_class_platform;
USE cooking_class_platform;

CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    bio TEXT
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);

CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    class_date DATETIME NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    instructor_id INT NOT NULL,
    FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
);

CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    class_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_status ENUM('pending','paid','cancelled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (class_id) REFERENCES classes(class_id)
);

INSERT INTO users (full_name, email)
VALUES 
('Maria Lopez', 'maria.lopez@email.com'),
('Jason Kim', 'jason.kim@email.com'),
('Olivia Brown', 'olivia.brown@email.com');

INSERT INTO instructors (name, email, bio)
VALUES 
('Chef Antonio Rossi', 'antonio.rossi@email.com', 'Specializes in Italian cuisine and pasta making.'),
('Chef Mei Lin', 'mei.lin@email.com', 'Focuses on Asian fusion and traditional techniques.'),
('Chef David Johnson', 'david.johnson@email.com', 'Expert in baking, desserts, and pastries.');

INSERT INTO classes (title, description, class_date, price, instructor_id)
VALUES 
('Homemade Pasta Basics', 'Learn how to make pasta from scratch with Chef Antonio.', '2025-11-15 14:00:00', 55.00, 1),
('Asian Fusion Dishes', 'Explore Asian flavors and create your own fusion recipes.', '2025-11-20 16:00:00', 70.00, 2),
('Baking Desserts 101', 'Master simple dessert recipes with Chef David.', '2025-11-25 13:00:00', 50.00, 3);

INSERT INTO enrollments (user_id, class_id, payment_status)
VALUES 
(1, 1, 'paid'),
(2, 2, 'pending'),
(3, 3, 'paid'),
(1, 2, 'paid');
