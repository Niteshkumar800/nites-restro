<?php
// order.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

// DB connection credentials
$servername = "localhost";
$username = "root";
$password = "";  // your XAMPP MySQL password if any
$dbname = "nitesh_restro_db";  // your database name

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "DB Connection failed"]);
    exit();
}

// Get POST data (make sure your frontend sends JSON or form data accordingly)
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    // fallback to form POST if JSON not used
    $data = $_POST;
}

// Validate required fields
$required = ['customer_name', 'phone', 'email', 'address', 'items', 'total_amount', 'payment_method'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Missing field: $field"]);
        exit();
    }
}

// Sanitize inputs
$customer_name = $conn->real_escape_string($data['customer_name']);
$phone = $conn->real_escape_string($data['phone']);
$email = $conn->real_escape_string($data['email']);
$address = $conn->real_escape_string($data['address']);
$items = $conn->real_escape_string($data['items']);
$total_amount = floatval($data['total_amount']);
$payment_method = $conn->real_escape_string($data['payment_method']);

// Insert order into DB
$sql = "INSERT INTO orders (customer_name, phone, email, address, items, total_amount, payment_method)
        VALUES ('$customer_name', '$phone', '$email', '$address', '$items', $total_amount, '$payment_method')";

if ($conn->query($sql) === TRUE) {
    $order_id = $conn->insert_id;

    // Send confirmation email
    $mail = new PHPMailer(true);
    try {
        // SMTP settings (update with your SMTP server)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';    // For example Gmail SMTP
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@gmail.com';  // your SMTP email
        $mail->Password = 'your_app_password';     // your SMTP password/app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('your_email@gmail.com', 'Nitesh Restro');
        $mail->addAddress($email, $customer_name);

        $mail->isHTML(true);
        $mail->Subject = "Order Confirmation - Nitesh Restro #$order_id";
        $mail->Body = "
          <h2>Thank you for your order!</h2>
          <p><strong>Order ID:</strong> $order_id</p>
          <p><strong>Name:</strong> $customer_name</p>
          <p><strong>Phone:</strong> $phone</p>
          <p><strong>Address:</strong> $address</p>
          <p><strong>Items:</strong> $items</p>
          <p><strong>Total:</strong> ₹$total_amount</p>
          <p><strong>Payment Method:</strong> $payment_method</p>
          <br>
          <p>We will contact you soon for order confirmation and delivery.</p>
        ";

        $mail->send();

        echo json_encode(["status" => "success", "message" => "Order placed and email sent."]);
    } catch (Exception $e) {
        echo json_encode(["status" => "warning", "message" => "Order saved but email failed: " . $mail->ErrorInfo]);
    }

} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error saving order: " . $conn->error]);
}

$conn->close();
?>
