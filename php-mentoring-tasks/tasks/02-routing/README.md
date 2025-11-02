# Routing Task Instructions

In this task, you will set up routing for a simple PHP application. The goal is to create a basic routing mechanism that directs incoming requests to the appropriate controller methods based on the URL.

## Task Steps

1. **Create a Router Class**:
   - Implement a simple router class that can map URLs to controller methods.
   - The router should support GET requests and allow for dynamic parameters in the URL.

2. **Update `index.php`**:
   - Modify the `src/public/index.php` file to use the router class.
   - Ensure that the router directs requests to the `HomeController` for the home page.

3. **Implement HomeController**:
   - In `src/app/Controllers/HomeController.php`, implement the `index()` method to return a simple message or view.

4. **Testing the Routing**:
   - Test the routing by accessing the home page in your browser or using a tool like Postman.
   - Ensure that the correct controller method is called based on the URL.

## Example URL Routing

- Accessing `/` should call the `index()` method of `HomeController`.
- You can extend the router to handle additional routes in the future.

## Additional Resources

- Consider looking into existing PHP routing libraries for inspiration.
- Review the PHP documentation on handling requests and responses.

Good luck, and happy coding!