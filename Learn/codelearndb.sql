CREATE TABLE books(
book_id INT PRIMARY KEY AUTO_INCREMENT,
book_name VARCHAR(255),
author VARCHAR(255)
);

CREATE TABLE images(
image_id INT PRIMARY KEY AUTO_INCREMENT,
image_name VARCHAR(255),
sku VARCHAR(255)
);

CREATE TABLE users
(    
id INT PRIMARY KEY AUTO_INCREMENT,
username VARCHAR(255) NOT NULL,
password VARCHAR(255) NOT NULL,
role ENUM('admin','customer') NOT NULL,
email VARCHAR(255) NOT NULL 
);