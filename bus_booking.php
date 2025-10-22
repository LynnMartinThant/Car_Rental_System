<?php
session_start();
include('includes/config.php');
include('db_connect.php');

// Fetch available bus schedules
$sql = "SELECT * FROM bus_schedules WHERE departure_time > NOW() ORDER BY departure_time";
$schedules = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Tour Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
   :root {
    --primary-color: #1a1a1a;
    --accent-color: #ff4d4d;
    --selected-color: #00cc88;
    --booked-color: #808080;
    --bg-color: #f5f5f5;
    --text-color: #333;
    --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.booking-container {
    max-width: 1000px;
    margin: 3rem auto;
    padding: 2.5rem;
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow);
}

.schedule-select {
    margin-bottom: 2.5rem;
}

.schedule-select select {
    width: 100%;
    padding: 1rem;
    border: 2px solid #eee;
    border-radius: 12px;
    font-size: 1rem;
    background: var(--bg-color);
    transition: all 0.3s ease;
}

.schedule-select select:focus {
    border-color: var(--accent-color);
    outline: none;
}

.bus-select {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 2.5rem;
}

.bus-option {
    flex: 1;
    padding: 1.2rem;
    border: none;
    background: var(--bg-color);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    font-weight: 600;
    color: var(--text-color);
}

.bus-option:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.bus-option.selected {
    background: var(--accent-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(255, 77, 77, 0.3);
}

.seat-map {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 3rem;
    margin-bottom: 2.5rem;
    position: relative;
}

.seat-map::before {
    content: 'FRONT';
    position: absolute;
    top: -30px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.8rem;
    color: var(--text-color);
    opacity: 0.7;
}

.bus-layout {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 3rem;
    padding: 2rem;
    background: var(--bg-color);
    border-radius: 15px;
    position: relative;
}

.seat {
    aspect-ratio: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
    box-shadow: var(--shadow);
}

.seat:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

.seat.selected {
    background: var(--selected-color);
    color: white;
    box-shadow: 0 6px 15px rgba(0, 204, 136, 0.3);
}

.seat.booked {
    background: var(--booked-color);
    color: rgba(255, 255, 255, 0.7);
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.booking-summary {
    padding: 1.5rem;
    background: var(--bg-color);
    border-radius: 15px;
    margin-bottom: 1.5rem;
}

.booking-summary p {
    margin: 0.5rem 0;
    font-size: 1.1rem;
    display: flex;
    justify-content: space-between;
}

.route-info {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: var(--bg-color);
    border-radius: 15px;
    position: relative;
    overflow: hidden;
}

.route-info i {
    color: var(--accent-color);
    font-size: 1.5rem;
}

.route-info::after {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 4px;
    height: 100%;
    background: var(--accent-color);
}

button {
    width: 100%;
    padding: 1.2rem;
    background: var(--accent-color);
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1.1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

button:hover {
    background: #ff3333;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(255, 77, 77, 0.3);
}

/* Add these new styles for better visual hierarchy */
h2 {
    font-size: 2rem;
    margin-bottom: 2rem;
    color: var(--primary-color);
    position: relative;
    padding-bottom: 1rem;
}

h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 4px;
    background: var(--accent-color);
    border-radius: 2px;
}

.legend {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding: 1rem;
    background: var(--bg-color);
    border-radius: 12px;
    justify-content: center;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.legend-color {
    width: 20px;
    height: 20px;
    border-radius: 6px;
}

.legend-available {
    background: white;
    border: 2px solid #eee;
}

.legend-selected {
    background: var(--selected-color);
}

.legend-booked {
    background: var(--booked-color);
}
    </style>
</head>
<?php 
require_once 'includes/header.php';

?>
<body>


  <div class="site-section pt-0 pb-0 bg-light">

<div class="booking-container">
    <h2>Singapore Attractions Bus Tour</h2>
    
    <div class="schedule-select">
        <h3>Select Tour Schedule</h3>
        <select id="tourSchedule" class="form-control">
            <?php while($schedule = $schedules->fetch_assoc()): ?>
                <option value="<?php echo $schedule['id']; ?>">
                    <?php echo date('d M Y, h:i A', strtotime($schedule['departure_time'])); ?> - 
                    <?php echo $schedule['route_name']; ?> 
                    ($<?php echo $schedule['price']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="route-info">
        <i class="fas fa-map-marker-alt"></i>
        <div>
            <strong>Route:</strong> Gardens by the Bay → Marina Bay Sands → Singapore Flyer → 
            Merlion Park → Chinatown
        </div>
    </div>

    <div class="bus-select">
        <div class="bus-option" data-bus="1">Bus 1</div>
        <div class="bus-option" data-bus="2">Bus 2</div>
    </div>

    <div class="seat-map">
        <div id="busLayout" class="bus-layout">
            <!-- Seats will be generated dynamically -->
        </div>
    </div>

    <div class="booking-summary">
        <p>Selected Seats: <span id="selectedSeats"></span></p>
        <p>Total Price: $<span id="totalPrice">0</span></p>
    </div>

    <button id="bookButton">Book Now</button>
</div>
</div>
<script>
const seatMap = {
    bus1: Array(10).fill(false), // false = available, true = booked
    bus2: Array(10).fill(false)
};

let selectedBus = null;
let selectedSeats = [];
const pricePerSeat = 25;

function initializeSeats() {
    const busLayout = document.getElementById('busLayout');
    busLayout.innerHTML = '';

    const currentBusSeats = selectedBus === 1 ? seatMap.bus1 : seatMap.bus2;

    for(let i = 0; i < 10; i++) {
        const seat = document.createElement('div');
        seat.className = `seat${currentBusSeats[i] ? ' booked' : ''}`;
        seat.textContent = i + 1;
        seat.dataset.seatNumber = i + 1;

        seat.addEventListener('click', () => {
            if(!currentBusSeats[i]) {
                seat.classList.toggle('selected');
                updateSelection(i + 1);
            }
        });

        busLayout.appendChild(seat);
    }
}

function updateSelection(seatNumber) {
    const index = selectedSeats.indexOf(seatNumber);
    if(index === -1) {
        selectedSeats.push(seatNumber);
    } else {
        selectedSeats.splice(index, 1);
    }

    document.getElementById('selectedSeats').textContent = selectedSeats.join(', ');
    document.getElementById('totalPrice').textContent = (selectedSeats.length * pricePerSeat).toFixed(2);
}

// Initialize bus selection
document.querySelectorAll('.bus-option').forEach(bus => {
    bus.addEventListener('click', () => {
        document.querySelectorAll('.bus-option').forEach(b => b.classList.remove('selected'));
        bus.classList.add('selected');
        selectedBus = parseInt(bus.dataset.bus);
        selectedSeats = [];
        document.getElementById('selectedSeats').textContent = '';
        document.getElementById('totalPrice').textContent = '0';
        initializeSeats();
    });
});

// Initialize booking
document.getElementById('bookButton').addEventListener('click', async () => {
    if(!selectedBus || selectedSeats.length === 0) {
        alert('Please select a bus and at least one seat.');
        return;
    }

    try {
        const response = await fetch('book_seats.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                busId: selectedBus,
                seats: selectedSeats,
                scheduleId: document.getElementById('tourSchedule').value
            })
        });

        const result = await response.json();
        if(result.success) {
            alert('Booking successful!');
            location.reload();
        } else {
            alert(result.message || 'Booking failed. Please try again.');
        }
    } catch(error) {
        alert('An error occurred. Please try again.');
    }
});

// Initialize with Bus 1 selected
document.querySelector('.bus-option[data-bus="1"]').click();
</script>

</body>
</html>