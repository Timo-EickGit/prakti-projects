# Hello World PHP Task

This task involves creating a simple "Hello, World!" PHP script. Follow the instructions below to complete the task.

## Task Instructions

1. **Create a PHP file**: In the `src/public` directory, create a file named `hello.php`.

2. **Write the Hello World script**: Open `hello.php` and add the following code:

   ```php
   <?php
   echo "Hello, World!";
   ?>
   ```

3. **Run the script**: Use your web browser to navigate to `http://localhost:your_port/hello.php` (replace `your_port` with the port number your Docker container is using) to see the output.

4. **Docker Setup**: Ensure your Docker environment is set up correctly. If you haven't already, run the following command in your project root to start the Docker containers:

   ```bash
   docker-compose up
   ```

5. **Verify Output**: After accessing the URL, you should see "Hello, World!" displayed in your browser.

## Additional Notes

- This task is designed to familiarize you with PHP syntax and basic web server setup using Docker.
- Feel free to modify the script to display your name or any other message you like!