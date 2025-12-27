<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "malcom_photo";

try {
    // Database connection
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $event_type = $_POST['event_type'];
        $location = $_POST['location'];
        $event_date = $_POST['event_date'];
        $message = $_POST['message'];

        // Insert data into database
        $stmt = $pdo->prepare("INSERT INTO enquiries (name, email, phone, event_type, location, event_date, message) 
                               VALUES (:name, :email, :phone, :event_type, :location, :event_date, :message)");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':event_type' => $event_type,
            ':location' => $location,
            ':event_date' => $event_date,
            ':message' => $message
        ]);

        echo "<p>Thank you, your enquiry has been submitted successfully.</p>";
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Enquiry - Malcolm Lismore Photography</title>
    <link rel="stylesheet" href="enstyles.css">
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
      <p>&nbsp;</p>
    </nav>
</header>

<main>
    <section class="enquiry-form">
        <h1 align="center">Enquiry Form</h1>
        <form align="center" action="enquiry.php" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="event_type">Event Type:</label>
            <input type="text" id="event_type" name="event_type" required>

            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required>

            <label for="event_date">Event Date:</label>
            <input type="date" id="event_date" name="event_date" required>

            <label for="message">Message:</label>
          <textarea id="message" name="message" rows="4"></textarea>

            <button type="submit">Submit Enquiry</button>
      </form>
        
  </section>
    <!-- Image Section -->
        <div class="image-section">
            <img src="img/family.jpg" alt="Beach Family Photography">
        </div>
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Malcolm Lismore Photography. All rights reserved.</p>
</footer>
</body>
</html>