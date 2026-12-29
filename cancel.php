<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $order_id = $_POST["order_id"];

    // Delete order from database
    $deleteOrder = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $deleteOrder->bind_param("i", $order_id);

    if ($deleteOrder->execute()) {

        // Clear order session
        unset($_SESSION['order_success']);

        echo "<script>
                alert('Your order has been cancelled successfully! (Money will not be refunded)');
                window.location='home.php';
              </script>";
        exit;
    } else {
        echo "Error cancelling order.";
    }
}
?>
