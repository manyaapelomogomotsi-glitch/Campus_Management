# Campus Management System

A small PHP application with three campus administration modules:

- **Parking permits** — issue student, staff, and visitor permits and track capacity and revenue.
- **Library management** — register readers, borrow and return books, and calculate late fines.
- **Performance analytics** — view student marks, grades, and class statistics.

The app uses PHP sessions rather than a database. Its example records and changes are temporary; do not enter real student or personal information.

## Run locally

### Requirements

- PHP 8.3 or later
- Git (to clone the project)

### Start the app

```sh
git clone https://github.com/manyaapelomogomotsi-glitch/Campus_Management.git
cd Campus_Management
php -S 127.0.0.1:8000
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Leave the terminal running while you use the app. Press `Ctrl+C` in that terminal to stop the server. No Composer packages or database setup are required.

### Run with Docker

If Docker is installed and running, build and start the included PHP/Apache image:

```sh
docker build -t campus-management .
docker run --rm -p 10000:10000 campus-management
```

Then open [http://127.0.0.1:10000](http://127.0.0.1:10000).

## Deploy to Render

The included `render.yaml` and `Dockerfile` describe a Render web service. To deploy it:

1. Sign in to Render and choose **New → Blueprint**.
2. Connect your GitHub account if asked, then select `manyaapelomogomotsi-glitch/Campus_Management`.
3. Review the service from `render.yaml` and start the deployment.
4. After the deploy succeeds, open the `onrender.com` URL shown on the service page and use that URL as the live demo link.

A live URL is not included here because this repository has not yet been deployed to a Render account. Render's free service may sleep when idle. The app is a demonstration and does not provide persistent storage or authentication.

## Portfolio and CV

Until a live deployment exists, link to this public repository from your CV or portfolio rather than listing a non-working demo URL. For example:

> **Campus Management System** — Built a PHP application for campus parking permits, library borrowing and fines, and student performance reporting. [Source code](https://github.com/manyaapelomogomotsi-glitch/Campus_Management)

Once you deploy it, add the working Render URL as a separate **Live demo** link. Be ready to explain what you built and its current limitations (session-only data; no database or login).