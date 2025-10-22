<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


include('db_connect.php');

if (strlen($_SESSION['admin_id']) == 0) {
    header('location:log_in.php');
    exit();
}

if (isset($_POST['submit'])) {
    try {
        // Sanitize input
        $car_name = htmlspecialchars($_POST['car_name']);
        $car_type = htmlspecialchars($_POST['car_type']);
        $rental_price_per_day = htmlspecialchars($_POST['rental_price_per_day']);
        $location = htmlspecialchars($_POST['location']);
        $fuel_type = htmlspecialchars($_POST['fuel_type']);
        $seating_capacity = (int)$_POST['seating_capacity'];
        $car_year = (int)$_POST['car_year'];
        $description1 = htmlspecialchars($_POST['description1']);
        $description2 = htmlspecialchars($_POST['description2']);
        $description3 = htmlspecialchars($_POST['description3']);

        // Validate file uploads
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $upload_dir = "Admin_Management/Cars/";

        $img1 = $_FILES["img1"]["name"];
        $img2 = $_FILES["img2"]["name"];

        $img1_extension = strtolower(pathinfo($img1, PATHINFO_EXTENSION));
        $img2_extension = strtolower(pathinfo($img2, PATHINFO_EXTENSION));

        if (!in_array($img1_extension, $allowed_types) || !in_array($img2_extension, $allowed_types)) {
            throw new Exception("Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.");
        }

        // Generate unique file names
        $img1_new_name = uniqid("img1_", true) . '.' . $img1_extension;
        $img2_new_name = uniqid("img2_", true) . '.' . $img2_extension;

        // Insert into the database
        $sql = "INSERT INTO Cars (
                    car_name,
                    car_type,
                    rental_price_per_day,
                    location,
                    is_available,
                    img1,
                    img2,
                    fuel_type,
                    seating_capacity,
                    car_year,
                    description1,
                    description2,
                    description3,
                    status,
                    created_at
                ) VALUES (
                    :car_name,
                    :car_type,
                    :rental_price_per_day,
                    :location,
                    1,
                    :img1,
                    :img2,
                    :fuel_type,
                    :seating_capacity,
                    :car_year,
                    :description1,
                    :description2,
                    :description3,
                    'available',
                    CURRENT_TIMESTAMP
                )";

        $query = $dbh->prepare($sql);
        $query->bindParam(':car_name', $car_name, PDO::PARAM_STR);
        $query->bindParam(':car_type', $car_type, PDO::PARAM_STR);
        $query->bindParam(':rental_price_per_day', $rental_price_per_day, PDO::PARAM_STR);
        $query->bindParam(':location', $location, PDO::PARAM_STR);
        $query->bindParam(':img1', $img1_new_name, PDO::PARAM_STR);
        $query->bindParam(':img2', $img2_new_name, PDO::PARAM_STR);
        $query->bindParam(':fuel_type', $fuel_type, PDO::PARAM_STR);
        $query->bindParam(':seating_capacity', $seating_capacity, PDO::PARAM_INT);
        $query->bindParam(':car_year', $car_year, PDO::PARAM_INT);
        $query->bindParam(':description1', $description1, PDO::PARAM_STR);
        $query->bindParam(':description2', $description2, PDO::PARAM_STR);
        $query->bindParam(':description3', $description3, PDO::PARAM_STR);

        $query->execute();

        // Get the last inserted ID
        $lastInsertId = $dbh->lastInsertId();
        if ($lastInsertId) {
            // Move uploaded files
            if (!move_uploaded_file($_FILES["img1"]["tmp_name"], $upload_dir . $img1_new_name)) {
                throw new Exception("Failed to upload image 1.");
            }
            if (!move_uploaded_file($_FILES["img2"]["tmp_name"], $upload_dir . $img2_new_name)) {
                throw new Exception("Failed to upload image 2.");
            }
            $_SESSION['success_message'] = "Car added successfully!";
        } else {
            throw new Exception("Failed to insert car details into the database.");
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Vehicle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Add CSS here as needed */
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Vehicle</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <!-- Form fields here -->
        </form>
    </div>
</body>
</html>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Vehicle</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .form-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .form-header h2 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            border-color: #3498db;
            outline: none;
        }

        .image-inputs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .image-preview {
            width: 100%;
            height: 200px;
            border: 2px dashed #ddd;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
            transition: border-color 0.3s ease;
        }

        .image-preview:hover {
            border-color: #3498db;
        }

        .btn-submit {
            background: #3498db;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background: #2980b9;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2>Add New Vehicle</h2>
            <p>Enter vehicle details below</p>
        </div>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php 
                echo htmlspecialchars($_SESSION['error_message']); 
                unset($_SESSION['error_message']); 
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['success_message']); 
                unset($_SESSION['success_message']); 
                ?>
            </div>
        <?php endif; ?>

        <form method="post" class="form-horizontal" enctype="multipart/form-data">
    <div class="form-group">
        <label class="col-sm-2 control-label">Car Name<span style="color:red">*</span></label>
        <div class="col-sm-4">
            <input type="text" name="car_name" class="form-control" required>
        </div>
        <label class="col-sm-2 control-label">Car Type<span style="color:red">*</span></label>
        <div class="col-sm-4">
            <select class="form-control" name="car_type" required>
                <option value="">Select</option>
                <option value="Sedan">Sedan</option>
                <option value="SUV">SUV</option>
                <option value="Hatchback">Hatchback</option>
                <option value="Luxury">Luxury</option>
                <option value="Van">Van</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Rental Price Per Day<span style="color:red">*</span></label>
        <div class="col-sm-4">
            <input type="number" step="0.01" name="rental_price_per_day" class="form-control" required>
        </div>
        <label class="col-sm-2 control-label">Location<span style="color:red">*</span></label>
        <div class="col-sm-4">
            <input type="text" name="location" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Fuel Type<span style="color:red">*</span></label>
        <div class="col-sm-4">
            <select class="form-control" name="fuel_type" required>
                <option value="">Select</option>
                <option value="Petrol">Petrol</option>
                <option value="Diesel">Diesel</option>
                <option value="Electric">Electric</option>
                <option value="Hybrid">Hybrid</option>
            </select>
        </div>
        <label class="col-sm-2 control-label">Seating Capacity<span style="color:red">*</span></label>
        <div class="col-sm-4">
            <input type="number" name="seating_capacity" class="form-control" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Car Year<span style="color:red">*</span></label>
        <div class="col-sm-4">
            <input type="number" name="car_year" class="form-control" required>
        </div>
    </div>

    <!-- Image Upload Section -->
    <div class="form-group">
        <div class="col-sm-6">
            Car Image 1<span style="color:red">*</span>
            <input type="file" name="img1" required>
        </div>
        <div class="col-sm-6">
            Car Image 2<span style="color:red">*</span>
            <input type="file" name="img2" required>
        </div>
    </div>

    <!-- Descriptions -->
    <div class="form-group">
        <label class="col-sm-2 control-label">Description 1</label>
        <div class="col-sm-10">
            <textarea class="form-control" name="description1" rows="3"></textarea>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Description 2</label>
        <div class="col-sm-10">
            <textarea class="form-control" name="description2" rows="3"></textarea>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">Description 3</label>
        <div class="col-sm-10">
            <textarea class="form-control" name="description3" rows="3"></textarea>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-8 col-sm-offset-2">
            <button class="btn btn-default" type="reset">Cancel</button>
            <button class="btn btn-primary" name="submit" type="submit">Add Car</button>
        </div>
    </div>
</form>

<?php  ?>
    </div>

    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.style.backgroundImage = `url(${e.target.result})`;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        // Initialize preview for both images
        previewImage(document.querySelector('input[name="car_image_1"]'), 'preview1');
        previewImage(document.querySelector('input[name="car_image_2"]'), 'preview2');
    </script>
</body>
</html>