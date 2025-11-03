<?php
  session_start();
  if (isset($_SESSION['log'])){
    header('location:strona.php');
    exit();
  }elseif (isset($_POST['nazwa']) && isset($_POST['haslo'])){
      if ($_POST['nazwa']=='janek' && $_POST['haslo']=='jan23'){
        $_SESSION['log']=$_POST['nazwa'];
        header('location:strona.php');
        exit();
      }
      else{
        echo "Nieprawidłowe dane rejestrowania<br>";
      }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Autoryzacja danych</title>
  <link href="style2.css" rel="stylesheet">
  <style>
    p.fo{
      font-weight:bold;
      font-size:50pt;
    }
    #log{
      font-weight:bold;
      font-size:50pt;
    }
    
  </style>
</head>
<body>
  
  <main>
    <br>
  <div>
    <form action="rejstracjawysylka.php" method="post">
      <p id="log">Rejestracja</p>
      <p class="fo">Nazwa użytkownika:</p>
      <input type="text" name="nazwa" value="" size="25">
      <p class="fo">Hasło:</p>
      <input type="password" name="haslo" value="" size="25"><br><br>
      <button type="submit">Zarejestruj się</button>
    </form>
    <style>
        
    </style>
  </div>
  <br>
  <a href="logowanie.php">Masz konto? Kliknij ten przycisk żeby się zalogować</a>
  </main>
</body>
</html>