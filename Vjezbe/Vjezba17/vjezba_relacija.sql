CREATE DATABASE IF NOT EXISTS relacija_db;
USE relacija_db;


CREATE TABLE countries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);


CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    country_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (country_id) REFERENCES countries(id)
);


INSERT INTO countries (name) VALUES
('Argentina'),
('Australia');


INSERT INTO users (first_name, last_name, country_id) VALUES
('Bob', 'Johnson', 1),
('Charlie', 'Brown', 1),
('Frank', 'Miller', 1),
('Grace', 'Moore', 1),
('Winnie', 'Young', 2);
