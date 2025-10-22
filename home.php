<?php
session_start();
include('includes/config.php'); // Ensure this file establishes $conn
include('db_connect.php');     // Ensure this file does not redefine $conn

// Query to fetch car details for specific car_ids
$sql = "SELECT car_id, car_name, rental_price_per_day, car_type, location, is_available 
        FROM Cars 
        WHERE car_id IN (200124, 2000914, 200042)"; // Corrected to use car_id

$result = $conn->query($sql);

if (!$result) {
    die("Error executing query: " . $conn->error);
}

// Fetch all car details
$cars = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
}

// Query to count available cars
$total_sql = "SELECT COUNT(*) AS Cars FROM Cars WHERE is_available = '1'";
$total_result = $conn->query($total_sql);

if (!$total_result) {
    die("Error executing count query: " . $conn->error);
}

// Fetch the total count of available cars
$total = 0; // Default value
if ($total_result->num_rows > 0) {
    $total_row = $total_result->fetch_assoc();
    $total = $total_row['Cars'];
}

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $car_type = sanitize_input($_POST["car_type"]);
    $location = sanitize_input($_POST["location"]);
    $rental_price = sanitize_input($_POST["rental_price"]);
    $guests = sanitize_input($_POST["guests"]); // Added guests input

    // Prepare SQL query
    $sqli = "SELECT * FROM Cars WHERE 
            location LIKE ? AND 
            rental_price_per_day <= ? AND 
            car_type = ? AND 
            seating_capacity >= ? AND 
            is_available = '1'"; // Ensure only available cars are shown

    // Prepare and bind parameters
    $stmt = $conn->prepare($sqli);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    // Bind parameters
    $location_param = "%" . $location . "%"; // Use LIKE for location
    $stmt->bind_param("ssii", $location_param, $rental_price, $car_type, $guests); // Corrected to match types

    // Execute the query
    if (!$stmt->execute()) {
        die("Error executing query: " . $stmt->error);
    }

    $result = $stmt->get_result();

    // Check if any results were found
    if ($result->num_rows > 0) {
        echo "<h2>Search Results:</h2>";
        echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>";
            echo "Car: " . htmlspecialchars($row["car_type"]) . " - ";
            echo "Location: " . htmlspecialchars($row["location"]) . " - ";
            echo "Price: $" . htmlspecialchars($row["rental_price_per_day"]) . "/day";
            echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "No results found for your search criteria.";
    }

    // Close statement
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
  
<head>
  
    <title></title>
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
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="dex.css">
    <link rel="stylesheet" href="design.css">
  </head>


 

<?php 
require_once 'includes/header.php';

?>


 


  <div class="site-section bg-light">
    <div class="container">
      <div class="row">
        <div class="col-lg-3">
          <h3>What Types of Car We Offer?</h3>
          <p class="mb-4">Whether you're drawn to the city’s iconic skyline, lush gardens, or world-class shopping, our packages offer the perfect balance of excitement and relaxation.</p>
          <p>
            <a href="#" class="btn btn-primary custom-prev"> < </a>
            <span class="mx-2">/</span>
            <a href="#" class="btn btn-primary custom-next"> > </a>
          </p>
        </div>

        <div class="col-lg-9">
                <div class="nonloop-block-13 owl-carousel">
                    <?php foreach ($cars as $car): 
                      ?>
                      
                        <div class="item-1">
                            <div class="item-1-contents">
                                <div class="text-center">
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
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
      </div>
    </div>
  </div>

 
<div class="site-section bg-white">
  

    
  <p class="section__subheader">CUSTOMER EXPERIENCE</p>
      <h2 class="section__header">
        We are ensuring the best customer experience
      </h2>
      <div class="experience__content">
        <div class="experience__card">
          <span><i class="ri-price-tag-3-fill"></i></span>
          <h4>Competitive pricing</h4>
        </div>
        <div class="experience__card">
          <span><i class="ri-money-rupee-circle-fill"></i></span>
          <h4>Easier Rent On Your Budget</h4>
        </div>
        <div class="experience__card">
          <span><i class="ri-bank-card-fill"></i></span>
          <h4>Most Felxible Payment Plans</h4>
        </div>
        <div class="experience__card">
          <span><i class="ri-award-fill"></i></span>
          <h4>The Best Extended Auto Warranties</h4>
        </div>
        <div class="experience__card">
          <span><i class="ri-customer-service-2-fill"></i></span>
          <h4>Roadside Assistance 24/7</h4>
        </div>
        <div class="experience__card">
          <span><i class="ri-car-fill"></i></span>
          <h4>Your Choice Of Mechanic</h4>
        </div>
        <img src="images/33.png" alt="experience" />
      </div>
      <div class="container">
        <div class="row justify-content-center text-center mb-5">
          <div class="col-7 text-center mb-5">
            <h2>Popular Destination in Singapore</h2>
            <p>Explore the Lion City like never before! With our Hybraid Solution , you can discover Singapore’s iconic destinations at your own pace. </p>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="post-entry-1 h-100">
              <a href="single.html">
                <img src="images/Sg2.jpeg" alt="Image"
                 class="img-fluid">
              </a>
              <div class="post-entry-1-contents">
                
                <h2><a href="single.html">The best car rent in the entire planet</a></h2>
                <span class="meta d-inline-block mb-3">January 17, 2025 <span class="mx-2">by</span> <a href="#">Admin</a></span>
                <p>Explore why car rental industry is developing.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="post-entry-1 h-100">
              <a href="single.html">
                <img src="images/Sg2.jpeg" alt="Image"
                 class="img-fluid">
              </a>
              <div class="post-entry-1-contents">
                
                <h2><a href="Sg2">Car rental Job opputunities</a></h2>
                <span class="meta d-inline-block mb-3">January 17, 2025 <span class="mx-2">by</span> <a href="#">Admin</a></span>
                <p>Explore why you should work for us</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 mb-4">
            <div class="post-entry-1 h-100">
              <a href="single.html">
              <img src="images/Sg2.jpeg" alt="Image"
                 class="img-fluid">
               
              </a>
              <div class="post-entry-1-contents">
                
                <h2><a href="single.html">The best car rent in the entire planet</a></h2>
                <span class="meta d-inline-block mb-3">July 17, 2019 <span class="mx-2">by</span> <a href="#">Admin</a></span>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolores eos soluta, dolore harum molestias consectetur.</p>
              </div>
            </div>
          </div>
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
  
  </body>
  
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
</html>


