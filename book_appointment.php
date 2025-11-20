<?php
include 'db_connection.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$doctor_id = $_POST['doctor_id'];
$date = $_POST['date'];
$time = $_POST['time'];

// حفظ المريض
$conn->query("INSERT INTO patients (name, phone, email) VALUES ('$name', '$phone', '$email')");
$patient_id = $conn->insert_id;

// حفظ الموعد
$conn->query("INSERT INTO appointments (patient_id, doctor_id, date, time) VALUES ('$patient_id', '$doctor_id', '$date', '$time')");

echo "تم حجز الموعد بنجاح! <a href='index.php'>رجوع للحجز</a>";
?>
