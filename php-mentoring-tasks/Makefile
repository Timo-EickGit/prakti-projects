# Makefile for PHP Mentoring Tasks

# This Makefile provides commands to manage the PHP mentoring tasks project.

.PHONY: build up down test

# Build the Docker image
build:
	docker-compose build

# Start the Docker containers
up:
	docker-compose up -d

# Stop the Docker containers
down:
	docker-compose down

# Run tests using PHPUnit
test:
	docker-compose exec php vendor/bin/phpunit tests/ExampleTest.php