<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "travel_solution";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

   // Check if user is logged in
   if (!isset($_SESSION['package_admin_id'])) {
    $_SESSION['error_message'] = "Please login to access the dashboard.";
    header("Location:Sign_up.php");
    exit();
}

// Get admin details
$admin_id = $_SESSION['package_admin_id'];
$admin_query = "SELECT username, role FROM Package_Admin WHERE email = ?";
$stmt = $conn->prepare($admin_query);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin_result = $stmt->get_result();
$admin_data = $admin_result->fetch_assoc();

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Fetch statistics
$total_cars = $conn->query("SELECT COUNT(*) as count FROM Cars")->fetch_assoc()['count'];
$active_rentals = $conn->query("SELECT COUNT(*) as count FROM Rent_Process1 WHERE status='active'")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM Users")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM Rent_Process1")->fetch_assoc()['total'];

// Fetch cars
$cars_query = "SELECT * FROM Cars ORDER BY car_id DESC";
$cars_result = $conn->query($cars_query);

// Fetch rentals
$rentals_query = "
    SELECT r.*, u.username, c.car_name 
    FROM Rent_Process1 r
    JOIN Users u ON r.user_id = u.user_id
    JOIN Cars c ON r.car_id = c.car_id
    ORDER BY r.rental_date DESC
";
$rentals_result = $conn->query($rentals_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Car Rental | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="dashboard">
        <!-- Luxury Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-car-side"></i>
                <span>LUXE DRIVE</span>
            </div>
            <div class="menu">
                <div class="menu-item active">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-car"></i>
                   <a href="add_car.php"><span>Fleet Management</span></a> 
                </div>
                <div class="menu-item">
                    <i class="fas fa-key"></i>
                    <span>Rentals</span>
                </div>
                <div class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Clients</span>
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
                        <h4>Admin Name</h4>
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
                    <p>Welcome back, Admin</p>
                </div>
                <div class="header-actions">
                    <div class="search-global">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search...">
                    </div>
                    <div class="notifications">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="stat-details">
                        <h3>Total Fleet</h3>
                        <div class="number"><?php echo $total_cars; ?></div>
                        <div class="stat-change positive">+5% from last month</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="stat-details">
                        <h3>Active Rentals</h3>
                        <div class="number"><?php echo $active_rentals; ?></div>
                        <div class="stat-change positive">+12% from last month</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3>Total Clients</h3>
                        <div class="number"><?php echo $total_users; ?></div>
                        <div class="stat-change positive">+8% from last month</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-details">
                        <h3>Revenue</h3>
                        <div class="number">$<?php echo number_format($total_revenue, 2); ?></div>
                        <div class="stat-change positive">+15% from last month</div>
                    </div>
                </div>
            </div>

            <!-- Fleet Management Section -->
            <div class="data-table">
                <div class="table-header">
                    <div class="header-content">
                        <h2>Fleet Management</h2>
                        <p>Manage your luxury vehicle inventory</p>
                    </div>
                    <button class="add-btn">
                        <i class="fas fa-plus"></i> Add New Vehicle
                    </button>
                </div>
                <div class="table-actions">
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search vehicles...">
                    </div>
                    <div class="filter-actions">
                        <button class="filter-btn">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <button class="export-btn">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Vehicle ID</th>
                                <th>Vehicle Details</th>
                                <th>Category</th>
                                <th>Daily Rate</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($car = $cars_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($car['car_id']); ?></td>
                                <td>
                                    <div class="car-details">
                                        <img src="<?php echo htmlspecialchars($car['car_image'] ?? 'default-car.jpg'); ?>" alt="Car">
                                        <div>
                                            <h4><?php echo htmlspecialchars($car['car_name']); ?></h4>
                                            <span class="car-spec"><?php echo htmlspecialchars($car['car_type']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($car['car_type']); ?></td>
                                <td>
                                    <div class="price">$<?php echo number_format($car['rental_price_per_day'], 2); ?></div>
                                    <span class="price-period">per day</span>
                                </td>
                                <td>
                                    <span class="status <?php echo $car['status'] == 1 ? 'active' : 'pending'; ?>">
                                        <?php echo $car['status'] == 1 ? 'Available' : 'Rented'; ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <button class="action-btn edit-btn" onclick="editCar(<?php echo $car['car_id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete-btn" onclick="deleteCar(<?php echo $car['car_id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="table-footer">
                    <div class="showing-entries">
                        Showing 1 to 10 of <?php echo $total_cars; ?> entries
                    </div>
                    <div class="pagination">
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn">Next</button>
                    </div>
                </div>
            </div>

            <!-- Recent Rentals Section -->
            <div class="data-table">
                <div class="table-header">
                    <div class="header-content">
                        <h2>Recent Rentals</h2>
                        <p>Overview of recent rental activities</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Rental ID</th>
                                <th>Client</th>
                                <th>Vehicle</th>
                                <th>Duration</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($rental = $rentals_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($rental['rental_id']); ?></td>
                                <td>
                                    <div class="client-info">
                                        <div class="client-name"><?php echo htmlspecialchars($rental['username']); ?></div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($rental['car_name']); ?></td>
                                <td>
                                    <div class="rental-duration">
                                        <div><?php echo date('M d, Y', strtotime($rental['rental_date'])); ?></div>
                                        <div class="duration-arrow">→</div>
                                        <div><?php echo date('M d, Y', strtotime($rental['return_date'])); ?></div>
                                    </div>
                                </td>
                                <td class="amount">$<?php echo number_format($rental['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status <?php echo strtolower($rental['status']); ?>">
                                        <?php echo ucfirst(htmlspecialchars($rental['status'])); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Your existing JavaScript functions
        function editCar(carId) {
            window.location.href = 'edit_car.php?id=' + carId;
        }

        function deleteCar(carId) {
            if(confirm('Are you sure you want to delete this vehicle?')) {
                window.location.href = 'delete_car.php?id=' + carId;
            }
        }

        // Add smooth scrolling and other interactive features
        $(document).ready(function() {
            // Add smooth scrolling to menu items
            $('.menu-item').click(function() {
                $('.menu-item').removeClass('active');
                $(this).addClass('active');
            });

            // Add hover effect to tables
            $('tbody tr').hover(
                function() { $(this).addClass('hover'); },
                function() { $(this).removeClass('hover'); }
            );
        });
    </script>
</body>
</html>