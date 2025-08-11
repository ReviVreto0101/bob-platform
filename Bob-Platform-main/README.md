# Bob Beach Reservation Platform

This project is a beach management system developed using Laravel. It allows users to create beaches and dynamically add rows of loungers, specifying different types and prices for each beach.

## Installation

1. Clone the repository:

```bash
git clone https://github.com/yourusername/beach-reservation-platform.git
cd beach-reservation-platform
```

2. Install dependencies:

```
composer install

npm install

npm run dev

```
3.Copy the .env.example file to .env:
```
cp .env.example .env
```
## Configuration

1. Set up your environment variables in the .env file:

Update the following variables with your settings:

```
APP_NAME=Bob Beach Reservation
APP_ENV=local
APP_KEY=base64:yourappkey
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beach_reservation
DB_USERNAME=root
DB_PASSWORD=yourpassword

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=yourmailtrapusername
MAIL_PASSWORD=yourmailtrappassword
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=noreply@beachreservation.com
MAIL_FROM_NAME="${APP_NAME}"
```
2.Generate an application key:

```
php artisan key:generate
```

## Database Setup
1. Run the migrations:

```
php artisan migrate
```

2. Seed the database (optional):

```
php artisan db:seed
```

## Running the Application
1. Serve the application:

```
php artisan serve
```

