
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "myproject");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = $_POST['order_id'] ?? '';
$price = $_POST['price'] ?? 0;

if (empty($order_id)) {
    die("Invalid request.");
}

if (empty($price) || $price == 0) {
    echo "<script>
            alert('The admin has not set the price yet. Please wait!');
            window.location.href = 'order.php';
          </script>";
    exit;
}

$stmt = $conn->prepare("UPDATE orders SET status = 'Cash on Delivery' WHERE id = ?");
$stmt->bind_param("i", $order_id);

if ($stmt->execute()) {
    header("Location: thank_you.php");
    exit;
} else {
    die("Error updating order: " . $stmt->error);
}
?>