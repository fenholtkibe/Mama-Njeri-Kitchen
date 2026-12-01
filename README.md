# Mama Njeri's Kitchen

A responsive one-page restaurant website for **Mama Njeri's Kitchen**, Westlands, Nairobi, built with HTML, CSS, JavaScript, PHP and MySQL.

## Features
- Sticky navigation bar and homepage banner
- About Us and Services sections
- Food and drinks menus and opening hours
- Image gallery and special offer
- Reservation form validated with JavaScript and stored in MySQL with PHP
- Testimonials, contact information and footer
- Responsive layout for desktop, tablet and mobile

## Folder structure
```
Mama-Njeri-Kitchen/
├── html/        index.html (main page)
├── css/         style.css
├── javascript/  script.js (form validation)
├── php/         db_connect.php, reserve.php, view_reservations.php
├── images/      website images (from Unsplash)
└── database/    mama_njeri_kitchen.sql
```

## How to run (XAMPP)
1. Copy the `Mama-Njeri-Kitchen` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, click **Import**, choose `database/mama_njeri_kitchen.sql` and click **Import**.
4. Open `http://localhost/Mama-Njeri-Kitchen/html/index.html`.
5. View saved reservations at `http://localhost/Mama-Njeri-Kitchen/php/view_reservations.php`.

## Image credits
Food and kitchen photographs from [Unsplash](https://unsplash.com), used under the Unsplash License.
