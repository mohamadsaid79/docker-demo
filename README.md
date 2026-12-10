# Docker Demo: It Works on My Container!
 
A small live demo for the **Container Applications** presentation (Cloud Technologies Fundamentals).
One command builds and starts a PHP + Apache web app and a MySQL database, each in its own container.
 
The web page proves that the app really runs inside a container: it shows the container ID, the PHP version, whether the MySQL driver is loaded, and the live server time.
 
## What is inside
 
| File | Purpose |
|---|---|
| `Dockerfile` | Builds the web image: PHP 8.2 + Apache, with the `pdo_mysql` extension installed. |
| `docker-compose.yml` | Defines two services, `web` (built from the Dockerfile) and `db` (MySQL 8.0), and starts them together. |
| `index.php` | The demo page. It prints the container ID (hostname), PHP version, PDO MySQL status and the server time. |
 
## Requirements
 
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (or Docker Engine with the Compose plugin), running
- Git
- Internet access the first time, to pull the base images (the demo page also loads one image from the web)
 
## Quick start
 
```bash
git clone https://github.com/mohamadsaid79/docker-demo.git
cd docker-demo
docker compose up -d --build
```
 
Then open **http://localhost:8080** in your browser.
 
## What you should see
 
A card titled **"It Works on My Container!"** with:
 
- **Container ID**: the ID of the `web` container
- **Runtime**: PHP 8.2 + Apache
- **PDO MySQL Driver**: `ENABLED ✓`
- **Live Server Time**: changes every time you refresh the page
 
## Useful commands
 
```bash
docker compose ps              # show the running services and ports
docker compose logs web        # Apache logs of the web container
docker compose exec web hostname   # prints the container ID, same as on the page
docker compose down            # stop and remove the containers
docker compose down -v         # also remove volumes (not used in this demo)
```
 
## How it works
 
**Dockerfile**
 
1. `FROM php:8.2-apache` starts from an official image that already has PHP and Apache.
2. `WORKDIR /var/www/html` sets the folder where Apache serves files.
3. `RUN docker-php-ext-install pdo_mysql` adds MySQL support to PHP.
4. `COPY . .` copies the project files into the image.
5. `EXPOSE` documents the port the container listens on.
 
**docker-compose.yml**
 
- `web` is built from the local Dockerfile and publishes container port **80** on host port **8080** (`8080:80`).
- `db` uses the official `mysql:8.0` image and creates a database named `demo`.
- `depends_on` starts `db` before `web`. (It controls start order only; it does not wait until MySQL is ready.)
 
## Demo ideas
 
1. Run `docker compose up -d --build` and show how fast the whole stack starts.
2. Open the page, then run `docker ps` and compare the first 12 characters of the **Container ID** on the page with the `CONTAINER ID` column.
3. Refresh the page to show the live server time.
4. Run `docker compose logs web` to see the request you just made.
5. Run `docker compose down` and refresh the page to show that the app is gone.
 
## Notes
 
- The MySQL root password (`root`) is hard-coded for demo purposes only. In a real project, keep passwords in an `.env` file or in Docker secrets and never commit them.
- The page checks that the MySQL driver is loaded. It does not open a database connection.
 
## Troubleshooting
 
- **Port 8080 is already in use:** change the left side of the mapping in `docker-compose.yml`, for example `"8081:80"`, and open http://localhost:8081.
- **`docker: command not found` or cannot connect to the daemon:** start Docker Desktop and wait until it says it is running.
- **Page loads but the picture is missing:** the picture is loaded from the internet; check your connection.
 
## Author
 
Mohamed Said Helmy
 
