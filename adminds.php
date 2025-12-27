<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e9ecef;
            margin: 0;
            padding: 20px;
        }
        header {
            background-color: #990011;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        h1 {
            margin: 0;
            font-size: 2.5em;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }
        .card h2 {
            margin: 10px 0;
            font-size: 1.5em;
            color: #333;
        }
        .card p {
            color: #666;
            font-size: 1em;
        }
        .card a {
            text-decoration: none;
            color: #fff;
            background-color: #990011;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .card a:hover {
            background-color: #b2202e;
        }
        .logout {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
            color: #990011;
        }
    </style>
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
</header>

<div class="container">
    <div class="card">
        <h2>View Prices</h2>
        <p>Manage pricing packages for photography services.</p>
        <a href="view_prices.php">Go to Prices</a>
    </div>
    <div class="card">
        <h2>View Inquiries</h2>
        <p>Check customer inquiries and messages.</p>
        <a href="view_inquiries.php">Go to Inquiries</a>
    </div>
    <div class="card">
        <h2>View Gallery</h2>
        <p>Manage and update the photo gallery.</p>
        <a href="view_gallery.php">Go to Gallery</a>
    </div>
    
    <div class="card">
        <h2>Logout</h2>
        <p>End your session safely.</p>
        <a href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>
