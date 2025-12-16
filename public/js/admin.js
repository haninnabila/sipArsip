// NOTIFICATION
document.querySelectorAll('.auto-dismiss').forEach(alert => {
    const duration = alert.dataset.duration ? parseInt(alert.dataset.duration) : 4000;

    setTimeout(() => {
        alert.classList.add('fade-out');
        alert.addEventListener('animationend', () => {
            if (alert.parentNode) {
                alert.parentNode.removeChild(alert);
            }
        });

        setTimeout(() => {
            if (alert.parentNode) {
                alert.parentNode.removeChild(alert);
            }
        }, duration + 500);

    }, duration);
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
    this.value = formatRupiah(this.value, 'Rp ');
});

document.getElementById('formUpTup')?.addEventListener('submit', function (e) {
    const input = document.getElementById('inputRupiah');
    if (input) {
        input.value = input.value.replace(/\D/g, '');
    }
});

// FILTERING
let filterCriteria = {
    tahun: '',
    sd: new Set(),
    ppk: new Set(),
    kegiatan: ''
};

let isFiltering = false;
let totalAllData = 0; // Store total semua data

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

// TANGGAL
document.getElementById('filterTanggal')?.addEventListener('change', function () {
    if (this.value) {
        const selectedDate = new Date(this.value);
        filterCriteria.tahun = selectedDate.getFullYear().toString();
    } else {
        filterCriteria.tahun = '';
    }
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

    // Reset input date picker
    const filterTanggal = document.getElementById('filterTanggal');
    if (filterTanggal) filterTanggal.value = '';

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

function renderTable() {
    const query = document.getElementById('tableSearch')?.value.toLowerCase().trim() || '';
    
    const adaFilter = filterCriteria.tahun || filterCriteria.sd.size > 0 || 
                      filterCriteria.ppk.size > 0 || filterCriteria.kegiatan || query !== '';
    isFiltering = adaFilter;

    const paginationEl = document.querySelector('.pagination-modern');
    if (paginationEl) {
        paginationEl.style.display = isFiltering ? 'none' : 'block';
    }
    
    let visible = 0;
    let rowsToShow = [];

    if (isFiltering) {
        // Hide pagination rows
        document.querySelectorAll('.pagination-row').forEach(row => {
            row.style.display = 'none';
        });

        document.querySelectorAll('.all-data-row').forEach(row => {
            const cells = row.cells;
            const sd = cells[1].textContent.trim();
            const ppk = cells[2].textContent.trim();
            const tglSpj = cells[7].textContent.trim();
            const tahun = tglSpj ? new Date(tglSpj).getFullYear().toString() : ''; // pastikan string
            const kegiatan = cells[10].textContent.trim();
            const text = row.textContent.toLowerCase();

            const matchSearch = text.includes(query);
            const matchTahun = !filterCriteria.tahun || tahun === filterCriteria.tahun;
            const matchSD = filterCriteria.sd.size === 0 || [...filterCriteria.sd].includes(sd);
            const matchPPK = filterCriteria.ppk.size === 0 || [...filterCriteria.ppk].includes(ppk);
            const matchKegiatan = !filterCriteria.kegiatan || kegiatan === filterCriteria.kegiatan;

            if (matchSearch && matchTahun && matchSD && matchPPK && matchKegiatan) {
                row.style.display = '';
                visible++;
                rowsToShow.push(row);
            } else {
                row.style.display = 'none';
            }
        });

        rowsToShow.forEach((row, index) => {
            row.cells[0].textContent = (index + 1) + '.';
        });
        
    } else {
        document.querySelectorAll('.pagination-row').forEach(row => {
            row.style.display = '';
        });
        
        document.querySelectorAll('.all-data-row').forEach(row => {
            row.style.display = 'none';
        });
    }

    const noData = visible === 0 && isFiltering;
    
    document.getElementById('noDataRow').classList.toggle('d-none', !noData);
    
    // Update search info
    const searchInfo = document.getElementById('searchInfo');
    if (searchInfo) {
        if (noData) {
            searchInfo.textContent = 'Tidak ditemukan';
        } else if (isFiltering) {
            searchInfo.textContent = `Hasil: ${visible} SPJ`;
        } else {
            searchInfo.textContent = `Total: ${totalAllData} SPJ`;
        }
    }
}

// TABLE SEARCH
document.getElementById('tableSearch')?.addEventListener('keyup', renderTable);

// INITIALIZE - Store total semua data
function initTable() {
    totalAllData = document.querySelectorAll('.all-data-row').length;
    
    updateFilterButton();
    renderTable();
}

initTable();