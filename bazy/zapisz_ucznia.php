<?php
include 'db.php';

$klasa = $_POST['klasa'];
$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$data = $_POST['data_urodzenia'];

$email = strtolower($imie . "." . $nazwisko . "@szkola.pl");
$domena = "szkola.pl";

$sql = "INSERT INTO Uczen 
(ID_klasa, Imie, Nazwisko, Data_urodzenia, email_szkolny, nazwa_domenowa)
VALUES 
('$klasa', '$imie', '$nazwisko', '$data', '$email', '$domena')";

$conn->query($sql);

echo "Uczeń został dodany!<br>";
echo "<a href='dodaj_ucznia.php'>Dodaj kolejnego</a><br>";
echo "<a href='lista.php'>Zobacz listę uczniów</a>";
?>
