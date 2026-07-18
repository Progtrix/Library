<?php
require "connection.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "select 
            k.id,
            k.naziv,
            k.godina,
            k.ukupno,
            k.dostupno,
            a.ime,
            a.prezime
        from knjiga k
        left join knjigaautor ka ON k.id = ka.knjigaID
        left join autor a ON ka.autorID = a.id";

if ($search !== '') {
    $safe = mysqli_real_escape_string($connection, $search);
    $sql .= " where k.naziv like '%$safe%'
              or a.ime like '%$safe%'
              or a.prezime like '%$safe%'";
}

$result = mysqli_query($connection, $sql);

if (!$result) {
    die(mysqli_error($connection));
}
?>