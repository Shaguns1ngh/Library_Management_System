CREATE DATABASE IF NOT EXISTS library_management;
USE library_management;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    isbn VARCHAR(50) NOT NULL UNIQUE,
    quantity INT NOT NULL DEFAULT 1,
    available_quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(25) NOT NULL,
    course VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS issued_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('issued', 'returned') NOT NULL DEFAULT 'issued',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_issue_book FOREIGN KEY (book_id) REFERENCES books(id),
    CONSTRAINT fk_issue_member FOREIGN KEY (member_id) REFERENCES members(id)
);

INSERT INTO admins (name, email, password)
VALUES ('Administrator', 'admin@library.com', '$2y$10$i.dqsUNO78kihTOkC1y.2Om//mU2YMGu0j6jZGIb.lB84L7DIVRYu');

INSERT INTO books (title, author, category, isbn, quantity, available_quantity) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', '9780743273565', 4, 4),
('Clean Code', 'Robert C. Martin', 'Programming', '9780132350884', 3, 3),
('Rich Dad Poor Dad', 'Robert Kiyosaki', 'Finance', '9781612680194', 5, 5);

INSERT INTO members (name, email, phone, course) VALUES
('Aarav Sharma', 'aarav@example.com', '9876543210', 'Computer Science'),
('Priya Verma', 'priya@example.com', '9123456780', 'Business Administration');
