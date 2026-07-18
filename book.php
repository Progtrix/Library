<?php


session_start();
require "connection.php";

if (!isset($_GET['id'])) {
    die("Nema ID u URL");
}


$id = (int)$_GET['id'];

$sql = "select 
            k.naziv,
            k.godina,
            k.ukupno,
            k.dostupno,
            a.ime,
            a.prezime
        from knjiga k
        left join knjigaautor ka ON k.id = ka.knjigaID
        left join autor a ON ka.autorID = a.id
        where k.id = $id";

$result = mysqli_query($connection, $sql);

if(!$result){
    die(mysqli_error($connection));
}

$book = mysqli_fetch_assoc($result);

if(!$book){
    die("Ne postoji knjiga sa tim ID");
}


$ulogovan = isset($_SESSION['username']);
$jeAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$poruka = "";
$greska = "";



        
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pozajmi'])) {

    if (!$ulogovan) {
        $greska = "Morate biti ulogovani da biste pozajmili knjigu.";

    } else {
        $korisnikID = $_SESSION['korisnik_id'];

        
        $checkSql = "select id from zajam 
                     where korisnikID = ? and knjigaID = ? and datumVracanja is null";
        $checkStmt = $connection->prepare($checkSql);
        $checkStmt->bind_param("ii", $korisnikID, $id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        

        if ($checkResult->num_rows > 0) {
            $greska = "Vec imate ovu knjigu pozajmljenu. Molimo vratite je pre nego sto je ponovo pozajmite.";

        } elseif ($book['dostupno'] <= 0) {
            $greska = "Nema dostupnih primeraka ove knjige trenutno.";

        } else {
            $datumUzimanja = date('Y-m-d');
            $rokVracanja   = date('Y-m-d', strtotime('+30 days'));

            
            $insertSql = "insert into zajam (korisnikID, knjigaID, datumUzimanja, rokVracanja) 
                          values (?, ?, ?, ?)";
            $insertStmt = $connection->prepare($insertSql);
            $insertStmt->bind_param("iiss", $korisnikID, $id, $datumUzimanja, $rokVracanja);

            if ($insertStmt->execute()) {
                
                $updateSql = "update knjiga
                              set dostupno = dostupno - 1
                              where id = ?";
                $updateStmt = $connection->prepare($updateSql);
                $updateStmt->bind_param("i", $id);
                $updateStmt->execute();

                $book['dostupno'] -= 1;

                $poruka = "Uspesno ste pozajmili knjigu! Rok vracanja je: " . date('d.m.Y', strtotime($rokVracanja));
            } else {
                $greska = "Doslo je do greske. Pokusajte ponovo.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style/book.css">
    <script src="script.js" defer></script>
    <title>Knjiga</title>
</head>
<body>
    <div class="hero">
        <div class="heroLeft">
            <h1>Biblioteka Katalog</h1>
        </div>
        <div class="heroRight">
            <a href="index.php">Knjige</a>
            
            <?php if($ulogovan): ?>
                <a href="logout.php">Log out (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
            <?php else: ?>
                <a href="login.php">Log In</a>
            <?php endif; ?>
            
        </div>
    </div>

    <main>
        <div class="mainLeft">
            <img src="./src/book1.jpg" alt="">
        </div>

        <div class="mainRight">
            <h1 class="bookTitle"><?php echo htmlspecialchars($book['naziv']); ?></h1>

            <p class="bookAuthor">
                <?php echo htmlspecialchars($book['ime'] . " " . $book['prezime']); ?>
            </p>

            <div class="bookInfo">
                <p><b>Godina izdavanja:</b> <?php echo htmlspecialchars($book['godina']); ?></p>
                <p><b>Ukupno primeraka:</b> <?php echo htmlspecialchars($book['ukupno']); ?></p>
                <p><b>Dostupno:</b> <?php echo htmlspecialchars($book['dostupno']); ?></p>
            </div>

            <?php if ($poruka): ?>
                <div class="poruka-uspeh"><?php echo htmlspecialchars($poruka); ?></div>
            <?php endif; ?>

            <?php if ($greska): ?>
                <div class="poruka-greska"><?php echo htmlspecialchars($greska); ?></div>
            <?php endif; ?>

            <form method="POST" action="book.php?id=<?php echo $id; ?>">
                <button
                    type="submit"
                    name="pozajmi"
                    class="borrowBtn"
                    <?php echo ($book['dostupno'] <= 0) ? 'disabled' : ''; ?>
                >
                    <?php echo ($book['dostupno'] <= 0) ? 'Nema dostupnih primeraka' : 'Pozajmi knjigu'; ?>
                </button>
            </form>
        </div>
    </main>

    <footer>
        <h1>Biblioteka Katalog &copy;</h1>
    </footer>
</body>
</html>