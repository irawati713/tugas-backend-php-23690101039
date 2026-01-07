<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $name = htmlspecialchars(trim($_POST["name"]));
  $message = htmlspecialchars(trim($_POST["message"]));

  if (strlen($name) < 3) {
    echo "Error: Nama minimal 3 karakter.<br>";
    echo "<a href='index.php'>Kembali</a>";
    exit;
  }

  if (strlen($message) < 10) {
    echo "Error: Pesan minimal 10 karakter.<br>";
    echo "<a href='index.php'>Kembali</a>";
    exit;
  }

  echo "Terima kasih <b>$name</b>, pesan Anda: <br>";
  echo "<p>$message</p>";
} else {
  echo "Akses tidak valid.";
}
?>
