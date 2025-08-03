# Hospital Management System

A comprehensive Hospital Management System built with PHP, HTML, CSS, and MySQL. This system provides complete CRUD (Create, Read, Update, Delete) operations for managing doctors, patients, appointments, and staff in a hospital environment.

## Features

### 🏥 Core Functionality
- **Admin Authentication**: Secure login system for administrators
- **Dashboard**: Overview with statistics and recent activities
- **Doctors Management**: Add, edit, delete, and view doctor information
- **Patients Management**: Complete patient records management
- **Appointments**: Schedule, manage, and track appointments
- **Staff Management**: Handle hospital staff information

### 🎨 User Interface
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Modern UI**: Clean and professional interface
- **Interactive Modals**: User-friendly forms for data entry
- **Search & Filter**: Easy data discovery and organization
- **Real-time Feedback**: Success and error messages

### 🔒 Security Features
- **Session Management**: Secure admin sessions
- **Input Sanitization**: Protection against XSS attacks
- **Password Hashing**: Secure password storage
- **Access Control**: Protected admin areas

## Installation

### Prerequisites
- XAMPP/WAMP/LAMP server
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser

### Setup Instructions

1. **Download and Setup**
   ```bash
   # Copy the project to your web server directory
   # For XAMPP: C:\xampp\htdocs\Hospital management system
   ```

2. **Database Setup**
   - Start Apache and MySQL in XAMPP Control Panel
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `hospital_management`
   - Import the SQL file: `database/hospital_db.sql`

3. **Configuration**
   - Edit `config/config.php` if needed
   - Update database credentials if different from defaults

4. **Access the System**
   - Open your browser
   - Navigate to: `http://localhost/Hospital%20management%20system`
   - Use default login credentials:
     - **Username**: `admin`
     - **Password**: `admin123`

## File Structure

```
Hospital management system/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   └── js/
│       └── main.js            # JavaScript functionality
├── config/
│   └── config.php             # Database configuration
├── database/
│   └── hospital_db.sql        # Database schema and sample data
├── includes/
│   └── header.php             # Common header component
├── index.php                  # Entry point
├── login.php                  # Admin login page
├── dashboard.php              # Main dashboard
├── doctors.php                # Doctors management
├── patients.php               # Patients management
├── appointments.php           # Appointments management
├── staff.php                  # Staff management
├── logout.php                 # Logout functionality
└── README.md                  # This file
```

## Database Schema

### Tables
- **admins**: Administrator accounts
- **doctors**: Doctor information and schedules
- **patients**: Patient records and medical history
- **appointments**: Appointment scheduling and tracking
- **staff**: Hospital staff management

### Sample Data
The system comes with pre-loaded sample data:
- 3 sample doctors
- 3 sample patients
- 3 sample staff members
- Default admin account

## Usage

### Admin Functions

1. **Login**
   - Access the login page
   - Enter admin credentials
   - Redirected to dashboard upon successful login

2. **Dashboard**
   - View system statistics
   - See recent appointments
   - Quick navigation to all modules

3. **Doctors Management**
   - Add new doctors with specializations
   - Edit doctor information
   - View doctor schedules and fees
   - Delete doctor records

4. **Patients Management**
   - Register new patients
   - Update patient information
   - Track medical history
   - Manage emergency contacts

5. **Appointments**
   - Schedule new appointments
   - Update appointment status
   - Add diagnosis and prescriptions
   - Cancel or reschedule appointments

6. **Staff Management**
   - Add hospital staff
   - Manage departments and positions
   - Track salaries and hire dates
   - Update staff information

## Features in Detail

### Search and Filter
- Real-time search across all modules
- Filter by status (appointments)
- Filter by department (staff)
- Case-insensitive search

### Responsive Design
- Mobile-friendly interface
- Tablet optimization
- Desktop full functionality
- Touch-friendly controls

### Data Validation
- Required field validation
- Email format validation
- Phone number validation
- Date and time validation

### Security Measures
- Session-based authentication
- SQL injection prevention
- XSS protection
- Input sanitization

## Customization

### Adding New Features
1. Create new PHP files following the existing structure
2. Include the config file and authentication
3. Add navigation links in the dashboard
4. Follow the established CSS classes

### Styling Changes
- Edit `assets/css/style.css`
- Maintain responsive design principles
- Use existing color scheme for consistency

### Database Modifications
- Update `database/hospital_db.sql`
- Modify forms in respective PHP files
- Update validation rules as needed

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check XAMPP MySQL service is running
   - Verify database credentials in `config/config.php`
   - Ensure database `hospital_management` exists

2. **Login Issues**
   - Use default credentials: admin/admin123
   - Check if sessions are enabled in PHP
   - Clear browser cookies/cache

3. **Permission Errors**
   - Ensure web server has read/write permissions
   - Check file permissions in the project directory

4. **Page Not Found**
   - Verify correct URL structure
   - Check if .htaccess rules are applied
   - Ensure all files are uploaded correctly

## Support

For issues or questions:
1. Check the troubleshooting section
2. Verify your XAMPP/server setup
3. Review error logs in XAMPP
4. Check browser console for JavaScript errors

## License

This project is developed for educational and practical use. Feel free to modify and adapt according to your needs.

---

**Note**: This is a demonstration system. For production use, additional security measures and features should be implemented based on specific requirements.
