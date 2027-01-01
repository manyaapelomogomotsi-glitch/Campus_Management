# Campus Management System

A small PHP application for campus parking permits, library borrowing, and student performance reporting. The modules use PHP sessions, so each visitor's sample data is temporary and is not shared with other visitors.

## Run locally

Install PHP 8.3 or later, then run this command from the project directory:

```sh
php -S 127.0.0.1:8000
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in a browser.

## Deploy on Render

The included `render.yaml` and `Dockerfile` configure a PHP web service. In Render, create a new Blueprint from this repository and deploy the `render.yaml` service. Render will assign the service a stable `onrender.com` address and redeploy it when changes are pushed to the default branch. The free instance can sleep when idle, and session data is temporary; don't enter real student or personal information.

The site pages ask search engines not to index them. This is only a request to crawlers, not access control: anyone with the website link can still open the public site.
