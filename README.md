# Graduation Project Management System (GPMS)

This application is a specialized web platform designed using the Laravel framework and Bootstrap to manage the administration, submission, and evaluation workflows of university graduation projects.

## System Roles and Permissions

The system utilizes custom Middleware to implement Role-Based Access Control (RBAC), dividing permissions into three main dashboards:

### 1. Admin Module
* Managing system users including students, supervisors, and departments.
* Assigning graduation projects to specific departments and academic supervisors.
* Viewing system-wide metrics such as total users and active projects.

### 2. Supervisor Module
* Accessing a dedicated list of assigned projects.
* Reviewing project information and checking registered group members.
* Downloading documentation, source codes, and files submitted by students.
* Submitting evaluation scores (out of 100) along with academic feedback.

### 3. Student Module
* Tracking the current progress and status of the graduation project.
* Uploading project files, reports, and deliverables.
* Managing uploaded files (Edit and Delete functionalities).

## Technical Specifications

* Backend Architecture: Laravel (PHP)
* Frontend Interface: Bootstrap 5 and Bootstrap Icons
* Database Management: MySQL / Eloquent ORM
* Authentication System: Laravel Breeze

## Database Structure

The database configuration links models through standard Eloquent relationships:
* Project Model holds a 'HasMany' relation with the Student Model.
* Project Model holds a 'HasMany' relation with the ProjectFile Model.
* Supervisor Model holds a 'HasMany' relation with the Project Model.
* Department Model holds a 'HasMany' relation with both Project and Student Models.

## Setup and Local Installation

To run this repository locally, execute the following commands in the terminal:

1. Clone the project files into your local directory.
2. Run `composer install` to download dependencies.
3. Run `npm install && npm run build` for assets compilation.
4. Set up the `.env` configuration file and adjust the database credentials.
5. Generate the application key using `php artisan key:generate`.
6. Apply database migrations and seeders using `php artisan migrate --seed`.
7. Launch the local development server using `php artisan serve`.