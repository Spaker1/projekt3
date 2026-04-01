<?php
$conn = new mysqli("localhost", "root", "", "zadanie1");

if ($conn->connect_error) {
    die("Błąd połączenia: " . $conn->connect_error);
}
?>
