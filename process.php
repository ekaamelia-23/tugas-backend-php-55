<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    $errors = [];

    if (strlen($name) < 3) {
        $errors[] = "Nama minimal harus 3 karakter.";
    }

    if (strlen($message) < 10) {
        $errors[] = "Pesan minimal harus 10 karakter.";
    }

    if (!empty($errors)) {
        echo "<h3>Gagal Mengirim Pesan:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color: red;'>$error</li>";
        }
        echo "</ul>";
        echo "<a href='index.php'>Kembali ke Form</a>";
    } else {
        echo "<h3>Berhasil!</h3>";
        echo "<p>Terima kasih <strong>$name</strong>, pesan Anda: <em>$message</em></p>";
        echo "<a href='index.php'>Kirim pesan lagi</a>";
    }

} else {
    header("Location: index.php");
    exit();
}
?>