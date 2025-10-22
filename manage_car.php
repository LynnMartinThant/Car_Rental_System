<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in
if(!isset($_SESSION['package_admin_id']) || empty($_SESSION['package_admin_id'])) {
    header('location: index.php');
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "travel_solution";

$path = '/Applications/XAMPP/xamppfiles/htdocs/Final_Project/Admin_Management/Cars/';
if (!file_exists($path)) {
    mkdir($path, 0777, true);
}

// ... (previous session and database connection code remains the same)

try {
    $dbh = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Define the absolute path for file uploads
        $targetDir = "/Applications/XAMPP/xamppfiles/htdocs/Final_Project/Admin_Management/uploads/vehicles/";
        
        // Create directory if it doesn't exist
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $img1 = basename($_FILES["img1"]["name"]);
        // Add timestamp to filename to make it unique
        $img1 = time() . '_' . $img1;
        $targetFilePath = $targetDir . $img1;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Allow certain file formats
        $allowTypes = array('jpg', 'jpeg', 'png', 'gif');
        if (in_array(strtolower($fileType), $allowTypes)) {
            if (move_uploaded_file($_FILES["img1"]["tmp_name"], $targetFilePath)) {
                // Store only the relative path in database
                $dbImagePath = "uploads/vehicles/" . $img1;
                
                $sql = "INSERT INTO Cars (car_type, car_name, fuel_type, car_year, rental_price_per_day, img1, created_at) 
                        VALUES (:car_type, :fuel_type, :car_year, :rental_price_per_day, :img1, NOW())";
                
                $query = $dbh->prepare($sql);
                $query->bindParam(':car_type', $_POST['car_type']);
                $query->bindParam(':fuel_type', $_POST['fuel_type']);
                $query->bindParam(':car_year', $_POST['car_year']);
                $query->bindParam(':rental_price_per_day', $_POST['rental_price_per_day']);
                $query->bindParam(':img1', $dbImagePath);
                
                if ($query->execute()) {
                    header('location: manage_vehicles.php');
                    exit();
                }
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        } else {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }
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
    <title>Add New Vehicle | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <style>
        .form-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group input[type="file"] {
            padding: 8px;
        }

        .submit-btn {
            background-color: var(--secondary-color);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #2980b9;
        }

        .back-btn {
            margin-right: 10px;
            background-color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar (same as manage-vehicles.php) -->
        <div class="sidebar">
            <!-- ... Your existing sidebar code ... -->
        </div>

        <!-- Main Content Area -->
        <div class="main-content">
            <div class="header">
                <div class="page-title">
                    <h1>Add New Vehicle</h1>
                    <p>Enter vehicle details below</p>
                </div>
            </div>

            <div class="form-container">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="car_type">Car Type</label>
                        <input type="text" id="car_type" name="car_type" required>
                    </div>

                    <div class="form-group">
                        <label for="fuel_type">Fuel Type</label>
                        <select id="fuel_type" name="fuel_type" required>
                            <option value="Petrol">Petrol</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Electric">Electric</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="car_year">Year</label>
                        <input type="number" id="car_year" name="car_year" min="1900" max="2024" required>
                    </div>

                    <div class="form-group">
                        <label for="rental_price_per_day">Rental Price Per Day ($)</label>
                        <input type="number" id="rental_price_per_day" name="rental_price_per_day" min="0" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="img1">Vehicle Image</label>
                        <input type="file" id="img1" name="img1" accept="image/*" required>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="submit-btn back-btn" onclick="window.location.href='manage-vehicles.php'">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-plus"></i> Add Vehicle
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>