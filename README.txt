================================================================================
                     HERALD LIBRARY MANAGEMENT SYSTEM
                              README FILE
================================================================================

PROJECT OVERVIEW
================================================================================
Herald Library is a modern, web-based Library Management System built with PHP
and MySQL. It features a sakura-themed interface and enables users to browse,
borrow, and request books. Admins can manage the entire collection using the
Open Library API for book data.


LOGIN CREDENTIALS
================================================================================
DEFAULT ADMIN ACCOUNT (Auto-created on first setup):
- Username: admin
- Password: admin123
- Email: admin@herald.com.np
- Role: Administrator

IMPORTANT:
- All new users MUST register with an @herald.com.np email address
- Only registered users can borrow books
- Users can create their own accounts via the Sign Up page

ADMIN PRIVILEGES:
✓ Add new books (via Open Library API search)
✓ Edit existing book details
✓ Delete books from the library
✓ View all active borrow records
✓ View and manage book requests
✓ Accept/fulfill book requests from users
✓ Return books on behalf of users

USER PERMISSIONS:
✓ Browse library collection (List or Card view)
✓ Search books by title
✓ Filter books by availability status
✓ Borrow available books
✓ Return borrowed books
✓ Request new books from users
✓ View borrowing history
✓ Change personal password
✓ View active borrow status


SETUP INSTRUCTIONS
================================================================================

REQUIREMENTS:
- XAMPP (Apache + MySQL + PHP) or equivalent
- PHP 7.4 or higher with CLI support
- MySQL 5.7 or higher
- Modern web browser (Chrome, Firefox, Safari, Edge)
- Internet connection (for Open Library API)

INSTALLATION STEPS:

1. PREPARE INSTALLATION
   - Download/extract Library folder
   - Place in: C:\xampp\htdocs\Library (Windows)
             OR /Applications/XAMPP/htdocs/Library (Mac)
             OR /opt/lampp/htdocs/Library (Linux)

2. START SERVICES
   - Open XAMPP Control Panel
   - Start Apache server
   - Start MySQL server
   - Wait for both to show green "Running" status

3. DATABASE INITIALIZATION
   - Open web browser
   - Navigate to: http://localhost/Library/
   - System automatically:
     ✓ Creates database 'student_library_db'
     ✓ Creates all tables (users, books, requests, borrows)
     ✓ Creates default admin user (admin/admin123)

4. FIRST LOGIN
   - Login Page: http://localhost/Library/public/login.php
   - Username: admin
   - Password: admin123

5. CREATE YOUR ACCOUNT (Optional)
   - Click "Sign Up" link
   - Use email format: yourname@herald.com.np
   - IMPORTANT: Only @herald.com.np emails are accepted
   - Create your account and login

OPTIONAL CONFIGURATION:
- Database config file: config/db.php
- Modify if your MySQL requires authentication
- Change 'student_library_db' name if needed
- Update host/user/pass variables as required


FEATURES IMPLEMENTED
================================================================================

AUTHENTICATION & USER MANAGEMENT:
✓ User registration with email validation (@herald.com.np required)
✓ Secure login with password hashing (bcrypt)
✓ Session-based authentication
✓ User logout functionality
✓ Change password with current password verification
✓ Role-based access control (Admin vs User)
✓ Automatic admin user creation on first run

BOOK DISCOVERY & BROWSING:
✓ View complete library collection
✓ List view - table format with all details
✓ Card view - visual card format for books
✓ Real-time search by book title
✓ Filter books by status (Available/Borrowed)
✓ Display book metadata (title, author, genre, publish year)
✓ Show availability status with visual badges
✓ View count of active borrows

BOOK MANAGEMENT (Admin Only):
✓ Add new books via Open Library API search
✓ Search 10 most relevant books from Open Library
✓ Auto-fill book details (title, author, genre, year)
✓ Check for duplicate books before adding
✓ Edit book information (title, author, genre, year)
✓ Delete books from library
✓ Prevent deletion if book is currently borrowed

