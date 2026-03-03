<?php
include 'connect.php';
$cn = new connect();
$cn->connectdb();

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $cn->insertdb("INSERT INTO `tbl_newsletter_emails`(name,email) VALUES('" . $name . "','" . $email . "')");
    header("Location: ./");
    exit();
}
?>