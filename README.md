# Media Services

A web platform for a media agency. Clients send requests for multimedia production, video editing and branding; the manager assigns them to specialists; specialists upload the work; clients review and download it.

Software Engineering course project, Islamic University of Gaza (1st semester 2026/2027).
Student: Dina Mohammed Alzard (220212809)

## Implemented use cases
1. Log In (all three roles)
2. Submit Service Request (with Select Service Type and Attach Reference Files)

The other use cases are analyzed and designed in the project document.

## Technology
PHP 8, MySQL (PDO with prepared statements), HTML/CSS. No framework.

## How to run
1. Install XAMPP and start Apache and MySQL.
2. Copy this folder to C:\xampp\htdocs\media-services
3. Open phpMyAdmin, choose Import and import sql/schema.sql (it creates the database media_services).
4. If MySQL does not run on port 3306, edit db_port in config/config.php (this project uses 3307).
5. Open http://localhost/media-services/public/setup_users.php once to create the sample users.
6. Open http://localhost/media-services/public/login.php

## Sample accounts (password for all: Test@1234)
- client1@mediaservices.test (Client)
- specialist1@mediaservices.test (Media Specialist)
- manager1@mediaservices.test (Agency Manager)
- inactive1@mediaservices.test (disabled account, used for testing)

## Structure
- public/ : the pages (Boundary classes)
- src/Controllers/ : AuthController, RequestController (Control classes)
- src/Entities/ : User, ServiceType, ServiceRequest, ReferenceFile, StatusUpdate (Entity classes)
- src/Database/ : Database (Singleton)
- sql/ : schema.sql