# Subscription & Messaging Management System

A Laravel-based web application for managing subscriptions, packages, and sending bulk SMS/WhatsApp messages to clients.

## Features

- **User Authentication**: Login, registration, and password reset functionality
- **Antenna Brand Management**: Create and manage antenna brands
- **Category Package Management**: Define package categories
- **Package Sales Management**: 
  - Create and track package sales
  - Monitor renewals, expired subscriptions, and active subscribers
  - Generate reports
- **SMS Messaging**:
  - Send individual SMS messages
  - Send bulk SMS to groups
  - View sent message history
- **WhatsApp Integration**:
  - Send individual WhatsApp messages
  - Send bulk WhatsApp messages to groups
- **Role-Based Access Control**: Different permissions based on user roles
- **SweetAlert Notifications**: User-friendly alert notifications

## Tech Stack

- **Backend**: Laravel 9.x
- **PHP**: ^8.0
- **Frontend**: Laravel Blade Templates
- **LiveWire**: ^2.10 for dynamic components
- **Database**: MySQL/PostgreSQL (configurable)
- **SMS Gateway**: Vonage API
- **Notifications**: RealRashid SweetAlert

## Requirements

- PHP >= 8.0
- Composer
- Node.js & NPM (for asset compilation)
- MySQL or PostgreSQL database
- Vonage API credentials (for SMS functionality)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd <project-directory>
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Update the `.env` file with your database credentials and Vonage API settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

VONAGE_API_KEY=your_api_key
VONAGE_API_SECRET=your_api_secret
VONAGE_BRAND_NAME=your_brand_name
```

### 4. Database Setup

```bash
# Run migrations
php artisan migrate

# (Optional) Seed the database with sample data
php artisan db:seed
```

### 5. Build Assets

```bash
# Compile frontend assets
npm run dev

# For production
npm run production
```

### 6. Start the Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Usage

### Default Routes

- **Login**: `/` or `/login`
- **Dashboard**: `/dashboard` (authenticated users only)
- **Forgot Password**: `/password/reset`

### Main Modules

#### Antenna Brands
- Create: `/brand/create`
- List: `/brand/list`

#### Category Packages
- Create: `/category/create`
- List: `/category/list`

#### Package Sales
- Create Sale: `/sale/{slug}/create`
- List Sales: `/sale/list`
- Renewals: `/list/renewal`
- Expired: `/list/expired`
- Subscribers: `/list/abonne`
- Reports: `/report`

#### SMS & WhatsApp
- Send SMS: `/sms/sent/`
- Send WhatsApp: `/social/{slug}`
- Bulk SMS: `/group/sms/{slug}`
- Bulk WhatsApp: `/group/social/{slug}`
- Sent Messages: `/list/sms/sent`

## Project Structure

```
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/               # Eloquent models
│   │   ├── AntennaBrand.php
│   │   ├── CategoryPackage.php
│   │   ├── Client.php
│   │   ├── PackageSale.php
│   │   ├── SmsMessage.php
│   │   └── User.php
│   └── Providers/            # Service providers
├── config/                   # Configuration files
├── database/
│   ├── factories/            # Model factories
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── views/                # Blade templates
│   ├── js/                   # JavaScript files
│   └── css/                  # CSS files
├── routes/
│   ├── web.php               # Web routes
│   └── api.php               # API routes
└── public/                   # Publicly accessible files
```

## Development

### Running Tests

```bash
# Run PHPUnit tests
vendor/bin/phpunit

# Or using artisan
php artisan test
```

### Code Style

```bash
# Format code with Laravel Pint (if installed)
./vendor/bin/pint
```

## Security

- Passwords are hashed using bcrypt
- CSRF protection enabled on all forms
- Rate limiting on authentication endpoints
- Role-based access control implemented

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, please contact the development team or open an issue in the repository.

---

**Note**: Make sure to configure your Vonage API credentials properly for SMS and WhatsApp functionality to work correctly.
