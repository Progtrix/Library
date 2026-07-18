<?php
session_start();
require "connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $sql = "select nalog.*, korisnik.ime, korisnik.prezime
                from nalog
                join korisnik on nalog.korisnikID = korisnik.id
                where nalog.username = ?";

        $stmt = $connection->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();


            
            if ($password === $user['password']) {
                $_SESSION['korisnik_id'] = $user['korisnikID'];
                $_SESSION['nalog_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['ime'] = $user['ime'];
                $_SESSION['prezime'] = $user['prezime'];

                if ($user['role'] === 'admin' || $user['role'] === 'menadzer') {
                    header("Location: admin.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $greska = "Pogresno korisnicko ime ili sifra.";
            }
        } else {
            $greska = "Pogresno korisnicko ime ili sifra.";
        }
    } else {
        $greska = "Unesite korisnicko ime i sifru.";
    }
}           
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style/login.css">
    <script src="script.js" defer></script>
    <title>Log In</title>
</head>
<body>

    <div class="hero">
        <div class="heroLeft">
            <h1>Biblioteka Katalog</h1>
        </div>
        <div class="heroRight">
            <a href="index.php">Knjige</a>
            <a href="login.php">Log In</a>
        </div>
    </div>

    <div class="heroImage">
        <div class="login">

            <div class="loginHero">
                <h3>Ulogujte se</h3>
                <p>Unesite vase informacije</p>
            </div>

            <?php if (!empty($greska)): ?>
                <div class="greska"><?= htmlspecialchars($greska) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="loginName">
                    <span>Korisnicko ime</span>
                    <input type="text" name="username" placeholder="Korisnicko ime">
                </div>

                <div class="loginPassword">
                    <span>Sifra</span>
                    <input type="text" name="password" placeholder="Sifra">
                </div>

                <div class="loginButton">
                    <button>Ulogujte se</button>
                </div>
            </form>

        </div>
    </div>

    <footer>
        <h1>Biblioteka Katalog &copy;</h1>
    </footer>

</body>
</html>