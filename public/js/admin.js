// JS FORM TAMBAH – TETAP SAMA
const openBtn = document.getElementById('openAddForm');
const overlay = document.getElementById('addFormOverlay');
const closeBtns = document.querySelectorAll('#closeForm, #closeFormBottom');

openBtn?.addEventListener('click', () => {
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
});

closeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        overlay.classList.remove('show');
        document.body.style.overflow = 'auto';
    });
});

overlay?.addEventListener('click', (e) => {
    if (e.target === overlay) {
        overlay.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
});

// FORMAT RUPIAH
function formatRupiah(angka, prefix = "Rp ") {
    let number_string = angka.replace(/[^,\d]/g, "").toString(),
        split = number_string.split(","),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        let separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
    }
    rupiah = split[1] !== undefined ? rupiah + "," + split[1] : rupiah;
    return prefix + rupiah;
}

document.getElementById('inputRupiah')?.addEventListener('keyup', function () {
    this.value = formatRupiah(this.value);
});

document.getElementById('formTambah')?.addEventListener('submit', function () {
    const input = document.getElementById('inputRupiah');
    if (input) input.value = input.value.replace(/\D/g, '');
});

// FILTER STATE
let filterCriteria = {
    tahun: '',
    sd: new Set(),
    ppk: new Set(),
    kegiatan: ''
};

// Badge tombol Filter
function updateFilterButton() {
    const total = (filterCriteria.tahun ? 1 : 0) + filterCriteria.sd.size + filterCriteria.ppk.size + (filterCriteria.kegiatan ? 1 : 0);
    const btn = document.querySelector('[data-bs-target="#filterModal"]');
    if (total === 0) {
        btn.innerHTML = `<i class="fas fa-filter"></i> Filter`;
    } else {
        btn.innerHTML = `<i class="fas fa-filter"></i> Filter <span class="badge bg-light text-dark ms-2">${total}</span>`;
    }
}

// TAHUN
document.getElementById('filterTahun')?.addEventListener('change', function () {
    filterCriteria.tahun = this.value;
    updateFilterButton();
});

// SD & PPK
document.querySelectorAll('.sd-btn, .ppk-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const val = btn.dataset.value;
        const isSD = btn.classList.contains('sd-btn');
        const set = isSD ? filterCriteria.sd : filterCriteria.ppk;

        if (set.has(val)) {
            set.delete(val);
            btn.classList.remove('active');
            btn.innerHTML = `<i class="fa-solid fa-plus me-1"></i> ${val}`;
        } else {
            set.add(val);
            btn.classList.add('active');
            btn.innerHTML = `<i class="fa-solid fa-check me-1"></i> ${val}`;
        }
        updateFilterButton();
    });
});

// KEGIATAN
document.getElementById('filterKegiatan')?.addEventListener('change', function () {
    filterCriteria.kegiatan = this.value;
    updateFilterButton();
});

// HAPUS FILTER
document.getElementById('clearAllFilters')?.addEventListener('click', () => {
    filterCriteria = { tahun: '', sd: new Set(), ppk: new Set(), kegiatan: '' };

    document.getElementById('filterTahun').value = '';
    document.getElementById('filterKegiatan').value = '';
    document.querySelectorAll('.pill-btn-modern').forEach(b => {
        b.classList.remove('active');
        const val = b.dataset.value;
        b.innerHTML = `<i class="fa-solid fa-plus me-1"></i> ${val}`;
    });

    updateFilterButton();
    renderTable();
});

// TERAPKAN FILTER
document.getElementById('applyFilterKegiatan')?.addEventListener('click', renderTable);

// RENDER TABEL + FILTERING
function renderTable() {
    const query = document.getElementById('tableSearch')?.value.toLowerCase().trim() || '';
    let visible = 0;

    document.querySelectorAll('#tableBody tr:not(#noDataRow)').forEach(row => {
        const cells = row.cells;
        const sd = cells[1].textContent.trim();
        const ppk = cells[2].textContent.trim();
        const tglSpj = cells[7].textContent.trim();
        const tahun = tglSpj ? new Date(tglSpj).getFullYear() : '';
        const kegiatan = cells[10].textContent.trim();
        const text = row.textContent.toLowerCase();

        const matchSearch = text.includes(query);
        const matchTahun = !filterCriteria.tahun || tahun == filterCriteria.tahun;
        const matchSD = filterCriteria.sd.size === 0 || [...filterCriteria.sd].includes(sd);
        const matchPPK = filterCriteria.ppk.size === 0 || [...filterCriteria.ppk].includes(ppk);
        const matchKegiatan = !filterCriteria.kegiatan || kegiatan === filterCriteria.kegiatan;

        if (matchSearch && matchTahun && matchSD && matchPPK && matchKegiatan) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    const adaFilter = filterCriteria.tahun || filterCriteria.sd.size > 0 || filterCriteria.ppk.size > 0 || filterCriteria.kegiatan;
    const noData = visible === 0 && (query !== '' || adaFilter);

    document.getElementById('noDataRow').classList.toggle('d-none', !noData);
    document.getElementById('searchInfo').textContent = noData ? 'Tidak ditemukan' : `Total: ${visible} SPJ`;
}

document.getElementById('tableSearch')?.addEventListener('keyup', renderTable);

updateFilterButton();
renderTable();