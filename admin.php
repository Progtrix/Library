<?php
session_start();

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'menadzer'])) {
    header("Location: login.php");
    exit();
}

require "connection.php";
require 'logger.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['action']) && $_POST['action'] === 'add_korisnik') {
        $ime = $connection->real_escape_string(trim($_POST['ime']));
        $prezime = $connection->real_escape_string(trim($_POST['prezime']));
        $email = $connection->real_escape_string(trim($_POST['email']));
        $telefon = $connection->real_escape_string(trim($_POST['telefon']));
        $username = $connection->real_escape_string(trim($_POST['username']));
        $role = in_array($_POST['role'], ['admin','menadzer','user']) ? $_POST['role'] : 'user';
        $lozinka = trim($_POST['lozinka']);

        $connection->query("insert into korisnik (ime, prezime, email, telefon) values ('$ime','$prezime','$email','$telefon')");
        $kid = $connection->insert_id;
        if ($kid) {
            $connection->query("insert into nalog (korisnikID, username, password, role) values ($kid,'$username','$lozinka','$role')");
        }
        logActivity("Dodat korisnik: $ime $prezime (username: $username, rola: $role)");
        $msg = 'Korisnik dodat.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'edit_korisnik') {
        $id = (int)$_POST['id'];
        $ime = $connection->real_escape_string(trim($_POST['ime']));
        $prezime = $connection->real_escape_string(trim($_POST['prezime']));
        $email = $connection->real_escape_string(trim($_POST['email']));
        $telefon = $connection->real_escape_string(trim($_POST['telefon']));
        $role = in_array($_POST['role'], ['admin','menadzer','user']) ? $_POST['role'] : 'user';
        $connection->query("update korisnik set ime='$ime', prezime='$prezime', email='$email', telefon='$telefon' where id=$id");
        $connection->query("update nalog set role='$role' where korisnikID=$id");
        if (!empty($_POST['lozinka'])) {
            $lozinka = trim($_POST['lozinka']);
            $connection->query("update nalog set password='$lozinka' where korisnikID=$id");
            logActivity("Izmenjen korisnik ID $id: $ime $prezime (rola: $role, lozinka promenjena)");
        } else {
            logActivity("Izmenjen korisnik ID $id: $ime $prezime (rola: $role)");
        }
        $msg = 'Korisnik izmenjen.';
    }



    if (isset($_POST['action']) && $_POST['action'] === 'del_korisnik') {
        $id = (int)$_POST['id'];
        $imeRes = $connection->query("select ime, prezime from korisnik where id=$id");
        $imeRow = $imeRes ? $imeRes->fetch_assoc() : null;
        $puno_ime = $imeRow ? $imeRow['ime'] . ' ' . $imeRow['prezime'] : "ID $id";
        $connection->query("delete from nalog where korisnikID=$id");
        $connection->query("delete from korisnik where id=$id");
        logActivity("Obrisan korisnik: $puno_ime (ID $id)");
        $msg = 'Korisnik obrisan.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'add_knjiga') {
        $naziv = $connection->real_escape_string(trim($_POST['naziv']));
        $godina = (int)$_POST['godina'];
        $ukupno = (int)$_POST['ukupno'];
        $dostupno = $ukupno;
        $izdavacID = (int)$_POST['izdavacID'];
        $connection->query("insert into knjiga (naziv, godina, ukupno, dostupno, izdavacID) values ('$naziv',$godina,$ukupno,$dostupno,$izdavacID)");
        $kid = $connection->insert_id;
        if ($kid && !empty($_POST['autori'])) {
            foreach ((array)$_POST['autori'] as $aid) {
                $aid = (int)$aid;
                $connection->query("insert into knjigaautor (knjigaID, autorID) values ($kid,$aid)");
            }
        }
        logActivity("Dodata knjiga: $naziv (ID $kid, primeraka: $ukupno)");
        $msg = 'Knjiga dodata.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'edit_knjiga') {
        $id = (int)$_POST['id'];
        $naziv = $connection->real_escape_string(trim($_POST['naziv']));
        $godina = (int)$_POST['godina'];
        $ukupno = (int)$_POST['ukupno'];
        $dostupno = (int)$_POST['dostupno'];
        $izdavacID = (int)$_POST['izdavacID'];
        $connection->query("update knjiga set naziv='$naziv', godina=$godina, ukupno=$ukupno, dostupno=$dostupno, izdavacID=$izdavacID where id=$id");
        $connection->query("delete from knjigaautor where knjigaID=$id");
        if (!empty($_POST['autori'])) {
            foreach ((array)$_POST['autori'] as $aid) {
                $aid = (int)$aid;
                $connection->query("insert into knjigaautor (knjigaID, autorID) values ($id,$aid)");
            }
        }
        logActivity("Izmenjena knjiga ID $id: $naziv (ukupno: $ukupno, dostupno: $dostupno)");
        $msg = 'Knjiga izmenjena.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'del_knjiga') {
        $id = (int)$_POST['id'];
        $nazivRes = $connection->query("select naziv from knjiga where id=$id");
        $nazivRow = $nazivRes ? $nazivRes->fetch_assoc() : null;
        $naziv = $nazivRow ? $nazivRow['naziv'] : "ID $id";
        $connection->query("delete from knjigaautor where knjigaID=$id");
        $connection->query("delete from knjiga where id=$id");
        logActivity("Obrisana knjiga: $naziv (ID $id)");
        $msg = 'Knjiga obrisana.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'add_autor') {
        $ime = $connection->real_escape_string(trim($_POST['ime']));
        $prezime = $connection->real_escape_string(trim($_POST['prezime']));
        $connection->query("insert into autor (ime, prezime) values ('$ime','$prezime')");
        $aid = $connection->insert_id;
        logActivity("Dodat autor: $ime $prezime (ID $aid)");
        $msg = 'Autor dodat.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'edit_autor') {
        $id = (int)$_POST['id'];
        $ime = $connection->real_escape_string(trim($_POST['ime']));
        $prezime = $connection->real_escape_string(trim($_POST['prezime']));
        $connection->query("update autor set ime='$ime', prezime='$prezime' where id=$id");
        logActivity("Izmenjen autor ID $id: $ime $prezime");
        $msg = 'Autor izmenjen.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'del_autor') {
        $id = (int)$_POST['id'];
        $imeRes = $connection->query("select ime, prezime from autor where id=$id");
        $imeRow = $imeRes ? $imeRes->fetch_assoc() : null;
        $puno_ime = $imeRow ? $imeRow['ime'] . ' ' . $imeRow['prezime'] : "ID $id";
        $connection->query("delete from knjigaautor where autorID=$id");
        $connection->query("delete from autor where id=$id");
        logActivity("Obrisan autor: $puno_ime (ID $id)");
        $msg = 'Autor obrisan.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'add_zajam') {
        $korisnikID = (int)$_POST['korisnikID'];
        $knjigaID = (int)$_POST['knjigaID'];
        $datumUz = $connection->real_escape_string($_POST['datumUzimanja']);
        $rokVr = $connection->real_escape_string($_POST['rokVracanja']);
        $connection->query("insert into zajam (korisnikID, knjigaID, datumUzimanja, rokVracanja) values ($korisnikID,$knjigaID,'$datumUz','$rokVr')");
        $connection->query("update knjiga set dostupno = dostupno - 1 where id=$knjigaID and dostupno > 0");
        $zid = $connection->insert_id;
        logActivity("Kreiran zajam ID $zid: korisnik ID $korisnikID, knjiga ID $knjigaID, rok vraćanja $rokVr");
        $msg = 'Zajam kreiran.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'return_zajam') {
        $id = (int)$_POST['id'];
        $res = $connection->query("select knjigaID from zajam where id=$id and datumVracanja is null");
        if ($res && $row = $res->fetch_assoc()) {
            $kid = $row['knjigaID'];
            $connection->query("update zajam set datumVracanja=curdate() where id=$id");
            $connection->query("update knjiga set dostupno = dostupno + 1 where id=$kid");
            logActivity("Vraćena knjiga za zajam ID $id (knjiga ID $kid)");
        } else {
            logActivity("Pokušaj vraćanja zajma ID $id neuspešan (zajam ne postoji ili je već vraćen)");
        }
        $msg = 'Knjiga vracena.';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'del_zajam') {
        $id = (int)$_POST['id'];
        $res = $connection->query("select knjigaID, datumVracanja from zajam where id=$id");
        if ($res && $row = $res->fetch_assoc()) {
            if (!$row['datumVracanja']) {
                $connection->query("update knjiga set dostupno = dostupno + 1 where id={$row['knjigaID']}");
            }
        }
        $connection->query("delete from zajam where id=$id");
        logActivity("Obrisan zajam ID $id");
        $msg = 'Zajam obrisan.';
    }

    $tab = $_POST['active_tab'] ?? 'dashboard';
    header("Location: admin.php?msg=" . urlencode($msg) . "&tab=" . urlencode($tab));
    exit();
}

