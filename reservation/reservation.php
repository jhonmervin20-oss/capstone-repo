<?php
session_start();
include "../connection.php";

// Redirect if not logged in
$user_id = $_SESSION['user_id'] ?? $_SESSION['customer_id'] ?? null;
if (!$user_id) {
    header("Location: ../login/login_register.php");
    exit();
}

$firstname = $_SESSION['firstname'] ?? "Valued Guest";
$lastname = $_SESSION['lastname'] ?? "";

// 1. Fetch data for the Calendar
$calendar_events = [];
$cal_query = mysqli_query($conn, "SELECT * FROM reservation_tbl WHERE customer_id = '$user_id'");
while($cal_row = mysqli_fetch_assoc($cal_query)) {
    $color = '#f1c40f'; // Pending
    if ($cal_row['status'] == 'Confirmed') $color = '#2ecc71'; 
    if ($cal_row['status'] == 'Cancelled') $color = '#e74c3c'; 
    if ($cal_row['status'] == 'Completed') $color = '#3498db'; 

    $calendar_events[] = [
        'title' => $cal_row['branch'] . ' Branch',
        'start' => $cal_row['reservation_date'] . 'T' . $cal_row['reservation_time'],
        'color' => $color,
        'extendedProps' => $cal_row 
    ];
}
$calendar_json = json_encode($calendar_events);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations | OPO Pilipino Comfort Food</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    
    <style>
        :root {
            --primary-orange: #d38b5d;
            --primary-light: #e6a77d;
            --dark-brown: #2c1e1a;
            --accent-green: #2ecc71;
            --accent-red: #e74c3c;
            --bg-body: #f8f9fa;
            --glass: rgba(255, 255, 255, 0.95);
            --shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        body {
            background: var( --primary-orange);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            margin: 0;
            min-height: 100vh;
            color: #333;
        }

        /* Top Navigation Bar Styling */
        .top-navbar {
            background: var(--dark-brown);
            padding: 12px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover { color: var(--primary-light); }

        .btn-signout {
            background: var(--accent-red);
            padding: 8px 18px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600 !important;
        }

        .btn-signout:hover {
            background: #c0392b;
            transform: translateY(-1px);
        }

        /* Main Content Container */
        .main-content { 
            padding: 30px 5%; 
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 25px;
        }

        .glass-card {
            background: var(--glass);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .welcome-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
        }

        .btn-prime {
            background: var(--primary-orange);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-prime:hover { background: var(--dark-brown); transform: translateY(-2px); }

        /* Scroll Area */
        .res-scroll-area { height: 500px; overflow-y: auto; padding-right: 10px; }
        .res-item {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 5px solid var(--primary-orange);
            transition: 0.3s;
            cursor: pointer;
        }
        .res-item:hover { transform: translateX(5px); box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

        /* Badges */
        .status-badge {
            font-size: 0.75rem;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .status-Pending { background: #fff3cd; color: #856404; }
        .status-Confirmed { background: #d4edda; color: #155724; }
        .status-Cancelled { background: #f8d7da; color: #721c24; }
        .status-Completed { background: #d1ecf1; color: #0c5460; }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        #calendar { background: white; padding: 15px; border-radius: 15px; }

        /* Star Rating */
        .star-rating { display: flex; flex-direction: row-reverse; gap: 5px; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 1.8rem; color: #ddd; cursor: pointer; transition: 0.2s; }
        .star-rating input:checked ~ label, .star-rating label:hover, .star-rating label:hover ~ label { color: #f1c40f; }

        .modal { display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:2000; justify-content:center; align-items:center; }

        @media (max-width: 1100px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .nav-links { gap: 15px; }
        }
    </style>
</head>
<body>

<nav class="top-navbar">
    <a href="dashboard.php" class="nav-brand">
      <img src="/capstone/assets/logo.png" alt="OPO Logo" class="form-logo" style="height: 85px; filter: invert(1) brightness(1.2); margin-bottom: 8px;">
<span style="font-weight: 700; letter-spacing: 2px; font-family: 'Lexend', sans-serif; font-size: 1.1rem; color: #d38b5d; text-transform: uppercase;">
    OPO Pilipino Comfort Food
</span>
    </a>
    
    <div class="nav-links">
        <h1 style="color:white;">Online Reservation</h1>
        <a href="../logout.php" class="btn-signout">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
        </a>
    </div>
</nav>

<div class="main-content">
    <header class="welcome-header glass-card">
        <div>
            <h2 style="margin: 0;font-family: 'Lexend', sans-serif;">Welcome, <?php echo htmlspecialchars($firstname); ?>!</h2>
            <p style="margin: 0; color: #666; font-size: 0.9rem;">Manage your table bookings and dining history.</p>
        </div>
        <button class="btn-prime" onclick="openBookingModal()">
            <i class="fa-solid fa-plus-circle"></i> NEW RESERVATION
        </button>
    </header>

    <div class="dashboard-grid">
        <div class="glass-card">
            <h3 style="margin-top: 0;"><i class="fa-solid fa-calendar-days" style="color: var(--primary-orange);"></i> Reservation Calendar</h3>
            <div id='calendar'></div>
        </div>

        <div class="glass-card">
            <h3 style="margin-top: 0;"><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-orange);"></i> My History</h3>
            <div class="res-scroll-area">
                <?php
                $res = mysqli_query($conn, "SELECT r.*, rev.review_id 
                                          FROM reservation_tbl r 
                                          LEFT JOIN review_tbl rev ON r.reservation_id = rev.reservation_id 
                                          WHERE r.customer_id = '$user_id' 
                                          ORDER BY r.reservation_date DESC");
                if (mysqli_num_rows($res) > 0):
                    while($row = mysqli_fetch_assoc($res)): 
                        $json_data = json_encode($row);
                ?>
                    <div class="res-item" onclick='showDetails(<?php echo htmlspecialchars($json_data, ENT_QUOTES, 'UTF-8'); ?>)'>
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <span class="status-badge status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span>
                                <h4 style="margin: 8px 0 2px 0;"><?php echo htmlspecialchars($row['branch']); ?> Branch</h4>
                                <small style="color: #777;"><i class="fa-regular fa-calendar"></i> <?php echo date('M j, Y', strtotime($row['reservation_date'])); ?></small>
                            </div>
                            <i class="fa-solid fa-chevron-right" style="color: #ccc; font-size: 0.8rem;"></i>
                        </div>
                        <?php if($row['status'] == 'Completed' && !$row['review_id']): ?>
                            <button class="btn-prime" style="padding: 5px 10px; font-size: 0.7rem; margin-top: 10px;" onclick="event.stopPropagation(); openReviewModal(<?php echo $row['reservation_id']; ?>, '<?php echo $row['branch']; ?>')">
                                LEAVE A REVIEW
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endwhile; else: ?>
                    <p style="text-align: center; color: #999; margin-top: 40px;">No bookings found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div id="resModal" class="modal">
    <div class="glass-card" style="width: 500px; padding: 0; overflow: hidden;">
        <div style="background: var(--dark-brown); color:white; padding: 20px; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0;">Book a Table</h3>
            <span onclick="closeModal('resModal')" style="cursor:pointer; font-size: 1.5rem;">&times;</span>
        </div>
        <form id="reservationForm" action="process_reservation.php" method="POST" style="padding: 25px;">
            <div class="form-group" style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:600;">Branch Location</label>
                <select name="branch" class="form-control" required>
                    <option value="Main">Main Branch - Manila</option>
                    <option value="Express">Express Branch - Taguig</option>
                </select>
            </div>
            <div style="display: flex; gap: 15px; margin-bottom:15px;">
                <div style="flex:1;">
                    <label style="display:block; margin-bottom:5px; font-weight:600;">Date</label>
                    <input type="date" name="reservation_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div style="flex:1;">
                    <label style="display:block; margin-bottom:5px; font-weight:600;">Time</label>
                    <input type="time" name="reservation_time" class="form-control" required>
                </div>
            </div>
            <div class="form-group" style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:600;">Number of Guests</label>
                <input type="number" name="number_of_guests" class="form-control" min="1" max="20" required>
            </div>
            <button type="submit" class="btn-prime" style="width:100%; justify-content:center;">CONFIRM BOOKING</button>
        </form>
    </div>
</div>

<div id="detailsModal" class="modal">
    <div class="glass-card" style="width: 400px; text-align: center;">
        <div id="det-header" style="height: 10px; border-radius: 20px 20px 0 0; margin: -25px -25px 20px -25px;"></div>
        <h2 style="margin:0;" id="det-branch"></h2>
        <p id="det-status-text" class="status-badge" style="display:inline-block; margin: 10px 0;"></p>
        <hr style="border:0; border-top: 1px solid #eee; margin: 15px 0;">
        <div style="text-align: left; font-size: 0.9rem; line-height: 2;">
            <div style="display:flex; justify-content:space-between;"><b>Booking ID:</b> <span id="det-id"></span></div>
            <div style="display:flex; justify-content:space-between;"><b>Schedule:</b> <span id="det-sched"></span></div>
            <div style="display:flex; justify-content:space-between;"><b>Guests:</b> <span id="det-guests"></span></div>
        </div>
        <button class="btn-prime" onclick="closeModal('detailsModal')" style="width:100%; margin-top:20px; background:#eee; color:#333; justify-content:center;">CLOSE</button>
    </div>
</div>

<div id="reviewModal" class="modal">
    <div class="glass-card" style="width: 450px;">
        <h2 style="text-align:center;">Rate Your Experience</h2>
        <form action="process_review.php" method="POST">
            <input type="hidden" name="reservation_id" id="rev-res-id">
            <div class="star-rating" style="justify-content: center; margin: 20px 0;">
                <input type="radio" id="s5" name="rating" value="5" required/><label for="s5" class="fa-solid fa-star"></label>
                <input type="radio" id="s4" name="rating" value="4"/><label for="s4" class="fa-solid fa-star"></label>
                <input type="radio" id="s3" name="rating" value="3"/><label for="s3" class="fa-solid fa-star"></label>
                <input type="radio" id="s2" name="rating" value="2"/><label for="s2" class="fa-solid fa-star"></label>
                <input type="radio" id="s1" name="rating" value="1"/><label for="s1" class="fa-solid fa-star"></label>
            </div>
            <textarea name="comment" class="form-control" rows="4" placeholder="How was the food and service?" required></textarea>
            <button type="submit" class="btn-prime" style="width:100%; margin-top:15px; background:var(--accent-green); justify-content:center;">SUBMIT REVIEW</button>
        </form>
    </div>
</div>

<script>
    // Calendar Initialization
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 500,
            events: <?php echo $calendar_json; ?>,
            eventClick: function(info) { showDetails(info.event.extendedProps); }
        });
        calendar.render();
    });

    // Modal Helpers
    function openBookingModal() { document.getElementById('resModal').style.display = 'flex'; }
    function closeModal(id) { document.getElementById(id).style.display = 'none'; }

    function showDetails(data) {
        document.getElementById('det-branch').innerText = data.branch + " Branch";
        document.getElementById('det-id').innerText = "#" + data.reservation_id;
        document.getElementById('det-sched').innerText = data.reservation_date + " at " + data.reservation_time;
        document.getElementById('det-guests').innerText = data.number_of_guests + " Pax";
        document.getElementById('det-status-text').innerText = data.status;
        document.getElementById('det-status-text').className = "status-badge status-" + data.status;
        
        let headerColor = "#d38b5d";
        if(data.status == 'Confirmed') headerColor = "#2ecc71";
        if(data.status == 'Completed') headerColor = "#3498db";
        if(data.status == 'Cancelled') headerColor = "#e74c3c";
        document.getElementById('det-header').style.backgroundColor = headerColor;

        document.getElementById('detailsModal').style.display = 'flex';
    }

    function openReviewModal(id, branch) {
        document.getElementById('rev-res-id').value = id;
        document.getElementById('reviewModal').style.display = 'flex';
    }

    // Close Modals on click outside
    window.onclick = function(e) { if(e.target.className === 'modal') e.target.style.display = 'none'; }
</script>

</body>
</html>