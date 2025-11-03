<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_SESSION['koszyk_initialized'])) {
    $_SESSION['koszyk'] = serialize([]);
    $_SESSION['koszyk_initialized'] = true;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['dodaj']) && !isset($_POST['usun'])) {
    $koszyk = isset($_SESSION['koszyk']) ? unserialize($_SESSION['koszyk']) : [];

   
    if (isset($_POST['usun_submit']) && isset($_POST['usun']) && is_array($_POST['usun'])) {
        foreach ($_POST['usun'] as $index) {
            if (isset($koszyk[$index])) {
                unset($koszyk[$index]);
            }
        }
        $koszyk = array_values($koszyk);
    }

   
    if (isset($_POST['produkt1'])) {
        $koszyk[] = $_POST['produkt1'];
    }
    if (isset($_POST['produkt2'])) {
        $koszyk[] = $_POST['produkt2'];
    }
    if (isset($_POST['produkt3'])) {
        $koszyk[] = $_POST['produkt3'];
    }

    $_SESSION['koszyk'] = serialize($koszyk);

   
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


if (!isset($_SESSION['koszyk'])) {
    $_SESSION['koszyk'] = serialize([]);
}
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sklep komputerowy</title>
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <?php
    $polaczenie = mysqli_connect("localhost", "root", "", "baza");

    if ($polaczenie) {
        echo "Uzyskano połączenie z bazą danych!<br>";
    } else {
        echo "Błąd";
    }

    $nazwa = $_POST['nazwa'] ?? '';
    $haslo = $_POST['haslo'] ?? '';

    $zapytanie = mysqli_query($polaczenie, "SELECT * FROM konta");

    if ($zapytanie) {
        echo " <b>" . $nazwa . "</b> Teraz możesz obejrzeć naszą galerie";
    } else {
        echo "błąd";
    }

    mysqli_close($polaczenie);
    ?>
    <br>
    <header>
        
        GALERIA
        
        
    </header>
    <br><br><br>
    <main>
        <br>
        <br>
        <a href="index.php" class="button-link">Wyloguj się</a>
    </main>
<br><br><br>
    <aside>
    <br>
    <br>
    <img id="slider" src="z1.jpg" width="600">

    <script>
      const images = ["z1.jpg", "z2.jpg", "z3.jpg"];
      let index = 0;

      setInterval(() => {
        index = (index + 1) % images.length;
        document.getElementById("slider").src = images[index];
      }, 3000); 
    </script>
    </aside>
<br><br><br>
    <section>
        
        
        <br>
        
      <div class="photo">
  <img src="z5.jpg" alt="Zdjęcie">
  <div class="heart" onclick="toggleHeart(this)">🤍</div>
</div>


        <script>
  function toggleHeart(el) {
    el.classList.toggle('active');
    el.textContent = el.classList.contains('active') ? '❤️' : '🤍';
  }
</script>
    </section>
    <br><br><br>
    <nav>
    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_POST['dodaj'])) {
        $_SESSION['galeria'] = ['z67.jpg','z68.jpg', 'z69.jpg'];
    }
    if (isset($_POST['usun'])) {
        $_SESSION['galeria'] = [];
    }
    ?>

    <form method="POST" style="padding:20px;">
        <button type="submit" name="dodaj" class="galeria-btn dodaj"> Dodaj obrazki</button>
        <button type="submit" name="usun" class="galeria-btn usun"> Usuń obrazki</button>
    </form>

    <div class="galeria-box">
        <?php
        if (!empty($_SESSION['galeria'])) {
            foreach ($_SESSION['galeria'] as $img) {
                echo "<img src='$img' class='galeria-img'>";
            }
        } else {
            echo "<p></p>";
        }
        ?>
    </div>
</nav>

    
    
        
    
    
</body>
</html>
