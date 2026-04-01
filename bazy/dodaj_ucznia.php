<?php include 'db.php'; ?>
<h2>Dodaj ucznia</h2>
<form method="POST" action="zapisz_ucznia.php">

<label>Klasa:</label>
<select name="klasa">
<?php
$result = $conn->query("SELECT * FROM Klasa");
while($row = $result->fetch_assoc()) {
    echo "<option value='{$row['ID_klasa']}'>{$row['Nazwa']}</option>";
}
?>
</select><br><br>
<label>Imię:</label>
<input type="text" name="imie" required><br><br>

<label>Nazwisko:</label>
<input type="text" name="nazwisko" required><br><br>

<label>Data urodzenia:</label>
<input type="date" name="data_urodzenia" required><br><br>

<button type="submit">Dodaj ucznia</button>
</form>

