<?php 
    require("src/Razorpay.php");
    use Razorpay\Api\Api;

    $api_key = "rzp_test_JK9JsR5Kp2cTVk";
    $api_secret = "qKH12WZnJPtpWvq6Mlww8mKc";

    // Get the POST parameters
    $plan = $_POST['plan'];
    $amountv = $_POST['amount'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pin = $_POST['pin'];

    try {
        $api = new Api($api_key, $api_secret);
        // Create an order
        $order = $api->order->create(array(
            'receipt' => 'receipt_' . time(),
            'amount' => $amountv * 100, // Convert to paise
            'currency' => 'INR',
            'notes' => array('plan' => $plan)
        ));

        $order_id = $order['id'];
        $amount = $order['amount'];
        
        // Send response as JSON
        echo json_encode(array(
            "order_id" => $order_id,
            "amount" => $amount,
            "name" => $name,   // You can send the values here, but ensure you use them for your own logic in the front-end
            "email" => $email,
            "phone" => $phone,
            "pin" => $pin,
        ));

    } catch (Exception $e) {
        // Return error as JSON instead of dying the script
        echo json_encode(array('error' => 'Something went wrong: ' . $e->getMessage()));
    }
?>
