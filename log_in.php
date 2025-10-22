<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);



// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "travel_solution";

try {
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Create Package_Admin table if it doesn't exist
    $createTable = "CREATE TABLE IF NOT EXISTS Package_Admin (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'manager', 'staff') NOT NULL,
        phone_number VARCHAR(15) NOT NULL,
        status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($createTable)) {
        throw new Exception("Error creating table: " . $conn->error);
    }

    // Handle Registration
    if (isset($_POST['register'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $role = trim($_POST['role']);
        $phone_number = trim($_POST['phone_number']);
        $status = trim($_POST['status']);

        // Validation
        if (empty($username) || empty($email) || empty($password) || empty($role) || empty($phone_number) || empty($status)) {
            throw new Exception("All fields are required");
        }
        if ($password !== $confirm_password) {
            throw new Exception("Passwords do not match");
        }
        if (strlen($password) < 8) {
            throw new Exception("Password must be at least 8 characters");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM Package_Admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception("Email already registered");
        }
        $stmt->close();

        // Insert new admin
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO Package_Admin (username, email, password, role, phone_number, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $username, $email, $hashed_password, $role, $phone_number, $status);
        
        if (!$stmt->execute()) {
            throw new Exception("Registration failed: " . $stmt->error);
        }

        $_SESSION['success_message'] = "Registration successful! Please login.";
        header("Location: admin_.php");
        exit();
    }

    // Handle Login
 // ... previous code remains the same ...

 

 
 // Include database connection

 
 // Handle Login
 if (isset($_POST['login'])) {
     // Sanitize input
     $email = trim($_POST['email']);
     $password = $_POST['password'];
 
     // Validate inputs
     if (empty($email) || empty($password)) {
         $_SESSION['error_message'] = "All fields are required.";
         header('Location: login.php'); // Redirect to login page to display error
         exit();
     }
 
     // Prepare SQL statement to fetch user data
     $stmt = $conn->prepare("SELECT * FROM Package_Admin WHERE email = ?");
     if (!$stmt) {
         $_SESSION['error_message'] = "Database error: " . $conn->error;
         header('Location: login.php');
         exit();
     }
 
     // Bind email parameter
     $stmt->bind_param("s", $email);
 
     // Execute query
     if (!$stmt->execute()) {
         $_SESSION['error_message'] = "Login failed: " . $stmt->error;
         header('Location: login.php');
         exit();
     }
 
     // Get result
     $result = $stmt->get_result();
 
     if ($result && $result->num_rows > 0) {
         $user = $result->fetch_assoc();
         
         // Verify password
         if (password_verify($password, $user['password'])) {
             // Set session variables for the logged-in user
             $_SESSION['package_admin_id'] = $user['id'];
             $_SESSION['package_admin_username'] = $user['username'];
             $_SESSION['package_admin_role'] = $user['role'];
             
             // Redirect to a.html after successful login
             header('Location: a.html');
             exit();
         } else {
             $_SESSION['error_message'] = "Invalid password.";
             header('Location: login.php');
             exit();
         }
     } else {
         $_SESSION['error_message'] = "Email not found.";
         header('Location: login.php');
         exit();
     }
 
     // Close statement
     $stmt->close();
 }

 



} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Your existing CSS styles */
    </style>
</head>
<body>
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(45deg, #2193b0, #6dd5ed);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            position: relative;
            width: 800px;
            height: 600px;
            background: white;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border-radius: 10px;
        }

        .form-container {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            transition: 0.5s;
            overflow-y: auto;
        }

        .sign-up-container {
            right: 0;
            opacity: 0;
            pointer-events: none;
        }

        .sign-in-container {
            left: 0;
            opacity: 1;
        }

        .container.active .sign-up-container {
            opacity: 1;
            pointer-events: auto;
        }

        .container.active .sign-in-container {
            opacity: 0;
            pointer-events: none;
        }

        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            background: #2193b0;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            transition: 0.5s;
            color: white;
            text-align: center;
        }

        .container.active .overlay-container {
            left: 0;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            transition: 0.3s;
            font-size: 14px;
        }

        .input-group input:focus,
        .input-group select:focus {
            border-color: #2193b0;
            box-shadow: 0 0 5px rgba(33, 147, 176, 0.2);
        }

        select {
            background-color: white;
            cursor: pointer;
        }

        .btn {
            padding: 12px 24px;
            background: #2193b0;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 16px;
            font-weight: 500;
            width: 100%;
            margin-top: 10px;
        }

        .btn:hover {
            background: #1b7a94;
            transform: translateY(-1px);
        }

        .toggle-btn {
            background: transparent;
            border: 2px solid white;
            color: white;
            margin-top: 20px;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #ffe6e6;
            color: #ff0000;
            border: 1px solid #ffcccc;
        }

        .alert-success {
            background: #e6ffe6;
            color: #008000;
            border: 1px solid #ccffcc;
        }

        .password-toggle {
            position: relative;
        }

        .password-toggle i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .form-container::-webkit-scrollbar {
            width: 8px;
        }

        .form-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .form-container::-webkit-scrollbar-thumb {
            background: #2193b0;
            border-radius: 4px;
        }

        .form-container::-webkit-scrollbar-thumb:hover {
            background: #1b7a94;
        }

        @media (max-width: 768px) {
            .container {
                width: 100%;
                height: 100vh;
                border-radius: 0;
            }

            .form-container {
                width: 100%;
                height: 100%;
                padding: 20px;
            }

            .overlay-container {
                display: none;
            }
        }
    </style>
    
    <div class="container">
    <!-- Sign In Form -->
