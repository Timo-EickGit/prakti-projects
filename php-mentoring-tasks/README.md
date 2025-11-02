# PHP Mentoring Tasks

This project is designed to help you learn PHP through a series of structured tasks. Each task focuses on a specific aspect of PHP development, allowing you to build your skills progressively.

## Project Structure

The project is organized as follows:

- **src/**: Contains the main application code.
  - **public/**: The entry point of the application.
  - **app/**: Contains the MVC components (Models, Views, Controllers).
  - **config/**: Configuration files for the application.

- **tasks/**: Contains individual task directories, each with its own README file that outlines the objectives and instructions for the task.

- **tests/**: Contains unit tests for the application.

- **docker/**: Contains Docker configuration files for setting up the development environment.

- **docker-compose.yml**: Defines the services and configurations for Docker.

- **composer.json**: Lists the dependencies required for the application.

- **phpunit.xml**: Configuration file for PHPUnit.

- **.env.example**: Template for environment variables.

- **Makefile**: Contains commands for managing the application.

## Getting Started

To get started with this project, follow these steps:

1. **Clone the repository**:
   ```
   git clone <repository-url>
   cd php-mentoring-tasks
   ```

2. **Build and run the Docker containers**:
   ```
   docker-compose up --build
   ```

3. **Access the application**:
   Open your web browser and navigate to `http://localhost`.

## Tasks Overview

1. **Hello World**: Create a simple "Hello, World!" PHP script.
2. **Routing**: Set up routing in the application.
3. **Forms Validation**: Create forms and validate user input.
4. **Database CRUD**: Implement CRUD operations with a database.
5. **Authentication**: Implement user authentication.
6. **Tests and CI**: Write tests and set up continuous integration.

## Contribution

Feel free to contribute to this project by adding new tasks or improving existing ones. Open an issue or submit a pull request for any changes you would like to propose.

Happy coding!