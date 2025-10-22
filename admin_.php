<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in
if(!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header('location: Sign_up.php');
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "travel_solution";

try {
    $dbh = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Solutions | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-car"></i>
                <span>Martin's Car Rental</span>
            </div>
            <div class="menu">
                <div class="menu-item active">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-suitcase"></i>
                    <a href="manage-packages.php"><span>Package Management</span></a>
                </div>
                <div class="menu-item">
                    <i class="fas fa-calendar-check"></i>
                    <span>Bookings</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Admins</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </div>
            </div>
            <div class="user-profile">
                <div class="profile-info">
                    <img src="admin-avatar.jpg" alt="Admin" class="avatar">
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($_SESSION['package_admin_username']); ?></h4>
                        <span>Administrator</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Header Section -->
            <div class="header">
                <div class="page-title">
                    <h1>Dashboard Overview</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['package_admin_username']); ?></p>
                </div>
                <div class="header-actions">
                    <div class="search-global">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search...">
                    </div>
                    <div class="notifications">
             <a href="Message.php">           <i class="fas fa-bell" ></i></a>
                        <span class="notification-badge">3</span>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3>Admin Users</h3>
                        <?php 
                        $sql = "SELECT COUNT(*) as count FROM Package_Admin";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $result = $query->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="number"><?php echo htmlentities($result['count']); ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
					<i class="fas fa-car"></i>
                    </div>
                    <div class="stat-details">
                        <h3>Total Car</h3>
                        <?php 
                        $sql = "SELECT COUNT(*) as count FROM Cars";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $result = $query->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="number"><?php echo htmlentities($result['count']); ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-details">
                        <h3>Total Bookings</h3>
                        <?php 
                        $sql = "SELECT COUNT(*) as count FROM Rent_Process1";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $result = $query->fetch(PDO::FETCH_ASSOC);
                        ?>
                        <div class="number"><?php echo htmlentities($result['count']); ?></div>
                    </div>
                </div>
         
            </div>
<!-- Recent Bookings Section -->
<div class="data-table">
    <div class="table-header">
        <div class="header-content">
            <h2>Recent Bookings</h2>
            <p>Overview of recent booking activities</p>
        </div>
       
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead> 
            <tbody>
                <?php 
                try {
                    $sql = "SELECT rp.*, U.User_Name 
        FROM Rent_Process1 rp
        JOIN Users u ON rp.user_id = u.user_id
        ORDER BY rp.rental_date DESC 
        LIMIT 10";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_ASSOC);
                    
                    if($query->rowCount() > 0) {
                        foreach($results as $row) {
                            ?>
                            <tr>
                                <td>#<?php echo htmlentities($row['rental_id']); ?></td>
                                <td><?php echo htmlentities($row['User_Name']); ?></td>
                                <td><?php echo htmlentities($row['email']); ?></td>
                                <td><?php echo htmlentities($row['phone']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['rental_date'])); ?></td>
                                <td>
                                    <span class="status <?php echo strtolower($row['status']); ?>">
                                        <?php echo htmlentities($row['status']); ?>
                                    </span>
                                </td>
                            
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" class="no-records">No bookings found</td>
                        </tr>
                        <?php
                    }
                } catch(PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Recent Bookings Section -->
<div class="data-table">
    <div class="table-header">
        <div class="header-content">
            <h2>Recent Users</h2>
            <p>Overview of recent booking activities</p>
        </div>
      
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>User_ Name</th>
					<th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                  
                </tr>
            </thead>
            <tbody>
                <?php 
                try { 
                    $sql =  "SELECT * FROM Users
        ORDER BY user_id DESC
        LIMIT 10";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_ASSOC);
                    
                    if($query->rowCount() > 0) {
                        foreach($results as $row) {
                            ?>
                            <tr>
                                <td>#<?php echo htmlentities($row['user_id']); ?></td>
                                <td><?php echo htmlentities($row['User_Name']); ?></td>
								<td><?php echo htmlentities($row['full_name']); ?></td>
                                <td><?php echo htmlentities($row['email']); ?></td>
                                <td><?php echo htmlentities($row['phone']); ?></td>
                             
                            
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" class="no-records">No bookings found</td>
                        </tr>
                        <?php
                    }
                } catch(PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.menu-item').click(function() {
                $('.menu-item').removeClass('active');
                $(this).addClass('active');
            });

            $('tbody tr').hover(
                function() { $(this).addClass('hover'); },
                function() { $(this).removeClass('hover'); }
            );
        });
    </script>
</body>
</html>