# Campus Management System

A small PHP application with three campus administration modules:

- **Parking permits** — issue student, staff, and visitor permits and track capacity and revenue.
- **Library management** — register readers, borrow and return books, and calculate late fines.
- **Performance analytics** — view student marks, grades, and class statistics.

The app uses PHP sessions rather than a database. Its example records and changes are temporary; do not enter real student or personal information.

## Run with XAMPP on Windows

1. Install and open [XAMPP](https://www.apachefriends.org/).
2. In the XAMPP Control Panel, start **Apache**. MySQL is not needed for this project.
3. Put the project folder inside XAMPP's `htdocs` directory. The default location is `C:\\xampp\\htdocs\\Campus_Management`.
   - To clone with Git, open Command Prompt and run:

     ```bat
     cd C:\\xampp\\htdocs
     git clone https://github.com/manyaapelomogomotsi-glitch/Campus_Management.git
     ```

   - Or download the repository ZIP from GitHub and extract the `Campus_Management` folder into `C:\\xampp\\htdocs`.
4. Open [http://localhost/Campus_Management/](http://localhost/Campus_Management/) in your browser.

If you installed XAMPP somewhere other than `C:\\xampp`, use that installation's `htdocs` folder. No Composer packages, database setup, or MySQL service are required.

## Portfolio and CV

Until you have a live deployment, link to this public repository from your CV or portfolio rather than listing a non-working demo URL. For example:

> **Campus Management System** — Built a PHP application for campus parking permits, library borrowing and fines, and student performance reporting. [Source code](https://github.com/manyaapelomogomotsi-glitch/Campus_Management)

Only add a **Live demo** link if you later deploy the project and confirm that the URL works. Be ready to explain its current limitations (session-only data; no database or login).