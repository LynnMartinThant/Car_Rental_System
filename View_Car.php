<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please login to continue.";
    header("Location: Cus_login.php");
    exit();
}

// Check if car_id is provided and valid
if (!isset($_GET['car_id'])) {
    $_SESSION['error_message'] = "No car selected.";
    header("Location: Car_detail.php");
    exit();
}

$car_id = filter_input(INPUT_GET, 'car_id', FILTER_VALIDATE_INT);
if (!$car_id) {
    $_SESSION['error_message'] = "Invalid car selection.";
    header("Location: Car_detail.php");
    exit();
}

// Get car details and availability
try {
    $stmt = $conn->prepare("
        SELECT c.*, 
            COALESCE(
                (SELECT return_date 
                FROM Rent_Process1 
                WHERE car_id = c.car_id 
                AND status IN ('pending', 'reserved')
                AND return_date >= CURRENT_DATE
                ORDER BY return_date DESC 
                LIMIT 1), 
                CURRENT_DATE
            ) as next_available_date
        FROM Cars c
        WHERE c.car_id = ? AND c.is_available = 1
    ");
    
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $car = $stmt->get_result()->fetch_assoc();

    if (!$car) {
        throw new Exception("Car not available for rental.");
    }

    $next_available_date = $car['next_available_date'];

} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    header("Location: Car_detail.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="design.css">
    <link rel="stylesheet" href="dex.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details</title>
    <style>
        /* Add your existing styles here */
        .car-details {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .availability-notice {
            background-color: #e8f4ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .price-display {
            font-size: 1.2em;
            font-weight: bold;
            color: #28a745;
            margin: 20px 0;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .feature-list i {
            margin-right: 10px;
            color: #007bff;
        }
    </style>
</head>

<body>
    <?php require_once 'includes/header.php'; ?>

    <div class="site-section bg-white">
        <div class="container">
            <!-- Car Details Section -->
            <div class="car-details">
                <h2><?php echo htmlspecialchars($car['car_name']); ?></h2>
                
                <div class="row">
                    <div class="col-md-6">
                        <img src="<?php echo htmlspecialchars($car['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($car['car_name']); ?>" 
                             class="img-fluid">
                    </div>
                    
                    <div class="col-md-6">
                        <div class="price-display">
                            $<?php echo number_format($car['rental_price_per_day'], 2); ?> per day
                        </div>

                        <ul class="feature-list">
                            <li><i class="fas fa-car"></i> Type: <?php echo htmlspecialchars($car['car_type']); ?></li>
                            <li><i class="fas fa-calendar"></i> Year: <?php echo htmlspecialchars($car['car_year']); ?></li>
                            <li><i class="fas fa-cog"></i> Transmission: <?php echo htmlspecialchars($car['transmission']); ?></li>
                            <li><i class="fas fa-map-marker-alt"></i> Location: <?php echo htmlspecialchars($car['location']); ?></li>
                            <li><i class="fas fa-users"></i> Capacity: <?php echo htmlspecialchars($car['capacity']); ?> persons</li>
                        </ul>

                        <?php if ($next_available_date > date('Y-m-d')): ?>
                            <div class="availability-notice">
                                <i class="fas fa-info-circle"></i>
                                This car will be available after: 
                                <strong><?php echo date('F j, Y', strtotime($next_available_date)); ?></strong>
                            </div>
                        <?php else: ?>
                            <div class="availability-notice" style="background-color: #e8ffe8; border-left-color: #28a745;">
                                <i class="fas fa-check-circle"></i>
                                Available for immediate rental
                            </div>
                        <?php endif; ?>

                        <div class="action-buttons mt-4">
                            <a href="rent_process.php?car_id=<?php echo $car_id; ?>" class="btn btn-primary">
                                Rent Now
                            </a>
                            <a href="reservation.php?car_id=<?php echo $car_id; ?>" class="btn btn-outline-primary">
                                Make Reservation
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Car Description -->
            <div class="car-description">
                <h3>Car Description</h3>
                <p><?php echo nl2br(htmlspecialchars($car['description'] ?? 'No description available.')); ?></p>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>