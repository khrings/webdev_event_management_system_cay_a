# Event Management Application

A Symfony application for managing venues and events with both web CRUD interfaces and JWT-protected REST API.

## Features

- **Web Interface**: Full CRUD operations for Venues and Events
- **REST API**: JWT-protected API endpoints using API Platform
- **Authentication**: User registration and login
- **Sample Data**: Pre-loaded fixtures with sample users, venues, and events

## Entities

### User
- Email (unique)
- Password (hashed)
- Roles

### Venue
- Name
- Address
- Capacity

### Event
- Title
- Description
- Start Date & End Date
- Price
- Max Attendees
- Status (draft, published, cancelled, completed)
- Belongs to a Venue (ManyToOne)

## Setup Instructions

### 1. Enable PHP Extensions

Edit your `php.ini` file (typically at `C:\xampp\php\php.ini`) and uncomment these lines:

```ini
extension=pdo_mysql
extension=sodium
```

Restart your web server after making these changes.

### 2. Start Docker Containers

```bash
cd cay
docker-compose up -d
```

This starts MySQL and other required services.

### 3. Create Database Tables

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

### 4. Load Sample Data

```bash
php bin/console doctrine:fixtures:load
```

This creates:
- 5 sample users (user1@example.com through user5@example.com, all with password: `password123`)
- 8 venues
- 15 events

### 5. Start the Development Server

```bash
symfony server:start
```

Or using PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

## Usage

### Web Interface

- **Home**: http://localhost:8000/
- **Login**: http://localhost:8000/login
- **Register**: http://localhost:8000/register
- **Venues**: http://localhost:8000/venue
- **Events**: http://localhost:8000/event

### REST API

The API is available at http://localhost:8000/api

#### Get JWT Token

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user1@example.com","password":"password123"}'
```

This returns a JWT token:

```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9..."
}
```

#### Access Protected API Endpoints

Use the token in the Authorization header:

```bash
# Get all venues
curl http://localhost:8000/api/venues \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"

# Get all events
curl http://localhost:8000/api/events \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"

# Get single venue
curl http://localhost:8000/api/venues/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"

# Create a new venue
curl -X POST http://localhost:8000/api/venues \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "New Venue",
    "address": "123 Main St",
    "capacity": 500
  }'

# Update a venue
curl -X PUT http://localhost:8000/api/venues/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Venue",
    "address": "456 Oak Ave",
    "capacity": 750
  }'

# Delete a venue
curl -X DELETE http://localhost:8000/api/venues/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### API Endpoints

- `GET /api/venues` - List all venues
- `POST /api/venues` - Create a venue
- `GET /api/venues/{id}` - Get single venue
- `PUT /api/venues/{id}` - Update a venue
- `DELETE /api/venues/{id}` - Delete a venue

- `GET /api/events` - List all events
- `POST /api/events` - Create an event
- `GET /api/events/{id}` - Get single event
- `PUT /api/events/{id}` - Update an event
- `DELETE /api/events/{id}` - Delete an event

- `GET /api/users` - List all users
- `POST /api/users` - Create a user
- `GET /api/users/{id}` - Get single user
- `PUT /api/users/{id}` - Update a user
- `DELETE /api/users/{id}` - Delete a user

## Sample Credentials

- Email: `user1@example.com` (Admin)
- Email: `user2@example.com`
- Email: `user3@example.com`
- Email: `user4@example.com`
- Email: `user5@example.com`

All users have password: `password123`

## API Documentation

Once the server is running, visit:
- API Platform documentation: http://localhost:8000/api

## Technologies Used

- Symfony 7.4
- API Platform 4.2
- Doctrine ORM
- Lexik JWT Authentication Bundle
- Twig Templates
- Bootstrap 5
- MySQL 8.0
- Docker

## Project Structure

```
src/
├── Controller/        # Web and API controllers
│   ├── EventController.php
│   ├── VenueController.php
│   ├── SecurityController.php
│   ├── RegistrationController.php
│   └── HomeController.php
├── Entity/           # Doctrine entities
│   ├── User.php
│   ├── Venue.php
│   └── Event.php
├── Repository/       # Database repositories
└── DataFixtures/     # Sample data fixtures

templates/
├── home/
├── security/
├── registration/
├── venue/
└── event/

config/
├── packages/         # Bundle configurations
├── routes.yaml      # Route definitions
└── services.yaml    # Service container configuration
```

## Security

- Passwords are hashed using Symfony's password hasher
- API endpoints are protected with JWT authentication
- Web interface uses CSRF protection
- Form validation on all inputs

## Troubleshooting

### "could not find driver" Error

Enable the PDO MySQL extension in your php.ini file:
```ini
extension=pdo_mysql
```

### JWT Token Issues

Regenerate JWT keys:
```bash
php bin/console lexik:jwt:generate-keypair --overwrite
```

### Database Connection Failed

Check that Docker containers are running:
```bash
docker-compose ps
```

Verify DATABASE_URL in `.env` file matches your configuration.
