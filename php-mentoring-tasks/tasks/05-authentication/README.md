# Authentication Task Instructions

## Overview
In this task, you will implement user authentication for the PHP application. This will involve creating a login form, handling user sessions, and ensuring that users can securely log in and log out.

## Objectives
1. Create a login form that accepts a username and password.
2. Implement backend logic to authenticate users against a predefined list of users or a database.
3. Manage user sessions to keep users logged in.
4. Create a logout functionality that destroys the user session.

## Steps
1. **Create the Login Form**
   - Create a new file `login.php` in the `src/public` directory.
   - The form should have fields for username and password, and a submit button.

2. **Handle Form Submission**
   - In `login.php`, check if the form is submitted.
   - Validate the input and authenticate the user.

3. **User Authentication**
   - You can use a hardcoded array of users for this task or connect to the database using the `src/config/database.php` for user verification.
   - If the user is authenticated, start a session and redirect them to a protected page.

4. **Session Management**
   - Use PHP sessions to keep track of logged-in users.
   - Create a `logout.php` file that destroys the session and redirects to the login page.

5. **Testing**
   - Ensure that unauthorized users cannot access protected pages.
   - Test the login and logout functionality thoroughly.

## Additional Resources
- PHP Sessions: [PHP Session Documentation](https://www.php.net/manual/en/book.session.php)
- Form Handling in PHP: [PHP Form Handling Documentation](https://www.php.net/manual/en/tutorial.forms.php)

## Expected Outcome
By the end of this task, you should have a functional user authentication system that allows users to log in and out securely.