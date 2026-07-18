<?php



function logActivity($action) {
    $vreme = date('Y-m-d H:i:s');
    $korisnik = $_SESSION['ime'] . ' ' . $_SESSION['prezime'] . ' (' . $_SESSION['role'] . ')';
    $linija = "[$vreme] $korisnik - $action" . PHP_EOL;

    file_put_contents('log.txt', $linija, FILE_APPEND);
}

?>