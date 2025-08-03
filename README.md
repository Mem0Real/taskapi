# Task Manager API

A simple RESTful Task Management API built with vanilla PHP, SQLite, and Docker, implementing CRUD operations with filtering and testing capabilities.

## Features

- **Endpoints**:
  - `POST /tasks`: Create a new task.
  - `GET /tasks`: Retrieve all tasks.
  - `GET /tasks/{id}`: Retrieve a task by ID.
  - `PUT /tasks/{id}`: Update a task by ID.
  - `DELETE /tasks/{id}`: Delete a task by ID.
  - `DELETE /tasks`: Delete all tasks.
  - `GET /tasks?status=completed`: Filter tasks by status (e.g., `completed`, `pending`, `in-progress`).
- **Bonus Features**:
  - Interactive `curl`-based test script (`test-api.sh`) for all endpoints.
  - Input validation for task creation and updates (e.g., title length, valid status).
- **Tech Stack**:
  - Vanilla PHP (OOP, MVC-like structure).
  - SQLite with PDO.
  - Dockerized with PHP-FPM and Nginx.
- **Error Handling**: Returns JSON error messages for invalid requests (e.g., missing title, invalid ID).

## Prerequisites

### With Docker

- **Docker**: Install Docker and Docker Compose.
- **Dependencies**: None (Docker handles PHP 8.3, SQLite, and Nginx).

### Without Docker

- **PHP**: Version 8.3 or higher with PDO-SQLite extension.
- **SQLite**: Version 3 or higher.
- **Web Server**: Nginx or Apache (configured to serve PHP).
- **curl**: For running the test script (optional).

## Installation

### With Docker

1. Clone the repository:
   ```bash
   git clone https://github.com/Mem0Real/taskapi.git
   cd taskapi
   ```
2. Start the containers:
   ```bash
   docker compose up -d
   ```
3. Access the API at `http://localhost:8080/tasks`.

### Without Docker

1. Clone the repository:
   ```bash
   git clone https://github.com/Mem0Real/taskapi.git
   cd taskapi
   ```
2. Ensure PHP 8.3 and SQLite are installed:
   - Ubuntu: `sudo apt-get install php8.3 php8.3-sqlite3 sqlite3`
   - Windows: Install PHP 8.3 and SQLite (e.g., via XAMPP).
3. Configure a web server (e.g., Nginx) to serve the `public/` directory:
   - Example Nginx config:
     ```nginx
     server {
         listen 80;
         server_name localhost;
         root /path/to/taskapi/public;
         index index.php;
         location / {
             try_files $uri $uri/ /index.php?$query_string;
         }
         location ~ \.php$ {
             fastcgi_pass 127.0.0.1:9000; # Adjust for your PHP-FPM setup
             fastcgi_index index.php;
             fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
             include fastcgi_params;
         }
     }
     ```
4. Start the web server and PHP-FPM.
5. Access the API at your server’s URL (e.g., `http://localhost/tasks`).

## Running Tests

1. Make the test script executable (one-time setup per system):
   ```bash
   chmod +x test-api.sh
   ```
2. Run the interactive test script:
   ```bash
   ./test-api.sh
   ```
   - Follow prompts to test all endpoints.
   - Outputs JSON responses with line breaks for readability.

## Notes

- The API uses PDO for secure SQLite interactions.
- Input validation ensures title length (<255 characters) and valid status values.
- The `test-api.sh` script provides an interactive way to test all endpoints.
- The `id` auto-increment resets to 1 after `DELETE /tasks` or when the table is empty.
- No external PHP dependencies; all code is vanilla PHP.
