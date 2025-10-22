<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Check if user is logged in
// Add this at the beginning of your PHP section
if (isset($_POST['submit_reservation'])) {
    try {
        // Validate and sanitize inputs (keep existing validation)
        
        // Calculate deposit amount (20% of total)
        $duration = $rental_datetime->diff($return_datetime)->days;
        $total_amount = $duration * $car['rental_price_per_day'];
        $deposit_amount = $total_amount * 0.20;
  
        // Begin transaction
        $conn->begin_transaction();
  
        // Insert reservation record
        $stmt = $conn->prepare("INSERT INTO Rent_Process1 (
            user_id, car_id, rental_date, return_date, 
            license_no, guests, email, phone, 
            total_amount, deposit_amount, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'reserved')");
  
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
  
        if (!$stmt->execute()) {
            throw new Exception("Failed to create reservation record.");
        }
  
        $reservation_id = $conn->insert_id;
  
        // Commit transaction
        $conn->commit();
  
        // Set success message and redirect to payment page
        $_SESSION['success_message'] = "Reservation successful! Please proceed with deposit payment.";
        header("Location: payment.php?reservation_id=" . $reservation_id);
        exit();
  
    } catch (Exception $e) {
        // Rollback transaction on error
        if ($conn->inTransaction()) {
            $conn->rollback();
        }
        $_SESSION['error_message'] = $e->getMessage();
    }
  }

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

// Get car details
try {
    $stmt = $conn->prepare("SELECT * FROM Cars WHERE car_id = ? AND is_available = 1");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $car = $stmt->get_result()->fetch_assoc();

    if (!$car) {
        $_SESSION['error_message'] = "Car not available for rental.";
        header("Location: cars.php");
        exit();
    }
} catch (Exception $e) {
    error_log("Database Error: " . $e->getMessage());
    $_SESSION['error_message'] = "System error. Please try again later.";
    header("Location: cars.php");
    exit();
}

