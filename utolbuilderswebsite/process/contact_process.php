<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = htmlspecialchars(trim($_POST["name"]));
$email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars(trim($_POST["message"]));

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
die("Invalid Email");
}

$file = "../messages.txt";

$data = "Name: $name\nEmail: $email\nMessage: $message\n----\n";

file_put_contents($file, $data, FILE_APPEND);

header("Location: ../contact.php?success=1");
exit();

}

?>