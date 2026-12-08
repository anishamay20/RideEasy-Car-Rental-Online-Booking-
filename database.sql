CREATE DATABASE IF NOT EXISTS rideeasy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rideeasy;

CREATE TABLE cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  type ENUM('Sedan','SUV','Van') NOT NULL,
  transmission ENUM('Automatic','Manual') NOT NULL,
  fuel_type VARCHAR(50) DEFAULT 'Gasoline',
  capacity INT NOT NULL,
  daily_rate DECIMAL(10,2) NOT NULL,
  mileage_limit INT DEFAULT 200,
  image VARCHAR(255),
  description TEXT,
  rating DECIMAL(2,1) DEFAULT 4.5,
  availability TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ref_code VARCHAR(20) UNIQUE NOT NULL,
  car_id INT NOT NULL,
  customer_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  license_no VARCHAR(50) NOT NULL,
  pickup_location VARCHAR(150) NOT NULL,
  pickup_date DATE NOT NULL,
  pickup_time TIME NOT NULL,
  return_date DATE NOT NULL,
  addons VARCHAR(255) DEFAULT '',
  addon_total DECIMAL(10,2) DEFAULT 0,
  rental_total DECIMAL(10,2) DEFAULT 0,
  insurance DECIMAL(10,2) DEFAULT 0,
  grand_total DECIMAL(10,2) DEFAULT 0,
  payment_method VARCHAR(50) DEFAULT 'GCash',
  status ENUM('Pending','Paid','Cancelled') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (car_id) REFERENCES cars(id)
);

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- default admin: admin / admin123
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdB9zYq0G4g2F7b2e');

INSERT INTO cars (name,type,transmission,fuel_type,capacity,daily_rate,mileage_limit,image,description,rating) VALUES
('Toyota Vios','Sedan','Automatic','Gasoline',5,1800.00,200,'vios.jpg','Fuel-efficient sedan perfect for city drives and business trips.',4.7),
('Toyota Innova','SUV','Automatic','Diesel',7,2800.00,250,'innova.jpg','Spacious 7-seater SUV ideal for family road trips.',4.8),
('Toyota Hiace','Van','Manual','Diesel',12,3500.00,300,'hiace.jpg','12-seater van great for group tours and airport transfers.',4.6),
('Honda City','Sedan','Manual','Gasoline',5,1600.00,200,'city.jpg','Reliable compact sedan with excellent fuel economy.',4.5),
('Mitsubishi Montero','SUV','Automatic','Diesel',7,3200.00,250,'montero.jpg','Powerful SUV built for long-distance travel and rough roads.',4.9),
('Nissan Urvan','Van','Manual','Diesel',15,3800.00,300,'urvan.jpg','15-seater van for large groups and corporate shuttles.',4.4);