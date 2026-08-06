-- ======================================================
-- VULNERABLE DATABASE SCHEMA
-- ======================================================

-- 🔥 Create database
CREATE DATABASE IF NOT EXISTS vulnerable_db;

USE vulnerable_db;

-- ======================================================
-- TABLE 1: USERS (With MD5 Password Storage - VULNERABLE)
-- ======================================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,   -- 🔥 VULNERABLE: MD5 hashes stored here
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 🔥 Insert initial users with MD5 hashes
INSERT INTO users (username, password, email, role) VALUES
('admin', MD5('admin123'), 'admin@secureweb.com', 'admin'),
('user1', MD5('password123'), 'user1@secureweb.com', 'user'),
('user2', MD5('qwerty123'), 'user2@secureweb.com', 'user'),
('guest', MD5('guest123'), 'guest@secureweb.com', 'guest');

-- ======================================================
-- TABLE 2: CREDIT CARDS (Plain Text - VULNERABLE)
-- ======================================================
CREATE TABLE IF NOT EXISTS credit_cards (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    card_number VARCHAR(20),  -- 🔥 VULNERABLE: Plain text credit cards
    cvv VARCHAR(4),
    expiry VARCHAR(10),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 🔥 Insert credit card data
INSERT INTO credit_cards (user_id, card_number, cvv, expiry) VALUES
(1, '4111-1111-1111-1111', '123', '12/26'),
(2, '5555-5555-5555-4444', '456', '06/25'),
(3, '3782-8224-6310-005', '789', '09/27');

-- ======================================================
-- TABLE 3: API KEYS (Plain Text - VULNERABLE)
-- ======================================================
CREATE TABLE IF NOT EXISTS api_keys (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    api_key VARCHAR(255),  -- 🔥 VULNERABLE: Plain text API keys
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 🔥 Insert API keys
INSERT INTO api_keys (user_id, api_key) VALUES
(1, 'sk_test_1234567890abcdefghijklmnopqrstuvwxyz'),
(2, 'sk_test_0987654321zyxwvutsrqponmlkjihgfedcba');

-- ======================================================
-- TABLE 4: PASSWORDS (For Hash Cracking Demo)
-- ======================================================
CREATE TABLE IF NOT EXISTS password_hashes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50),
    hash_type VARCHAR(20) DEFAULT 'MD5',
    password_hash VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 🔥 Insert some common MD5 hashes for cracking demo
INSERT INTO password_hashes (username, password_hash) VALUES
('demo1', '5f4dcc3b5aa765d61d8327deb882cf99'),  -- password
('demo2', '21232f297a57a5a743894a0e4a801fc3'),  -- admin
('demo3', 'e10adc3949ba59abbe56e057f20f883e'),  -- 123456
('demo4', '25f9e794323b453885f5181f1b624d0b'),  -- 123456789
('demo5', '5f4dcc3b5aa765d61d8327deb882cf99'),  -- password
('demo6', '7c6a180b36896a0a8c02787eeafb0e4c'),  -- 12345678
('demo7', '6cb75f652a9b52798eb6cf2201057c73'),  -- letmein
('demo8', '5f4dcc3b5aa765d61d8327deb882cf99'); -- password

-- ======================================================
-- TABLE 5: SESSIONS (For Session Hijacking Demo)
-- ======================================================
CREATE TABLE IF NOT EXISTS sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    session_token VARCHAR(255),  -- 🔥 VULNERABLE: Predictable tokens
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ======================================================
-- TABLE 6: PRODUCTS (For SQL Injection Demo)
-- ======================================================
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    price DECIMAL(10,2),
    description TEXT,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 🔥 Insert sample products
INSERT INTO products (name, price, description, category) VALUES
('Laptop', 999.99, 'High performance laptop', 'Electronics'),
('Smartphone', 699.99, 'Latest smartphone', 'Electronics'),
('Headphones', 99.99, 'Wireless headphones', 'Audio'),
('Keyboard', 49.99, 'Mechanical keyboard', 'Accessories'),
('Mouse', 29.99, 'Wireless mouse', 'Accessories');

-- ======================================================
-- 🔥 VIEW: User Data with Hashes (For Attacker Demo)
-- ======================================================
CREATE VIEW user_data AS
SELECT 
    u.id,
    u.username,
    u.password AS password_hash,
    u.email,
    u.role,
    c.card_number,
    c.cvv,
    c.expiry,
    a.api_key
FROM users u
LEFT JOIN credit_cards c ON u.id = c.user_id
LEFT JOIN api_keys a ON u.id = a.user_id;

-- ======================================================
-- 🔥 SHOW DATA (For Demo)
-- ======================================================
SELECT '=== USERS WITH MD5 HASHES ===' AS '';
SELECT id, username, password AS 'MD5_HASH', role FROM users;

SELECT '=== CREDIT CARDS (Plain Text) ===' AS '';
SELECT * FROM credit_cards;

SELECT '=== API KEYS (Plain Text) ===' AS '';
SELECT * FROM api_keys;

SELECT '=== PASSWORD HASHES (For Cracking Demo) ===' AS '';
SELECT * FROM password_hashes;

-- ======================================================
-- 🔥 DEMO: How an attacker sees the data
-- ======================================================
SELECT '=== ATTRACKER VIEW (via SQL Injection) ===' AS '';
SELECT username, password AS 'MD5_HASH (Crack This!)' FROM users;

-- ======================================================
-- 🔥 DEMO: Common MD5 Hashes (For Reference)
-- ======================================================
SELECT '=== Common Password Hashes ===' AS '';
SELECT 
    'admin123' AS 'Password',
    MD5('admin123') AS 'MD5_Hash',
    'https://crackstation.net/' AS 'Crack_Link'
UNION ALL
SELECT 
    'password' AS 'Password',
    MD5('password') AS 'MD5_Hash',
    'https://crackstation.net/' AS 'Crack_Link'
UNION ALL
SELECT 
    '123456' AS 'Password',
    MD5('123456') AS 'MD5_Hash',
    'https://crackstation.net/' AS 'Crack_Link'
UNION ALL
SELECT 
    'qwerty123' AS 'Password',
    MD5('qwerty123') AS 'MD5_Hash',
    'https://crackstation.net/' AS 'Crack_Link';

-- ======================================================
-- 🔥 DONE!
-- ======================================================
SELECT '✅ Database Setup Complete!' AS '';
SELECT '📌 Vulnerabilities: SQL Injection, XSS, Broken Access, Crypto Failure, File Upload, Directory Traversal' AS '';
SELECT '🏴 Flags are ready to collect!' AS '';