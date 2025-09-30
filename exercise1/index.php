<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "laptop_shop";

// Connect to MySQL
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $processor = $_POST['processor'];
    $ram = $_POST['ram'];
    $storage = $_POST['storage'];
    $price = $_POST['price'];

    $sql = "INSERT INTO laptops (brand, model, processor, ram, storage, price)
            VALUES ('$brand', '$model', '$processor', '$ram', '$storage', '$price')";

    if ($conn->query($sql) === TRUE) {
        echo "Laptop added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch all laptops
$result = $conn->query("SELECT * FROM laptops");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laptop Shop</title>
</head>
<body>
    <h1>Laptop Shop Management</h1>

    <h2>Add New Laptop</h2>
    <form method="POST">
        Brand: <input type="text" name="brand" required><br>
        Model: <input type="text" name="model" required><br>
        Processor: <input type="text" name="processor" required><br>
        RAM: <input type="text" name="ram" required><br>
        Storage: <input type="text" name="storage" required><br>
        Price: <input type="number" step="0.01" name="price" required><br>
        <input type="submit" value="Add Laptop">
    </form>

    <h2>Available Laptops</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Brand</th><th>Model</th><th>Processor</th><th>RAM</th><th>Storage</th><th>Price</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['brand'] ?></td>
            <td><?= $row['model'] ?></td>
            <td><?= $row['processor'] ?></td>
            <td><?= $row['ram'] ?></td>
            <td><?= $row['storage'] ?></td>
            <td>$<?= $row['price'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
