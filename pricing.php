<?php
// Database connection details
$servername = "localhost"; // Change to your server name
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$dbname = "malcom_photo"; // Ensure this matches your actual DB name

// Create connection
$conn = new mysqli('localhost', 'root', '', 'malcom_photo');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch pricing data
$sql = "SELECT * FROM pricing";
$result = $conn->query($sql);
$prices = [];

// Check if there are results
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $prices[] = $row; // Store each row of data in an array
    }
} else {
    echo "No pricing data found.";
}

// Close the connection
$conn->close();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pricing - Malcolm Lismore Photography</title>
    <link rel="stylesheet" href="prstyles.css">
    <style type="text/css">
    body,td,th {
	color: #FCF6F5;
}
    </style>
</head>
<body>
<header>
    <div class="logo-container">
        <img src="img/logo.png" alt="Malcolm Lismore Photography Logo" class="logo">
    </div>
    <nav class="navbar">
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="pricing.php">Pricing</a></li>
            <li><a href="enquiry.php">Enquiry</a></li>
            <li><a href="admin.php">Admin Login</a></li>
        </ul>
    </nav>
</header>

<!-- Pricing Section -->
<main>
  <section class="pricing-section">
        <h1>Pricing Packages</h1>
        <table>
            <tr>
                <th>Package Name</th>
                <th>Description</th>
                <th>Price</th>
            </tr>
            <?php foreach ($prices as $price): ?>
                <tr>
                    <td><font color="#990011"><?php echo htmlspecialchars($price['package_name']); ?></font></td>
                    <td><font color="#990011"><?php echo htmlspecialchars($price['description']); ?></font></td>
                    <td><font color="#990011">$<?php echo htmlspecialchars($price['price'] ); ?> </font></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Malcolm Lismore Photography. All rights reserved.</p>
</footer>

</body>
</html>
