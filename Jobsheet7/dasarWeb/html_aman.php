<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Input Aman</title>
</head>

<body>
    <h2>Form Input Aman dengan htmlspecialchars()</h2>

    <form method="post" action="">
        <label>Masukkan teks:</label><br>
        <input type="text" name="input" required><br>

        <label>Masukkan Email:</label><br>
        <input type="email" name="email" required><br>
        <button type="submit">Kirim</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $input = $_POST['input'];
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        $email = $_POST['email'];
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<p>Hasil email setelah diamankan: $email</p>";
        } else {
            echo "<p>Email tidak valid $email</p>";
        }

        echo "<p>Hasil input setelah diamankan: <strong>$input</strong></p>";
        
    }
    ?>
</body>
</html>