$res = $connection->query("select count(*) as total from korisnik");
$stats['korisnici'] = $res->fetch_assoc()['total'];

$res = $connection->query("select count(*) as total from knjiga");
$stats['knjige'] = $res->fetch_assoc()['total'];

$res = $connection->query("select count(*) as total from autor");
$stats['autori'] = $res->fetch_assoc()['total'];

$res = $connection->query("select count(*) as total from zajam where datumVracanja is null");
$stats['aktivni_zajmovi'] = $res->fetch_assoc()['total'];

$res = $connection->query("select count(*) as total from zajam where datumVracanja is null and rokVracanja < curdate()");
$stats['kasnjenja'] = $res->fetch_assoc()['total'];

$izdavaci_res = $connection->query("select id, naziv from izdavac order by naziv asc");
$autori_all = $connection->query("select id, ime, prezime from autor order by prezime asc");
$korisnici_all = $connection->query("select id, ime, prezime from korisnik order by prezime asc");
$knjige_all = $connection->query("select id, naziv, dostupno from knjiga order by naziv asc");

$flash = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';
$activeTab = isset($_GET['tab']) ? htmlspecialchars($_GET['tab']) : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="./style/admin.css">
    <script src="admin.js" defer></script>
    <title>Admin Panel</title>
</head>
<body>

