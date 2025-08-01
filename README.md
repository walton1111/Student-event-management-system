# Student Event Management System

A full-stack web application built with pure HTML, CSS, JavaScript, PHP, and MySQL for managing student events. Users can create, view, edit, and register for events with a clean, responsive interface.

## 🚀 Features

### User Authentication
- ✅ User registration with validation
- ✅ Secure login/logout system
- ✅ Password hashing with PHP `password_hash()`
- ✅ Session management
- ✅ Protected routes requiring authentication

### Event Management (CRUD Operations)
- ✅ **Create**: Users can create new events
- ✅ **Read**: View all available events and event details
- ✅ **Update**: Edit events (creators only)
- ✅ **Delete**: Remove events (creators only)

### Event Registration System
- ✅ Register for events created by other users
- ✅ Cancel event registrations
- ✅ View personal registrations
- ✅ Prevent duplicate registrations
- ✅ Registration statistics

### User Interface
- ✅ Clean, modern design with gradient themes
- ✅ Responsive layout (mobile, tablet, desktop)
- ✅ Interactive cards and hover effects
- ✅ Form validation with error messages
- ✅ Success/error notifications
- ✅ AJAX-powered actions for smooth UX

### Security Features
- ✅ SQL injection prevention with prepared statements
- ✅ Password hashing and verification
- ✅ Input validation (client and server-side)
- ✅ XSS protection with `htmlspecialchars()`
- ✅ Authorization checks for sensitive operations

## 🛠️ Tech Stack

- **Frontend**: Pure HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache/Nginx with PHP support
- **No frameworks or external libraries used**

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Web browser with JavaScript enabled

## 🔧 Installation & Setup

### 1. Clone or Download the Project
```bash
git clone <repository-url>
# OR download and extract the ZIP file
```

### 2. Database Setup
1. Start your MySQL server
2. Create a new database:
   ```sql
   CREATE DATABASE student_event_management;
   ```
3. Import the database schema:
   ```bash
   mysql -u your_username -p student_event_management < database/setup.sql
   ```
   
   **OR** run the SQL commands directly in your MySQL client:
   ```bash
   mysql -u your_username -p
   ```
   Then copy and paste the contents of `database/setup.sql`

### 3. Configure Database Connection
Edit `config/database.php` and update the database credentials:
```php
define('DB_HOST', 'localhost');     // Your MySQL host
define('DB_NAME', 'student_event_management');
define('DB_USER', 'your_username'); // Your MySQL username
define('DB_PASS', 'your_password'); // Your MySQL password
```

### 4. Web Server Setup

#### Option A: Using XAMPP/WAMP/MAMP
1. Copy the project folder to your web server directory:
   - XAMPP: `htdocs/student-event-management/`
   - WAMP: `www/student-event-management/`
   - MAMP: `htdocs/student-event-management/`
2. Start Apache and MySQL services
3. Access the application at: `http://localhost/student-event-management/`

#### Option B: Using PHP Built-in Server (Development Only)
```bash
cd project-directory
php -S localhost:8000
```
Access at: `http://localhost:8000`

#### Option C: Using Apache/Nginx
1. Configure a virtual host pointing to the project directory
2. Ensure PHP is properly configured
3. Restart your web server

### 5. Test the Installation
1. Navigate to the application URL
2. You should be redirected to the login page
3. Try logging in with the sample accounts:
   - **Email**: `john@example.com` | **Password**: `password`
   - **Email**: `jane@example.com` | **Password**: `password`

## 📁 Project Structure

```
student-event-management/
├── config/
│   └── database.php          # Database configuration
├── includes/
│   ├── auth.php             # Authentication functions
│   └── events.php           # Event management functions
├── css/
│   └── style.css            # Main stylesheet
├── js/
│   └── main.js              # JavaScript functionality
├── database/
│   └── setup.sql            # Database schema and sample data
├── index.php                # Main dashboard
├── login.php                # Login page
├── register.php             # Registration page
├── logout.php               # Logout handler
├── create-event.php         # Event creation form
├── edit-event.php           # Event editing form
├── delete-event.php         # Event deletion handler
├── my-events.php            # User's personal events dashboard
├── ER_DIAGRAM.md            # Database ER diagram documentation
└── README.md                # This file
```

## 🎯 Usage Guide

### Getting Started
1. **Register**: Create a new account or use sample credentials
2. **Login**: Access the system with your credentials
3. **Dashboard**: View all available events

### Creating Events
1. Click "Create Event" in the navigation
2. Fill in event details (title, description, date/time)
3. Submit to create the event

### Managing Events
- **View Events**: Browse all events on the dashboard
- **Register**: Click "Register" on events you want to attend
- **My Events**: View your created events and registrations
- **Edit**: Modify events you created (before they occur)
- **Delete**: Remove events you created

### User Features
- **Profile Management**: View your account information
- **Event Statistics**: See registration counts and activity
- **Responsive Design**: Use on any device

## 🗄️ Database Schema

The system uses three main tables:

- **users**: User account information
- **events**: Event details and metadata
- **registrations**: Many-to-many relationship between users and events

For detailed schema information, see [ER_DIAGRAM.md](ER_DIAGRAM.md)

## 🔒 Security Features

- **Authentication**: Session-based login system
- **Authorization**: Users can only modify their own events
- **SQL Injection Protection**: All queries use prepared statements
- **XSS Prevention**: All output is properly escaped
- **Password Security**: Bcrypt hashing with salt
- **Input Validation**: Client and server-side validation

## 🎨 UI/UX Features

- **Modern Design**: Clean interface with gradient themes
- **Responsive Layout**: Works on mobile, tablet, and desktop
- **Interactive Elements**: Hover effects and smooth transitions
- **Form Validation**: Real-time validation with error messages
- **AJAX Actions**: Seamless registration/cancellation
- **Loading States**: Visual feedback for user actions

## 🧪 Sample Data

The system includes sample data for testing:
- 2 sample users (john@example.com, jane@example.com)
- 3 sample events with different dates
- Sample registrations demonstrating the system

**Default Password**: `password` (for all sample accounts)

## 🐛 Troubleshooting

### Common Issues

**Database Connection Failed**
- Check database credentials in `config/database.php`
- Ensure MySQL server is running
- Verify database exists and is accessible

**Page Not Loading**
- Ensure web server is running
- Check PHP is properly configured
- Verify file permissions

**Login Issues**
- Clear browser cache and cookies
- Check database connection
- Verify user exists in database

**Events Not Displaying**
- Check database connection
- Ensure sample data was imported
- Verify PHP error logs

### Debug Mode
To enable error reporting for debugging, add this to the top of PHP files:
```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

## 📝 Development Notes

### Code Structure
- **Modular Design**: Separate files for different functionalities
- **DRY Principle**: Reusable functions and components
- **Clean Code**: Well-commented and readable
- **Security First**: All inputs validated and sanitized

### Browser Compatibility
- Modern browsers (Chrome, Firefox, Safari, Edge)
- JavaScript ES6+ features used
- CSS Grid and Flexbox for layouts
- Responsive design with media queries

## 🤝 Contributing

This is an educational project demonstrating full-stack development without frameworks. Feel free to:
- Report bugs or issues
- Suggest improvements
- Fork and enhance the codebase
- Use as a learning resource

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🎓 Educational Purpose

This project demonstrates:
- Full-stack web development
- Database design and relationships
- User authentication and authorization
- CRUD operations
- Responsive web design
- Security best practices
- Clean code principles

Perfect for learning web development fundamentals without the complexity of frameworks!