<?php
session_start();
include "../connection.php";

// Redirect if not logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: ../login/login.php");
    exit();
}

// 1. Fetch data specifically for the Calendar
$calendar_events = [];
$cal_query = mysqli_query($conn, "SELECT * FROM reservation_tbl WHERE customer_id = '$user_id'");
while($cal_row = mysqli_fetch_assoc($cal_query)) {
    $color = '#d38b5d'; // Default orange (Pending)
    if ($cal_row['status'] == 'Confirmed') $color = '#28a745'; // Green
    if ($cal_row['status'] == 'Cancelled') $color = '#dc3545'; // Red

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
<html>
<head>
    <title>My Reservations</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    
    <style>
        :root { --primary-orange: #d38b5d; --dark-brown: #2c1e1a; --bg-light: #f4f1ea; }
        
        body {
            background-color: var(--primary-orange);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        .dashboard-layout {
            display: flex;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .left-column {
            flex: 2;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .right-column {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: fit-content;
            max-height: 80vh;
            overflow-y: auto;
        }

        #calendar-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        /* Modal styling - Animations Removed */
        .modal {
            display: none; 
            position: fixed; 
            top: 0; left: 0; 
            width: 100%; height: 100%; 
            background: rgba(0,0,0,0.5); 
            justify-content: center; 
            align-items: center; 
            z-index: 1000;
        }
        .modal-content {
            background: white; 
            border-radius: 15px; 
            overflow: hidden; 
            width: 450px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            /* Removed slideUp animation */
        }

        .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
        .detail-row b { color: #555; }
        .detail-row span { font-weight: bold; color: var(--dark-brown); }

        .res-card { cursor: pointer; }
        .res-card:hover { border-color: var(--primary-orange) !important; }
    </style>
</head>
<body>
    
    <div class="dashboard-layout">
        <a href="/capstone/logout.php" class="signout-btn" onclick="return confirm('Sign out?');"><i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Sign Out</span></a>
        <div class="left-column">
            <div class="welcome-banner" style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin: 0; color: var(--dark-brown);">Hello, <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'Guest'); ?>!</h1>
                    <p style="margin: 5px 0 0 0; color: #888;">Welcome to your dashboard.</p>
                </div>
                <button style="background:var(--dark-brown); color:white; border:none; padding:15px 25px; border-radius:10px; cursor:pointer; font-weight:bold;" onclick="document.getElementById('resModal').style.display='flex'">
                    + NEW RESERVATION
                </button>
            </div>

            <div id="calendar-container">
                <div id='calendar'></div>
            </div>
        </div>

        <div class="right-column">
            <h3 style="margin-top: 0; color: var(--dark-brown); border-bottom: 2px solid #eee; padding-bottom: 10px;">My Reservations</h3>
            
            <div class="res-list">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM reservation_tbl WHERE customer_id = '$user_id' ORDER BY reservation_id DESC");
                if (mysqli_num_rows($res) > 0):
                    while($row = mysqli_fetch_assoc($res)): 
                        $json_data = json_encode($row);
                    ?>
                        <div class="res-card" 
                             onclick='showDetails(<?php echo htmlspecialchars($json_data, ENT_QUOTES, 'UTF-8'); ?>)'
                             style="padding: 15px; border: 1px solid #eee; border-radius: 10px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; background: #fafafa;">
                            <div>
                                <strong style="color: var(--dark-brown);"><?php echo htmlspecialchars($row['branch']); ?> Branch</strong><br>
                                <small style="color: #666;"><?php echo date('M j, Y', strtotime($row['reservation_date'])); ?> • <?php echo date('g:i A', strtotime($row['reservation_time'])); ?></small>
                            </div>
                            <span class="status-pill" style="font-size: 0.8em; padding: 5px 10px; border-radius: 20px; font-weight: bold;
                                <?php if($row['status']=='Confirmed') echo 'background:#d4edda; color:#155724;'; 
                                      elseif($row['status']=='Pending') echo 'background:#fff3cd; color:#856404;';
                                      elseif($row['status']=='Cancelled') echo 'background:#f8d7da; color:#721c24;'; ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </div>
                    <?php endwhile; 
                else: ?>
                    <p style="text-align: center; color: #aaa; margin-top: 20px;">No reservations yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div id="resModal" class="modal">
        <div class="modal-content">
            <div style="background:var(--dark-brown); color:white; padding:20px; text-align:center;">
                <h2 style="margin:0;">Reserve a Table</h2>
            </div>
            <form action="process_reservation.php" method="POST" style="padding:25px;">
                <label>Choose Branch</label>
                <select name="branch" style="width:100%; padding:12px; margin:8px 0 15px 0; border-radius: 8px; border: 1px solid #ccc;">
                    <option value="Main">Main Branch</option>
                    <option value="Express">Express Branch</option>
                </select>
                <div style="display:flex; gap:10px; margin:8px 0 15px 0;">
                    <input type="date" name="res_date" required style="flex:1; padding:12px; border-radius: 8px; border: 1px solid #ccc;">
                    <input type="time" name="res_time" required style="flex:1; padding:12px; border-radius: 8px; border: 1px solid #ccc;">
                </div>
                <label>Number of Guests</label>
                <input type="number" name="guests" min="1" required style="width:100%; padding:12px; margin:8px 0 15px 0; border-radius: 8px; border: 1px solid #ccc; box-sizing:border-box;">
                
                <div style="display:flex; gap:10px; margin-top:25px;">
                    <button type="button" onclick="document.getElementById('resModal').style.display='none'" style="flex:1; padding:15px; border:none; border-radius:10px; cursor:pointer;">CANCEL</button>
                    <button type="submit" style="flex:2; background:var(--dark-brown); color:white; padding:15px; border:none; border-radius:10px; cursor:pointer; font-weight:bold;">NEXT</button>
                </div>
            </form>
        </div>
    </div>

    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <div style="background:var(--dark-brown); color:white; padding:20px; text-align:center; position:relative;">
                <h2 style="margin:0;">Reservation Info</h2>
                <span onclick="closeDetails()" style="position:absolute; right:20px; top:20px; cursor:pointer; font-size:1.5em;">&times;</span>
            </div>
            <div style="padding:30px;">
                <div class="detail-row"><b>Booking ID</b> <span id="det-id"></span></div>
                <div class="detail-row"><b>Branch</b> <span id="det-branch"></span></div>
                <div class="detail-row"><b>Date</b> <span id="det-date"></span></div>
                <div class="detail-row"><b>Time</b> <span id="det-time"></span></div>
                <div class="detail-row"><b>Guests</b> <span id="det-guests"></span></div>
                <div class="detail-row"><b>Status</b> <span id="det-status"></span></div>
                
                <button onclick="closeDetails()" style="width:100%; margin-top:25px; padding:15px; border-radius:10px; border:none; background:#eee; font-weight:bold; cursor:pointer;">CLOSE</button>
            </div>
        </div>
    </div>

    <script>
        function showDetails(data) {
            document.getElementById('det-id').innerText = "#" + data.reservation_id;
            document.getElementById('det-branch').innerText = data.branch + " Branch";
            document.getElementById('det-date').innerText = data.reservation_date;
            document.getElementById('det-time').innerText = data.reservation_time;
            document.getElementById('det-guests').innerText = data.guests + " People";
            document.getElementById('det-status').innerText = data.status;
            document.getElementById('detailsModal').style.display = 'flex';
        }

        function closeDetails() {
            document.getElementById('detailsModal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 550,
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth' },
                events: <?php echo $calendar_json; ?>,
                eventClick: function(info) {
                    showDetails(info.event.extendedProps);
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>