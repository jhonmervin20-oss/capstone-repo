<?php
session_start();
include "../connection.php";

// Redirect if they haven't started the reservation process
if (!isset($_SESSION['pending_reservation'])) {
    header("Location: reservation.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <title>Payment Method | OPO! Filipino Comfort Food</title>
    <style>
        :root {
            --primary-orange: #d38b5d;
            --dark-brown: #2c1e1a;
            --bg-light: #f4f1ea;
            --white: #ffffff;
            --gray-text: #888;
            --border-color: #eee;
        }

        body {
            background-color: var(--primary-orange);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .back-btn {
    position: fixed !important; /* Fixed ensures it stays relative to the window */
    top: 25px !important;       /* Moved back to the top */
    left: 25px !important;      /* Moved to the left */
    display: flex !important;
    align-items: center;
    text-decoration: none !important; /* Removes the purple underline */
    color: #ffffff !important;       /* Forces white text */
    font-size: 0.9rem;
    font-weight: 500;
    padding: 10px 20px;
    background: rgba(255, 255, 255, 0.1); /* Adds a glass background */
    border: 1px solid var(--glass-border);
    border-radius: 50px;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    transition: var(--transition);
    z-index: 9999; /* Ensures it stays above the background gradient */
}

.back-btn i, .back-btn svg {
    width: 20px;
    height: 20px;
    stroke: white !important; /* Forces the icon color */
    margin-right: 8px;
}

.back-btn:hover {
    background: var(--primary-orange);
    color: white !important;
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(211, 139, 93, 0.4);
}

        /* The main "Paper" container */
        .checkout-card {
            background: var(--white);
            display: flex;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.18);
            overflow: hidden;
            /* Default width: Just showing the left side */
            width: 480px; 
            transition: width 0.7s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            perspective: 1200px;
        }

        /* Expanded state when GCash is selected */
        .checkout-card.expanded {
            width: 950px; /* Made slightly wider to accommodate the bigger image */
        }

        /* LEFT SIDE: Selection Form */
        .left-side {
            width: 480px;
            min-width: 480px;
            padding: 50px;
            box-sizing: border-box;
            background: var(--white);
            z-index: 5;
            display: flex;
            flex-direction: column;
        }
        

        /* RIGHT SIDE: The "Unfolding" QR Code */
        .right-side {
            width: 470px;
            min-width: 470px;
            background: #fdfdfd;
            border-left: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            
            /* Paper folding animation logic */
            transform-origin: left;
            transform: rotateY(-90deg);
            opacity: 0;
            transition: transform 0.7s ease, opacity 0.5s ease;
        }

        .checkout-card.expanded .right-side {
            transform: rotateY(0deg);
            opacity: 1;
        }

        h2 { margin: 0 0 10px 0; color: var(--dark-brown); font-size: 1.8em; }
        .subtitle { color: var(--gray-text); margin-bottom: 40px; font-size: 1em; }

        .payment-options {
            flex-grow: 1; /* Pushes the confirm button to the bottom */
        }

        .radio-box {
            display: flex;
            align-items: center;
            padding: 24px;
            border: 2px solid var(--border-color);
            border-radius: 18px;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .radio-box:hover {
            border-color: var(--primary-orange);
            background-color: #fffaf7;
        }

        .radio-box input[type="radio"] {
            transform: scale(1.4);
            accent-color: var(--primary-orange);
        }

        .radio-content { margin-left: 20px; }
        .radio-content b { display: block; color: var(--dark-brown); font-size: 1.15em; }
        .radio-content span { color: var(--gray-text); font-size: 0.9em; }

        /* THE FINAL BUTTON - Pinned to bottom */
        .btn-confirm {
            width: 100%;
            background: var(--primary-orange);
            color: var(--white);
            padding: 22px;
            border: none;
            border-radius: 16px;
            cursor: pointer;
            font-weight: 800;
            font-size: 1.1em;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 40px;
            transition: 0.2s;
            box-shadow: 0 6px 20px rgba(211, 139, 93, 0.35);
        }

        .btn-confirm:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        /* QR Image Styling (Static and Larger) */
        .qr-container {
            text-align: center;
        }

        .qr-image {
            width: 320px; /* Increased size */
            height: auto;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            border: 6px solid white;
            display: block;
        }

        .qr-label {
            margin-top: 25px;
            color: #007dfe;
            font-size: 1.5em;
            font-weight: 700;
        }
    </style>
</head>
<body>

<a href="reservation.php" class="back-btn">
    <i data-lucide="chevron-left"></i>
    <span>Back</span> </a>

    <div id="mainCard" class="checkout-card">
        
        <div class="left-side">
            <h2>Payment</h2>
            <p class="subtitle">Select your preferred payment method below.</p>

            <form action="finalize_booking.php" method="POST" style="height: 100%; display: flex; flex-direction: column;">
                
                <div class="payment-options">
                    <label class="radio-box">
                        <input type="radio" name="pay_method" value="On-site" checked onclick="closeFold()"> 
                        <div class="radio-content">
                            <b>Pay On-site</b>
                            <span>Pay at the counter upon arrival.</span>
                        </div>
                    </label>

                    <label class="radio-box">
                        <input type="radio" name="pay_method" id="gcash" value="GCash" onclick="openFold()"> 
                        <div class="radio-content">
                            <b>GCash / E-Wallet</b>
                            <span>Instant payment via QR scan.</span>
                        </div>
                    </label>
                </div>

                <button type="submit" class="btn-confirm">
                    CONFIRM RESERVATION
                </button>
            </form>
        </div>

        <div class="right-side">
            <div class="qr-container">
                <p style="margin-bottom: 20px; color: #666; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Scan to Pay</p>
                
                <img src="../assets/gcash_qr.png" alt="GCash QR Code" class="qr-image">
                
                <p style="margin: 8px 0 0 0; font-size: 0.9em; color: #999;">OPO! Pilipino Comfort Food</p>
            </div>
        </div>

    </div>

    <script>
        function openFold() {
            document.getElementById('mainCard').classList.add('expanded');
        }

        function closeFold() {
            document.getElementById('mainCard').classList.remove('expanded');
        }
    </script>

</body>
</html>