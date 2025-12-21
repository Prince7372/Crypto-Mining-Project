-- Crypto Mining Store - Simple Database
-- Import this file in phpMyAdmin

CREATE DATABASE IF NOT EXISTS crypto_mining_store;
USE crypto_mining_store;

-- Drop existing tables
DROP TABLE IF EXISTS enquiries;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS users;

-- Admins (password: admin123)
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100)
);

INSERT INTO admins (username, password, email) VALUES 
('admin', 'admin123', 'admin@test.com');

-- Users (for customer login/register)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    status INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT,
    status INT DEFAULT 1
);

INSERT INTO categories (name, slug, description) VALUES 
('ASIC Miners', 'asic-miners', 'Bitcoin ASIC Mining Machines'),
('GPU Miners', 'gpu-miners', 'GPU Mining Rigs'),
('Accessories', 'accessories', 'Mining Accessories & Parts');

-- Products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL,
    image VARCHAR(500) DEFAULT '',
    image_url VARCHAR(500) DEFAULT '',
    gallery TEXT,
    hash_rate VARCHAR(100) DEFAULT '',
    power_consumption VARCHAR(100) DEFAULT '',
    price DECIMAL(12,2) DEFAULT 0,
    description TEXT,
    specifications TEXT,
    stock_status VARCHAR(20) DEFAULT 'in_stock',
    featured INT DEFAULT 0,
    status INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (category_id, name, slug, image_url, hash_rate, power_consumption, description, specifications, featured) VALUES 
(1, 'Antminer S19 Pro', 'antminer-s19-pro', 'https://images.unsplash.com/photo-1518546305927-5a555bb7020d?w=400', '110 TH/s', '3250W', 'High-performance Bitcoin miner with industry-leading efficiency. Perfect for professional mining operations.', 'Algorithm: SHA-256\nHash Rate: 110 TH/s\nPower: 3250W\nEfficiency: 29.5 J/TH\nCooling: Air Cooling', 1),
(1, 'Antminer S21', 'antminer-s21', 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?w=400', '200 TH/s', '3500W', 'Latest generation Bitcoin miner with unprecedented hash rate and efficiency.', 'Algorithm: SHA-256\nHash Rate: 200 TH/s\nPower: 3500W\nEfficiency: 17.5 J/TH\nCooling: Air Cooling', 1),
(1, 'Whatsminer M50S', 'whatsminer-m50s', 'https://images.unsplash.com/photo-1622630998477-20aa696ecb05?w=400', '126 TH/s', '3276W', 'Reliable Bitcoin mining machine from MicroBT with excellent stability.', 'Algorithm: SHA-256\nHash Rate: 126 TH/s\nPower: 3276W\nEfficiency: 26 J/TH', 1),
(1, 'Avalon A1366', 'avalon-a1366', 'https://images.unsplash.com/photo-1621761191319-c6fb62004040?w=400', '130 TH/s', '3250W', 'Cost-effective ASIC miner from Canaan with proven reliability.', 'Algorithm: SHA-256\nHash Rate: 130 TH/s\nPower: 3250W\nEfficiency: 25 J/TH', 1),
(1, 'Antminer L7', 'antminer-l7', 'https://images.unsplash.com/photo-1620321023374-d1a68fbc720d?w=400', '9.5 GH/s', '3425W', 'Most powerful Litecoin and Dogecoin miner available. Dual mining capability.', 'Algorithm: Scrypt\nHash Rate: 9.5 GH/s\nPower: 3425W\nCoins: LTC, DOGE', 1),
(1, 'Antminer KS3', 'antminer-ks3', 'https://images.unsplash.com/photo-1516245834210-c4c142787335?w=400', '9.4 TH/s', '3500W', 'High-performance Kaspa miner for KHeavyHash algorithm.', 'Algorithm: KHeavyHash\nHash Rate: 9.4 TH/s\nPower: 3500W\nCoin: KAS', 1),
(2, 'RTX 4090 Mining Rig', 'rtx-4090-rig', 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=400', '130 MH/s', '3600W', 'Professional 8x RTX 4090 GPU mining rig for Ethereum and other GPU-mineable coins.', 'GPUs: 8x RTX 4090\nTotal Power: 3600W\nRAM: 32GB\nSSD: 500GB', 1),
(2, 'RTX 3080 Mining Rig', 'rtx-3080-rig', 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=400', '97 MH/s', '2400W', '8x RTX 3080 GPU mining rig with optimized cooling system.', 'GPUs: 8x RTX 3080\nTotal Power: 2400W\nRAM: 16GB\nSSD: 256GB', 0),
(3, 'Bitmain APW12 PSU', 'bitmain-apw12-psu', 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400', 'N/A', '3600W', 'Official Bitmain power supply unit for Antminer series.', 'Output: 3600W\nEfficiency: 94%\nInput: 200-240V\nConnectors: 10x 6-pin', 0),
(3, 'Mining Cooling Fan', 'mining-cooling-fan', 'https://images.unsplash.com/photo-1555680202-c86f0e12f086?w=400', 'N/A', '50W', 'High-performance industrial cooling fan for mining operations.', 'Fans: 4x 120mm\nAirflow: 200 CFM\nNoise: 45dB\nRPM: 3000', 0),
(3, 'Mining Frame 8 GPU', 'mining-frame-8gpu', 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=400', 'N/A', 'N/A', 'Open air mining frame for 8 GPU setup with excellent airflow.', 'Capacity: 8 GPUs\nMaterial: Aluminum\nDimensions: 70x35x35cm', 0),
(3, 'Ethernet Switch 8 Port', 'ethernet-switch-8port', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400', 'N/A', '15W', 'Gigabit ethernet switch for mining farm connectivity.', 'Ports: 8x Gigabit\nSpeed: 1000Mbps\nManaged: Yes', 0);

-- Enquiries
CREATE TABLE enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT,
    status VARCHAR(20) DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Settings
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT
);

INSERT INTO settings (setting_key, setting_value) VALUES 
('site_name', 'Dinheiro Mining Corporation'),
('site_tagline', 'Leading Crypto Mining & Digital Asset Solutions'),
('contact_email', 'info.nilayshukla@gmail.com'),
('contact_phone', '+91 93284 67501'),
('contact_address', 'India'),
('whatsapp_number', '919328467501'),
('facebook_url', '#'),
('twitter_url', '#'),
('instagram_url', '#');
