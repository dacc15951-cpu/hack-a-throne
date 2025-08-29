-- Create Database
CREATE DATABASE IF NOT EXISTS asset_tracker;
USE asset_tracker;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    designation ENUM('admin', 'it_staff', 'manager') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Assets Table
CREATE TABLE assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('hardware', 'software') NOT NULL,
    type VARCHAR(50) NOT NULL,
    description TEXT,
    batch_no VARCHAR(100),
    buyer_name VARCHAR(100),
    location VARCHAR(100),
    buying_date DATE,
    warranty_date DATE,
    status ENUM('active', 'damaged', 'retired') DEFAULT 'active',
    assigned_to VARCHAR(100),
    vendor_name VARCHAR(100),
    software_name VARCHAR(255),
    access_details TEXT,
    server_payment_info TEXT,
    policies TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Insert Default Users with simple passwords
INSERT INTO users (username, password, company_name, designation) VALUES
('admin', 'admin123', 'Default Company', 'admin'),
('itstaff', 'it123', 'Default Company', 'it_staff'),
('manager', 'manager123', 'Default Company', 'manager');

-- Insert Sample Assets
INSERT INTO assets (name, category, type, description, batch_no, buyer_name, location, buying_date, warranty_date, status, assigned_to, vendor_name) VALUES
('Dell Laptop', 'hardware', 'Laptop', 'Dell XPS 13 for development team', 'DL-2023-001', 'John Doe', 'Floor 3, Desk 12', '2023-01-15', '2025-01-15', 'active', 'Sarah Johnson', 'Dell Inc.'),
('Adobe Creative Cloud', 'software', 'Application Software', 'Design team software suite', 'ACC-2023-002', 'Jane Smith', 'All design PCs', '2023-02-20', '2024-02-20', 'active', 'Design Team', 'Adobe Systems'),
('HP Server', 'hardware', 'Server', 'Main database server', 'HP-SRV-003', 'IT Department', 'Server Room A', '2022-11-10', '2024-11-10', 'active', 'IT Team', 'HP Enterprise'),
('Microsoft Office', 'software', 'Application Software', 'Office productivity suite', 'MSFT-004', 'Procurement', 'All company PCs', '2023-03-05', '2024-03-05', 'active', 'All Employees', 'Microsoft');