<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die();
}

require 'connection.php';
require 'vendor/autoload.php';

$sql = "select k.naziv as knjiga, k.godina, k.ukupno, k.dostupno,
               i.naziv as izdavac,
               group_concat(a.ime, ' ', a.prezime separator ', ') as autori
        from knjiga k
        left join izdavac i on k.izdavacID = i.id
        left join knjigaautor ka on k.id = ka.knjigaID
        left join autor a on ka.autorID = a.id
        group by k.id
        order by k.naziv";

$result = mysqli_query($connection, $sql);

$html = '<h2>Izveštaj - Spisak knjiga</h2>';
$html .= '<table border="1" cellpadding="4" style="border-collapse:collapse; width:100%; font-size:11px;">';
$html .= '<tr style="background-color:#ddd;">
            <th>Naziv</th><th>Godina</th><th>Autori</th><th>Izdavac</th>
            <th>Ukupno</th><th>Dostupno</th>
          </tr>';

while ($k = mysqli_fetch_assoc($result)) {
    $html .= '<tr>
        <td>' . htmlspecialchars($k['knjiga']) . '</td>
        <td>' . htmlspecialchars($k['godina']) . '</td>
        <td>' . htmlspecialchars($k['autori']) . '</td>
        <td>' . htmlspecialchars($k['izdavac']) . '</td>
        <td>' . htmlspecialchars($k['ukupno']) . '</td>
        <td>' . htmlspecialchars($k['dostupno']) . '</td>
    </tr>';
}
$html .= '</table>';



$sql2 = "select k.ime, k.prezime, k.email, k.telefon, n.username, n.role
         from korisnik k
         left join nalog n on n.korisnikID = k.id
         order by k.prezime asc";

$result2 = mysqli_query($connection, $sql2);

$html .= '<h2>Izveštaj - Spisak korisnika</h2>';
$html .= '<table border="1" cellpadding="4" style="border-collapse:collapse; width:100%; font-size:11px;">';
$html .= '<tr style="background-color:#ddd;">
            <th>Ime i prezime</th><th>Email</th><th>Telefon</th>
            <th>Username</th><th>Rola</th>
          </tr>';

while ($r = mysqli_fetch_assoc($result2)) {
    $html .= '<tr>
        <td>' . htmlspecialchars($r['ime'] . ' ' . $r['prezime']) . '</td>
        <td>' . htmlspecialchars($r['email'] ?? '—') . '</td>
        <td>' . htmlspecialchars($r['telefon'] ?? '—') . '</td>
        <td>' . htmlspecialchars($r['username'] ?? '—') . '</td>
        <td>' . htmlspecialchars($r['role'] ?? '—') . '</td>
    </tr>';
}
$html .= '</table>';





$mpdf = new \Mpdf\Mpdf(['format' => 'A4-L']);
$mpdf->WriteHTML($html);
$mpdf->Output('spisak_knjiga_' . date('Y-m-d') . '.pdf', 'D');