<div class="hero">
    <h1>Biblioteka Katalog</h1>
    <div class="hero-right">
        <span>Admin: <?= htmlspecialchars($_SESSION['ime'] . ' ' . $_SESSION['prezime']) ?></span>
        <a href="logout.php" class="logout-btn">Log out</a>
    </div>
</div>


<div class="tabs">



    <div class="tab <?= $activeTab==='dashboard' ? 'active':'' ?>" onclick="showSection('dashboard', this)">Dashboard</div>
    <div class="tab <?= $activeTab==='korisnici' ? 'active':'' ?>" onclick="showSection('korisnici', this)">Korisnici</div>
    <div class="tab <?= $activeTab==='knjige' ? 'active':'' ?>" onclick="showSection('knjige', this)">Knjige</div>
    <div class="tab <?= $activeTab==='autori' ? 'active':'' ?>" onclick="showSection('autori', this)">Autori</div>
    <div class="tab <?= $activeTab==='zajmovi' ? 'active':'' ?>" onclick="showSection('zajmovi', this)">Zajmovi</div>
    

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="exportKnjige.php" target="_blank" class="tab">Izvestaj</a>
    <?php endif; ?>


</div>


<div class="main">

<?php if ($flash): ?>
    <div class="flash"><?= $flash ?></div>
<?php endif; ?>

