# Installation Guide

## Prerequisites
1. **PHP 8.x** installed.
2. **Apache** server (XAMPP/Laragon recommended).
3. **MongoDB Local Server** running on `localhost:27017`.
4. **PHP MongoDB Driver** enabled in `php.ini` (`extension=mongodb`).

## Setup Steps
1. **Clone the Project**: Place the project folder in your web server's root (e.g., `C:/xampp/htdocs/t`).
2. **Start MongoDB**: Ensure `mongod` is running.
3. **Seed Database**: 
   Open terminal in project root and run:
   ```bash
   php scripts/seed.php
   ```
4. **Access the App**:
   Navigate to `http://localhost/t/public` in your browser.

## Virtual Host (Optional but Recommended)
If using XAMPP, you can map `trendy.local` to the `public/` directory for cleaner URLs.
