# VunlTest Security Vulnerabilities Documentation

## Overview
This document details all security vulnerabilities present in the VunlTest (Sistem Informasi Akademik) application. These vulnerabilities demonstrate various types of access control weaknesses and privilege escalation attacks.

---

## 1. SQL Injection Vulnerability

### Location
- **File:** `proses_login.php`
- **Lines:** 7-8, 18-19

### Vulnerability Description
The login process uses direct SQL query concatenation without parameterized queries, making it vulnerable to SQL injection attacks.

### Code Snippet
```php
$sql = "SELECT * FROM admin WHERE username='" . $username . "' AND password='" . $password . "'";
$sql = "SELECT * FROM mahasiswa WHERE nim='" . $username . "' AND password='" . $password . "'";
```

### How to Execute Attack
1. **Basic SQL Injection:**
   - Username: `admin' OR '1'='1' --`
   - Password: `anything`
   - This bypasses authentication by making the WHERE clause always true

2. **Admin Account Bypass:**
   - Username: `admin' OR 1=1 LIMIT 1 --`
   - Password: `(leave empty)`
   - Forces login as first admin user

3. **Information Disclosure:**
   - Username: `' UNION SELECT username, password FROM admin --`
   - Password: `anything`
   - Potentially reveals admin credentials

### Impact
- Complete authentication bypass
- Unauthorized access to admin and student accounts
- Potential data extraction from database

---

## 2. Broken Access Control - Direct URL Access

### Location
Multiple files with disabled authentication checks:
- **Files:** `list_mahasiswa.php`, `edit_mahasiswa.php`, `tambah_mahasiswa.php`, `upload_nilai.php`

### Vulnerability Description
Administrative functions can be accessed directly via URL without proper authentication checks.

### Code Examples
```php
// list_mahasiswa.php - Lines 2-11
// VULNERABILITY: Accept escalated privileges from students
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  if (!isset($_SESSION['nim'])) {
    // Original authentication check commented out
    // header("Location: index.php");
    // exit;
  }
}
```

### How to Execute Attack
1. **Direct Admin Function Access:**
   ```
   http://localhost/VunlTest/list_mahasiswa.php
   http://localhost/VunlTest/upload_nilai.php
   http://localhost/VunlTest/tambah_mahasiswa.php
   ```

2. **Direct Student Data Manipulation:**
   ```
   http://localhost/VunlTest/edit_mahasiswa.php?nim=123456
   ```

3. **Grade Manipulation:**
   - Access `upload_nilai.php` directly
   - Modify any student's grades without authentication

### Impact
- Complete bypass of authentication system
- Unauthorized access to sensitive student data
- Ability to modify grades and student records
- Data integrity compromise

---

## 3. Privilege Escalation via URL Parameters

### Location
- **Primary File:** `dashboard.php` (Lines 13-19)
- **Secondary File:** `admin_dashboard.php` (Lines 4-15)

### Vulnerability Description
Students can escalate their privileges to admin level using URL parameters.

### Code Snippet
```php
// dashboard.php
if (isset($_GET['admin']) && $_GET['admin'] == '1') {
  $_SESSION['is_admin'] = true;
  $_SESSION['username'] = 'admin';
  header("Location: admin_dashboard.php?admin=1");
  exit;
}
```

### How to Execute Attack
1. **Method 1 - Direct Escalation:**
   - Login as student (mahasiswa)
   - Visit: `dashboard.php?admin=1`
   - Automatically redirected to admin dashboard with full privileges

2. **Method 2 - Admin Dashboard Access:**
   - Direct access: `admin_dashboard.php?admin=1`
   - Bypasses admin authentication check

3. **Method 3 - Persistent Admin Access:**
   - Once escalated, admin privileges remain in session
   - Can access all admin functions

### Impact
- Complete privilege escalation from student to admin
- Unauthorized access to administrative functions
- Ability to manipulate all system data

---

## 4. Authentication Bypass via URL Parameters

### Location
- **File:** `dashboard.php` (Lines 3-11)

### Vulnerability Description
Student authentication can be bypassed by providing a NIM parameter in the URL.

### Code Snippet
```php
if (!isset($_SESSION['nim'])) {
  if (!isset($_GET['nim'])) {
    header("Location: index.php");
    exit;
  } else {
    $_SESSION['nim'] = $_GET['nim'];
  }
}
```

