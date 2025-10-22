<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: Cus_login.php");
    exit();
}

// First, create the attractions table if it doesn't exist
try {
    $create_table_sql = "
    CREATE TABLE IF NOT EXISTS attractions1 (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        category ENUM('landmark', 'museum', 'park', 'shopping') NOT NULL,
        image_url VARCHAR(255),
        address TEXT,
        latitude DECIMAL(10,8) NOT NULL,
        longitude DECIMAL(11,8) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->query($create_table_sql);

    // Insert sample data if table is empty
    $check_empty = $conn->query("SELECT COUNT(*) as count FROM attractions");
    $row = $check_empty->fetch_assoc();
    
 

    // Fetch attractions from database
    $stmt = $conn->prepare("
        SELECT 
            a.id,
            a.name,
            a.description,
            a.category,
            a.image_url,
            a.address,
            COALESCE(a.latitude, 1.3521) as latitude,
            COALESCE(a.longitude, 103.8198) as longitude
        FROM attractions1 a
    ");

    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    if ($result === false) {
        throw new Exception("Get result failed: " . $stmt->error);
    }

    $attractions = $result->fetch_all(MYSQLI_ASSOC);
    
    if ($attractions === false) {
        throw new Exception("Fetch failed: " . $result->error);
    }

    $stmt->close();

} catch (Exception $e) {
    error_log("Database Error: " . $e->getMessage());
    $_SESSION['error'] = "Unable to fetch attractions. Please try again later.";
    $attractions = [];
}

// Verify database connection is still alive
if ($conn->ping()) {
    // Connection is good
} else {
    error_log("Database connection lost");
    $_SESSION['error'] = "Database connection error. Please try again later.";
    $attractions = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singapore Attractions | Tourist Guide</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .error-message {
            background: #fee;
            color: #c00;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fcc;
        }

        .map-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #1a1a1a;
            margin-bottom: 20px;
            text-align: center;
        }

        #map {
            height: 600px;
            width: 100%;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .attraction-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        /* Rest of your existing styles remain the same */
    </style>
</head>
<body>
    <?php include('includes/header.php'); ?>

    <div class="container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message">
                <?php 
                    echo htmlspecialchars($_SESSION['error']);
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="map-container">
            <h1 class="page-title">Singapore Attractions</h1>

            <div class="filters">
                <button class="filter-btn active" data-category="all">All</button>
                <button class="filter-btn" data-category="landmark">Landmarks</button>
                <button class="filter-btn" data-category="museum">Museums</button>
                <button class="filter-btn" data-category="park">Parks</button>
                <button class="filter-btn" data-category="shopping">Shopping</button>
            </div>

            <div id="map"></div>

            <?php if (empty($attractions)): ?>
                <div class="error-message">
                    No attractions found. Please try again later.
                </div>
            <?php else: ?>
                <div class="attraction-list">
                    <?php foreach ($attractions as $attraction): ?>
                        <div class="attraction-card" data-category="<?php echo htmlspecialchars($attraction['category']); ?>">
                            <?php if (!empty($attraction['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($attraction['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($attraction['name']); ?>" 
                                     class="attraction-image"
                                     onerror="this.src='images/default-attraction.jpg';">
                            <?php endif; ?>
                            <div class="attraction-details">
                                <h2 class="attraction-name"><?php echo htmlspecialchars($attraction['name']); ?></h2>
                                <span class="attraction-category">
                                    <?php echo ucfirst(htmlspecialchars($attraction['category'])); ?>
                                </span>
                                <p class="attraction-description">
                                    <?php echo htmlspecialchars($attraction['description']); ?>
                                </p>
                                <p class="attraction-address">
                                    <?php echo htmlspecialchars($attraction['address']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // Initialize map centered on Singapore
        const map = L.map('map').setView([1.3521, 103.8198], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Custom icon for attractions
        const attractionIcon = L.icon({
            iconUrl: 'https://cdn0.iconfinder.com/data/icons/small-n-flat/24/678111-map-marker-512.png',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        // Add markers for each attraction
        const markers = {};
        <?php if (!empty($attractions)): ?>
            <?php foreach ($attractions as $attraction): ?>
            (function() {
                const location = [<?php echo $attraction['latitude']; ?>, <?php echo $attraction['longitude']; ?>];
                const marker = L.marker(location, { icon: attractionIcon }).addTo(map);
                
                marker.bindPopup(`
                    <div style="min-width: 200px;">
                        <h3 style="margin-bottom: 10px;"><?php echo htmlspecialchars($attraction['name']); ?></h3>
                        <p style="margin-bottom: 5px;"><strong>Category:</strong> 
                            <?php echo ucfirst(htmlspecialchars($attraction['category'])); ?>
                        </p>
                        <p style="font-size: 0.9em;"><?php echo htmlspecialchars($attraction['description']); ?></p>
                        <p style="font-size: 0.8em; color: #666; margin-top: 10px;">
                            <?php echo htmlspecialchars($attraction['address']); ?>
                        </p>
                    </div>
                `);

                markers['<?php echo $attraction['category']; ?>'] = 
                    markers['<?php echo $attraction['category']; ?>'] || [];
                markers['<?php echo $attraction['category']; ?>'].push(marker);
            })();
            <?php endforeach; ?>
        <?php endif; ?>

        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const category = this.dataset.category;
                
                // Update active button
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Show/hide markers and cards
                document.querySelectorAll('.attraction-card').forEach(card => {
                    if (category === 'all' || card.dataset.category === category) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Show/hide markers
                Object.entries(markers).forEach(([cat, markerList]) => {
                    markerList.forEach(marker => {
                        if (category === 'all' || category === cat) {
                            marker.addTo(map);
                        } else {
                            marker.remove();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>