BORROWING SYSTEM:
✓ Borrow available books (one book per user at a time)
✓ Return borrowed books
✓ Verify student identity via email
✓ Track borrow date/time automatically
✓ Track return date/time automatically
✓ View borrowing history (active and returned)
✓ Display borrow status (Borrowed/Returned)
✓ Prevent duplicate borrows of same book
✓ Prevent user from borrowing multiple books simultaneously

BOOK REQUEST SYSTEM:
✓ Users can search and request new books
✓ Search Open Library API for book suggestions
✓ Admin can view all pending requests
✓ Admin can accept request and auto-fetch book from API
✓ Admin can clear/delete requests
✓ Track request submission timestamps

SECURITY FEATURES:
✓ CSRF token protection on all forms
✓ SQL inject & LIMITATIONS
================================================================================

CURRENT LIMITATIONS:

1. EMAIL DOMAIN RESTRICTION
   - Only @herald.com.np email addresses accepted on signup
   - Hardcoded validation in signup.php
   - Workaround: Change validation in signup.php or use test emails

2. SINGLE ACTIVE BORROW PER USER
   - Users can only borrow ONE book at a time
   - Must return book before borrowing another
   - Admin can also only handle one active borrow per user
   - Limitation by design (stated in borrow.php)

3. OPEN LIBRARY API DEPENDENCY
   - Add Book feature requires internet connection
   - Relies on Open Library API for book searching
   - No local book database initially
   - API may be slow or unavailable occasionally

4. NO DUE DATE SYSTEM
   - Books have no return deadline
   - No notification of overdue books
   - No fine calculation for late returns

5. LIMITED SEARCH FUNCTIONALITY
   - Search only works on book TITLE
   - Cannot search by author, genre, or publication year
   - Case-insensitive matching but limited to prefix/contains

6. NO BOOK COVER IMAGES
   - No book cover image storage or display
   - Could be enhanced with Open Library cover API

7. REQUEST SYSTEM LIMITATIONS
   - Requests show "Guest" as requester (not linked to user account)
   - No track of which user requested which book
   - Limited metadata in request storage

8. NO RESERVATION/HOLD SYSTEM
   - Cannot reserve borrowed books
   - No queue for popular books
   - First-come-first-served basis only

9. SESSION MANAGEMENT
   - No automatic logout on inactivity
   - Sessions persist until browser closed
   - No session timeout configuration

10. BOOK VALIDATION
    - Duplicate checking is case-insensitive but may miss variations
    - Example: "The Lord of the Rings" vs "Lord of the Rings"
    - No ISBN validation for book uniqueness

11. USER MANAGEMENT
    - No user deletion/deactivation feature
    - No admin account management
    - Cannot view all users or their activity

12. NO AUDIT LOGGING
    - No tracking of who added/edited/deleted books
    - No logging of all borrow/return actions
    - Cannot trace system changes to specific users
   - Future enhancement: Add email confirmation

4. Limited Search
   - Search currently only searches by book title
   - Future enhancement: Search by author, genre, year

5. No Book Categories or Tags
   - Books only have basic metadata (title, author, genre, year)
   - Future enhancement: Add categories and tags for better organization

6. No Notification System
COMMON ISSUES & SOLUTIONS:

Issue: "Connection refused" or database error
→ Solution: 
  1. Ensure Apache and MySQL are running in XAMPP
  2. Check if MySQL port 3306 is available
  3. Verify config/db.php has correct host/credentials

Issue: "Only @herald.com.np emails allowed" during signup
→ Solution:
  1. This is by design - security restriction
  2. Use test email: user@herald.com.np (any username)
  3. OR modify validation in public/signup.php line 11-12

Issue: Cannot add books - "Admins only" error
→ Solution:
  1. Logout and login as admin (admin/admin123)
  2. Check if your account has admin role in database
  3. Verify is_admin() function returns true

