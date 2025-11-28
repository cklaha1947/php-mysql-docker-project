<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer library files
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// Check if a PDF file was uploaded
if (isset($_FILES['pdf'])) {
    
    // Check for upload errors first
    if ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        echo "Upload Error: " . $_FILES['pdf']['error'];
        exit;
    }

    $uploadDir = 'pdfs/';
    
    // Create the directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Get the file name and path
    $fileName = basename($_FILES['pdf']['name']);
    $filePath = $uploadDir . $fileName;

    // Move the uploaded file to the destination folder
    if (move_uploaded_file($_FILES['pdf']['tmp_name'], $filePath)) {
        // Get dynamic user details from POST
        $customerName = isset($_POST['customerName']) ? $_POST['customerName'] : 'Guest';
        $customerEmail = isset($_POST['customerEmail']) ? $_POST['customerEmail'] : 'no-email@example.com';
        $customerPhone = isset($_POST['customerPhone']) ? $_POST['customerPhone'] : '0000000000';
        $customerPin = isset($_POST['customerPin']) ? $_POST['customerPin'] : '000000';
        $customerOrderId = isset($_POST['customerOrderId']) ? $_POST['customerOrderId'] : '000000';
        $customerAmount = isset($_POST['customerAmount']) ? $_POST['customerAmount'] : '000000';

        $mail = new PHPMailer(true);

        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';              // SMTP server
            $mail->SMTPAuth = true;                      // Enable authentication
            $mail->Username = 'cklaha1947@gmail.com';     // Your Gmail address
            $mail->Password = 'vvvp sirr nqvu jzwj';      // Gmail App Password (NOT your Gmail login password!)
            $mail->SMTPSecure = 'tls';                   // Encryption - tls or ssl
            $mail->Port = 587;                           // TCP port for TLS

            // Sender and recipient settings
            $mail->setFrom('cklaha1947@gmail.com', 'E-Commerce App');
            $mail->addAddress($customerEmail);   // Send to customer email

            // Email subject and body
            $mail->Subject = 'Order Confirmation PDF';
            $mail->Body    = 'Hello ' . $customerName . ',<br><br>Please find your order attached in PDF format.<br>Phone: ' . $customerPhone . '<br>Pin: ' . $customerPin . '<br>Amount: ' . $customerAmount * 0.01 . '<br>Order-ID: ' . $customerOrderId;

            // Attach the uploaded PDF
            $mail->addAttachment($filePath);

            // Send the email
            $mail->send();
            echo "Email sent successfully!";
        } catch (Exception $e) {
            echo "Mailer Error: " . $mail->ErrorInfo;
        }
    } else {
        echo "Failed to upload PDF to server.";
    }

} else {
    echo "No file received.";
}
?>
