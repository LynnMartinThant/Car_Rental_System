<?php
include('db_connect.php');
session_start();

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnRegister'])) {
    try {
        // Verify database connection
        if (!$conn) {
            throw new Exception("Database connection failed");
        }

        // Sanitize and validate inputs
        $username = trim($_POST['txtUserName']);
        $fullName = trim($_POST['txtFname']);
        $email = trim($_POST['txtEmail']);
        $password = trim($_POST['txtPsw']);
        $phone = trim($_POST['txtPhNum']);

        // Basic validation
        if (empty($username) || empty($fullName) || empty($email) || empty($password) || empty($phone)) {
            throw new Exception("All fields are required");
        }

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Check username existence
        $stmt = $conn->prepare("SELECT User_Name FROM Users WHERE User_Name = ?");
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            throw new Exception("Username already exists");
        }
        $stmt->close();

        // Validate password
        if (strlen($password) < 8 || 
            !preg_match('@[0-9]@', $password) || 
            !preg_match('@[A-Z]@', $password) || 
            !preg_match('@[a-z]@', $password) || 
            !preg_match('@[^\w]@', $password)) {
            throw new Exception("Password must be at least 8 characters and include numbers, upper and lowercase letters, and special characters");
        }

        // Handle file upload
   
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $sql = "INSERT INTO Users (full_name, email, password, phone,User_Name) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }

        $stmt->bind_param("sssss", $fullName, $email, $hashedPassword, $phone, $username);

        
        if (!$stmt->execute()) {
            throw new Exception("Registration failed: " . $stmt->error);
        }

        // Set session and redirect
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['username'] = $username;
        
        $success = true;
        header("Location: home.php");
        exit();

    } catch (Exception $e) {
        $errors[] = $e->getMessage();
        error_log("Registration error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="Login.css">
    
</head>

<body>
    <div class="container">
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
            <div class="form">
                <h3>Customer Registration</h3>

                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <?php foreach ($errors as $error): ?>
                            <div class="error"><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="txtUserName" 
                           value="<?php echo isset($_POST['txtUserName']) ? htmlspecialchars($_POST['txtUserName']) : ''; ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="txtFname" 
                           value="<?php echo isset($_POST['txtFname']) ? htmlspecialchars($_POST['txtFname']) : ''; ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="txtEmail" 
                           value="<?php echo isset($_POST['txtEmail']) ? htmlspecialchars($_POST['txtEmail']) : ''; ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="txtPsw" required>
                    <small class="password-hint">Must be at least 8 characters with numbers, uppercase, lowercase, and special characters</small>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="txtPhNum" 
                           value="<?php echo isset($_POST['txtPhNum']) ? htmlspecialchars($_POST['txtPhNum']) : ''; ?>" 
                           required>
                </div>

               
<div class="btn">
<button type="submit" name="btnRegister" class="submit-btn">Register</button>
</div>
              

                <div class="login-link">
                    Already have an account? <a href="login.php">Login here</a>
                </div>
            </div>
        </form>
    </div>



    
</body>
</html>