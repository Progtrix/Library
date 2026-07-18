<?php
    require "connection.php";
    require "books.php";
?>
<?php
session_start();
$ulogovan = isset($_SESSION['username']);
$jeAdmin  = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<?php
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    require "books.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style/style.css">
    <script src = "script.js" defer></script>
    <title>Biblioteka Katalog</title>
</head>
<body>

    <div class="hero">

        <div class="heroLeft">
            <h1>Biblioteka Katalog</h1>
        </div>
        <div class="heroRight">
    <a href="index.php">Knjige</a>

    
    <?php if($ulogovan): ?>
        <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
    <?php else: ?>
        <a href="login.php">Log In</a>
    <?php endif; ?>
    

</div>

    </div>
    <div class="heroImage">
        <div class="search">
    <form method="GET" action="index.php">

        
        <input type="text" name="search" placeholder="Pretrazi knjige..."value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        

        <button type="submit">Pretrazi</button>
    </form>
</div>
    </div>


    <div class="result">

<?php
while($row = mysqli_fetch_assoc($result)) {
    ?>
    <div class="resultContainer" data-id="<?php echo $row['id']; ?>">
        <img src="./src/book1.jpg" alt="">
        <h3><?php echo htmlspecialchars($row['naziv']); ?></h3>

        <div class="resultContainerOne">
            <p class="autor"><?php echo htmlspecialchars($row['ime']." ".$row['prezime']); ?></p>
            <p class="godina"><?php echo htmlspecialchars($row['godina']); ?></p>
        </div>

        <div class="resultContainerTwo">
            <p>Ukupno: <?php echo htmlspecialchars($row['ukupno']); ?></p>
            <p>Dostupno: <?php echo htmlspecialchars($row['dostupno']); ?></p>
        </div>
    </div>
    <?php
}
?>

</div>

    <footer>
        <h1>Biblioteka Katalog &copy</h1>
    </footer>

</body>
</html>