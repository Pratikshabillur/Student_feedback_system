# Student Feedback System

A web-based system for students to provide feedback about their teachers and raise concerns anonymously.

## Features

- User Roles:
  - Students: Submit feedback and raise concerns
  - Teachers: View feedback for their subjects
  - Admin: Manage teachers, subjects, and view all feedback/concerns

- Secure Authentication:
  - Role-based access control
  - Session management
  - Password hashing

- Feedback System:
  - Rate teachers on a 1-5 scale
  - Subject-specific feedback
  - Anonymous concerns
  - Detailed feedback text

## Setup Instructions

### Prerequisites
- PHP 8.0 or higher
- MySQL/MariaDB
- Web Server (Apache/Nginx)
- Modern Web Browser (Chrome, Firefox, Safari)

### Installation Steps

1. **Clone the Repository**
   ```bash
   git clone [repository-url]
   cd studentFeedBack
   ```

2. **Database Setup**
   - Create a MySQL database named 'student_feedback'
   - Import the database structure:
     ```bash
     mysql -u root -p < database/init.sql
     ```

3. **Configuration**
   - Update database credentials in `config/database.php`
   - Ensure PHP session directory is writable
   - Configure web server document root to point to project directory

4. **Frontend Assets**
   - The project uses modern CSS and JavaScript
   - Ensure web server serves static assets correctly
   - Cache control headers recommended for assets

5. **Default Admin Account**
   - Username: admin
   - Password: password
   - **Important**: Change these credentials immediately after first login

### Features

#### Modern UI/UX
- Responsive design for all devices
- Smooth animations and transitions
- Interactive feedback system
- Modern dashboard layouts
- Real-time notifications
- Loading states and progress indicators

#### Security Features
- Password hashing
- Session management
- Role-based access control
- Input validation
- CSRF protection

#### User Roles
- Admin: Full access to all features
- Teachers: View and manage feedback for their subjects
- Students: Submit feedback and concerns

### Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

### Troubleshooting
- Ensure PHP error reporting is enabled during development
- Check browser console for JavaScript errors
- Verify database connections
- Clear browser cache after updates

### Contributing
1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a new Pull Request

## Directory Structure

```
studentFeedBack/
├── admin/              # Admin dashboard and management pages
├── config/             # Configuration files
├── database/           # Database initialization scripts
├── includes/           # Shared PHP files
├── student/            # Student dashboard
├── teacher/            # Teacher dashboard
├── requirements.txt    # Project dependencies
└── README.md          # This file
```

## Security Notes

- Always use HTTPS in production
- Change default admin password
- Regularly backup the database
- Keep PHP and dependencies updated

## Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a new Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.