// Handle form submission
if (isset($_POST['submit_rent'])) {
    try {
        // Validate and sanitize inputs
        $rental_date = filter_input(INPUT_POST, 'rental_date', FILTER_SANITIZE_STRING);
        $return_date = filter_input(INPUT_POST, 'return_date', FILTER_SANITIZE_STRING);
        $license_no = filter_input(INPUT_POST, 'license_no', FILTER_SANITIZE_STRING);
        $guests = filter_input(INPUT_POST, 'guests', FILTER_VALIDATE_INT);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

        // Validate required fields
        if (!$rental_date || !$return_date || !$license_no || !$guests || !$phone || !$email) {
            throw new Exception("All fields are required and must be valid.");
        }

        // Validate dates
        $current_date = new DateTime();
        $rental_datetime = new DateTime($rental_date);
        $return_datetime = new DateTime($return_date);

        if ($rental_datetime < $current_date) {
            throw new Exception("Rental date cannot be in the past.");
        }

        if ($return_datetime <= $rental_datetime) {
            throw new Exception("Return date must be after rental date.");
        }

        // Calculate rental duration and total cost
        $duration = $rental_datetime->diff($return_datetime)->days;
        $total_amount = $duration * $car['rental_price_per_day'];

        // Begin transaction
        $conn->begin_transaction();

        // Check if car is still available
        $stmt = $conn->prepare("SELECT is_available FROM Cars WHERE car_id = ? FOR UPDATE");
        $stmt->bind_param("i", $car_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if (!$result || $result['is_available'] != 1) {
            throw new Exception("Sorry, this car is no longer available.");
        }

        // Insert rental record
        $stmt = $conn->prepare("INSERT INTO Rent_Process1 (
            user_id, car_id, rental_date, return_date, 
            license_no, guests, email, phone, 
            total_amount, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

        $stmt->bind_param("iisssissd", 
            $_SESSION['user_id'],
            $car_id, // Use $car_id here
            $rental_date,
            $return_date,
            $license_no,
            $guests,
            $email,
            $phone,
            $total_amount
        );

        if (!$stmt->execute()) {
            throw new Exception("Failed to create rental record.");
        }

        $rental_id = $conn->insert_id;

        // Update car availability
        $stmt = $conn->prepare("UPDATE Cars SET is_available = 0 WHERE car_id = ?");
        $stmt->bind_param("i", $car_id);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to update car status.");
        }

        // Commit transaction
        $conn->commit();

        // Set success message and redirect
        $_SESSION['success_message'] = "Booking successful! Your rental ID is " . $rental_id;
        header("Location: _download.php?id=" . $rental_id);
        exit();

    } catch (Exception $e) {
        // Rollback transaction on error
        if ($conn->inTransaction()) {
            $conn->rollback();
        }
        $_SESSION['error_message'] = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="design.css">
    <link rel="stylesheet" href="dex.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent</title>
</head>
<?php require_once 'includes/header.php'; ?>
<style>
        .booking-form {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .form-row {
            margin-bottom: 20px;
        }
        .alert {
            margin-bottom: 20px;
        }
        .total-amount {
            font-size: 1.2em;
            font-weight: bold;
            margin: 20px 0;
            padding: 15px;
            background: #e9ecef;
            border-radius: 5px;
        }
    </style>
<body>

    <div class="site-section bg-white">
        <p class="section__subheader">Car Details of <?php echo htmlspecialchars($car['car_name']); ?></p>
        <h2 class="section__header">We are ensuring the best customer experience</h2>
        <div class="experience__content">
            <div class="experience__card">
                <span><i class="ri-price-tag-3-fill"></i></span>
                <h4><?php echo htmlspecialchars($car['car_name']); ?></h4>
            </div>
            <div class="experience__card">
                <span><i class="ri-money-rupee-circle-fill"></i></span>
                <h4><?php echo htmlspecialchars($car['car_type']); ?></h4>
            </div>
            <div class="experience__card">
                <span><i class="ri-bank-card-fill"></i></span>
                <h4><?php echo htmlspecialchars($car['transmission']); ?></h4>
            </div>
            <div class="experience__card">
                <span><i class="ri-award-fill"></i></span>
                <h4><?php echo htmlspecialchars($car['rental_price_per_day']); ?></h4>
            </div>
            <div class="experience__card">
                <span><i class="ri-customer-service-2-fill"></i></span>
                <h4><?php echo htmlspecialchars($car['location']); ?></h4>
            </div>
            <div class="experience__card">
                <span><i class="ri-car-fill"></i></span>
                <h4><?php echo htmlspecialchars($car['car_year']); ?></h4>
            </div>
            <img src="images/33.png" alt="experience" />
        </div>
  <!-- Rental Form Section -->
  <section class="section__container bg-light" id="rental-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="text-center mb-4">Reserve This Car</h2>
                        
                        <!-- Display Messages -->
                     

                        <!-- Rental Form -->
                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '?car_id=' . $car_id; ?>" 
                              method="POST" 
                              class="booking-form" 
                              id="rentalForm">
                            
                            <input type="hidden" name="car_id" value="<?php echo htmlspecialchars($car_id); ?>">

                            <div class="form-row">
                                <div class="col-md-6">
                                    <label for="rental_date">Rental Date</label>
                                    <input type="date" 
                                           id="rental_date" 
                                           name="rental_date" 
                                           class="form-control" 
                                           required 
                                           min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="return_date">Return Date</label>
                                    <input type="date" 
                                           id="return_date" 
                                           name="return_date" 
                                           class="form-control" 
                                           required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <label for="license_no">Visa Card Information</label>
                                    <input type="text" 
                                           id="license_no" 
                                           name="license_no" 
                                           class="form-control" 
                                           required 
                                           pattern="[A-Za-z0-9-]+" 
                                           title="Please enter a valid license number">
                                </div>
                                <div class="col-md-6">
                                    <label for="guests">Number of Guests</label>
                                    <input type="number" 
                                           id="guests" 
                                           name="guests" 
                                           class="form-control" 
                                           required 
                                           min="1" 
                                           max="<?php echo htmlspecialchars($car['capacity'] ?? 6); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" 
                                           id="phone" 
                                           name="phone" 
                                           class="form-control" 
                                           required 
                                           pattern="[0-9]{10}" 
                                           title="Please enter a valid 10-digit phone number">
                                </div>
                                <div class="col-md-6">
                                    <label for="email">Email Address</label>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           class="form-control" 
                                           required>
                                </div>
                            </div>
                            

                            <div class="total-amount" id="totalAmount">
                                Total Amount: $0.00
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" 
                                           class="custom-control-input" 
                                           id="terms" 
                                           required>
                                    <label class="custom-control-label" for="terms">
                                        I agree to the terms and conditions
                                    </label>
                                </div>
                            </div>
                            

  
                            <button type="submit" 
                                    name="submit_rent" 
                                    class="btn btn-primary btn-block py-3">
                            Rent
                            </button>

                       
                        </form>
                    </div>
                </div>
            </div>
        </section>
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
                    <!-- Repeat for other columns -->
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="copyright">
                © 2024 Premium Car Rental. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<style>
.site-footer {
    background: black;
    color: #333;
    padding: 60px 0 30px;
    font-family: 'Arial', sans-serif;
}

.footer-heading {
    color: #333;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 20px;
}

.footer-info p {
    color: #666;
    line-height: 1.6;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.social-links a {
    color: #666;
    font-size: 18px;
    transition: color 0.3s ease;
}

.social-links a:hover {
    color: #007bff;
}

.footer-links ul li {
    margin-bottom: 10px;
}

.footer-links ul li a {
    color: #666;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-links ul li a:hover {
    color: #007bff;
}

.footer-bottom {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eee;
    text-align: center;
}

.copyright {
    color: #666;
    font-size: 0.9rem;
    margin: 0;
}

@media (max-width: 768px) {
    .col-lg-3 {
        margin-bottom: 30px;
    }
    
    .site-footer {
        padding: 40px 0 20px;
    }
}
</style>
    </div>


    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.sticky.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/jquery.fancybox.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/bootstrap-datepicker.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/main.js"></script>
  <script src="https://unpkg.com/scrollreveal"></script>
  <script src="mainz.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="js/Main1.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rentalDate = document.getElementById('rental_date');
            const returnDate = document.getElementById('return_date');
            const totalAmount = document.getElementById('totalAmount');
            const rentalForm = document.getElementById('rentalForm');
            const pricePerDay = <?php echo $car['rental_price_per_day']; ?>;

            // Set minimum dates
            const today = new Date().toISOString().split('T')[0];
            rentalDate.min = today;

            rentalDate.addEventListener('change', function() {
                returnDate.min = this.value;
                calculateTotal();
            });

            returnDate.addEventListener('change', calculateTotal);

            function calculateTotal() {
                if (rentalDate.value && returnDate.value) {
                    const start = new Date(rentalDate.value);
                    const end = new Date(returnDate.value);
                    const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                    
                    if (days > 0) {
                        const total = days * pricePerDay;
                        totalAmount.textContent = `Total Amount: $${total.toFixed(2)} (${days} days @ $${pricePerDay}/day)`;
                    } else {
                        totalAmount.textContent = 'Please select valid dates';
                    }
                }
            }

            // Form validation
            rentalForm.addEventListener('submit', function(e) {
                if (!document.getElementById('terms').checked) {
                    e.preventDefault();
                    alert('Please agree to the terms and conditions');
                    return;
                }

                const phone = document.getElementById('phone').value;
                if (!/^\d{10}$/.test(phone)) {
                    e.preventDefault();
                    alert('Please enter a valid 10-digit phone number');
                    return;
                }

                const license = document.getElementById('license_no').value;
                if (license.length < 5) {
                    e.preventDefault();
                    alert('Please enter a valid license number');
                    return;
                }
            });
        });

document.addEventListener('DOMContentLoaded', function() {
    const rentalDate = document.getElementById('rental_date');
    const returnDate = document.getElementById('return_date');
    const totalAmount = document.getElementById('totalAmount');
    const depositAmount = document.getElementById('depositAmount');
    const reservationForm = document.getElementById('reservationForm');
    const pricePerDay = <?php echo $car['rental_price_per_day']; ?>;

    // ... (keep existing date validation)

    function calculateTotal() {
        if (rentalDate.value && returnDate.value) {
            const start = new Date(rentalDate.value);
            const end = new Date(returnDate.value);
            const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            
            if (days > 0) {
                const total = days * pricePerDay;
                const deposit = total * 0.2;
                totalAmount.textContent = `Estimated Total: $${total.toFixed(2)} (${days} days @ $${pricePerDay}/day)`;
                depositAmount.textContent = `Required Deposit (20%): $${deposit.toFixed(2)}`;
            } else {
                totalAmount.textContent = 'Please select valid dates';
                depositAmount.textContent = 'Required Deposit (20%): $0.00';
            }
        }
    }

    // ... (keep existing form validation)
});

    </script>
</body>
</html>
