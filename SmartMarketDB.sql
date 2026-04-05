-- -- create database
-- DROP DATABASE SmartMarketDb;
-- CREATE DATABASE SmartMarketDB;
-- USE SmartMarketDB;

-- -- Users table
-- CREATE TABLE users (
--   userId INT AUTO_INCREMENT PRIMARY KEY,
--   name VARCHAR(100),
--   email VARCHAR(150) UNIQUE,
--   password VARCHAR(255)
-- );
 
-- -- Products table
-- CREATE TABLE products (
--   productId INT AUTO_INCREMENT PRIMARY KEY,
--   productName VARCHAR(150),
--   unit VARCHAR(50)
-- );

-- -- Districts table
-- CREATE TABLE districts (
--   districtId INT AUTO_INCREMENT PRIMARY KEY,
--   districtName VARCHAR(150),
--   distance INT,                 -- distance from user (example)
--   transportCostPerKm DECIMAL(10,2)
-- );

-- -- Market prices table
-- CREATE TABLE marketprices (
--   priceId INT AUTO_INCREMENT PRIMARY KEY,
--   productId INT,
--   districtId INT,
--   marketPrice DECIMAL(10,2),
--   lastUpdated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--   FOREIGN KEY (productId) REFERENCES products(productId) ON DELETE CASCADE,
--   FOREIGN KEY (districtId) REFERENCES districts(districtId) ON DELETE CASCADE
-- );

-- -- sample data
-- INSERT INTO products (productName, unit) VALUES ('Wheat', 'kg'), ('Rice', 'kg');

-- INSERT INTO districts (districtName, distance, transportCostPerKm) VALUES
-- ('Bhopal', 40, 5.0),
-- ('Indore', 60, 6.0),
-- ('Gwalior', 120, 8.0);

-- -- link market prices (productId 1 = Wheat)
-- INSERT INTO marketprices (productId, districtId, marketPrice) VALUES
-- (1, 1, 50.0), -- Bhopal
-- (1, 2, 55.0), -- Indore
-- (1, 3, 60.0); -- Gwalior

CREATE DATABASE smart_market;

USE smart_market;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(100),
email VARCHAR(100) UNIQUE,
password VARCHAR(255)
);

CREATE TABLE market_prices (
id INT AUTO_INCREMENT PRIMARY KEY,
district VARCHAR(100),
product VARCHAR(100),
price_per_kg FLOAT
);



INSERT INTO market_prices (id, district, product, price_per_kg) VALUES
(1, 'Bhopal','Wheat',50),
(2, 'Indore','Wheat',55),
(3, 'Gwalior','Wheat',60),
(4, 'Delhi','Wheat',58);