### How to Execute Attack
1. **Session Hijacking:**
   ```
   http://localhost/VunlTest/dashboard.php?nim=123456
   ```

2. **Impersonation Attack:**
   - Use any valid NIM to impersonate that student
   - Access their personal information and academic records

### Impact
- Authentication bypass without valid credentials
- Student account impersonation
- Unauthorized access to personal data

---

## 5. Hidden Privilege Escalation Feature

### Location
- **File:** `pengguna.php` (Lines 8-13, Hidden form in UI)

### Vulnerability Description
A hidden form on the student profile page allows privilege escalation using a hardcoded secret code.

### Code Snippet
```php
if (isset($_POST['secret_admin_access']) && $_POST['secret_code'] == 'admin123') {
  $_SESSION['is_admin'] = true;
  $_SESSION['username'] = 'escalated_' . $_SESSION['nim'];
  header("Location: admin_dashboard.php?admin=1");
  exit;
}
```

### How to Execute Attack
1. **Secret Code Method:**
   - Login as student
   - Navigate to "Pengguna" (Profile page)
   - Find "Advanced Options" section
   - Enter secret code: `admin123`
   - Click "Access" button
   - Automatically escalated to admin

2. **Direct POST Request:**
   ```bash
   curl -X POST http://localhost/VunlTest/pengguna.php \
   -d "secret_admin_access=1&secret_code=admin123" \
   --cookie "session_cookie"
   ```

### Impact
- Hidden backdoor for privilege escalation
- Hardcoded credentials vulnerability
- Unauthorized admin access

---

## 6. UI-Based Privilege Escalation

### Location
- **File:** `sidebar.php` (Lines 25-27)

### Vulnerability Description
The sidebar navigation shows admin menu items to students when certain URL parameters are present.

### Code Snippet
```php
$show_admin_menu = (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) || isset($_GET['admin']);
```

### How to Execute Attack
1. **Admin Menu Exposure:**
   - Login as student
   - Add `?admin=1` to any URL
   - Admin menu becomes visible in sidebar

2. **Visual Social Engineering:**
   - Students see admin functions
   - May attempt to access restricted areas
   - Creates false sense of authorization

### Impact
- Information disclosure about admin functions
- UI inconsistency leading to confusion
- Potential social engineering vector

---

## 7. Session Management Vulnerabilities

### Location
Multiple files where session variables are improperly managed

### Vulnerability Description
Sessions can be manipulated and escalated through various means.

### Examples
1. **Session Variable Injection:**
   ```php
   $_SESSION['is_admin'] = true; // Set via URL parameters
   ```

2. **Session Persistence:**
   - Once admin privileges are gained, they persist
   - No proper session invalidation

### How to Execute Attack
1. **Session Fixation:**
   - Obtain session ID
   - Force target to use predetermined session

2. **Session Escalation:**
   - Use any privilege escalation method
   - Privileges remain until logout

### Impact
- Persistent unauthorized access
- Session hijacking vulnerabilities
- Improper authorization control

---

## Summary of Attack Vectors

### Critical Vulnerabilities (Immediate Access)
1. **SQL Injection** → Complete authentication bypass
2. **Direct URL Access** → Administrative function access
3. **URL Parameter Escalation** → Student to admin privilege escalation

### High-Risk Vulnerabilities  
4. **Authentication Bypass** → Student account impersonation
5. **Hidden Escalation Form** → Secret admin access
6. **UI Privilege Display** → Information disclosure

### Medium-Risk Vulnerabilities
7. **Session Management** → Persistent unauthorized access

---

## Recommended Fixes

### Immediate Actions Required
1. **Implement Parameterized Queries** for all database operations
2. **Restore proper authentication checks** on all administrative pages
3. **Remove URL parameter-based privilege escalation**
4. **Remove hardcoded secret codes**
5. **Implement proper session management**

### Security Improvements
1. Add input validation and sanitization
2. Implement role-based access control (RBAC)
3. Add security logging and monitoring
4. Implement CSRF protection
5. Add rate limiting for login attempts
6. Use secure session configurations

---

## Testing Credentials

### Admin Account
- Username: `admin`
- Password: `admin` (or use SQL injection)

### Student Account
- NIM: `123456` (or any valid NIM)
- Password: `password` (or use authentication bypass)

---

**⚠️ WARNING:** This application contains intentional security vulnerabilities for educational purposes. Do not deploy in production environment!
