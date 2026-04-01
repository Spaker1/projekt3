<?php include 'db.php'; ?>
<h2>Lista uczniów</h2>
<form method="GET">
<label>Wybierz klasę:</label>
<select name="klasa">
<?php
$result = $conn->query("SELECT * FROM Klasa");
while($row = $result->fetch_assoc()) {
    echo "<option value='{$row['ID_klasa']}'>{$row['Nazwa']}</option>";
}
?>
</select>
<button type="submit">Pokaż</button>
</form>
<hr>
<?php
if(isset($_GET['klasa'])) {
    $klasa = $_GET['klasa'];
    $result = $conn->query("SELECT * FROM Uczen WHERE ID_klasa = $klasa");
    echo "<h3>Uczniowie:</h3>";
    while($row = $result->fetch_assoc()) {
        echo $row['Imie'] . " " . $row['Nazwisko'] . "<br>";
    }
}
?>
