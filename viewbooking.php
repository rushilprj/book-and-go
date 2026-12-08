<?php
// Database connection parameters - replace these with your actual credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tms";

$id = $number = "";
$bookings = [];
$error = "";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST["id"]);
    $number = trim($_POST["number"]);

    if (empty($id) || empty($number)) {
        $error = "Please provide both User ID and Mobile Number.";
    } else {
        // Prepare statement to prevent SQL Injection
        $stmt = $conn->prepare("SELECT id,name,email,number,destination,package,members,fromdate,todate FROM tblbooking WHERE id = ? AND number = ?");
        $stmt->bind_param("is", $id, $number);
        $stmt->execute();
        $result = $stmt->get_result();
        $bookings = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        if (count($bookings) == 0) {
            $error = "No bookings found for the provided User ID and Mobile Number.";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>View Booking by ID and Mobile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
            background: #f0f4f8;
            color: #333;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        h1 {
            text-align: center;
            color:rgb(21, 74, 74);
        }
        form {
            background: #fff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        label {
            display: block;
            margin-top: 1rem;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.25rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }
        input[type="submit"] {
            margin-top: 1.5rem;
            width: 100%;
            padding: 0.75rem;
            background-color:rgb(21, 74, 74);
            color: white;
            font-size: 1.1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color:rgb(21, 74, 74);
        }
        .error {
            margin-top: 1rem;
            color: #c00;
            font-weight: bold;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }
        table th, table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #ddd;
            text-align: left;
            font-size: 0.95rem;
        }
        table th {
            background-color: rgb(21, 74, 74);
            color: white;
        }
        @media(max-width: 600px) {
            body {
                margin: 1rem;
            }
            table, th, td {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <h1>View Booking Details</h1>
    <form method="POST" action="">
        <label for="id">User ID:</label>
        <input type="text" id="id" name="id" value="<?php echo htmlspecialchars($id); ?>" required />

        <label for="mobile">Mobile Number:</label>
        <input type="text" id="number" name="number" value="<?php echo htmlspecialchars($number); ?>" required />

        <input type="submit" value="View Booking" />
    </form>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (count($bookings) > 0): ?>
        <table>
            <thead>
                <tr>
                <?php 
                // Print table headers from first row keys
                foreach (array_keys($bookings[0]) as $col): ?>
                    <th><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $col))); ?></th>
                <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                    <?php foreach ($booking as $value): ?>
                        <td><?php echo htmlspecialchars($value); ?></td>
                    <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