Issue: "Open Library API" not responding when adding books
→ Solution:
  1. Check internet connection
  2. Verify Open Library API is accessible
  3. Try searching for common books (Harry Potter, etc.)
  4. API might be temporarily down - try again later

Issue: Blank page or no CSS styling
→ Solution:
  1. Verify assets/css/style.css exists
  2. Check file path is correct relative to pages
  3. Clear browser cache (Ctrl+Shift+Del)
  4. Open Developer Tools (F12) to check for 404 errors

Issue: Login fails with correct credentials
→ Solution:
  1. Verify database exists: student_library_db
  2. Check tables are created in database
  3. Try resetting database: delete database, reload page
  4. Verify password_hash() function works

Issue: "Headers already sent" error
│
├── index.php                      Entry point - redirects to dashboard
├── readme.txt                     This file
│
├── config/
│   └── db.php                     Database config, table creation, admin init
│
├── includes/
│   ├── header.php                 HTML header, navigation menu, session init
│   ├── footer.php                 HTML footer closing tags
│   └── functions.php              Helper functions (csrf, login, admin check)
│
├── assets/
│   ├── css/
│   │   └── style.css              Sakura-themed styling, responsive design
│   └── img/                       (Images directory - empty)
│
└── public/                        All user-facing pages
    ├── dashboard.php              Main library view, search, filter, view toggle
    ├── login.php                  User login form
    ├── signup.php                 User registration with @herald.com.np validation
    ├── logout.php                 Session destruction
    ├── add.php                    Add books via Open Library API (Admin only)
    ├── edit.php                   Edit book metadata (Admin only)
    ├── delete.php                 Delete books (Admin only)
    ├── borrow.php                 Borrow book form and processing
    ├── return.php                 Return borrowed book form
    ├── borrows.php                View all active/returned borrows, search
    ├── request_book.php           Request new books via Open Library search
    ├── vFEATURES
================================================================================

AUTHENTICATION & AUTHORIZATION:
✓ Session-based authentication
✓ Password hashing with bcrypt (password_hash)
✓ Email validation on registration
✓ Role-based access control (Admin/User)
✓ Login check before accessing protected pages

CSRF PROTECTION:
✓ CSRF tokens generated per session
✓ Token verification on form submissions
✓ Uses hash_equals() for timing-safe comparison
✓ Token regenerated for each session

SQL INJECTION PREVENTION:
✓ Prepared statements on all queries
✓ Parameterized binding for all user inputs
✓ No raw SQL concatenation with user data

XSS (Cross-Site Scripting) PROTECTION:
✓ htmlspecialchars() on all output
✓ UTF-8 encoding specification
✓ ENT_QUOTES flag for double/single quotes

PRODUCTION DEPLOYMENT RECOMMENDATIONS:
⚠ Change default admin password (admin123)
⚠ Set MySQL root password (currently blank)
⚠ Update database credentials in config/db.php
⚠ Enable HTTPS/SSL certificates
⚠ Use secure session cookies (httponly, secure flags)
⚠ Implement rate limiting on login/signup
⚠ Add IP whitelisting for admin functions
⚠ Regular database backups
⚠ Monitor for suspicious activity
⚠ Keep PHP/MySQL updated to latest versions
⚠ Move config directory outside web root
⚠ Implement Web Application Firewall (WAF)


QUICK START GUIDE
================================================================================

FIRST-TIME SETUP (2 minutes):
1. Start XAMPP (Apache + MySQL)
2. Open http://localhost/Library/
3. Auto-creates database and tables
4. Login with: admin / admin123

TYPICAL USER WORKFLOW:
1. Register account (use @herald.com.np email)
2. Login to dashboard
3. Search/browse books
4. Click "Borrow" on available book
5. Use your registered email to confirm
6. Book marked as "Borrowed"
7. Return via "Return" button
8. Confirm with email

