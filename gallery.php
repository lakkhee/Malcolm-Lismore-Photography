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

// Pagination settings
$images_per_page = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $images_per_page;

// Fetch images for the current page
$sql = "SELECT * FROM gallery LIMIT ?, ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("ii", $offset, $images_per_page);
    $stmt->execute();
    $result = $stmt->get_result();
    $images = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    echo "Error in SQL: " . $conn->error; // Display the error message
}

// Get the total number of images
$sqlTotal = "SELECT COUNT(*) as total FROM gallery";
$resultTotal = $conn->query($sqlTotal);
$total_images = $resultTotal->fetch_assoc()['total'];
$total_pages = ceil($total_images / $images_per_page);

$conn->close();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gallery - Malcolm Lismore Photography</title>
    <link rel="stylesheet" href="gastyles.css">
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

<!-- Gallery Section -->
<main>
    <section class="gallery-section">
        <h1>Photo Gallery</h1>
        <div class="gallery-grid">
            <?php foreach ($images as $image): ?>
                <div class="gallery-item">
                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="Gallery Image">
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="gallery.php?page=<?php echo $page - 1; ?>">&laquo; Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="gallery.php?page=<?php echo $i; ?>" 
                   class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="gallery.php?page=<?php echo $page + 1; ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
    </section>
</main>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Malcolm Lismore Photography. All rights reserved.</p>
</footer>

</body>
</html>
