# 🐾 Pet Haven

Pet Haven is a web-based pet adoption platform developed using PHP and MySQL. The application provides a complete pet adoption workflow where users can register, browse available pets, submit pets for adoption, request adoptions, and complete a dummy payment process. Administrators can manage pets and adoption requests through an admin panel.

## 🚀 Features

### 👤 User Features

- User registration and login
- Password-based authentication
- User profile management
- Browse available pets
- View detailed pet information
- Submit pets for adoption
- Submit adoption requests
- Provide adoption message, contact details, and address
- Dummy adoption payment
- View adoption-related information

### 🐾 Pet Management

- Add pets for adoption
- Store pet name, type, breed, gender, age, and description
- Upload and display pet images
- Store pet contact and address information
- Track pet availability
- Automatically update pet status after adoption approval

### 🔐 Admin Features

- Admin authentication
- Admin dashboard
- Manage pets
- View adoption requests
- Approve or reject adoption requests
- Update pet adoption status
- Manage application data

### 💳 Payment & Transactions

- Dummy adoption payment system
- Adoption fee processing for demonstration
- Transaction record creation
- Transaction status tracking
- No real payment processing

### 📩 Contact System

- Contact form
- Store user messages in MySQL
- Manage submitted contact information

## 🛠️ Technologies Used

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- XAMPP
- phpMyAdmin

## 📂 Project Structure

```text
Pet-Haven-main/
│
├── admin/
│   ├── admin.php
│   ├── manage_adoptions.php
│   ├── manage_pets.php
│   └── ...
│
├── assets/
│   ├── css/
│   ├── images/
│   └── ...
│
├── includes/
│   ├── config.php
│   └── footer.php
│
├── pets/
│   ├── pets.php
│   ├── pet_details.php
│   ├── adopt_pet.php
│   ├── submit_pet.php
│   └── ...
│
├── users/
│   ├── login.php
│   ├── register.php
│   ├── profile.php
│   ├── logout.php
│   └── ...
│
├── index.php
├── abt.php
├── contact.php
├── pet_haven.sql
└── README.md
```

## 🗄️ Database

Pet Haven uses MySQL/MariaDB for storing application data.

### Main Database Tables

- `users` – Stores registered users and administrator accounts
- `pets` – Stores pet information and adoption availability
- `adoptions` – Stores adoption requests and their statuses
- `transactions` – Stores dummy payment transaction records
- `contact_messages` – Stores messages submitted through the contact form

### Database Name

```text
vitthal
```

## ⚙️ Installation & Setup

### 1. Install XAMPP

Install XAMPP with Apache and MySQL/MariaDB.

### 2. Start XAMPP

Open the XAMPP Control Panel and start:

```text
Apache
MySQL
```

### 3. Copy the Project

Place the project inside the XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\Pet-Haven-main\
```

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin/
```

Create a database named:

```text
vitthal
```

### 5. Import the Database

Select the `vitthal` database and import:

```text
pet_haven.sql
```

The SQL file creates the required database tables and relationships.

### 6. Configure Database Connection

Open:

```text
includes/config.php
```

Configure the database connection according to your local XAMPP setup.

Example:

```php
<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "vitthal";

$conn = new mysqli($host, $user, $pass, $db, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
```

> Note: Port `3307` is used in the current local development environment because port `3306` is occupied by another MySQL service.

### 7. Run the Application

Open the following URL in your browser:

```text
http://localhost/Pet-Haven-main/
```

## 🔄 Application Workflow

```text
User Registration
       ↓
User Login
       ↓
Browse Available Pets
       ↓
View Pet Details
       ↓
Submit Adoption Request
       ↓
Dummy Payment
       ↓
Transaction Created
       ↓
Adoption Request Submitted
       ↓
Admin Reviews Request
       ↓
Approve / Reject
       ↓
Pet Status Updated
```

### Adoption Status Flow

```text
Pending
   ↓
Approved → Pet becomes Adopted

or

Pending
   ↓
Rejected → Pet becomes Available
```

## 🔐 Authentication & Security

The application implements several security practices:

- Password hashing using PHP password hashing functions
- Password verification during login
- Session-based authentication
- Admin authorization checks
- Prepared SQL statements for database operations
- Foreign key constraints
- Input escaping using `htmlspecialchars()`
- Protected admin pages

## 💳 Payment Disclaimer

The payment functionality in this project is a **dummy/demo payment system** created for academic and development purposes.

No real payments are processed, and real card information should never be entered or stored in this application.

## 🎯 Project Purpose

Pet Haven was developed to demonstrate practical full-stack web development concepts, including:

- PHP backend development
- MySQL database integration
- Authentication and authorization
- CRUD operations
- Database relationships
- Foreign keys
- Session management
- Form processing
- Image management
- Adoption workflow
- Admin management
- Transaction handling
- Frontend development

## 📈 Future Enhancements

Possible future improvements include:

- Real payment gateway integration
- Email notifications
- Advanced pet search and filtering
- Location-based pet search
- Adoption history
- Admin analytics
- Improved mobile responsiveness
- Cloud deployment
- REST API integration
- Enhanced image upload validation

## 👨‍💻 Author

**Vitthal Desai**

Python Full Stack Developer | Web Developer

### Project

**Pet Haven – Pet Adoption Platform**

---

⭐ If you find this project useful, consider giving the repository a star.