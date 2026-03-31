-- db/schema.sql
-- Run this script once in phpMyAdmin or the MySQL CLI before first use.
-- Command: mysql -u root < db/schema.sql

CREATE DATABASE IF NOT EXISTS inte2638
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inte2638;

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    username      VARCHAR(30)      NOT NULL,
    password_hash VARCHAR(255)     NOT NULL,   -- bcrypt output is always 60 chars; 255 allows future algorithm changes
    created_at    DATETIME         NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_username (username)          -- enforces uniqueness at the database layer
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
