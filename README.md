# Banking System Setup Instructions

## Prerequisites
- XAMPP installed on your computer
- Visual Studio Code (or any text editor)

## Step-by-Step Setup Guide

### 1. Install XAMPP
- Download XAMPP from https://www.apachefriends.org/
- Install XAMPP in default location (C:\xampp)

### 2. Start XAMPP Services
- Open XAMPP Control Panel
- Start Apache and MySQL services
- Click "Start" button for both services

### 3. Setup Project Files
1. Navigate to XAMPP's htdocs folder:
   - Windows: `C:\xampp\htdocs\`
   - Mac: `/Applications/XAMPP/htdocs/`
   - Linux: `/opt/lampp/htdocs/`

2. Create a new folder called `banking_system`

3. Copy all PHP, CSS, and SQL files into this folder

### 4. Create Database
1. Open browser and go to: http://localhost/phpmyadmin
2. Click on "New" to create database
3. Database name: `banking_system`
4. Click "Create"
5. Click on "Import" tab
6. Choose the `banking_system.sql` file
7. Click "Go" to import

Alternative - Using MySQL command line:
```bash
mysql -u root -p
CREATE DATABASE banking_system;
USE banking_system;
SOURCE C:/xampp/htdocs/banking_system/banking_system.sql;