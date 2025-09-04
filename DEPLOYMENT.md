# Deployment Guide - Kosin Aja

## System Requirements

### Server Requirements
- **Operating System**: Windows, Linux, or macOS
- **Web Server**: Apache 2.4+ or Nginx
- **PHP**: 8.1+
- **Database**: MySQL 8.0+
- **Memory**: Minimum 512MB RAM
- **Storage**: Minimum 100MB free disk space

### PHP Extensions Required
- PDO
- MySQLi
- cURL
- JSON
- OpenSSL
- Mbstring

## Installation Steps

### 1. Download and Extract
1. Download the latest version of Kosin Aja
2. Extract the files to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\kosin-aja\`
   - **WAMP**: `C:\wamp64\www\kosin-aja\`
   - **Linux**: `/var/www/html/kosin-aja/`

### 2. Database Setup
1. Create a new MySQL database:
   ```sql
   CREATE DATABASE kosin_aja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Import the database schema:
   ```bash
   mysql -u username -p kosin_aja < database/kosin_aja.sql
   ```

### 3. Configuration
1. Update database configuration in `config/database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'kosin_aja';
   private $username = 'your_db_username';
   private $password = 'your_db_password';
   ```

2. Update application configuration in `config/app.php`:
   ```php
   define('BASE_URL', 'http://yourdomain.com/kosin-aja/');
   define('MIDTRANS_SERVER_KEY', 'your_midtrans_server_key');
   define('GOOGLE_MAPS_API_KEY', 'your_google_maps_api_key');
   ```

### 4. File Permissions
Set appropriate permissions for the following directories:
- `uploads/` - Write permissions for image uploads
- `logs/` - Write permissions for application logs (if implemented)

On Linux/macOS:
```bash
chmod -R 755 uploads/
```

### 5. Web Server Configuration

#### Apache
Ensure `.htaccess` is enabled and the following modules are active:
- mod_rewrite
- mod_headers

#### Nginx
Add the following configuration to your server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

## Testing the Installation

1. Access the application in your browser:
   ```
   http://localhost/kosin-aja/
   ```

2. Test user login with default credentials:
   - **User**: user@kosinaja.com / password
   - **Owner**: owner@kosinaja.com / password
   - **Admin**: admin@kosinaja.com / password

## SSL Configuration (Recommended)

For production environments, configure SSL:
1. Obtain an SSL certificate (Let's Encrypt, commercial CA)
2. Update `config/app.php`:
   ```php
   define('BASE_URL', 'https://yourdomain.com/kosin-aja/');
   ```
3. Configure your web server for HTTPS

## Midtrans Payment Gateway Integration

1. Register for a Midtrans account at https://midtrans.com
2. Obtain your API keys from the Midtrans Dashboard
3. Update the `MIDTRANS_SERVER_KEY` in `config/app.php`
4. Configure payment notifications URL in Midtrans Dashboard:
   ```
   http://yourdomain.com/kosin-aja/payment/notification
   ```

## Google Maps Integration

1. Create a Google Cloud Platform account
2. Enable the Maps JavaScript API
3. Obtain an API key
4. Update `GOOGLE_MAPS_API_KEY` in `config/app.php`

## Backup and Maintenance

### Database Backup
```bash
mysqldump -u username -p kosin_aja > backup/kosin_aja_backup_$(date +%Y%m%d).sql
```

### Regular Maintenance Tasks
1. Clear temporary files monthly
2. Update dependencies regularly
3. Monitor error logs
4. Review and optimize database queries

## Troubleshooting

### Common Issues

1. **500 Internal Server Error**
   - Check PHP error logs
   - Verify file permissions
   - Ensure required PHP extensions are installed

2. **Database Connection Error**
   - Verify database credentials in `config/database.php`
   - Check if MySQL service is running
   - Confirm database exists and is accessible

3. **404 Page Not Found**
   - Verify `.htaccess` file exists in root directory
   - Check web server rewrite rules
   - Confirm file paths in `index.php`

### Log Files
- PHP error logs: Check your web server's error log location
- Application logs: `logs/app.log` (if implemented)

## Security Considerations

1. Change default user passwords after installation
2. Use strong, unique passwords for database and admin accounts
3. Keep PHP and MySQL updated to latest stable versions
4. Regularly backup your data
5. Implement proper file upload validation
6. Use HTTPS for all connections
7. Regularly review and update dependencies

## Performance Optimization

1. Enable PHP OPcache
2. Use MySQL query caching
3. Implement CDN for static assets
4. Optimize database indexes
5. Enable Gzip compression on web server
6. Minify CSS and JavaScript files

## Support

For support, please contact:
- Email: support@kosinaja.com
- Documentation: https://docs.kosinaja.com
- Community Forum: https://community.kosinaja.com

## Changelog

### v1.0.0
- Initial release
- User authentication system
- Kost listing and search functionality
- Booking system
- Payment integration with Midtrans
- Owner dashboard and property management
- Admin panel
- Review and rating system