ADMIN WORKFLOW:
1. Login as admin
2. "Add Book" - search Open Library
3. Select book and add to library
4. View all borrows in "Borrowing" section
5. Accept/fulfill book requests
6. Edit or delete books as needed

COMMON TASKS:

Add Books to Library:
- Login as admin
- Go to "Add Book" menu
- Search for book title
- Click "+ Add" button
- Book automatically added with metadata

Borrow a Book:
- Login as user
- Find book in library list
- Click "Borrow" button
- Enter your name and email
- Book now "Borrowed" until returned

Return a Book:
- Go to "Return" link
- Confirm book title
- Enter email used to borrow
- Book marked as "Returned"

Request a New Book:
- Login as user
- Go to "Request" menu
- Search book title
- Click "Request 💌"
- Admin will see request and fetch from API


SUPPORT & DOCUMENTATION
================================================================================

For help:
1. Check TROUBLESHOOTING section above
2. Verify database tables in phpMyAdmin
3. Check browser Developer Tools (F12) for errors
4. Verify all files are in correct directories
5. Check error logs in PHP/MySQL

Accessing Database Directly:
- phpMyAdmin: http://localhost/phpmyadmin
- Database: student_library_db
- User: root (no password)
- Tables: Assessment_users, Assessment_books, Assessment_requests, Assessment_borrows

File Permissions (if needed):
- config/db.php: readable by web server
- assets/css/style.css: readable by browser
- No write permissions needed for initial setup


TECHNOLOGY STACK
================================================================================
Frontend:    HTML5, CSS3, Vanilla JavaScript, AJAX
Backend:     PHP 7.4+
Database:    MySQL 5.7+
API:         Open Library API (free, no auth needed)
Architecture: MVC-style (Views in public/, Models/Logic in includes/)
Session:     PHP native sessions


VERSION & CREDITS
================================================================================
Project:     Herald Library Management System
Version:     1.0
Created:     February 2026
Last Updated: February 3, 2026
Theme:       Sakura (pink/coral)
Status:      Fully Functional           (User registration)
    ├── logout.php            (User logout)
    ├── add.php               (Add new book - Admin only)
    ├── edit.php              (Edit book details - Admin only)
    ├── delete.php            (Delete book - Admin only)
    ├── borrow.php            (Borrow a book)
    ├── return.php            (Return a borrowed book)
    ├── borrows.php           (View borrowing history)
    ├── request_book.php      (Request new book)
    ├── view_requests.php     (View all requests - Admin only)
    ├── change_password.php   (Change user password)
    └── ajax.php              (AJAX handlers)


SECURITY NOTES
================================================================================

This application includes the following security measures:

1. CSRF Protection: All forms include CSRF tokens
2. SQL Injection Prevention: Prepared statements used throughout
3. XSS Protection: Output is sanitized with htmlspecialchars()
4. Password Security: Passwords are hashed using PHP password_hash()
5. Session Management: User authentication via sessions

For Production Deployment:
- Change MySQL root password
- Update database configuration
- Enable HTTPS/SSL
- Set secure session parameters
- Implement rate limiting
- Add logging and monitoring
- Regular security updates


SUPPORT & DOCUMENTATION
================================================================================

For more information or issues:
- Check the troubleshooting section above
- Review the code comments in the source files
- Verify all database tables were created (check in phpMyAdmin)
- Ensure PHP session handling is enabled

Database Tables Reference:
- Assessment_users: user_id, username, email, password (hashed), role
- Assessment_books: id, title, author, genre, publish_year
- Assessment_requests: id, title, requested_at
- Assessment_borrows: id, book_id, student_name, student_email, status, 
                      borrowed_at, returned_at


VERSION INFORMATION
================================================================================
Created: February 2026
Last Updated: February 3, 2026
PHP Version: 7.4+
MySQL Version: 5.7+

================================================================================
                            END OF README
================================================================================
