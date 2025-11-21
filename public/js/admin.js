// JS FORM TAMBAH
const openBtn = document.getElementById('openAddForm');
const overlay = document.getElementById('addFormOverlay');
const closeBtns = document.querySelectorAll('#closeForm, #closeFormBottom');

openBtn.addEventListener('click', () => {
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
});

closeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        overlay.classList.remove('show');
        document.body.style.overflow = 'auto';
    });
});

// FORM MENUTUP SAAT KLIK DI LUAR FORM
overlay.addEventListener('click', (e) => {
    if (e.target === overlay) {
        overlay.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
});

// FORMAT JUMLAH RUPIAH
function formatRupiah(angka, prefix = "Rp ") {
    let number_string = angka.replace(/[^,\d]/g, "").toString(),
        split = number_string.split(","),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
    }

    rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
    return prefix + rupiah;
}

// FORMAT SAAT INPUT JUMLAH
document.getElementById('inputRupiah')?.addEventListener('keyup', function (e) {
    this.value = formatRupiah(this.value);
});

// SUBMIT FORM MENGHAPUS FORMAT RUPIAH
document.getElementById('formTambah')?.addEventListener('submit', function (e) {
    let input = document.getElementById('inputRupiah');
    if (input) {
        input.value = input.value.replace(/\D/g, ''); // cuma angka
    }
});

// SEARCH FIELD & FILTER KEGIATAN
const checkAll = document.getElementById('checkAllKegiatan');
const checkboxes = document.querySelectorAll('.kegiatan-checkbox');
let selectedKegiatans = new Set();

// Jumlah data yang terpilih pada filter
function updateFilterButton() {
    const count = selectedKegiatans.size;
    const btn = document.querySelector('[data-bs-target="#filterModal"]');
    const icon = btn.querySelector('i');

    if (count === 0) {
        btn.innerHTML = `<i class="fas fa-filter"></i> Filter`;
    } else {
        btn.innerHTML = `<i class="fas fa-filter"></i> Filter <span class="badge bg-light text-dark ms-2">${count}</span>`;
    }
}

// CHECKBOX ALL ITEMS
checkAll.addEventListener('change', function () {
    checkboxes.forEach(cb => {
        cb.checked = this.checked;
        if (this.checked) selectedKegiatans.add(cb.value);
        else selectedKegiatans.delete(cb.value);
    });
    updateFilterButton();
});

// CHECKBOX INDIVIDUAL ITEM
checkboxes.forEach(cb => {
    cb.addEventListener('change', function () {
        if (this.checked) selectedKegiatans.add(this.value);
        else selectedKegiatans.delete(this.value);

        // Update Check All state
        const allChecked = checkboxes.length === selectedKegiatans.size;
        const someChecked = selectedKegiatans.size > 0;
        checkAll.checked = allChecked;
        checkAll.indeterminate = someChecked && !allChecked;

        updateFilterButton();
    });
});

// APPLY FILTER
document.getElementById('applyFilterKegiatan').addEventListener('click', () => {
    renderTable();
});

// ITEM TETAP TERPILIH SAAT MODAL DITUTUP
document.querySelector('#filterModal').addEventListener('hidden.bs.modal', function () {
    // Kalo mau reset waktu tutup modal tanpa apply, uncomment baris dibawah
    // selectedKegiatans.clear(); updateFilterButton(); renderTable();
});

// FUNGSI RENDER TABEL BERDASARKAN SEARCH & FILTER
function renderTable() {
    const query = document.getElementById('tableSearch').value.toLowerCase().trim();
    let visible = 0;

    document.querySelectorAll('#tableBody tr:not(#noDataRow)').forEach(row => {
        const text = row.textContent.toLowerCase();
        const kegiatan = row.cells[10].textContent.trim();

        const matchSearch = text.includes(query);
        const matchFilter = selectedKegiatans.size === 0 || selectedKegiatans.has(kegiatan);

        if (matchSearch && matchFilter) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    // TAMPIL BARIS "TIDAK DITEMUKAN"
    const noData = visible === 0 && (query !== '' || selectedKegiatans.size > 0);
    document.getElementById('noDataRow').classList.toggle('d-none', !noData);

    document.getElementById('searchInfo').textContent = noData
        ? 'Tidak ditemukan'
        : `Tersedia: ${visible} SPJ`;
}

// EVENT LISTENER SEARCH
document.getElementById('tableSearch').addEventListener('keyup', renderTable);

// INISIALISASI AWAL
updateFilterButton();
renderTable();