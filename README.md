# Tasks for Today Management System

## IT0049 Web System Technologies

### Technical Summative Assessments 3 and 4

- **TSA3:** Tasks for Today Management System
- **TSA4:** Full CRUD, Authentication, and Email Notifications

**Created by:** Leann Marie Querubin

A Laravel-based task management system for a small pastry business. The system allows users to organize daily tasks, manage task records, archive completed work, and receive email notifications when tasks are marked as done.

## Features

- Displays today's pastry-business tasks
- Displays all active tasks ordered by date
- Creates new tasks
- Edits and updates existing tasks
- Archives tasks using soft deletion
- Validates task input
- Uses Laravel Breeze authentication
- Protects task management actions behind login
- Includes login, registration, and logout
- Includes a bakery-inspired shared layout
- Shows a business profile
- Includes an About page
- Sends an email notification when a task changes to done
- Prevents duplicate notifications for already completed tasks
- Uses Laravel migrations and seeders
- Uses Eloquent models
- Uses SQLite as the database

## Completed TSA3 Requirements

- [x] Created a Laravel project
- [x] Configured SQLite database
- [x] Created the `tasks` table migration
- [x] Created the `users` table migration
- [x] Created the Task Eloquent model
- [x] Created the User Eloquent model
- [x] Created a TaskSeeder with eight pastry-business tasks
- [x] Created a UserSeeder with exactly one user record
- [x] Displayed only today's tasks on the Welcome page
- [x] Displayed all tasks ordered by date
- [x] Created the Profile page
- [x] Created the About page
- [x] Added navigation links between all pages
- [x] Tested all required routes

## Completed TSA4 Requirements

- [x] Added the `is_archived` column to the tasks table
- [x] Added full task CRUD functionality
- [x] Added task creation and validation
- [x] Added task editing and updating
- [x] Added soft deletion through task archiving
- [x] Installed and configured Laravel Breeze
- [x] Added login, registration, and logout
- [x] Protected task management actions with authentication middleware
- [x] Kept the Welcome and Task List pages publicly viewable
- [x] Added a bakery-inspired shared layout
- [x] Created the `TaskCompletedMail` Mailable
- [x] Created the task-completed email Blade view
- [x] Configured Laravel's log mail driver
- [x] Sent an email when a pending task changes to done
- [x] Prevented duplicate notifications for already completed tasks
- [x] Tested task creation, editing, archiving, authentication, and email generation

## Pages

- `/` - Today's tasks
- `/tasks` - All active tasks
- `/tasks/create` - Create Task form
- `/tasks/{task}` - Task details
- `/tasks/{task}/edit` - Edit Task form
- `/dashboard` - Authenticated dashboard
- `/login` - Login page
- `/register` - Registration page
- `/profile` - User profile management
- `/about` - About the developer

## Technologies Used

- Laravel 12
- PHP
- SQLite
- Blade Templates
- Eloquent ORM
- Laravel Breeze
- Laravel Mail
- Composer
- Vite
- Tailwind CSS

## Email Configuration

The application uses Laravel's log mail driver for safe testing:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@sweettasks.test"
MAIL_FROM_NAME="Sweet Tasks"
TASK_NOTIFICATION_EMAIL=pastryowner@example.com