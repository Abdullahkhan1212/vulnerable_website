# 🔒 SecureWeb - Vulnerable Website

## 📌 Project Overview
A deliberately vulnerable web application for cybersecurity education.

## 🔥 Vulnerabilities Included

### OWASP Top 10
1. **Broken Access Control** - `profile.php?user_id=1`
2. **Cryptographic Failures** - MD5 encryption
3. **Injection (SQL)** - `login.php`
4. **Cross-Site Scripting (XSS)** - `search.php`
5. **Security Misconfiguration** - Exposed config

### Additional Vulnerabilities
6. **Directory Traversal** - `download.php?file=../../config.php`
7. **File Upload Vulnerability** - `upload.php`

## 🛠️ Tech Stack
- HTML5
- CSS3
- PHP
- MySQL

## 🚀 How to Run
1. Install XAMPP/WAMP
2. Import `database.sql`
3. Place files in `htdocs`
4. Access: `http://localhost/`

## 📍 Vulnerability Locations

| File | Vulnerability | Exploit |
|------|---------------|---------|
| `login.php` | SQL Injection | `' OR '1'='1` |
| `search.php` | XSS | `<script>alert('XSS')</script>` |
| `profile.php` | Broken Access Control | `?user_id=2` |
| `download.php` | Directory Traversal | `../../config.php` |
| `upload.php` | File Upload | Upload PHP shell |
| `crypto.php` | Cryptographic Failure | MD5 weak |
| `config.php` | Misconfiguration | Exposed credentials |

## 🔐 Security Recommendations
1. Use prepared statements
2. Implement input validation
3. Use strong encryption
4. Implement proper access control
5. Disable error display in production

## 👨‍💻 Team
- Your Name

## 📅 Date
August 2026