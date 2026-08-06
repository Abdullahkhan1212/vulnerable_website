// ======================================================
// SECUREWEB - MAIN JAVASCRIPT
// ======================================================

// ======================================================
// 🔥 VULNERABILITY 3: Cross-Site Scripting (XSS)
// This function is vulnerable to XSS
// ======================================================

// 🔥 VULNERABLE: Directly inserts user input into HTML
function searchServices() {
    var query = document.getElementById('service-search').value;
    
    // 🔥 VULNERABLE: InnerHTML with unsanitized input
    // Exploit: <img src=x onerror=alert('XSS')>
    //          <script>alert('XSS')</script>
    document.getElementById('search-results').innerHTML = 
        '<p>Searching for: <strong>' + query + '</strong></p>';
    
    // 🔥 VULNERABLE: If you type <script>alert('XSS')</script>
    // The script will execute!
    
    return false;
}

// ======================================================
// 🔥 VULNERABILITY: Information Disclosure
// Exposing sensitive information in console
// ======================================================

// 🔥 VULNERABLE: Exposing credentials in console
console.log('🔴 SECURITY WARNING: API Key exposed!');
console.log('API Key: sk_test_1234567890abcdefghijklmnopqrstuvwxyz');
console.log('Admin Password: admin123');
console.log('Database: root@localhost');

// 🔥 VULNERABLE: Exposing internal structure
console.log('🔴 Application Structure:');
console.log({
    admin_panel: '/admin',
    database: 'vulnerable_db',
    config: 'config.php',
    uploads: '/uploads/'
});

// ======================================================
// 🔥 VULNERABILITY: Broken Access Control
// Client-side role checking (can be bypassed)
// ======================================================

// 🔥 VULNERABLE: Storing role in localStorage
// This can be easily modified by user
function checkUserRole() {
    var role = localStorage.getItem('user_role');
    
    // 🔥 VULNERABLE: Client-side check only
    // User can change this to 'admin' using browser dev tools
    if (role === 'admin') {
        document.getElementById('admin-panel').style.display = 'block';
    }
}

// 🔥 VULNERABLE: Setting role from URL parameter
// Example: page.html?role=admin
function setRoleFromURL() {
    var params = new URLSearchParams(window.location.search);
    var role = params.get('role');
    
    if (role) {
        localStorage.setItem('user_role', role);
        // 🔥 VULNERABLE: Any role can be set!
        // Try: services.html?role=admin
    }
}

// ======================================================
// 🔥 VULNERABILITY: Cryptographic Failures
// Using weak cryptographic functions
// ======================================================

// 🔥 VULNERABLE: Using MD5 (weak)
function hashPassword(password) {
    // In real scenario, this would use a weak hashing algorithm
    return 'MD5_HASH_' + password;
}

// 🔥 VULNERABLE: Storing sensitive data in localStorage
function storeUserData() {
    localStorage.setItem('user_data', JSON.stringify({
        username: 'admin',
        password: 'admin123', // Plain text!
        credit_card: '4111-1111-1111-1111',
        cvv: '123'
    }));
}

// ======================================================
// 🔥 VULNERABILITY: Security Misconfiguration
// Exposing debugging information
// ======================================================

// 🔥 VULNERABLE: Debug mode enabled
var DEBUG_MODE = true;

function debugLog(message) {
    if (DEBUG_MODE) {
        console.log('[DEBUG] ' + message);
        // 🔥 VULNERABLE: Shows stack traces
        console.trace();
    }
}

// 🔥 VULNERABLE: Error details shown to user
function riskyOperation() {
    try {
        // Some operation
    } catch (e) {
        // 🔥 VULNERABLE: Shows full error details
        alert('Error: ' + e.message + '\nStack: ' + e.stack);
    }
}

// ======================================================
// 🔥 VULNERABILITY: Insecure Direct Object References (IDOR)
// Client-side ID manipulation
// ======================================================

// 🔥 VULNERABLE: User ID in URL can be changed
function getUserProfile() {
    var params = new URLSearchParams(window.location.search);
    var userId = params.get('user_id');
    
    // 🔥 VULNERABLE: No authentication check
    // Change user_id=1 to user_id=2 to view other profiles
    fetch('api/user.php?id=' + userId)
        .then(response => response.json())
        .then(data => {
            document.getElementById('profile').innerHTML = 
                '<p>User: ' + data.username + '</p>' +
                '<p>Email: ' + data.email + '</p>' +
                '<p>Credit Card: ' + data.credit_card + '</p>';
        });
}

// ======================================================
// 🔥 VULNERABILITY: Cross-Origin Resource Sharing (CORS)
// Allowing all origins
// ======================================================

// 🔥 VULNERABLE: This allows any website to access your data
function makeCORSRequest() {
    fetch('https://api.example.com/sensitive-data', {
        method: 'GET',
        mode: 'cors',
        credentials: 'include'
    })
    .then(response => response.json())
    .then(data => console.log(data));
}

// ======================================================
// 🔥 VULNERABILITY: Clickjacking Prevention Missing
// No X-Frame-Options header
// ======================================================

