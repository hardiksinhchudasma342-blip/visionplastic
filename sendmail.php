<?php
include 'connect.php';
$cn = new connect();
$cn->connectdb();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    echo "Entered form";
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['pno'];
    $msg = $_POST['message'];

    // Insert into the database
    $cn->insertdb("INSERT INTO `tbl_contactdetails` (
            `contact_name`, 
            `email`, 
            `phone`, 
            `message`
        ) VALUES (
            '" . $name . "', 
            '" . $email . "', 
            '" . $phone . "', 
            '" . $msg . "')");

    // Prepare to send the email
    $sender_query = $cn->selectdb("SELECT * FROM `tbl_page` WHERE page_id=32");
    $sender = $cn->fetchAssoc($sender_query);
    $to = $sender['slug'];

    // SMTP Credentials
    $username = "harsh0.iced@gmail.com";
    $password = "jqra iweq funs vxbf"; // Use Gmail App Password

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 0; // 2 for verbose debug
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $username;
        $mail->Password   = $password;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('harsh0.iced@gmail.com', 'Website Contact');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Contact-Us Mail - " . $name;
        $body = "<html><head><title>Contact Details</title></head><body><p><table>
        <tr><td><strong>Name:</strong></td><td>$name</td></tr>
        <tr><td><strong>Email:</strong></td><td>$email</td></tr>
        <tr><td><strong>Phone:</strong></td><td>$phone</td></tr>
        <tr><td><strong>Message:</strong></td><td>$msg</td></tr>
        </table></p></body></html>";

        $mail->Body = $body;

        $mail->send();

        // echo "<script>alert('Message has been sent successfully');</script>";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
