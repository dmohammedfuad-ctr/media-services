-- schema.sql: creates the database and the tables used by the first increment
CREATE DATABASE IF NOT EXISTS media_services CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE media_services;

DROP TABLE IF EXISTS status_updates;
DROP TABLE IF EXISTS reference_files;
DROP TABLE IF EXISTS service_requests;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS service_types;

CREATE TABLE service_types (
    service_type_id INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    description     VARCHAR(255) NULL
);

-- One table for all kinds of users; the column "role" says which kind
CREATE TABLE users (
    user_id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    role            ENUM('Client','Specialist','Manager') NOT NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    company_name    VARCHAR(100) NULL,
    phone           VARCHAR(30) NULL,
    service_type_id INT NULL,
    max_open_tasks  INT NULL,
    department      VARCHAR(100) NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_type_id) REFERENCES service_types(service_type_id)
);

CREATE TABLE service_requests (
    request_id      INT AUTO_INCREMENT PRIMARY KEY,
    request_number  VARCHAR(20) NOT NULL UNIQUE,
    client_id       INT NOT NULL,
    service_type_id INT NOT NULL,
    title           VARCHAR(150) NOT NULL,
    description     TEXT NOT NULL,
    deadline        DATE NOT NULL,
    status          ENUM('Submitted','Assigned','Delivered','Revision Requested','Approved')
                    NOT NULL DEFAULT 'Submitted',
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(user_id),
    FOREIGN KEY (service_type_id) REFERENCES service_types(service_type_id)
);

CREATE TABLE reference_files (
    file_id       INT AUTO_INCREMENT PRIMARY KEY,
    request_id    INT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_path   VARCHAR(255) NOT NULL,
    file_size     INT NOT NULL,
    uploaded_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES service_requests(request_id) ON DELETE CASCADE
);

CREATE TABLE status_updates (
    update_id  INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    old_status VARCHAR(30) NULL,
    new_status VARCHAR(30) NOT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES service_requests(request_id) ON DELETE CASCADE
);

INSERT INTO service_types (name, description) VALUES
('Multimedia Production', 'Photos, graphics and multimedia content'),
('Video Editing', 'Editing and post-production of videos'),
('Branding', 'Logos, colors and brand identity');