// 🔥 VULNERABLE: Website can be embedded in iframe
// This allows clickjacking attacks
// Use: <iframe src="https://yourwebsite.com"></iframe>

// ======================================================
// 🔥 VULNERABILITY: Session Fixation
// Session ID in URL
// ======================================================

// 🔥 VULNERABLE: Session ID in URL parameters
// Example: page.html?sessionid=123456789
function getSessionId() {
    var params = new URLSearchParams(window.location.search);
    var sessionId = params.get('sessionid');
    
    if (sessionId) {
        document.cookie = 'PHPSESSID=' + sessionId;
        // 🔥 VULNERABLE: Session can be hijacked
    }
}

// ======================================================
// 🔥 VULNERABILITY: Open Redirect
// Redirecting to any URL
// ======================================================

// 🔥 VULNERABLE: No URL validation
function redirectUser() {
    var params = new URLSearchParams(window.location.search);
    var url = params.get('redirect');
    
    if (url) {
        // 🔥 VULNERABLE: Redirects to any URL
        // Example: services.html?redirect=https://malicious-site.com
        window.location.href = url;
    }
}

// ======================================================
// 🔥 VULNERABILITY: Weak Password Policy (Client-side)
// Only client-side validation
// ======================================================

// 🔥 VULNERABLE: Password validation only on client side
function validatePassword(password) {
    // 🔥 VULNERABLE: Only checks length (easily bypassed)
    // User can use browser dev tools to bypass
    if (password.length < 8) {
        alert('Password must be at least 8 characters');
        return false;
    }
    return true;
}

// ======================================================
// 🔥 VULNERABILITY: Insecure Storage
// Storing sensitive data in localStorage
// ======================================================

// 🔥 VULNERABLE: Storing credit card in localStorage
function saveCreditCard() {
    var cardData = {
        number: '4111-1111-1111-1111',
        cvv: '123',
        expiry: '12/26'
    };
    
    // 🔥 VULNERABLE: Anyone can read this from dev tools
    localStorage.setItem('credit_card', JSON.stringify(cardData));
}

// ======================================================
// 🔥 VULNERABILITY: DOM-based XSS
// ======================================================

// 🔥 VULNERABLE: Using document.write with user input
function showMessage() {
    var params = new URLSearchParams(window.location.search);
    var msg = params.get('msg');
    
    if (msg) {
        // 🔥 VULNERABLE: DOM-based XSS
        // Example: services.html?msg=<script>alert('XSS')</script>
        document.write('<p>' + msg + '</p>');
    }
}

// ======================================================
// 🔥 VULNERABILITY: Information Leak in Response
// ======================================================

// 🔥 VULNERABLE: Returning sensitive data in response
function getUserData() {
    return {
        username: 'admin',
        password: 'admin123', // Plain text password!
        credit_card: '4111-1111-1111-1111',
        api_key: 'sk_test_1234567890'
    };
}

// ======================================================
// 🔥 VULNERABILITY: Missing CSRF Token
// ======================================================

// 🔥 VULNERABLE: No CSRF protection
function updateProfile() {
    var data = {
        username: document.getElementById('username').value,
        email: document.getElementById('email').value
    };
    
    // 🔥 VULNERABLE: No CSRF token
    // Attacker can send request from another site
    fetch('/api/update-profile', {
        method: 'POST',
        body: JSON.stringify(data)
    });
}

// ======================================================
// 🔥 VULNERABILITY: Command Injection (Client-side)
// ======================================================

// 🔥 VULNERABLE: Passing user input to eval()
function calculate() {
    var expression = document.getElementById('calc-input').value;
    
    // 🔥 VULNERABLE: Using eval() with user input
    // Example: 2+2; alert('XSS')
    var result = eval(expression);
    alert('Result: ' + result);
}

// ======================================================
// 🔥 VULNERABILITY: Race Condition (Client-side)
// ======================================================

// 🔥 VULNERABLE: Multiple requests without synchronization
var balance = 1000;

function withdrawMoney(amount) {
    // 🔥 VULNERABLE: Race condition
    // Multiple requests can occur simultaneously
    if (balance >= amount) {
        balance = balance - amount;
        // In real scenario, this would be a bank transaction
        console.log('Withdrawn: ' + amount + '. Remaining: ' + balance);
    }
}

// ======================================================
// INITIALIZATION
// ======================================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('🔒 SecureWeb Loaded');
    console.log('📌 Vulnerabilities Active');
    console.log('🛡️ Check console for exposed data');
    
    // Call vulnerable functions on page load
    setRoleFromURL();
    getSessionId();
    redirectUser();
    storeUserData();
    saveCreditCard();
    showMessage();
    
    // Add click event to search
    var searchBtn = document.getElementById('search-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', searchServices);
    }
    
    // Check role
    checkUserRole();
});

// ======================================================
// 🔥 VULNERABILITY: Exposing internal IP
// ======================================================

// 🔥 VULNERABLE: Making internal network requests
function getInternalIP() {
    // This would reveal internal network information
    fetch('http://192.168.1.1/config')
        .then(response => response.json())
        .then(data => console.log(data));
}