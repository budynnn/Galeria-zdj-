<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php

$polaczenie = mysqli_connect("localhost", "root","","baza");



if($polaczenie){
    echo "Uzyskano połączenie z bazą danych!<br>";
} else{
    echo "Błąd";
}


$nazwa = $_POST['nazwa'];
$haslo = $_POST['haslo'];


$zapytanie = mysqli_query($polaczenie,"INSERT INTO konta(login,haslo) VALUES ('".$nazwa."','".$haslo."')");

if($zapytanie){
    echo "Klient <b>".$nazwa."</b> został pomyślnie dodany do użytkowników galerii";
} else{
    echo "błąd";
}
mysqli_close($polaczenie);
?>
<style>
    
    
</style>
<br><br>
<a href="logowanie.php">Masz konto? Kliknij ten przycisk żeby się zalogować</a>
</body>
</html>