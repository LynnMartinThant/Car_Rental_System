<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #000428, #004e92);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            max-width: 850px;
            width: 100%;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            display: flex;
            overflow: hidden;
        }

        .left-side {
            background: #2c3e50;
            padding: 40px;
            width: 40%;
            color: white;
        }

        .left-heading {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .order-info {
            margin-top: 40px;
        }

        .order-info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .total-amount {
            font-size: 28px;
            font-weight: 600;
            margin-top: 5px;
        }

        .right-side {
            padding: 40px;
            width: 60%;
        }

        .payment-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .input-group {
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-size: 14px;
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            border-color: #2c3e50;
            outline: none;
        }

        .card-details {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .pay-button {
            background: #2c3e50;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .pay-button:hover {
            background: #34495e;
            transform: translateY(-2px);
        }

        .payment-methods {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .payment-method {
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-method.active {
            border-color: #2c3e50;
            background: #f8f9fa;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #2c3e50;
            font-size: 13px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .card {
                flex-direction: column;
            }

            .left-side, .right-side {
                width: 100%;
            }

            .card-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="left-side">
            <h2 class="left-heading">Confirmation Payment</h2>
            <div class="order-info">
                <div class="order-info-item">
                    <span>Car Rental (3 days)</span>
                    <span>$240.00</span>
                </div>
                <div class="order-info-item">
                    <span>Insurance</span>
                    <span>$45.00</span>
                </div>
                <div class="order-info-item">
                    <span>Taxes</span>
                    <span>$14.00</span>
                </div>
                <div class="order-info-item total">
                    <span>Total</span>
                    <div class="total-amount">$299.00</div>
                </div>
            </div>
        </div>

        <div class="right-side">
            <div class="payment-methods">
                <div class="payment-method active">Credit Card</div>
                <div class="payment-method">PayPal</div>
            </div>

            <form class="payment-form">
                <div class="input-group">
                    <label>Cardholder Name</label>
                    <input type="text" placeholder="Name on card" required>
                </div>

                <div class="input-group">
                    <label>Card Number</label>
                    <input type="text" placeholder="1234 5678 9012 3456" maxlength="19" required>
                </div>

                <div class="card-details">
                    <div class="input-group">
                        <label>Expiry Date</label>
                        <input type="text" placeholder="MM/YY" maxlength="5" required>
                    </div>

                    <div class="input-group">
                        <label>CVV</label>
                        <input type="password" placeholder="•••" maxlength="3" required>
                    </div>
                </div>

                <button type="submit" class="pay-button">Pay $299.00</button>

                <div class="secure-badge">
                    🔒 Your payment information is encrypted and secure
                </div>
            </form>
        </div>
    </div>

    <script>
        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', () => {
                document.querySelector('.payment-method.active').classList.remove('active');
                method.classList.add('active');
            });
        });

        // Card number formatting
        document.querySelector('input[placeholder="1234 5678 9012 3456"]').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') ?? '';
            e.target.value = formattedValue;
        });

        // Expiry date formatting
        document.querySelector('input[placeholder="MM/YY"]').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            if (value.length >= 2) {
                value = value.slice(0,2) + '/' + value.slice(2);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>