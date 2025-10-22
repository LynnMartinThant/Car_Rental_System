<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Modify the query to select specific columns you want to display, including img1
$sql = "SELECT car_id, car_name, car_type, rental_price_per_day, location, is_available, img1 FROM Cars";
$result = $conn->query($sql);

if (!$result) {
    die("Error executing query: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = isset($_POST['location']) ? $_POST['location'] : '';
    $car_type = isset($_POST['car_type']) ? $_POST['car_type'] : '';
    $guests = isset($_POST['guests']) ? $_POST['guests'] : '';
    $max_price = isset($_POST['rental_price']) ? $_POST['rental_price'] : '';
    
    // Build the search query
    $search_sql = "SELECT * FROM Cars WHERE is_available=1";
    if (!empty($location)) {
        $search_sql .= " AND location LIKE '%$location%'";
    }
    if (!empty($car_type)) {
        $search_sql .= " AND car_type = '$car_type'";
    }
    if (!empty($max_price)) {
        $search_sql .= " AND rental_price_per_day <= $max_price";
    }
    $search_result = $conn->query($search_sql);
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Car Rent</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=DM+Sans:300,400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<?php require_once 'includes/header.php'; ?>



<div class="site-section bg-light">
    <div class="container">
        <div class="row">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($car = $result->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="item-1">
                            <a href="#"><img src="car1.jpeg" alt="Image" class="img-fluid"></a>
                            <div class="item-1-contents">
                                <div class="text-center">
                                    <h3><a href="#"><?php echo htmlspecialchars($car['car_name']); ?></a></h3>
                                    <div class="rating">
                                        <span class="icon-star text-warning"></span>
                                        <span class="icon-star text-warning"></span>
                                        <span class="icon-star text-warning"></span>
                                        <span class="icon-star text-warning"></span>
                                        <span class="icon-star text-warning"></span>
                                    </div>
                                    <div class="rent-price">
                                        <span>$<?php echo number_format($car['rental_price_per_day'], 2); ?>/</span>day
                                    </div>
                                </div>
                                <ul class="specs">
                                    <li>
                                        <span>Location</span>
                                        <span class="spec"><?php echo htmlspecialchars($car['location']); ?></span>
                                    </li>
                                    <li>
                                        <span>Availability</span>
                                        <span class="spec <?php echo $car['is_available'] ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $car['is_available'] ? 'Available' : 'Not Available'; ?>
                                        </span>
                                    </li>
                                    <li>
                                        <span>Car Type</span>
                                        <span class="spec"><?php echo htmlspecialchars($car['car_type']); ?></span>
                                    </li>
                                </ul>
                                <div class="d-flex action">
                                    <?php if ($car['is_available']): ?>
                                        <a href="rent.php?car_id=<?php echo $car['car_id']; ?>" class="btn btn-primary">View</a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary" disabled>Not Available</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">No cars available at the moment.</p>
                </div>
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

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.fancybox.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/aos.js"></script>
<script src="js/main.js"></script>
</body>
</html>

<?php
$conn->close();
?>