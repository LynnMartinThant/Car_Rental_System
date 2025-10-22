<?php
session_start();
include('includes/config.php');
include('db_connect.php');



// Function to check car availability
function isCarAvailable($conn, $car_id, $start_date, $end_date) {
    $stmt = $conn->prepare("
        SELECT COUNT(*) as conflict_count
        FROM Car_Reservations
        WHERE car_id = ?
        AND status IN ('pending', 'reserved')
        AND (
            (rental_date BETWEEN ? AND ?)
            OR (return_date BETWEEN ? AND ?)
            OR (rental_date <= ? AND return_date >= ?)
        )
    ");

    
    $stmt->bind_param("issssss", 
        $car_id, 
        $start_date, $end_date,
        $start_date, $end_date,
        $start_date, $end_date
    );
    
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['conflict_count'] == 0;
}

// Get car details with availability

function getCarWithAvailability($conn, $car_id) {
    $stmt = $conn->prepare("
        SELECT 
            c.*,
            COALESCE(
                (SELECT MIN(return_date) 
                 FROM Car_Reservations 
                 WHERE car_id = c.car_id 
                 AND status IN ('pending', 'reserved')
                 AND return_date >= CURRENT_DATE), 
                CURRENT_DATE
            ) as next_available_date
        FROM Cars c
        WHERE c.car_id = ? AND c.is_available = 1
    ");
    
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Handle reservation submission
if (isset($_POST['submit_reservation'])) {
    try {
        // Validate inputs
        $car_id = filter_input(INPUT_POST, 'car_id', FILTER_VALIDATE_INT);
        $rental_date = filter_input(INPUT_POST, 'rental_date', FILTER_SANITIZE_STRING);
        $return_date = filter_input(INPUT_POST, 'return_date', FILTER_SANITIZE_STRING);
        $license_no = filter_input(INPUT_POST, 'license_no', FILTER_SANITIZE_STRING);
        $guests = filter_input(INPUT_POST, 'guests', FILTER_VALIDATE_INT);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);

        // Check availability
        if (!isCarAvailable($conn, $car_id, $rental_date, $return_date)) {
            throw new Exception("Car is not available for selected dates");
        }

        // Get car details
        $car = getCarWithAvailability($conn, $car_id);
        
        // Calculate amounts
        $rental_datetime = new DateTime($rental_date);
        $return_datetime = new DateTime($return_date);
        $duration = $rental_datetime->diff($return_datetime)->days;
        $total_amount = $duration * $car['rental_price_per_day'];
        $deposit_amount = $total_amount * 0.20;

        // Insert reservation
        $stmt = $conn->prepare("
            INSERT INTO Car_Reservations (
                user_id, car_id, rental_date, return_date,
                license_no, guests, email, phone,
                total_amount, deposit_amount, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");

        $stmt->bind_param("iisssissdd",
            $_SESSION['user_id'],
            $car_id,
            $rental_date,
            $return_date,
            $license_no,
            $guests,
            $email,
            $phone,
            $total_amount,
            $deposit_amount
        );

        if ($stmt->execute()) {
            $reservation_id = $conn->insert_id;
            $_SESSION['success_message'] = "Reservation created successfully!";
            header("Location: payment.php?reservation_id=" . $reservation_id);
            exit();
        } else {
            throw new Exception("Failed to create reservation");
        }

    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
    }
}

// Get user's reservations
function getUserReservations($conn, $user_id) {
    $stmt = $conn->prepare("
        SELECT 
            r.*,
            c.car_name,
            c.car_type,
            c.rental_price_per_day
        FROM Car_Reservations r
        JOIN Cars c ON r.car_id = c.car_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ");
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .reservation-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        .car-details {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }

        .car-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .car-info {
            padding: 20px;
        }

        .car-info h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .car-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .spec-item i {
            color: #007bff;
        }

        .availability-notice {
            background-color: #e8f4ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .reservation-form {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section h3 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        .price-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .price-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .total-price {
            font-size: 1.2em;
            font-weight: bold;
            border-top: 2px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }

        .terms-section {
            background: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-reserve {
            background: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
        }

        .btn-reserve:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="reservation-container">
       <!-- Car Details Section -->
<div class="car-details">
    <div class="row">
        <div class="col-md-6">
            <?php if (isset($car['image_url']) && !empty($car['image_url'])): ?>
                <img src="<?php echo htmlspecialchars($car['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($car['car_name']); ?>" 
                     class="car-image">
            <?php else: ?>
                <div class="no-image">No image available</div>
            <?php endif; ?>
        </div>
        <div class="col-md-6 car-info">
            <h2><?php echo htmlspecialchars($car['car_name'] ?? 'Car Name Not Available'); ?></h2>
            <div class="car-specs">
                <div class="spec-item">
                    <i class="fas fa-car"></i>
                    <span>Type: <?php echo htmlspecialchars($car['car_type'] ?? 'N/A'); ?></span>
                </div>
                <div class="spec-item">
                    <i class="fas fa-calendar"></i>
                    <span>Year: <?php echo htmlspecialchars($car['car_year'] ?? 'N/A'); ?></span>
                </div>
                <div class="spec-item">
                    <i class="fas fa-users"></i>
                    <span>Capacity: <?php echo htmlspecialchars($car['capacity'] ?? 'N/A'); ?> persons</span>
                </div>
                <div class="spec-item">
                    <i class="fas fa-dollar-sign"></i>
                    <span>Daily Rate: $<?php echo htmlspecialchars($car['rental_price_per_day'] ?? '0.00'); ?></span>
                </div>
            </div>

            <?php if (isset($next_available_date) && $next_available_date > date('Y-m-d')): ?>
            <div class="availability-notice">
                <i class="fas fa-info-circle"></i>
                <span>This car will be available after: 
                    <strong><?php echo date('F j, Y', strtotime($next_available_date)); ?></strong>
                </span>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
        <!-- Reservation Form -->
        <form class="reservation-form" method="POST" id="reservationForm">
            <div class="form-section">
                <h3>Rental Details</h3>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="rental_date" class="form-label">Pickup Date</label>
                        <input type="date" class="form-control" id="rental_date" name="rental_date" 
                               min="<?php echo $next_available_date; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="return_date" class="form-label">Return Date</label>
                        <input type="date" class="form-control" id="return_date" name="return_date" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Personal Information</h3>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="license_no" class="form-label">Driver's License Number</label>
                        <input type="text" class="form-control" id="license_no" name="license_no" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="guests" class="form-label">Number of Passengers</label>
                        <input type="number" class="form-control" id="guests" name="guests" 
                               min="1" max="<?php echo $car['capacity']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                </div>
            </div>

            <div class="price-summary">
                <h4>Price Summary</h4>
                <div class="price-item">
                    <span>Daily Rate:</span>
                    <span>$<?php echo number_format($car['rental_price_per_day'], 2); ?></span>
                </div>
                <div class="price-item">
                    <span>Number of Days:</span>
                    <span id="numberOfDays">0</span>
                </div>
                <div class="price-item">
                    <span>Deposit Required (20%):</span>
                    <span id="depositAmount">$0.00</span>
                </div>
                <div class="price-item total-price">
                    <span>Total Amount:</span>
                    <span id="totalAmount">$0.00</span>
                </div>
            </div>

            <div class="terms-section">
                <h4>Reservation Terms</h4>
                <ul>
                    <li>20% deposit is required to confirm your reservation</li>
                    <li>Full payment is due at pickup</li>
                    <li>Cancellation within 24 hours of pickup will forfeit the deposit</li>
                    <li>Valid driver's license must be presented at pickup</li>
                </ul>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the terms and conditions
                    </label>
                </div>
            </div>

            <div class="action-buttons">
                <button type="submit" name="submit_reservation" class="btn btn-reserve">
                    <i class="fas fa-check-circle"></i> Confirm Reservation
                </button>
                <a href="cars.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Cars
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rentalDate = document.getElementById('rental_date');
            const returnDate = document.getElementById('return_date');
            const numberOfDays = document.getElementById('numberOfDays');
            const depositAmount = document.getElementById('depositAmount');
            const totalAmount = document.getElementById('totalAmount');
            const pricePerDay = <?php echo $car['rental_price_per_day']; ?>;

            function calculatePrices() {
                if (rentalDate.value && returnDate.value) {
                    const start = new Date(rentalDate.value);
                    const end = new Date(returnDate.value);
                    const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));

                    if (days > 0) {
                        const total = days * pricePerDay;
                        const deposit = total * 0.20;

                        numberOfDays.textContent = days;
                        depositAmount.textContent = `$${deposit.toFixed(2)}`;
                        totalAmount.textContent = `$${total.toFixed(2)}`;
                    }
                }
            }

            rentalDate.addEventListener('change', function() {
                returnDate.min = this.value;
                calculatePrices();
            });

            returnDate.addEventListener('change', calculatePrices);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>