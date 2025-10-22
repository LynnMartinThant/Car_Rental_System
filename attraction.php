<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Fetch attractions from database
$sql = "SELECT * FROM attraction2 WHERE status = 'active' ORDER BY popularity DESC";
$result = $conn->query($sql);

// Handle ticket booking
if(isset($_POST['book_tickets'])) {
    try {
        $attraction_id = filter_input(INPUT_POST, 'attraction_id', FILTER_VALIDATE_INT);
        $ticket_type = filter_input(INPUT_POST, 'ticket_type', FILTER_SANITIZE_STRING);
        $num_tickets = filter_input(INPUT_POST, 'num_tickets', FILTER_VALIDATE_INT);
        $selected_date = filter_input(INPUT_POST, 'visit_date', FILTER_SANITIZE_STRING);
        
        // Add booking logic here
        $stmt = $conn->prepare("INSERT INTO ticket_booking2 (user_id, attraction_id, ticket_type, num_tickets, visit_date, total_amount) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        // ... booking processing
    } catch(Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singapore Attractions</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="dex.css">
    <link rel="stylesheet" href="design.css">
    <style>
        .attraction-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        
        .attraction-card:hover {
            transform: translateY(-5px);
        }

        .attraction-image {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }

        .ticket-type-card {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .price {
            font-size: 1.5em;
            color: #28a745;
            font-weight: bold;
        }

        .modal-body {
            max-height: 80vh;
            overflow-y: auto;
        }
    </style>
  

</head>

<body>
<?php require_once 'includes/header.php'; ?>
  <div class="site-section bg-light">
<div class="container py-5">
    <h1 class="text-center mb-5">Popular Singapore Attractions</h1>
    
    <div class="row">
        <?php while($attraction = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="attraction-card">
                    <img src="<?php echo htmlspecialchars($attraction['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($attraction['name']); ?>"
                         class="attraction-image">
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($attraction['name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($attraction['description'], 0, 100)); ?>...</p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price">From $<?php echo number_format($attraction['base_price'], 2); ?></span>
                            <button class="btn btn-primary" 
                                    data-toggle="modal" 
                                    data-target="#attractionModal<?php echo $attraction['id']; ?>">
                                Book Tickets
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Modal -->
            <div class="modal fade" id="attractionModal<?php echo $attraction['id']; ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><?php echo htmlspecialchars($attraction['name']); ?> - Ticket Booking</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="<?php echo htmlspecialchars($attraction['image_url']); ?>" 
                                         class="img-fluid rounded" 
                                         alt="<?php echo htmlspecialchars($attraction['name']); ?>">
                                    
                                    <div class="mt-3">
                                        <h6>Description</h6>
                                        <p><?php echo nl2br(htmlspecialchars($attraction['description'])); ?></p>
                                    </div>

                                    <div class="mt-3">
                                        <h6>Operating Hours</h6>
                                        <p><?php echo htmlspecialchars($attraction['operating_hours']); ?></p>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                <form action="" method="POST" class="booking-form"
      data-adult-price="<?php echo htmlspecialchars($attraction['adult_price']); ?>"
      data-child-price="<?php echo htmlspecialchars($attraction['child_price']); ?>"
      data-senior-price="<?php echo htmlspecialchars($attraction['senior_price']); ?>">
    
    <input type="hidden" name="attraction_id" value="<?php echo $attraction['id']; ?>">
    <input type="hidden" name="total_amount" value="0">
    
    <div class="form-group">
        <label>Select Date</label>
        <input type="date" name="visit_date" 
               class="form-control" 
               min="<?php echo date('Y-m-d'); ?>" 
               required>
    </div>

    <div class="form-group">
        <label>Ticket Type</label>
        <select name="ticket_type" class="form-control" required>
            <option value="">Select ticket type</option>
            <option value="adult">Adult ($<?php echo number_format($attraction['adult_price'], 2); ?>)</option>
            <option value="child">Child ($<?php echo number_format($attraction['child_price'], 2); ?>)</option>
            <option value="senior">Senior ($<?php echo number_format($attraction['senior_price'], 2); ?>)</option>
        </select>
    </div>

    <div class="form-group">
        <label>Number of Tickets</label>
        <input type="number" name="num_tickets" 
               class="form-control" 
               min="1" max="10" 
               required>
    </div>

    <div class="total-amount mt-3 mb-3">
        <div class="price-display">Estimated Total: $0.00</div>
        <div class="price-breakdown small text-muted"></div>
    </div>

    <button type="submit" name="book_tickets" 
            class="btn btn-primary btn-block">
        Book Now
    </button>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php endwhile; ?>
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

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('.booking-form').each(function() {
        const form = $(this);
        
        function calculateTotal() {
            const ticketType = form.find('select[name="ticket_type"]').val();
            const numTickets = parseInt(form.find('input[name="num_tickets"]').val()) || 0;
            const selectedDate = new Date(form.find('input[name="visit_date"]').val());
            
            const prices = {
                'adult': parseFloat(form.data('adult-price')),
                'child': parseFloat(form.data('child-price')),
                'senior': parseFloat(form.data('senior-price'))
            };
            
            // Reset display if inputs are invalid
            if (!ticketType || numTickets <= 0 || !selectedDate) {
                form.find('.price-display').text('Estimated Total: $0.00');
                form.find('.price-breakdown').empty();
                form.find('input[name="total_amount"]').val('0');
                return;
            }
            
            let basePrice = prices[ticketType];
            let discounts = [];
            let finalPrice = basePrice;
            
            // Group discount
            if (numTickets >= 10) {
                finalPrice *= 0.8; // 20% off
                discounts.push('20% group discount');
            } else if (numTickets >= 5) {
                finalPrice *= 0.9; // 10% off
                discounts.push('10% group discount');
            }
            
            // Weekend surcharge
            if (selectedDate.getDay() === 0 || selectedDate.getDay() === 6) {
                finalPrice *= 1.1; // 10% extra
                discounts.push('10% weekend surcharge');
            }
            
            const total = finalPrice * numTickets;
            
            // Update display
            form.find('.price-display').text(`Estimated Total: $${total.toFixed(2)}`);
            
            // Create breakdown text
            let breakdown = `${numTickets} × ${ticketType} ticket(s) @ $${finalPrice.toFixed(2)} each`;
            if (discounts.length > 0) {
                breakdown += ` (${discounts.join(', ')})`;
            }
            form.find('.price-breakdown').text(breakdown);
            
            // Update hidden total amount
            form.find('input[name="total_amount"]').val(total.toFixed(2));
        }
        
        // Attach event listeners
        form.find('select[name="ticket_type"], input[name="num_tickets"], input[name="visit_date"]')
            .on('change', calculateTotal);
    });
});
</script>

</body>
</html>