<?php
// Fetch booking details from the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "tms";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Assuming the last booking is the one to be displayed
$result = mysqli_query($conn, "SELECT * FROM tblbooking ORDER BY id DESC LIMIT 1");
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    echo "No booking found.";
    exit();
}

function generatePaymentId($length = 8) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'; // Capital letters and numbers
    $paymentId = '';
    for ($i = 0; $i < $length; $i++) {
        $paymentId .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $paymentId;
}

// Generate a random payment ID
$paymentId = generatePaymentId();
$PaymentDate = date("Y-m-d H:i:s");
// Display the invoice
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/css/all.min.css">
    <style>
body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px; /* Decreased width from 800px to 600px */
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            max-width: 150px;
        }
        .invoice-details {
            margin-bottom: 20px;
        }
        .invoice-details h2 {
            margin: 0;
            font-size: 24px;
        }
        .invoice-details p {
            margin: 5px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }
        .total {
            font-weight: bold;
            font-size: 18px;
            margin-top: 20px;
        }
        .print-button {
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .print-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="./files/logo.png" alt="Book&Go">
            <h1>Book&Go</h1>
            <p>Email : bookgo724@gmail.com</p>
            <p>Contact: +91 90540 54096</p>
        </div>
        <div class="invoice-details">
            <h2>Invoice for Booking</h2>
            <p>User Id: <?php echo $booking['id']; ?></p>
            <p>Payment ID: <?php echo $paymentId; ?></p>
            <p>Name: <?php echo $booking['name']; ?></p>
            <p>Email: <?php echo $booking['email']; ?></p>
            <p>Number: <?php echo $booking['number']; ?></p>
            <p>Destination: <?php echo $booking['destination']; ?></p>
            <p>Members: <?php echo $booking['members']; ?></p>
            <p>Package: <?php echo $booking['package']; ?></p>
            <p>Payment Date: <?php echo $PaymentDate; ?></p>
        </div>
        <table class="table">
            <tr>
                <th>Description</th>
                <th>Price</th>
            </tr>
            <tr>
                <td>Booking Package</td>
                <td>Rs. 9999.00</td> <!-- Example amount, replace with actual calculation -->
            </tr>
        </table>
        <div class="total">
            Total Amount: Rs. 9999.00
        </div>
        <button class="print-button" onclick="window.print()">Print Invoice</button>
    </div>
</body>
</html>
<?php

mysqli_close($conn);
?>