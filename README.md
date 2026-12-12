## Project Overview

This project consists of a contact management application using Laravel with  Soft Deletes. It includes the following functionalities:

- Add a new contact
- List all contacts
- Edit an existing contact
- View contact details
- Delete a contact (Soft Deletes)

## Contact Validation Rules

<table>
  <thead>
    <tr>
      <td><strong>FIELD</strong></td>
      <td><strong>VALIDATION</strong></td>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>name</td>
      <td>Required | Minimum of 6 characters</td>
    </tr>
    <tr>
      <td>contact</td>
      <td>Required | Must contain exactly 9 digits | Must be unique</td>
    </tr>
    <tr>
      <td>email</td>
      <td>Required | Must be unique</td>
    </tr>
  </tbody>
</table>

## Project Setup and Installation

Follow the steps below to configure and run the project.

### Clone the repository
```
git clone git@github.com:EliveltonEGS/alfasoft-exercicio.git
```

### Navigate to the project directory
```
cd alfasoft-exercicio
```

### Open the project in Visual Studio Code
```
code .
```

### Create a copy of the .env.example file
```
cp .env.example .env
```

### Build and start the Docker containers
```
docker compose up -d --build
```

### List all Docker containers
```
docker ps -a
```

### Set the required file and directory permissions
```
sudo chown -R $(id -u):$(id -g) .
```
```
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Access the PHP container
```
docker exec -it alfasoft-exercicio_app bash
```

### Install Composer dependencies
```
composer install
```

### Run database migrations and seeders
```
php artisan migrate --seed
```

### Configure the MySQL connection for the local environment
```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alfasoft-exercicio
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

### Install frontend dependencies

Node.js and npm must be installed because the project uses Laravel Breeze.

```
npm install
```

### Run the frontend development server
```
npm run dev
```

### Build frontend assets for production
```
npm run build
```

## Accessing the Application

Open the following URL in your browser:

```
http://localhost:8000/
```

### Default Login Credentials

Log in to the application using the following credentials:

- Email
```
admin@admin.com
```

- Password
```
123456
```