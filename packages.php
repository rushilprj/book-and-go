<?php
// Database connection parameters - please adjust accordingly
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tms"; // Change to your actual DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<div class='error'>Connection failed: " . $conn->connect_error . "</div>");
}

// Fetch packages from tbltourpackages
$sql = "SELECT PackageId, PackageName, PackageImage, PackagePrice, PackageDetails FROM tbltourpackages";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Tour Packages</title>
<style>
    
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f3f4f6;
        padding: 20px;
        color: #333;
    }
    h1 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
        color: #2c3e50;
    }
    .packages-container {
        display: grid;
        grid-template-columns: repeat(auto-fill,minmax(280px,1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    .package-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 8px 16px rgb(0 0 0 / 0.1);
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
    }
    .package-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgb(0 0 0 / 0.15);
    }
    .package-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .package-content {
        padding: 15px 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .package-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: #34495e;
    }
    .package-details {
        font-size: 0.9rem;
        color: #666;
        flex-grow: 1;
        margin-bottom: 10px;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
    .package-price {
        font-weight: 700;
        color: rgb(21, 74, 74);
        font-size: 1rem;
        margin-top: auto;
    }
    .error {
        color: red;
        font-weight: bold;
        text-align: center;
        margin-top: 20px;
    }
    @media (max-width: 400px) {
        .package-card {
            flex-direction: column;
        }
        .package-image {
            height: 150px;
        }
    }

    .home-button {
        display: inline-block;
        padding: 10px 20px;
        background-color: rgb(21, 74, 74); 
        color: white; 
        text-decoration: none; 
        border-radius: 5px; 
        font-weight: bold; 
        transition: background-color 0.3s ease; 
    }
    .home-button:hover {
        background-color: #219150; 
    }
</style>
</style>
</head>
<body>


<h1>Tour Packages</h1>
<div class="packages-container">
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $packageName = htmlspecialchars($row['PackageName']);
        $packageImage = htmlspecialchars($row['PackageImage']);
        $packagePrice = htmlspecialchars($row['PackagePrice']);
        $packageDetails = htmlspecialchars($row['PackageDetails']);
        
        $imagePath = "img/" . $packageImage;
        
        if (!file_exists($imagePath)) {
            $imagePath = "img/"; 
        }
        echo "
        <div class='package-card'>
            <img class='package-image' src='$imagePath' alt='Image of $packageName' />
            <div class='package-content'>
                <div class='package-title'>$packageName</div>
                <div class='package-details'>$packageDetails</div>
                <div class='package-price'>Price: ₹$packagePrice</div>
            </div>
        </div>";
    }
} else {
    echo "<div class='error'>No tour packages found.</div>";
}
$conn->close();
?>
</div>
<div>
<!-- Home Button -->
<div style="text-align: center; margin-top: 20px;">
    <a href="index.php" class="home-button">Home</a>
</div>
</body>
</html>
