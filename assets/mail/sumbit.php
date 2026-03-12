<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$city = $_POST['city'];
$consultation = $_POST['consultation'];
$date = $_POST['date'];
$time = $_POST['time'];
$concern = $_POST['concern'];
$since = $_POST['since'];

$to = "sumayyapb38@gmail.com"; // CHANGE THIS

$subject = "New Appointment Enquiry";

$message = "  
New Appointment Request

Name: $name
Phone: $phone
Email: $email
Age: $age
Gender: $gender
City: $city

Consultation: $consultation
Date: $date
Time: $time

Concern: $concern
Since: $since
";

$headers = "From: noreply@yourdomain.com";

if(mail($to,$subject,$message,$headers)){
echo "<h2>Appointment submitted successfully.</h2>";
}else{
echo "<h2>Failed to send. Try again.</h2>";
}

}

?>