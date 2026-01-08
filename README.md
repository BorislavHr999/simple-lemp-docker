# Dockerized PHP & MariaDB Registry

A lightweight, production-ready Docker stack featuring Nginx, PHP-FPM 8.3, and MariaDB. This project serves as a boilerplate for containerized PHP applications.

## Quick Start
1. Clone the repository.
2. Ensure your `.env` file contains the correct `MYSQL_ROOT_PASSWORD`.
3. Launch the environment:
   ```bash
   docker compose up -d --build