<div id="dashboard" class="section <?= $activeTab==='dashboard'?'active':'' ?>">

    <div class="section-title">Poslednji zajmovi</div>
    <div class="panel">
        <div class="panel-header"><h3>Nedavna aktivnost</h3></div>
        <table>
            <thead>
                <tr>
                    <th>Korisnik</th>
                    <th>Knjiga</th>
                    <th>Datum uzimanja</th>
                    <th>Rok vraćanja</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $zajmovi = $connection->query("
                select z.*, k.ime, k.prezime, kn.naziv from zajam z
                join korisnik k on z.korisnikID = k.id
                join knjiga kn on z.knjigaID = kn.id
                order by z.datumUzimanja desc limit 10
            ");

            
            if ($zajmovi && $zajmovi->num_rows > 0):
                while ($z = $zajmovi->fetch_assoc()):
                    $today = new DateTime();
                    $rok   = new DateTime($z['rokVracanja']);
                    if ($z['datumVracanja']) { $s = 'returned'; $l = 'Vraćeno'; }
                    elseif ($today > $rok) { $s = 'late'; $l = 'Kasni'; }
                    else { $s = 'active'; $l = 'Aktivan'; }
            
            ?>
            <tr>
                <td><?= htmlspecialchars($z['ime'].' '.$z['prezime']) ?></td>
                <td><?= htmlspecialchars($z['naziv']) ?></td>
                <td><?= date('d.m.Y', strtotime($z['datumUzimanja'])) ?></td>
                <td><?= date('d.m.Y', strtotime($z['rokVracanja'])) ?></td>
                <td><span class="badge <?= $s ?>"><?= $l ?></span></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" class="empty">Nema zajmova</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="korisnici" class="section <?= $activeTab==='korisnici'?'active':'' ?>">
    <div class="section-title">Korisnici</div>
    <div class="panel">
        <div class="panel-header">
            <h3>Svi korisnici</h3>
            <div style="display:flex;gap:10px;align-items:center;">
                <input class="search-input" type="text" placeholder="Pretraži…" oninput="filterTable(this, 'tbl-korisnici')">
                <button class="btn btn-success" onclick="openModal('modal-add-korisnik')">Dodaj korisnika</button>
            </div>
        </div>
        <table id="tbl-korisnici">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ime i prezime</th>
                    <th>Email</th>
                    <th>Telefon</th>
                    <th>Username</th>
                    <th>Rola</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>


            <?php
                if ($_SESSION['role'] === 'menadzer') {
                    $sviK = $connection->query("
                        select k.*, n.username, n.role from korisnik k
                        left join nalog n on n.korisnikID = k.id
                        where n.role = 'user'
                        order by k.id desc
                    ");
                } else {
                    $sviK = $connection->query("
                        select k.*, n.username, n.role from korisnik k
                        left join nalog n on n.korisnikID = k.id
                        order by k.id desc
                    ");
                }
                if ($sviK && $sviK->num_rows > 0):
                    while ($k = $sviK->fetch_assoc()):
                        $kj = htmlspecialchars(json_encode($k), ENT_QUOTES);
                ?>


            <tr>
                <td><?= $k['id'] ?></td>
                <td><?= htmlspecialchars($k['ime'].' '.$k['prezime']) ?></td>
                <td><?= htmlspecialchars($k['email'] ?? '—') ?></td>
                <td><?= htmlspecialchars($k['telefon'] ?? '—') ?></td>
                <td><?= htmlspecialchars($k['username'] ?? '—') ?></td>
                <td>
                    <?php if ($k['role']): ?>
                        <span class="badge <?= $k['role'] ?>"><?= $k['role'] ?></span>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
                <td>
                    <div class="tbl-actions">
                        <button class="btn btn-warning btn-sm" onclick='openEditKorisnik(<?= $kj ?>)'>Change</button>
                        <button class="btn btn-danger btn-sm"  onclick="openDelKorisnik(<?= $k['id'] ?>, '<?= htmlspecialchars($k['ime'].' '.$k['prezime'], ENT_QUOTES) ?>')">Delete</button>
                    </div>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="7" class="empty">Nema korisnika</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="knjige" class="section <?= $activeTab==='knjige'?'active':'' ?>">
    <div class="section-title">Knjige</div>
    <div class="panel">
        <div class="panel-header">
            <h3>Katalog knjiga</h3>
            <div style="display:flex;gap:10px;align-items:center;">
                <input class="search-input" type="text" placeholder="Pretraži…" oninput="filterTable(this, 'tbl-knjige')">
                <button class="btn btn-success" onclick="openModal('modal-add-knjiga')">Dodaj Knjigu</button>
            </div>
        </div>
        <table id="tbl-knjige">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Naziv</th>
                    <th>Autori</th>
                    <th>Izdavac</th>
                    <th>Godina</th>
                    <th>Dostupno</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sveKn = $connection->query("
                select kn.*, i.naziv as izdavac,
                       group_concat(concat(a.ime,' ',a.prezime) separator ', ') as autori,
                       group_concat(ka.autorID) as autorIDs
                from knjiga kn
                left join izdavac i on kn.izdavacID = i.id
                left join knjigaautor ka on kn.id = ka.knjigaID
                left join autor a on ka.autorID = a.id
                group by kn.id
                order by kn.id desc
            ");
            if ($sveKn && $sveKn->num_rows > 0):
                while ($kn = $sveKn->fetch_assoc()):
                    $kjn = htmlspecialchars(json_encode($kn), ENT_QUOTES);
            ?>
            <tr>
                <td><?= $kn['id'] ?></td>
                <td><?= htmlspecialchars($kn['naziv']) ?></td>
                <td><?= htmlspecialchars($kn['autori'] ?? '—') ?></td>
                <td><?= htmlspecialchars($kn['izdavac'] ?? '—') ?></td>
                <td><?= $kn['godina'] ?? '—' ?></td>
                <td><?= $kn['dostupno'] ?> / <?= $kn['ukupno'] ?></td>
                <td>
                    <div class="tbl-actions">
                        <button class="btn btn-warning btn-sm" onclick='openEditKnjiga(<?= $kjn ?>)'>Change</button>
                        <button class="btn btn-danger btn-sm"  onclick="openDelKnjiga(<?= $kn['id'] ?>, '<?= htmlspecialchars($kn['naziv'], ENT_QUOTES) ?>')">Delete</button>
                    </div>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="7" class="empty">Nema knjiga</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="autori" class="section <?= $activeTab==='autori'?'active':'' ?>">
    <div class="section-title">Autori</div>
    <div class="panel">
        <div class="panel-header">
            <h3>Svi autori</h3>
            <div style="display:flex;gap:10px;align-items:center;">
                <input class="search-input" type="text" placeholder="Pretraži…" oninput="filterTable(this, 'tbl-autori')">
                <button class="btn btn-success" onclick="openModal('modal-add-autor')">Dodaj autora</button>
            </div>
        </div>
        <table id="tbl-autori">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ime i prezime</th>
                    <th>Broj knjiga</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sviA = $connection->query("
                select a.*, count(ka.knjigaID) as broj_knjiga from autor a
                left join knjigaautor ka on a.id = ka.autorID
                group by a.id
                order by a.prezime asc
            ");
            
            if ($sviA && $sviA->num_rows > 0):
                while ($a = $sviA->fetch_assoc()):
                    $aj = htmlspecialchars(json_encode($a), ENT_QUOTES);
            
            ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['ime'].' '.$a['prezime']) ?></td>
                <td><?= $a['broj_knjiga'] ?></td>
                <td>
                    <div class="tbl-actions">
                        <button class="btn btn-warning btn-sm" onclick='openEditAutor(<?= $aj ?>)'>Change</button>
                        <button class="btn btn-danger btn-sm"  onclick="openDelAutor(<?= $a['id'] ?>, '<?= htmlspecialchars($a['ime'].' '.$a['prezime'], ENT_QUOTES) ?>')">Delete</button>
                    </div>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="4" class="empty">Nema autora</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<div id="zajmovi" class="section <?= $activeTab==='zajmovi'?'active':'' ?>">
    <div class="section-title">Zajmovi</div>
    <div class="panel">
        <div class="panel-header">
            <h3>Svi zajmovi</h3>
        
            <div style="display:flex;gap:10px;align-items:center;">
                <input class="search-input" type="text" placeholder="Pretraži…" oninput="filterTable(this, 'tbl-zajmovi')">
                <button class="btn btn-success" onclick="openModal('modal-add-zajam')">Novi zajam</button>
            </div>
        </div>
        <table id="tbl-zajmovi">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Korisnik</th>
                    <th>Knjiga</th>
                    <th>Datum uzimanja</th>
                    <th>Rok vraćanja</th>
                    <th>Datum vraćanja</th>
                    <th>Status</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $sviZ = $connection->query("
                select z.*, k.ime, k.prezime, kn.naziv from zajam z
                join korisnik k on z.korisnikID = k.id
                join knjiga kn on z.knjigaID = kn.id
                order by z.id desc
            ");

            
            if ($sviZ && $sviZ->num_rows > 0):
                while ($z = $sviZ->fetch_assoc()):
                    $today = new DateTime();
                    $rok   = new DateTime($z['rokVracanja']);
                    if ($z['datumVracanja']) { $s = 'returned'; $l = 'Vraćeno'; }
                    elseif ($today > $rok) { $s = 'late'; $l = 'Kasni'; }
                    else { $s = 'active'; $l = 'Aktivan'; }
           
            ?>
            <tr>
                <td><?= $z['id'] ?></td>
                <td><?= htmlspecialchars($z['ime'].' '.$z['prezime']) ?></td>
                <td><?= htmlspecialchars($z['naziv']) ?></td>
                <td><?= date('d.m.Y', strtotime($z['datumUzimanja'])) ?></td>
                <td><?= date('d.m.Y', strtotime($z['rokVracanja'])) ?></td>
                <td><?= $z['datumVracanja'] ? date('d.m.Y', strtotime($z['datumVracanja'])) : '—' ?></td>
                <td><span class="badge <?= $s ?>"><?= $l ?></span></td>
                <td>
                    <div class="tbl-actions">
                        <?php if (!$z['datumVracanja']): ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="return_zajam">
                            <input type="hidden" name="id" value="<?= $z['id'] ?>">
                            <input type="hidden" name="active_tab" value="zajmovi">
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Oznaciti kao vraceno?')">Returned</button>
                        </form>
                        <?php endif; ?>
                        <button class="btn btn-danger btn-sm" onclick="openDelZajam(<?= $z['id'] ?>)">Delete</button>
                    </div>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="8" class="empty">Nema zajmova</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>


<?php
$izdavaci_html = '';
if ($izdavaci_res) {
    $izdavaci_res->data_seek(0);
    while ($i = $izdavaci_res->fetch_assoc()) {
        $izdavaci_html .= "<option value=\"{$i['id']}\">" . htmlspecialchars($i['naziv']) . "</option>";
    }
}

$autori_opts_html = '';
if ($autori_all) {
    $autori_all->data_seek(0);
    while ($a = $autori_all->fetch_assoc()) {
        $autori_opts_html .= "<option value=\"{$a['id']}\">" . htmlspecialchars($a['ime'].' '.$a['prezime']) . "</option>";
    }
}

$korisnici_opts_html = '';
if ($korisnici_all) {
    $korisnici_all->data_seek(0);
    while ($k = $korisnici_all->fetch_assoc()) {
        $korisnici_opts_html .= "<option value=\"{$k['id']}\">" . htmlspecialchars($k['ime'].' '.$k['prezime']) . "</option>";
    }
}

$knjige_opts_html = '';
if ($knjige_all) {
    $knjige_all->data_seek(0);
    while ($kn = $knjige_all->fetch_assoc()) {
        $dis = $kn['dostupno'] < 1 ? ' (nedostupno)' : '';
        $knjige_opts_html .= "<option value=\"{$kn['id']}\"" . ($kn['dostupno'] < 1 ? ' disabled' : '') . ">" . htmlspecialchars($kn['naziv']) . "$dis</option>";
    }
}
?>


<div class="modal-overlay" id="modal-add-korisnik">
    <div class="modal">
        <div class="modal-header">
            <h3>Dodaj korisnika</h3>
            <button class="modal-close" onclick="closeModal('modal-add-korisnik')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add_korisnik">
            <input type="hidden" name="active_tab" value="korisnici">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group"><label>Ime</label><input type="text" name="ime" required></div>
                    <div class="form-group"><label>Prezime</label><input type="text" name="prezime" required></div>
                </div>
                <div class="form-group"><label>Email</label><input type="email" name="email"></div>
                <div class="form-group"><label>Telefon</label><input type="text" name="telefon"></div>
                <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
                <div class="form-group"><label>Lozinka</label><input type="password" name="lozinka" required></div>
                <div class="form-group">
                    <label>Rola</label>
                    <select name="role">
                        <option value="user">user</option>
                        <option value="admin">admin</option>
                        <option value="menadzer">menadzer</option>
                    </select>
                </div>
            </div>
            <div class="action-bar">
                <button type="button" class="btn btn-primary" style="margin-right:8px;" onclick="closeModal('modal-add-korisnik')">Otkaži</button>
                <button type="submit" class="btn btn-success">Sacuvaj</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-edit-korisnik">
    <div class="modal">
        <div class="modal-header">
            <h3>Izmeni korisnika</h3>
            <button class="modal-close" onclick="closeModal('modal-edit-korisnik')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit_korisnik">
            <input type="hidden" name="active_tab" value="korisnici">
            <input type="hidden" name="id" id="edit-k-id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group"><label>Ime</label><input type="text" name="ime" id="edit-k-ime" required></div>
                    <div class="form-group"><label>Prezime</label><input type="text" name="prezime" id="edit-k-prezime" required></div>
                </div>
                <div class="form-group"><label>Email</label><input type="email" name="email" id="edit-k-email"></div>
                <div class="form-group"><label>Telefon</label><input type="text" name="telefon" id="edit-k-telefon"></div>
                <div class="form-group">
                    <label>Rola</label>
                    <select name="role" id="edit-k-role">
                        <option value="user">user</option>
                        <option value="admin">admin</option>
                        <option value="menadzer">menadzer</option>
                    </select>
                </div>
                <div class="form-group"><label>Nova lozinka (ostaviti prazno = bez promene)</label><input type="password" name="lozinka"></div>
            </div>
            <div class="action-bar">
                <button type="button" class="btn btn-primary" style="margin-right:8px;" onclick="closeModal('modal-edit-korisnik')">Otkaži</button>
                <button type="submit" class="btn btn-success">Sacuvaj izmene</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-del-korisnik">
    <div class="modal">
        <div class="modal-header">
            <h3>Brisanje korisnika</h3>
            <button class="modal-close" onclick="closeModal('modal-del-korisnik')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="del_korisnik">
            <input type="hidden" name="active_tab" value="korisnici">
            <input type="hidden" name="id" id="del-k-id">
            <div class="modal-body">
                <div class="confirm-del">
                    <p>Obrisati korisnika <strong id="del-k-name"></strong>?<br><small>Ova akcija je nepovratna.</small></p>
                    <div class="btn-row">
                        <button type="button" class="btn btn-primary" onclick="closeModal('modal-del-korisnik')">Otkaži</button>
                        <button type="submit" class="btn btn-danger">Da, obriši</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-add-knjiga">
    <div class="modal">
        <div class="modal-header">
            <h3>Dodaj knjigu</h3>
            <button class="modal-close" onclick="closeModal('modal-add-knjiga')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add_knjiga">
            <input type="hidden" name="active_tab" value="knjige">
            <div class="modal-body">
                <div class="form-group"><label>Naziv</label><input type="text" name="naziv" required></div>
                <div class="form-row">
                    <div class="form-group"><label>Godina</label><input type="number" name="godina" min="1000" max="<?= date('Y') ?>"></div>
                    <div class="form-group"><label>Ukupno primeraka</label><input type="number" name="ukupno" min="1" value="1" required></div>
                </div>
                <div class="form-group">
                    <label>Izdavac</label>
                    <select name="izdavacID">
                        <option value="0">— bez izdavaca —</option>
                        <?= $izdavaci_html ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Autori (Ctrl+klik za više)</label>
                    <select name="autori[]" multiple><?= $autori_opts_html ?></select>
                </div>
            </div>
            <div class="action-bar">
                <button type="button" class="btn btn-primary" style="margin-right:8px;" onclick="closeModal('modal-add-knjiga')">Otkaži</button>
                <button type="submit" class="btn btn-success">Sacuvaj</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-edit-knjiga">
    <div class="modal">
        <div class="modal-header">
            <h3>Izmeni knjigu</h3>
            <button class="modal-close" onclick="closeModal('modal-edit-knjiga')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit_knjiga">
            <input type="hidden" name="active_tab" value="knjige">
            <input type="hidden" name="id" id="edit-kn-id">
            <div class="modal-body">
                <div class="form-group"><label>Naziv</label><input type="text" name="naziv" id="edit-kn-naziv" required></div>
                <div class="form-row">
                    <div class="form-group"><label>Godina</label><input type="number" name="godina" id="edit-kn-godina"></div>
                    <div class="form-group"><label>Ukupno primeraka</label><input type="number" name="ukupno" id="edit-kn-ukupno" min="1" required></div>
                </div>
                <div class="form-group"><label>Dostupno</label><input type="number" name="dostupno" id="edit-kn-dostupno" min="0"></div>
                <div class="form-group">
                    <label>Izdavac</label>
                    <select name="izdavacID" id="edit-kn-izdavacID">
                        <option value="0">— bez izdavaca —</option>
                        <?= $izdavaci_html ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Autori (Ctrl+klik za više)</label>
                    <select name="autori[]" id="edit-kn-autori" multiple><?= $autori_opts_html ?></select>
                </div>
            </div>
            <div class="action-bar">
                <button type="button" class="btn btn-primary" style="margin-right:8px;" onclick="closeModal('modal-edit-knjiga')">Otkaži</button>
                <button type="submit" class="btn btn-success">Sacuvaj izmene</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-del-knjiga">
    <div class="modal">
        <div class="modal-header">
            <h3>Brisanje knjige</h3>
            <button class="modal-close" onclick="closeModal('modal-del-knjiga')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="del_knjiga">
            <input type="hidden" name="active_tab" value="knjige">
            <input type="hidden" name="id" id="del-kn-id">
            <div class="modal-body">
                <div class="confirm-del">
                    <p>Obrisati knjigu <strong id="del-kn-name"></strong>?<br><small>Ova akcija je nepovratna.</small></p>
                    <div class="btn-row">
                        <button type="button" class="btn btn-primary" onclick="closeModal('modal-del-knjiga')">Otkaži</button>
                        <button type="submit" class="btn btn-danger">Da, obriši</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-add-autor">
    <div class="modal">
        <div class="modal-header">
            <h3>Dodaj autora</h3>
            <button class="modal-close" onclick="closeModal('modal-add-autor')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add_autor">
            <input type="hidden" name="active_tab" value="autori">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group"><label>Ime</label><input type="text" name="ime" required></div>
                    <div class="form-group"><label>Prezime</label><input type="text" name="prezime" required></div>
                </div>
            </div>
            <div class="action-bar">
                <button type="button" class="btn btn-primary" style="margin-right:8px;" onclick="closeModal('modal-add-autor')">Otkaži</button>
                <button type="submit" class="btn btn-success">Sacuvaj</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-edit-autor">
    <div class="modal">
        <div class="modal-header">
            <h3>Izmeni autora</h3>
            <button class="modal-close" onclick="closeModal('modal-edit-autor')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit_autor">
            <input type="hidden" name="active_tab" value="autori">
            <input type="hidden" name="id" id="edit-a-id">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group"><label>Ime</label><input type="text" name="ime" id="edit-a-ime" required></div>
                    <div class="form-group"><label>Prezime</label><input type="text" name="prezime" id="edit-a-prezime" required></div>
                </div>
            </div>
            <div class="action-bar">
                <button type="button" class="btn btn-primary" style="margin-right:8px;" onclick="closeModal('modal-edit-autor')">Otkaži</button>
                <button type="submit" class="btn btn-success">Sacuvaj izmene</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-del-autor">
    <div class="modal">
        <div class="modal-header">
            <h3>Brisanje autora</h3>
            <button class="modal-close" onclick="closeModal('modal-del-autor')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="del_autor">
            <input type="hidden" name="active_tab" value="autori">
            <input type="hidden" name="id" id="del-a-id">
            <div class="modal-body">
                <div class="confirm-del">
                    <p>Obrisati autora <strong id="del-a-name"></strong>?<br><small>Ova akcija je nepovratna.</small></p>
                    <div class="btn-row">
                        <button type="button" class="btn btn-primary" onclick="closeModal('modal-del-autor')">Otkaži</button>
                        <button type="submit" class="btn btn-danger">Da, obriši</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-add-zajam">
    <div class="modal">
        <div class="modal-header">
            <h3>Novi zajam</h3>
            <button class="modal-close" onclick="closeModal('modal-add-zajam')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add_zajam">
            <input type="hidden" name="active_tab" value="zajmovi">
            <div class="modal-body">
                <div class="form-group">
                    <label>Korisnik</label>
                    <select name="korisnikID" required><?= $korisnici_opts_html ?></select>
                </div>
                <div class="form-group">
                    <label>Knjiga (samo dostupne)</label>
                    <select name="knjigaID" required><?= $knjige_opts_html ?></select>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Datum uzimanja</label><input type="date" name="datumUzimanja" value="<?= date('Y-m-d') ?>" required readonly></div>
                    <div class="form-group"><label>Rok vraćanja</label><input type="date" name="rokVracanja" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required readonly></div>
                </div>
            </div>
            <div class="action-bar">
                <button type="button" class="btn btn-primary" style="margin-right:8px;" onclick="closeModal('modal-add-zajam')">Otkaži</button>
                <button type="submit" class="btn btn-success">Kreiraj zajam</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="modal-del-zajam">
    <div class="modal">
        <div class="modal-header">
            <h3>Brisanje zajma</h3>
            <button class="modal-close" onclick="closeModal('modal-del-zajam')">×</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="del_zajam">
            <input type="hidden" name="active_tab" value="zajmovi">
            <input type="hidden" name="id" id="del-z-id">
            <div class="modal-body">
                <div class="confirm-del">
                    <p>Obrisati zajam #<strong id="del-z-name"></strong>?<br><small>Ako knjiga nije vraćena, dostupnost ce biti povećana.</small></p>
                    <div class="btn-row">
                        <button type="button" class="btn btn-primary" onclick="closeModal('modal-del-zajam')">Otkazi</button>
                        <button type="submit" class="btn btn-danger">Da, obrisi</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<footer>
    <h1>Biblioteka Katalog &copy;</h1>
</footer>

</body>
</html>