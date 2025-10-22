<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Check if rental_id is provided
if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid rental ID.";
    header("Location: rent.php");
    exit();
}

$rental_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$rental_id) {
    $_SESSION['error_message'] = "Invalid rental ID.";
    header("Location: cars.php");
    exit();
}

// Retrieve the rental record with car details
try {
    $stmt = $conn->prepare("
        SELECT r.*, c.car_name, c.car_type, c.rental_price_per_day 
        FROM Rent_Process1 r
        JOIN Cars c ON r.car_id = c.car_id
        WHERE r.rental_id = ?
    ");
    $stmt->bind_param("i", $rental_id);
    $stmt->execute();
    $rental = $stmt->get_result()->fetch_assoc();

    if (!$rental) {
        $_SESSION['error_message'] = "Rental not found.";
        header("Location: cars.php");
        exit();
    }

} catch (Exception $e) {
    error_log("Database Error: " . $e->getMessage());
    $_SESSION['error_message'] = "System error. Please try again later.";
    header("Location: cars.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Confirmation - #<?php echo htmlspecialchars($rental['rental_id']); ?></title>
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --background-color: #f8f9fa;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: var(--background-color);
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
        }

        .success-message {
            color: var(--success-color);
            font-size: 24px;
            margin-bottom: 20px;
        }

        .rental-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .detail-item {
            padding: 15px;
            background: var(--background-color);
            border-radius: 5px;
        }

        .detail-label {
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 1.1em;
            color: #333;
        }

        .company-info {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .print-button {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .print-button:hover {
            background-color: #0056b3;
        }

        @media print {
            .print-button {
                display: none;
            }
            body {
                padding: 0;
                background: white;
            }
            .container {
                box-shadow: none;
            }
        }

        @media (max-width: 600px) {
            .rental-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Premium Car Rental</h1>
            <p class="success-message">Rental Confirmation</p>
        </div>

        <div class="rental-details">
            <div class="detail-item">
                <div class="detail-label">Rental ID</div>
                <div class="detail-value">#<?php echo htmlspecialchars($rental['rental_id']); ?></div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Car Details</div>
                <div class="detail-value">
                    <?php echo htmlspecialchars($rental['car_name']); ?> 
                    (<?php echo htmlspecialchars($rental['car_type']); ?>)
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Rental Date</div>
                <div class="detail-value">
                    <?php echo date('F j, Y', strtotime($rental['rental_date'])); ?>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Return Date</div>
                <div class="detail-value">
                    <?php echo date('F j, Y', strtotime($rental['return_date'])); ?>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">License Number</div>
                <div class="detail-value"><?php echo htmlspecialchars($rental['license_no']); ?></div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Contact Details</div>
                <div class="detail-value">
                    <?php echo htmlspecialchars($rental['email']); ?><br>
                    <?php echo htmlspecialchars($rental['phone']); ?>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Number of Guests</div>
                <div class="detail-value"><?php echo htmlspecialchars($rental['guests']); ?></div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Total Amount</div>
                <div class="detail-value">$<?php echo number_format($rental['total_amount'], 2); ?></div>
            </div>
        </div>

        <div class="company-info">
            <h3>Premium Car Rental Services</h3>
            <p>Thank you for choosing our services!</p>
            <p>For any queries, please contact us at: support@martincarrental.com</p>
        </div>

        <button class="print-button" onclick="window.print()">Print Confirmation</button>
        <a href="home.php" class="btn btn-primary print-button">Back</a>
    </div>

    <script>
        // Add any additional JavaScript functionality here
        document.addEventListener('DOMContentLoaded', function() {
            // You can add more interactive features here if needed
        });
    </script>
</body>
</html>