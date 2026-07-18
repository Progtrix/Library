function showSection(id, el) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    el.classList.add('active');
}

function filterTable(input, tableId) {
    const q = input.value.toLowerCase();
    document.querySelectorAll('#' + tableId + ' tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

function openModal(id) {
    document.getElementById(id).classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) closeModal(this.id);
    });
});

function openEditKorisnik(k) {
    document.getElementById('edit-k-id').value = k.id;
    document.getElementById('edit-k-ime').value = k.ime;
    document.getElementById('edit-k-prezime').value = k.prezime;
    document.getElementById('edit-k-email').value = k.email || '';
    document.getElementById('edit-k-telefon').value = k.telefon || '';
    document.getElementById('edit-k-role').value = k.role || 'user';
    openModal('modal-edit-korisnik');
}

function openDelKorisnik(id, name) {
    document.getElementById('del-k-id').value = id;
    document.getElementById('del-k-name').textContent = name;
    openModal('modal-del-korisnik');
}

function openEditKnjiga(kn) {
    document.getElementById('edit-kn-id').value = kn.id;
    document.getElementById('edit-kn-naziv').value = kn.naziv;
    document.getElementById('edit-kn-godina').value = kn.godina || '';
    document.getElementById('edit-kn-ukupno').value = kn.ukupno;
    document.getElementById('edit-kn-dostupno').value = kn.dostupno;
    document.getElementById('edit-kn-izdavacID').value = kn.izdavacID || 0;

    const autSel = document.getElementById('edit-kn-autori');
    const ids = kn.autorIDs ? kn.autorIDs.split(',').map(x => x.trim()) : [];
    Array.from(autSel.options).forEach(opt => {
        opt.selected = ids.includes(opt.value);
    });

    openModal('modal-edit-knjiga');
}

function openDelKnjiga(id, name) {
    document.getElementById('del-kn-id').value = id;
    document.getElementById('del-kn-name').textContent = name;
    openModal('modal-del-knjiga');
}

function openEditAutor(a) {
    document.getElementById('edit-a-id').value = a.id;
    document.getElementById('edit-a-ime').value = a.ime;
    document.getElementById('edit-a-prezime').value = a.prezime;
    openModal('modal-edit-autor');
}

function openDelAutor(id, name) {
    document.getElementById('del-a-id').value = id;
    document.getElementById('del-a-name').textContent = name;
    openModal('modal-del-autor');
}

function openDelZajam(id) {
    document.getElementById('del-z-id').value = id;
    document.getElementById('del-z-name').textContent = id;
    openModal('modal-del-zajam');
}