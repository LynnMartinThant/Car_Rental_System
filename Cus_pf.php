<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: Cus_login.php");
    exit();

$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 60*60,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
unset($_SESSION['login']);
session_destroy(); // destroy session
header("location:Cus_login.php"); 

}

// Fetch user details and rental history
$user_id = $_SESSION['user_id'];
try {
    $stmt = $conn->prepare("SELECT * FROM Users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $stmt = $conn->prepare("
        SELECT r.*, c.car_name, c.car_type 
        FROM Rent_Process1 r
        JOIN Cars c ON r.car_id = c.car_id
        WHERE r.user_id = ?
        ORDER BY r.rental_date DESC
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $rentals = $stmt->get_result();
} catch (Exception $e) {
    $_SESSION['error'] = "Error fetching user data.";
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-section {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .profile-info {
            flex-grow: 1;
        }

        h1, h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-item {
            margin-bottom: 15px;
        }

        .label {
            font-weight: bold;
            color: #666;
            font-size: 0.9em;
        }

        .value {
            font-size: 1.1em;
            margin-top: 5px;
        }

        .rentals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .rental-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .status-active { background: #e3f2fd; color: #1976d2; }
        .status-completed { background: #e8f5e9; color: #388e3c; }
        .status-pending { background: #fff3e0; color: #f57c00; }

        .edit-btn {
            padding: 8px 16px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9em;
        }

        .edit-btn:hover {
            background: #34495e;
        }
    </style>
</head>
<body>
    <?php include('includes/header.php'); ?>
    <div class="site-section bg-light">
    <div class="container">
        <!-- Profile Section -->
        <div class="profile-section">
            <div class="profile-header">
                <div class="profile-info">
                    <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                    <p>Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                </div>
                <a href="Log_out.php" class="edit-btn">Log Out</a>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Email</div>
                    <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Phone</div>
                    <div class="value"><?php echo htmlspecialchars($user['phone']); ?></div>
                </div>
                <div class="info-item">
                    <div class="label">User_Name</div>
                    <div class="value"><?php echo htmlspecialchars($user['User_Name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Full_Name</div>
                    <div class="value"><?php echo htmlspecialchars($user['full_name']); ?></div>
                </div>
            </div>
        </div>


        <!-- Rentals Section -->
        <h2>My Rentals</h2>
        <div class="rentals-grid">
            <?php while($rental = $rentals->fetch_assoc()): ?>
                <div class="rental-card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <h3><?php echo htmlspecialchars($rental['car_name']); ?></h3>
                        <span class="status status-<?php echo strtolower($rental['status']); ?>">
                            <?php echo ucfirst(htmlspecialchars($rental['status'])); ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <div class="label">Rental Period</div>
                        <div class="value">
                            <?php 
                            echo date('M d', strtotime($rental['rental_date'])) . ' - ' . 
                                 date('M d, Y', strtotime($rental['return_date'])); 
                            ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="label">Total Amount</div>
                        <div class="value">$<?php echo number_format($rental['total_amount'], 2); ?></div>
                    </div>
                </div>
                
                
            <?php endwhile; ?>
            
            <?php if ($rentals->num_rows === 0): ?>
                <p>No rental history found.</p>
            <?php endif; ?>
        </div>
        </div>
    </div>
    <footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="footer-info">
                    <h2 class="footer-heading">About Us</h2>
                    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 ml-auto">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="footer-links">
                            <h2 class="footer-heading">Quick Links</h2>
                            <ul class="list-unstyled">
                                <li><a href="#">About Us</a></li>
                                <li><a href="#">Testimonials</a></li>
                                <li><a href="#">Terms of Service</a></li>
                                <li><a href="#">Privacy</a></li>
                                <li><a href="#">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                 
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="copyright">
                © 2024 Premium Car Rental. All rights reserved.
            </p>
        </div>
        </div>
    </div>
    
</footer>



</body>
</html>