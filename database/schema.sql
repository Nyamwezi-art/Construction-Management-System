CREATE DATABASE IF NOT EXISTS construction_system
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE construction_system;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(40) NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS materials (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(120) NULL,
  unit_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock_quantity INT NOT NULL DEFAULT 0,
  supplier VARCHAR(160) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trucks (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  plate_number VARCHAR(40) NOT NULL UNIQUE,
  capacity VARCHAR(80) NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sales (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(160) NOT NULL,
  payment_method VARCHAR(60) NOT NULL,
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  sale_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by INT UNSIGNED NULL,
  INDEX idx_sales_date (sale_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sales_items (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  sale_id INT UNSIGNED NOT NULL,
  material_id INT UNSIGNED NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  INDEX idx_sales_items_sale (sale_id),
  INDEX idx_sales_items_material (material_id),
  CONSTRAINT fk_construction_sales_items_sale FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
  CONSTRAINT fk_construction_sales_items_material FOREIGN KEY (material_id) REFERENCES materials(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stock_logs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  material_id INT UNSIGNED NOT NULL,
  action VARCHAR(40) NOT NULL,
  quantity INT NOT NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_stock_logs_material (material_id),
  CONSTRAINT fk_construction_stock_logs_material FOREIGN KEY (material_id) REFERENCES materials(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS deliveries (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  truck_id INT UNSIGNED NULL,
  sale_id INT UNSIGNED NULL,
  destination VARCHAR(200) NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_deliveries_status (status),
  INDEX idx_deliveries_truck (truck_id),
  INDEX idx_deliveries_sale (sale_id),
  CONSTRAINT fk_construction_deliveries_truck FOREIGN KEY (truck_id) REFERENCES trucks(id) ON DELETE SET NULL,
  CONSTRAINT fk_construction_deliveries_sale FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE SET NULL
) ENGINE=InnoDB;
