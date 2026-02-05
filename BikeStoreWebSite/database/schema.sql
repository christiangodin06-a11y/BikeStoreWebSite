-- This SQL script defines the database schema for the Bike Shop application.
-- This script should be run once to set up the database and populate it with initial data.

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS bikes;

-- Create the users table.
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    username VARCHAR(255) NOT NULL UNIQUE,
    
    email VARCHAR(255) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create the bikes table.
CREATE TABLE bikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    name VARCHAR(255) NOT NULL,
   
    description TEXT NOT NULL,

    price DECIMAL(10, 2) NOT NULL,
    
    image_path VARCHAR(255) NOT NULL
);

-- Insert sample data into the bikes table.
INSERT INTO bikes (name, description, price, image_path) VALUES
('Mountain Bike', 'A sturdy bike for tough mountain trails.', 730.00, 'Images/MTB_bike.jpg'),
('City Cruiser', 'Perfect for a relaxed ride through the city streets.', 450.50, 'Images/crusier_bike.jpg'),
('Road Racer', 'A lightweight and fast bike for road racing enthusiasts.', 1250.99, 'Images/Road_bike.jpg'),
('BMX Pro', 'For tricks and stunts at the skate park.', 350.00, 'Images/BMX_bike.jpg'),
('Electric Hybrid', 'Get a boost on your commute with this electric model.', 1800.75, 'Images/hybrid_bike.jpg'),
('Tandem Twosome', 'Share the ride with a friend on this two-seater.', 950.00, 'Images/tandem_bike.jpg'),
('Wicked Fixie', 'A sleek fixed-gear bike for people who love to go fast and love a rush.', 600.00, 'Images/fixie.jpg');
