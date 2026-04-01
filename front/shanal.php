<?php
// Database connection
$host = "127.0.0.1";
$username = "elit_admin";
$password = "#EliteWorldPro#1234";
$database = "elit_eliteworld_trial";
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch products
$sql = "SELECT id, category_id, name, description, created_at FROM products";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>Category ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Created At</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['category_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['description']}</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No products found.";
}

// Close connection
mysqli_close($conn);
