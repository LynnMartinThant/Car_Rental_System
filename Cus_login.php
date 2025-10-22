<?php
include('db_connect.php');
session_start();

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnLogin'])) {
    try {
        // Verify database connection
        if (!$conn) {
            throw new Exception("Database connection failed");
        }

        // Sanitize inputs
        $username = trim($_POST['txtUserName']);
        $password = trim($_POST['txtPsw']);

        // Basic validation
        if (empty($username) || empty($password)) {
            throw new Exception("Username and password are required");
        }

        // Prepare SQL statement
        $sql = "SELECT user_id, User_Name, password, full_name FROM Users WHERE User_Name = ?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['User_Name'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // Redirect to home page
                header("Location: home.php");
                exit();
            } else {
                throw new Exception("Invalid username or password");
            }
        } else {
            throw new Exception("Invalid username or password");
        }

    } catch (Exception $e) {
        $errors[] = $e->getMessage();
        error_log("Login error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="Login.css">
</head>
<body>
    
    <div class="container">
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
            <div class="form">
                <h3>Login</h3>

                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <?php foreach ($errors as $error): ?>
                            <div class="error"><?php echo htmlspecialchars($error); ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" 
                           id="username" 
                           name="txtUserName" 
                           value="<?php echo isset($_POST['txtUserName']) ? htmlspecialchars($_POST['txtUserName']) : ''; ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" 
                           id="password" 
                           name="txtPsw" 
                           required>
                </div>
<a href="Cus_Reg.php" class="">Don't Have an Account?</a>
<li><a href="Cus_Reg.php" class="">Forget Password?</a></li>

                
                <div class="btn">
                    <button type="submit" name="btnLogin" class="submit-btn">Login</button>
                </div>

                
            </div>
        </form>
    </div>
</body>
</html>