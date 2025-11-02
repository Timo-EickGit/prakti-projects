# CRUD Operations with a Database

This task focuses on implementing Create, Read, Update, and Delete (CRUD) operations using a database in your PHP application. Follow the instructions below to complete this task.

## Prerequisites

Before you start, ensure that you have the following:

- Docker installed on your machine.
- Basic understanding of PHP and SQL.
- A running instance of a database (e.g., MySQL) accessible from your application.

## Task Instructions

1. **Database Configuration**:
   - Open the `src/config/database.php` file.
   - Configure the database connection settings (host, username, password, database name) according to your local setup.

2. **Create a Model**:
   - In the `src/app/Models/ExampleModel.php`, implement methods for interacting with the database:
     - `create($data)`: Insert a new record into the database.
     - `read($id)`: Retrieve a record by its ID.
     - `update($id, $data)`: Update an existing record.
     - `delete($id)`: Delete a record by its ID.

3. **Create a Controller**:
   - In the `src/app/Controllers/HomeController.php`, add methods that utilize the `ExampleModel` to handle CRUD operations:
     - `create()`: Handle the creation of a new record.
     - `read()`: Handle the retrieval of a record.
     - `update()`: Handle the updating of a record.
     - `delete()`: Handle the deletion of a record.

4. **Set Up Routes**:
   - Modify the routing in `src/public/index.php` to map URLs to the appropriate controller methods for each CRUD operation.

5. **Testing**:
   - Create unit tests in `tests/ExampleTest.php` to ensure that your CRUD operations work as expected.

6. **Run the Application**:
   - Use Docker to build and run your application.
   - Test the CRUD operations through your web browser or a tool like Postman.

## Additional Resources

- [PHP PDO Documentation](https://www.php.net/manual/en/book.pdo.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Docker Documentation](https://docs.docker.com/get-started/)

## Submission

Once you have completed the task, ensure that all code is committed to your version control system and submit a pull request for review.