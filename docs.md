# Expense Tracker Web Application — Development Journey

## Project Overview

This project is a simple web-based Expense Tracker built using PHP and MySQL. The goal of the application is to allow users to register, log in, and manage their personal expenses in a structured and organized way.

The application was developed as a learning and portfolio project to understand backend development, authentication systems, database operations, and full deployment on a live server.

---

## Project Goals

The main objectives of this project were:

* Build a working authentication system (register/login/logout)
* Implement CRUD operations for expenses
* Learn session-based user management
* Understand MySQL database design and queries
* Deploy a PHP application to a live hosting environment
* Improve UI/UX using Bootstrap

---

## Technologies Used

* PHP (Core backend logic)
* MySQL (Database)
* HTML (Structure)
* Bootstrap (Styling and layout)
* Apache server (via local development environment)
* Free hosting platform for deployment

---

## Development Journey

### 1. Local Development Setup

The project started in a local development environment using a PHP server setup. Initially, the application was built and tested locally with:

* User registration system
* Login system using sessions
* Basic expense management features

At this stage, the database was running locally and all features were tested using a local server.

---

### 2. Core Features Implementation

The following features were developed step-by-step:

#### Authentication System

* User registration with form validation
* Password hashing for security
* Login system using sessions
* Logout functionality
* Protected routes for authenticated users

#### Expense Management

* Add new expenses with category, amount, note, and date
* Edit existing expenses
* Delete expenses
* View all expenses in a list format

#### Dashboard

* Simple dashboard showing navigation links
* Quick access to main features

---

### 3. Database Design

Two main tables were created:

#### Users Table

Stores user account information such as name, email, and password.

#### Expenses Table

Stores expense records linked to users, including amount, category, notes, and date.

Relationships were handled using a user ID reference.

---

### 4. UI Improvements

Initially, the application had very basic UI with minimal styling.

Later improvements included:

* Bootstrap integration for responsive design
* Card-based layout for forms
* Centered authentication screens
* Improved spacing and form structure
* Consistent styling across pages

The goal was to make the interface clean and easy to use, similar to modern SaaS applications.

---

### 5. Deployment to Live Server

After completing the local version, the project was deployed to a live hosting environment.

The deployment process included:

* Uploading project files to server directory
* Creating a remote MySQL database
* Updating database configuration for live environment
* Importing database tables into hosting database
* Testing full functionality online

---

### 6. Issues Faced and Fixes

During deployment, several issues were encountered and resolved:

#### Database Connection Issues

* Incorrect database credentials initially caused errors
* Fixed by updating host, username, and password correctly

#### Missing Database Tables

* Live database did not contain required tables initially
* Fixed by creating proper schema in hosting database

#### Server-Side Errors

* Some PHP functions were incompatible with hosting environment
* Adjustments were made to ensure compatibility

#### UI Consistency Issues

* Forms initially looked inconsistent
* Improved by standardizing Bootstrap-based design

---

### 7. Final Outcome

The final application is a fully working Expense Tracker with:

* User authentication system
* Full expense CRUD functionality
* Session-based security
* Clean and responsive UI
* Live deployment on a hosting server

---

## Key Learnings

This project helped in understanding:

* How backend authentication works
* How PHP interacts with MySQL databases
* Importance of secure password handling
* Real-world deployment challenges
* Debugging server-side issues
* UI consistency and user experience design

---

## Conclusion

This Expense Tracker project started as a basic local PHP application and evolved into a fully deployed web application. The process provided hands-on experience with full-stack web development, including backend logic, database design, UI improvements, and live deployment.

The project now serves as a strong foundation for building more advanced web applications in the future.

---