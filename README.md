# Campus Management System

This is a PHP project for a campus. It has pages for parking permits, library books, and student marks.

## What it does

- Issue parking permits and see the total permits and money collected.
- Register library users, borrow or return books, and check late fines.
- View student marks and class results.

## Run it with XAMPP on Windows

1. Install and open [XAMPP](https://www.apachefriends.org/).
2. Start **Apache** in the XAMPP Control Panel. You do not need to start MySQL.
3. Put the project folder in XAMPP's `htdocs` folder. Usually it is `C:\xampp\htdocs\Campus_Management`.

   If Git is installed, you can open Command Prompt and run:

   ```bat
   cd C:\xampp\htdocs
   git clone https://github.com/manyaapelomogomotsi-glitch/Campus_Management.git
   ```

   You can also download the ZIP from GitHub and extract the `Campus_Management` folder into `htdocs`.
4. Open [http://localhost/Campus_Management/](http://localhost/Campus_Management/) in your browser.

## Notes

The project uses PHP sessions, not a database. Data is temporary, so do not use real student or personal information. No extra PHP packages are needed.

If you put this project on your CV, link to the [GitHub repository](https://github.com/manyaapelomogomotsi-glitch/Campus_Management). Only add a live demo link if you deploy it and check that it works.