# Lawrence Jackson Lawn Service Website

A mobile-first web application for Lawrence Jackson's lawn care business in St. Louis, featuring client registration, appointment booking, and an admin dashboard.

## About the Project

This project provides Lawrence Jackson Lawn Service with a professional online presence and business management system. The application includes:

- **Public Website**: Home, About, Services, and Contact pages
- **Client Portal**: Registration, login, appointment booking, and profile management
- **Admin Panel**: Appointment management, client oversight, and business analytics
- **Email Notifications**: Appointment confirmations and reminders
- **Live Chat Integration**: Tawk.to for customer support
- **Contact Form**: With spam prevention
- **Responsive Design**: Mobile-first approach with WCAG 2.2 AA accessibility

## Tech Stack

- **Backend**: PHP 7.4+ with MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Hosting**: cPanel with Apache
- **Security**: bcrypt password hashing, CSRF protection, prepared statements
- **Version Control**: Git
- **Design**: Google Stitch (Phase 0 completed)

## Getting Started

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- Composer (for dependency management)
- Git for version control
- cPanel access for hosting

### Installation

1. Clone the repository:
   ```bash
   git clone [repository-url]
   cd LJ-LawnService
   ```

2. Copy configuration template:
   ```bash
   cp includes/config-template.php includes/config.php
   ```

3. Edit `includes/config.php` with database credentials and environment settings

4. Import database schema:
   ```bash
   mysql -u username -p database_name < sql/schema.sql
   ```

5. (Optional) Import seed data:
   ```bash
   mysql -u username -p database_name < sql/seed-data.sql
   ```

6. Set proper file permissions:
   ```bash
   find . -type d -exec chmod 755 {} \;
   find . -type f -exec chmod 644 {} \;
   chmod 600 includes/config.php
   ```

7. Set up .htaccess configuration:
   ```bash
   cp public/.htaccess.example public/.htaccess
   # Edit public/.htaccess as needed for your environment
   ```

8. Access the site via local development server or staging URL

### Configuration

- **Database**: Edit `includes/config.php` with production credentials
- **Email**: Configure SMTP settings in `includes/config.php`
- **Environment**: Set `ENVIRONMENT` constant to 'development', 'staging', or 'production'
- **Sessions**: Review session configuration for security

## Project Structure

```
LJ-LawnService/
├── admin/              # Admin panel pages
├── assets/             # Public assets (CSS, JS, images, fonts)
├── auth/               # Authentication pages
├── client/             # Client portal pages
├── design/             # Design mockups and documentation
├── docs/               # Project documentation
├── includes/           # PHP utilities and config
├── public/             # Public-facing pages
├── sql/                # Database schema and migrations
├── .gitignore          # Git ignore rules
└── README.md           # This file
```

## Development Workflow

- **Branching**: `main` (production), `staging` (testing), `dev` (development)
- **Commits**: Use conventional commits (feat:, fix:, docs:, etc.)
- **Code Review**: Required for `main` branch changes
- **Testing**: Test on staging before production deployment

## Deployment

- **Staging**: `https://staging.lawrencejacksonlawnservice.com`
- **Production**: `https://lawrencejacksonlawnservice.com`
- **Backup**: Daily database dumps, weekly full site backups (automated)

## Documentation

- `docs/DATABASE.md`: Database schema and relationships
- `docs/SECURITY.md`: Security measures and best practices
- `docs/API.md`: Internal API endpoints
- `docs/DEPLOYMENT.md`: Deployment procedures
- `docs/CPANEL_SETUP.md`: cPanel configuration guide
- `design/README.md`: Design system documentation

## Contact

- **Business Owner**: Lawrence Jackson
- **Phone**: 314-258-3229
- **Email**: [to be provided]
- **Developer**: [your contact info]

## License

Proprietary software for Lawrence Jackson Lawn Service. All rights reserved.