<div class="form-container sign-in-container">
    <form action="" method="POST">
        <h2>Package Admin Sign In</h2>

        <!-- Display Error Message -->
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php 
                echo htmlspecialchars($_SESSION['error_message']); 
                unset($_SESSION['error_message']); // Clear the message after displaying
                ?>
            </div>
        <?php endif; ?>

        <!-- Display Success Message -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['success_message']); 
                unset($_SESSION['success_message']); // Clear the message after displaying
                ?>
            </div>
        <?php endif; ?>

        <!-- Input for Email -->
        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <!-- Input for Password -->
        <div class="input-group password-toggle">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <i class="fas fa-eye" onclick="togglePassword('password')" title="Show/Hide Password"></i>
        </div>

        <!-- Submit Button -->
        <button type="submit" name="btnLogin" class="btn">Sign In</button>
    </form>
</div>


        <!-- Sign Up Form -->
        <div class="form-container sign-up-container">
            <form action="" method="POST">
                <h2>Create Account</h2>
                <div class="input-group">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <select name="role" required>
                        <option value="">Select Role</option>
                        <option value="admin">Admin</option>
                        <option value="manager">Manager</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div class="input-group">
                    <input type="tel" name="phone_number" placeholder="Phone Number" 
                           pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" required>
                </div>
                <div class="input-group">
                    <select name="status" required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-group password-toggle">
                    <input type="password" name="password" id="reg-password" 
                           placeholder="Password" minlength="8" required>
                    <i class="fas fa-eye" onclick="togglePassword('reg-password')"></i>
                </div>
                <div class="input-group password-toggle">
                    <input type="password" name="confirm_password" id="confirm-password" 
                           placeholder="Confirm Password" minlength="8" required>
                    <i class="fas fa-eye" onclick="togglePassword('confirm-password')"></i>
                </div>
                <button type="submit" name="register" class="btn">Sign Up</button>
            </form>
        </div>

        <!-- Overlay -->
        <div class="overlay-container">
            <div class="overlay">
                <h2>Welcome Back!</h2>
                <p>To keep connected with us please login with your personal info</p>
                <button class="btn toggle-btn" onclick="toggleForms()">Sign Up</button>
            </div>
        </div>
    </div>

    <script>
        // Your existing JavaScr <script>
        function toggleForms() {
            document.querySelector('.container').classList.toggle('active');
            const overlay = document.querySelector('.overlay');
            const toggleBtn = document.querySelector('.toggle-btn');
            
            if (document.querySelector('.container').classList.contains('active')) {
                overlay.querySelector('h2').textContent = 'Hello, Friend!';
                overlay.querySelector('p').textContent = 'Enter your personal details and start journey with us';
                toggleBtn.textContent = 'Sign In';
            } else {
                overlay.querySelector('h2').textContent = 'Welcome Back!';
                overlay.querySelector('p').textContent = 'To keep connected with us please login with your personal info';
                toggleBtn.textContent = 'Sign Up';
            }
        }

        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling;
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
    </script>
</body>
</html>