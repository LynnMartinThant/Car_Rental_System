<?php
include('includes/config.php');
include('db_connect.php');
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = isset($_POST['location']) ? $_POST['location'] : '';
    $car_type = isset($_POST['car_type']) ? $_POST['car_type'] : '';
    $guests = isset($_POST['guests']) ? $_POST['guests'] : '';
    $max_price = isset($_POST['rental_price']) ? $_POST['rental_price_per_day'] : '';
    // Build the search query
    $search_sql = "SELECT * FROM Cars WHERE 1=1";
    if (!empty($location)) {
        $search_sql .= " AND location LIKE '%$location%'";
    }
    if (!empty($car_type)) {
        $search_sql .= " AND car_type = '$car_type'";
    }
    if (!empty($max_price)) {
        $search_sql .= " AND rental_price_per_day <= $max_price";
    }
    $result = $conn->query($search_sql);
    if ($result && $result->num_rows > 0) {
        echo '<div class="row">';
        while ($car = $result->fetch_assoc()) {
            ?>
<div class="col-md-6 mb-4">
<div class="card">
<img src="Car1.jpeg" class="card-img-top" alt="<?php echo htmlspecialchars($car['car_name']); ?>">
<div class="card-body">
<h5 class="card-title"><?php echo htmlspecialchars($car['car_name']); ?></h5>
<div class="car-details">
<p><strong>Type:</strong> <?php echo htmlspecialchars($car['car_type']); ?></p>
<p><strong>Location:</strong> <?php echo htmlspecialchars($car['location']); ?></p>
<p><strong>Price:</strong> $<?php echo number_format($car['rental_price_per_day'], 2); ?>/day</p>
</div>
<a href="rent.php?car_id=<?php echo $car['car_id']; ?>" class="btn btn-primary">View Details</a>
</div>
</div>
</div>
<?php
        }
        echo '</div>';
    } else {
        echo '<div class="alert alert-info">No cars found matching your criteria.</div>';
    }
}
?>