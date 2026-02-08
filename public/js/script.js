// ==== NOTIFIKASI =====
document.querySelectorAll('.auto-dismiss').forEach(alert => {
    const duration = alert.dataset.duration ? parseInt(alert.dataset.duration) : 4000;
    setTimeout(() => {
        alert.classList.add('fade-out');
        alert.addEventListener('animationend', () => {
            if (alert.parentNode) alert.parentNode.removeChild(alert);
        });
        setTimeout(() => {
            if (alert.parentNode) alert.parentNode.removeChild(alert);
        }, duration + 500);
    }, duration);
});

// ==== MODAL TAMBAH, EDIT, DAN HAPUS ARSIP (UP/TUP, LS, & KKP) =====
// SET MODE TAMBAH - UNIVERSAL UNTUK SEMUA HALAMAN ARSIP
function setTambahMode() {
    console.log('=== setTambahMode called for page:', currentPage);
    
    // Update modal title berdasarkan halaman
    const modalTitles = {
        'uptup': 'Tambah Data UP/TUP',
        'ls': 'Tambah Data LS Bendahara',
        'kkp': 'Tambah Data KKP'
    };
    
    const formActions = {
        'uptup': '/admin/up_tup/store',
        'ls': '/admin/ls/store',
        'kkp': '/admin/kkp/store'
    };
    
    document.getElementById('modalTitle').textContent = modalTitles[currentPage] || 'Tambah Data';
    document.getElementById('modalIcon').className = 'fas fa-plus-circle me-2';
    document.getElementById('formUpTup').action = formActions[currentPage] || '/admin/up_tup/store';
    document.getElementById('upTupId').value = '';
    
    // Reset form fields - UNIVERSAL
    const fields = [
        'id_sd', 'id_ppk', 'id_kegiatan', 'id_drpp',
        'bln_realisasi', 'cara_bayar', 'no_spj', 'tgl_spj',
        'akun', 'penerima', 'uraian', 'inputRupiah', 'file_path'
    ];
    
    fields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) field.value = '';
    });
    
    // File handling
    const fileRequired = document.getElementById('fileRequired');
    const filePath = document.getElementById('file_path');
    const currentFile = document.getElementById('currentFile');
    
    if (fileRequired) fileRequired.style.display = 'none';
    if (filePath) filePath.required = false;
    if (currentFile) currentFile.style.display = 'none';

    // Reset SEMUA dropdown yang ada
    console.log('Resetting dropdowns...');
    
    if (sdDropdown) {
        sdDropdown.reset();
        console.log('✅ SD dropdown reset');
    }
    
    if (ppkDropdown) {
        ppkDropdown.reset();
        console.log('✅ PPK dropdown reset');
    }
    
    if (kegiatanDropdown) {
        kegiatanDropdown.reset();
        console.log('✅ Kegiatan dropdown reset');
    }
    
    // DRPP hanya di UP/TUP
    if (currentPage === 'uptup' && drppDropdown) {
        drppDropdown.reset();
        console.log('✅ DRPP dropdown reset');
    }
    
    console.log('✅ All dropdowns reset for Tambah mode');
}

// SET MODE EDIT - UNTUK SEMUA HALAMAN ARSIP (UP/TUP, LS, & KKP)
function setEditMode(id) {
    console.log('=== setEditMode called for page:', currentPage, 'ID:', id);
    
    // Update modal title berdasarkan halaman
    const modalTitles = {
        'uptup': 'Edit Data UP/TUP',
        'ls': 'Edit Data LS Bendahara',
        'kkp': 'Edit Data KKP'
    };
    
    const formActions = {
        'uptup': `/admin/up_tup/update/${id}`,
        'ls': `/admin/ls/update/${id}`,
        'kkp': `/admin/kkp/update/${id}`
    };
    
    const apiEndpoints = {
        'uptup': `/admin/up_tup/getEdit/${id}`,
        'ls': `/admin/ls/getEdit/${id}`,
        'kkp': `/admin/kkp/getEdit/${id}`
    };
    
    document.getElementById('modalTitle').textContent = modalTitles[currentPage] || 'Edit Data';
    document.getElementById('modalIcon').className = 'fas fa-edit me-2';
    document.getElementById('formUpTup').action = formActions[currentPage] || `/admin/up_tup/update/${id}`;
    document.getElementById('upTupId').value = id;
    
    // File optional untuk edit
    const fileRequired = document.getElementById('fileRequired');
    const filePath = document.getElementById('file_path');
    
    if (fileRequired) fileRequired.style.display = 'none';
    if (filePath) filePath.required = false;
    
    // Fetch data dari API
    fetch(apiEndpoints[currentPage] || `/admin/up_tup/getEdit/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('Data tidak ditemukan!');
                return;
            }
            
            console.log('Data loaded:', data);
            
            // Set native select values - UNIVERSAL
            const selectFields = ['id_sd', 'id_ppk', 'id_kegiatan'];
            
            // DRPP untuk UP/TUP
            if (currentPage === 'uptup') {
                selectFields.push('id_drpp');
            }
            
            selectFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field && data[fieldId]) {
                    field.value = data[fieldId];
                }
            });
            
            // Set text fields
            const textFields = [
                'bln_realisasi', 'cara_bayar', 'no_spj', 'tgl_spj',
                'akun', 'penerima', 'uraian'
            ];
            
            textFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field && data[fieldId] !== undefined) {
                    field.value = data[fieldId];
                }
            });
            
            // Format jumlah ke Rupiah
            const inputRupiah = document.getElementById('inputRupiah');
            if (inputRupiah && data.jumlah) {
                const jumlah = parseInt(data.jumlah);
                inputRupiah.value = formatRupiah(jumlah.toString(), 'Rp ');
            }
            
            // Menampilkan file terakhir
            const currentFileName = document.getElementById('currentFileName');
            const currentFileDiv = document.getElementById('currentFile');
            if (data.file_path && currentFileName && currentFileDiv) {
                const fileName = data.file_path.split('/').pop();
                currentFileName.textContent = fileName;
                currentFileDiv.style.display = 'block';
            }
            
            // Update dropdown displays dengan delay
            setTimeout(() => {
                if (sdDropdown && data.id_sd) {
                    sdDropdown.setValue(data.id_sd);
                    console.log('✅ SD dropdown value set');
                }
                
                if (ppkDropdown && data.id_ppk) {
                    ppkDropdown.setValue(data.id_ppk);
                    console.log('✅ PPK dropdown value set');
                }
                
                if (kegiatanDropdown && data.id_kegiatan) {
                    kegiatanDropdown.setValue(data.id_kegiatan);
                    console.log('✅ Kegiatan dropdown value set');
                }
                
                // DRPP untuk UP/TUP
                if (currentPage === 'uptup' && drppDropdown && data.id_drpp) {
                    drppDropdown.setValue(data.id_drpp);
                    console.log('✅ DRPP dropdown value set');
                }
            }, 100);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengambil data!');
        });
}

// SET DELETE LINK - UNTUK SEMUA HALAMAN ARSIP (UP/TUP, LS, & KKP)
function setDeleteLink(url) {
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    if (confirmBtn) {
        confirmBtn.href = url;
    }
}


// ==== MODAL TAMBAH, EDIT, DAN HAPUS SETUP (ORDNER, DRPP, SUMBER DANA, PPK, PEGAWAI, DAN KEGIATAN) =====
// Deteksi halaman setup
function getCurrentSetupPage() {
    const path = window.location.pathname.toLowerCase();
    
    if (path.includes('/ordner')) return 'ordner';
    if (path.includes('/drpp')) return 'drpp';
    if (path.includes('/sd')) return 'sd';
    if (path.includes('/ppk')) return 'ppk';
    if (path.includes('/pegawai')) return 'pegawai';
    if (path.includes('/kegiatan')) return 'kegiatan';
    
    return null;
}

const currentSetupPage = getCurrentSetupPage();

// Config setiap halaman setup
const setupPageConfig = {
    'ordner': {
        modalTitle: {
            add: 'Tambah Data Ordner',
            edit: 'Edit Data Ordner'
        },
        formId: 'formOrdner',
        formAction: {
            add: '/admin/ordner/store',
            edit: '/admin/ordner/update/'
        },
        fields: ['tahun', 'ordner', 'id_drpp', 'id_up']
    },
    'drpp': {
        modalTitle: {
            add: 'Tambah Data DRPP',
            edit: 'Edit Data DRPP'
        },
        formId: 'formDrpp',
        formAction: {
            add: '/admin/drpp/store',
            edit: '/admin/drpp/update/'
        },
        fields: ['no_drpp', 'jml_lampiran']
    },
    'sd': {
        modalTitle: {
            add: 'Tambah Data Sumber Dana',
            edit: 'Edit Data Sumber Dana'
        },
        formId: 'formSd',
        formAction: {
            add: '/admin/sd/store',
            edit: '/admin/sd/update/'
        },
        fields: ['kd_sd', 'keterangan']
    },
    'ppk': {
        modalTitle: {
            add: 'Tambah Data PPK',
            edit: 'Edit Data PPK'
        },
        formId: 'formPpk',
        formAction: {
            add: '/admin/ppk/store',
            edit: '/admin/ppk/update/'
        },
        fields: ['kd_ppk', 'keterangan']
    },
    'pegawai': {
        modalTitle: {
            add: 'Tambah Data Pegawai',
            edit: 'Edit Data Pegawai'
        },
        formId: 'formPegawai',
        formAction: {
            add: '/admin/pegawai/store',
            edit: '/admin/pegawai/update/'
        },
        fields: ['nip', 'nama']
    },
    'kegiatan': {
        modalTitle: {
            add: 'Tambah Data Kegiatan',
            edit: 'Edit Data Kegiatan'
        },
        formId: 'formKegiatan',
        formAction: {
            add: '/admin/kegiatan/store',
            edit: '/admin/kegiatan/update/'
        },
        fields: ['kegiatan']
    }
};

// SET MODE TAMBAH - UNTUK SEMUA HALAMAN SETUP
function setTambahModeSetup() {
    if (!currentSetupPage || !setupPageConfig[currentSetupPage]) return;
    
    const config = setupPageConfig[currentSetupPage];
    
    console.log(`=== setTambahModeSetup for: ${currentSetupPage}`);
    
    // Update modal
    document.getElementById('modalTitle').textContent = config.modalTitle.add;
    document.getElementById('modalIcon').className = 'fas fa-plus-circle me-2';
    document.getElementById(config.formId).action = config.formAction.add;
    
    // Reset ID field (ada di semua form)
    const idField = document.querySelector('input[name="id"]');
    if (idField) idField.value = '';
    
    // Reset semua fields
    config.fields.forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field) field.value = '';
    });

    // Special handling untuk Ordner (tambah option SPJ yang sedang dipakai)
    if (currentSetupPage === 'ordner') {
        removeCurrentSpjOption();
    }
    
    console.log('✅ Tambah mode setup ready');
}

// SET MODE EDIT - UNTUK SEMUA HALAMAN SETUP
function setEditModeSetup(id, ...fieldValues) {
    if (!currentSetupPage || !setupPageConfig[currentSetupPage]) return;
    
    const config = setupPageConfig[currentSetupPage];
    
    console.log(`=== setEditModeSetup for: ${currentSetupPage}, ID: ${id}`);
    
    // Update modal
    document.getElementById('modalTitle').textContent = config.modalTitle.edit;
    document.getElementById('modalIcon').className = 'fas fa-edit me-2';
    document.getElementById(config.formId).action = config.formAction.edit + id;
    
    // Set ID
    const idField = document.querySelector('input[name="id"]');
    if (idField) idField.value = id;
    
    // Set field values
    config.fields.forEach((fieldName, index) => {
        const field = document.getElementById(fieldName);
        if (field && fieldValues[index] !== undefined) {
            field.value = fieldValues[index];
        }
    });
    
    // Special handling untuk Ordner
    if (currentSetupPage === 'ordner') {
        // bersihkan state lama
        removeCurrentSpjOption();

        // fieldValues untuk ordner: [tahun, ordner, id_drpp, id_up, no_spj]
        const id_up = fieldValues[3];
        const no_spj = fieldValues[4];
        
        console.log('Ordner edit - id_up:', id_up, 'no_spj:', no_spj);
        
        // Jika id_up ada, set value dropdown
        if (id_up) {
            // Jika no_spj tersedia, tampilkan label "(Sedang Digunakan)"
            if (no_spj) {
                addCurrentSpjOption(id_up, no_spj);
            }
            
            // Set value dropdown setelah dibersihkan / ditambah option
            setTimeout(() => {
                const selectSpj = document.getElementById('id_up');
                if (selectSpj) {
                    selectSpj.value = id_up;
                    console.log('✅ SPJ dropdown value set to:', id_up);
                }
            }, 50);
        }
    }
    
    console.log('✅ Edit mode setup ready');
}

// Tambah option SPJ yang sedang dipakai (khusus Ordner)
function addCurrentSpjOption(id_up, no_spj) {
    const selectSpj = document.getElementById('id_up');
    if (!selectSpj) {
        console.error('Dropdown id_up tidak ditemukan!');
        return;
    }

    // Membersihkan state lama
    removeCurrentSpjOption();
    
    // Cek apakah option sudah ada
    const existingOption = selectSpj.querySelector(`option[value="${id_up}"]`);
    
    if (existingOption) {
        // option sudah ada di list -> ubah text sementara
        if (!existingOption.hasAttribute('data-original-text')) {
            existingOption.setAttribute('data-original-text', existingOption.textContent);
        }
        existingOption.textContent = `${no_spj} (Sedang Digunakan)`;
        existingOption.setAttribute('data-current', 'true');
        console.log('✅ Marked existing SPJ as current:', no_spj);
        return;
    }

    // jika option belum ada, buat option temp
    const newOption = document.createElement('option');
    newOption.value = id_up;
    newOption.textContent = `${no_spj} (Sedang Digunakan)`;
    newOption.setAttribute('data-current', 'true');
    newOption.setAttribute('data-temp', 'true');

    // taruh setelah placeholder
    if (selectSpj.options.length > 1) {
        selectSpj.insertBefore(newOption, selectSpj.options[1]);
    } else {
        selectSpj.appendChild(newOption);
    }

    console.log('✅ Added temp current SPJ option:', no_spj);
}

// Hapus option SPJ yang sedang dipakai (khusus Ordner)
function removeCurrentSpjOption() {
    const selectSpj = document.getElementById('id_up');
    if (!selectSpj) return;

    // Hapus option temp yang kita buat
    selectSpj.querySelectorAll('option[data-current="true"][data-temp="true"]').forEach(opt => opt.remove());

    // Mengembalikan text option asli yang pernah kita ubah
    selectSpj.querySelectorAll('option[data-current="true"][data-original-text]').forEach(opt => {
        opt.textContent = opt.getAttribute('data-original-text');
        opt.removeAttribute('data-original-text');
        opt.removeAttribute('data-current');
    });

    console.log('✅ Cleared current SPJ option(s)');
}


// SET DELETE LINK - UNTUK SEMUA HALAMAN SETUP
function setDeleteLinkSetup(url) {
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    if (confirmBtn) {
        confirmBtn.href = url;
    }
}

console.log('✅ Universal Setup script loaded');


// ==== FORMAT RUPIAH =====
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
    if (input) input.value = input.value.replace(/\D/g, '');
});

// Deteksi halaman
function getCurrentPage() {
    const path = window.location.pathname.toLowerCase();
    const titleElement = document.querySelector('h1.heading');
    const title = titleElement ? titleElement.textContent.trim() : '';

    if (path.includes('/up_tup') || title === 'UP/TUP') {
        return 'uptup';
    } else if (path.includes('/ls') || title === 'LS Bendahara') {
        return 'ls';
    } else if (path.includes('/kkp') || title === 'KKP') {
        return 'kkp';
    } else if (path.includes('/ordner') || title === 'Ordner') {
        return 'ordner';
    }
    return 'unknown';
}

const currentPage = getCurrentPage();

let selectedKegiatans = new Set();
let allKegiatanOptions = [];

// Dropdown multi-select kegiatan
function initMultiSelectKegiatan() {
    const container = document.getElementById('multiSelectKegiatanContainer');
    if (!container) {
        return;
    }

    const originalSelect = document.getElementById('filterKegiatan');
    if (!originalSelect) return;

    allKegiatanOptions = Array.from(originalSelect.options)
        .filter(opt => opt.value !== '')
        .map(opt => ({
            value: opt.value,
            text: opt.textContent.trim()
        }));

    setupMultiSelectEvents();
    renderSelectedPills();
    renderDropdownOptions();
}

function setupMultiSelectEvents() {
    const toggle = document.getElementById('multiSelectToggle');
    const dropdown = document.getElementById('multiSelectDropdown');
    const searchInput = document.getElementById('multiSelectSearch');
    const clearBtn = document.getElementById('clearKegiatanSelection');
    const clearSearchBtn = document.getElementById('clearSearchBtn');

    toggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('show');
        if (dropdown.classList.contains('show')) {
            searchInput.focus();
        }
    });

    document.addEventListener('click', (e) => {
        if (!toggle?.contains(e.target) && !dropdown?.contains(e.target)) {
            dropdown?.classList.remove('show');
        }
    });

    searchInput?.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        renderDropdownOptions(query);
        toggleClearSearchBtn(query.length > 0);
    });

    clearBtn?.addEventListener('click', () => {
        selectedKegiatans.clear();
        renderSelectedPills();
        renderDropdownOptions();
        updateFilterButton();
    });

    clearSearchBtn?.addEventListener('click', () => {
        searchInput.value = '';
        renderDropdownOptions();
        toggleClearSearchBtn(false);
        searchInput.focus();
    });
}

function toggleClearSearchBtn(show) {
    const clearBtn = document.getElementById('clearSearchBtn');
    if (clearBtn) {
        clearBtn.style.display = show ? 'block' : 'none';
    }
}

function renderSelectedPills() {
    const container = document.getElementById('selectedKegiatanPills');
    if (!container) return;

    container.innerHTML = '';

    if (selectedKegiatans.size === 0) {
        container.innerHTML = '<span class="text-muted">-- Pilih Kegiatan --</span>';
        return;
    }

    const selectedArray = Array.from(selectedKegiatans);
    const displayCount = Math.min(3, selectedKegiatans.size);

    for (let i = 0; i < displayCount; i++) {
        const value = selectedArray[i];
        const option = allKegiatanOptions.find(opt => opt.value === value);
        if (!option) continue;

        const pill = document.createElement('div');
        pill.className = 'kegiatan-pill';
        pill.innerHTML = `
            <span class="kegiatan-pill-text">${option.text}</span>
            <button type="button" class="kegiatan-pill-remove" data-value="${value}">
                <i class="fas fa-times"></i>
            </button>
        `;

        pill.querySelector('.kegiatan-pill-remove').addEventListener('click', (e) => {
            e.stopPropagation();
            selectedKegiatans.delete(value);
            renderSelectedPills();
            renderDropdownOptions();
            updateFilterButton();
        });

        container.appendChild(pill);
    }

    if (selectedKegiatans.size > 3) {
        const remaining = selectedKegiatans.size - 3;
        const extraPill = document.createElement('div');
        extraPill.className = 'kegiatan-pill';
        extraPill.innerHTML = `<span class="kegiatan-pill-text">& ${remaining} lainnya</span>`;
        container.appendChild(extraPill);
    }
}

function renderDropdownOptions(searchQuery = '') {
    const container = document.getElementById('multiSelectOptions');
    if (!container) return;

    container.innerHTML = '';

    const filtered = allKegiatanOptions.filter(opt => 
        opt.text.toLowerCase().includes(searchQuery)
    );

    if (filtered.length === 0) {
        container.innerHTML = '<div class="multi-select-no-result">Tidak ada hasil</div>';
        return;
    }

    filtered.forEach(option => {
        const isSelected = selectedKegiatans.has(option.value);
        const item = document.createElement('div');
        item.className = `multi-select-option ${isSelected ? 'selected' : ''}`;
        item.innerHTML = `
            <div class="custom-checkbox ${isSelected ? 'checked' : ''}">
                <i class="fas fa-check"></i>
            </div>
            <span class="multi-select-option-text">${option.text}</span>
        `;

        item.addEventListener('click', () => {
            if (selectedKegiatans.has(option.value)) {
                selectedKegiatans.delete(option.value);
            } else {
                selectedKegiatans.add(option.value);
            }
            renderSelectedPills();
            renderDropdownOptions(searchQuery);
            updateFilterButton();
        });

        container.appendChild(item);
    });
}

// ==== FILTER =====
let filterCriteria = {
    tanggal: '',
    sd: new Set(),
    ppk: new Set(),
    kegiatan: new Set()
};

let isFiltering = false;
let totalAllData = 0;

function updateFilterButton() {
    const total = (filterCriteria.tanggal ? 1 : 0) +
                  filterCriteria.sd.size + 
                  filterCriteria.ppk.size + 
                  selectedKegiatans.size;

    const btn = document.querySelector('[data-bs-target="#filterModal"]');
    if (!btn) return;

    if (total === 0) {
        btn.innerHTML = `<i class="fas fa-filter"></i> Filter`;
    } else {
        btn.innerHTML = `<i class="fas fa-filter"></i> Filter <span class="badge bg-light text-dark ms-2">${total}</span>`;
    }
}

document.getElementById('filterTanggal')?.addEventListener('change', function () {
    if (this.value) {
        filterCriteria.tanggal = this.value;
    } else {
        filterCriteria.tanggal = '';
    }
    updateFilterButton();
});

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

document.getElementById('clearAllFilters')?.addEventListener('click', () => {
    filterCriteria = { 
        tanggal: '',
        sd: new Set(), 
        ppk: new Set(), 
        kegiatan: new Set() 
    };

    // Clear input tanggal
    const filterTanggal = document.getElementById('filterTanggal');
    if (filterTanggal) filterTanggal.value = '';
    
    // Clear kegiatan terpilih
    selectedKegiatans.clear();
    renderSelectedPills();
    renderDropdownOptions();

    // Reset semua button SD & PPK
    document.querySelectorAll('.pill-btn-modern').forEach(b => {
        b.classList.remove('active');
        b.innerHTML = `<i class="fa-solid fa-plus me-1"></i> ${b.dataset.value}`;
    });

    // Update badge & render table
    updateFilterButton();
    renderTable();
});

document.getElementById('applyFilterKegiatan')?.addEventListener('click', () => {
    filterCriteria.kegiatan = new Set(selectedKegiatans);
    renderTable();
});

function renderTable() {
    const query = document.getElementById('tableSearch')?.value.toLowerCase().trim() || '';
    
    const adaFilter = filterCriteria.tanggal ||
                      filterCriteria.sd.size > 0 || 
                      filterCriteria.ppk.size > 0 || 
                      filterCriteria.kegiatan.size > 0 || 
                      query !== '';
    isFiltering = adaFilter;

    const paginationEl = document.querySelector('.pagination-modern');
    if (paginationEl) {
        paginationEl.style.display = isFiltering ? 'none' : 'block';
    }
    
    let visible = 0;
    let rowsToShow = [];

    if (isFiltering) {
        document.querySelectorAll('.pagination-row').forEach(row => row.style.display = 'none');

        document.querySelectorAll('.all-data-row').forEach(row => {
            const cells = row.cells;
            const sd = cells[1].textContent.trim();
            const ppk = cells[2].textContent.trim();
            const tglSpj = cells[7]?.textContent.trim() || cells[6]?.textContent.trim();

            let kegiatanIndex;
            if (currentPage === 'uptup') {
                kegiatanIndex = 10;
            } else if (currentPage === 'ls') {
                kegiatanIndex = 9;
            } else {
                kegiatanIndex = 10;
            }
            const kegiatan = cells[kegiatanIndex]?.textContent.trim() || '';

            const text = row.textContent.toLowerCase();

            const matchSearch = text.includes(query);
            
            let matchTanggal = true;
            if (filterCriteria.tanggal) {
                matchTanggal = tglSpj === filterCriteria.tanggal;
            }
            
            const matchSD = filterCriteria.sd.size === 0 || [...filterCriteria.sd].includes(sd);
            const matchPPK = filterCriteria.ppk.size === 0 || [...filterCriteria.ppk].includes(ppk);
            const matchKegiatan = filterCriteria.kegiatan.size === 0 || [...filterCriteria.kegiatan].includes(kegiatan);

            if (matchSearch && matchTanggal && matchSD && matchPPK && matchKegiatan) {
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
        document.querySelectorAll('.pagination-row').forEach(row => row.style.display = '');
        document.querySelectorAll('.all-data-row').forEach(row => row.style.display = 'none');
    }

    const noData = visible === 0 && isFiltering;
    document.getElementById('noDataRow')?.classList.toggle('d-none', !noData);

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

// ==== SEARCH (REAL TIME) =====
const tableSearchInput = document.getElementById('tableSearch');
const clearTableSearchBtn = document.getElementById('clearTableSearch');

function toggleClearTableSearchBtn(show) {
    if (clearTableSearchBtn) {
        clearTableSearchBtn.style.display = show ? 'block' : 'none';
    }
}

tableSearchInput?.addEventListener('keyup', function() {
    const query = this.value.trim();
    toggleClearTableSearchBtn(query.length > 0);
    renderTable();
});

clearTableSearchBtn?.addEventListener('click', () => {
    if (tableSearchInput) {
        tableSearchInput.value = '';
        toggleClearTableSearchBtn(false);
        renderTable();
        tableSearchInput.focus();
    }
});

// SIMPLE SEARCHABLE DROPDOWN
class SimpleSearchableDropdown {
    constructor(selectId, containerClass) {
        console.log(`Initializing dropdown for: ${selectId}`);
        this.select = document.getElementById(selectId);
        if (!this.select) {
            console.error(`Select element not found: ${selectId}`);
            return;
        }
        
        this.container = this.select.closest(`.${containerClass}`);
        if (!this.container) {
            console.error(`Container not found: ${containerClass}`);
            return;
        }
        
        this.init();
    }
    
    init() {
        this.select.style.display = 'none';
        this.createDropdown();
        this.loadOptions();
        this.setupEvents();
        this.updateDisplay();
        console.log('Dropdown initialized successfully');
    }
    
    createDropdown() {
        const wrapper = document.createElement('div');
        wrapper.className = 'simple-dropdown-wrapper';
        wrapper.innerHTML = `
            <div class="simple-dropdown-toggle">
                <span class="simple-dropdown-text"></span>
                <i class="fas fa-chevron-down simple-dropdown-icon"></i>
            </div>
            <div class="simple-dropdown-menu">
                <div class="simple-dropdown-search">
                    <input type="text" class="simple-dropdown-search-input" placeholder="Cari..." autocomplete="off">
                    <i class="fas fa-search simple-dropdown-search-icon"></i>
                </div>
                <div class="simple-dropdown-options"></div>
            </div>
        `;
        
        this.select.parentNode.insertBefore(wrapper, this.select);
        
        this.wrapper = wrapper;
        this.toggle = wrapper.querySelector('.simple-dropdown-toggle');
        this.displayText = wrapper.querySelector('.simple-dropdown-text');
        this.menu = wrapper.querySelector('.simple-dropdown-menu');
        this.searchInput = wrapper.querySelector('.simple-dropdown-search-input');
        this.optionsContainer = wrapper.querySelector('.simple-dropdown-options');
    }
    
    loadOptions() {
        this.options = Array.from(this.select.options)
            .filter(opt => opt.value !== '')
            .map(opt => ({
                value: opt.value,
                text: opt.textContent.trim()
            }));
        console.log(`Loaded ${this.options.length} options`);
    }
    
    setupEvents() {
        this.toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            this.toggleMenu();
        });
        
        document.addEventListener('click', (e) => {
            if (!this.wrapper.contains(e.target)) {
                this.closeMenu();
            }
        });
        
        this.searchInput.addEventListener('input', () => {
            this.filterOptions(this.searchInput.value);
        });
    }
    
    toggleMenu() {
        const isOpen = this.menu.classList.contains('show');
        if (isOpen) {
            this.closeMenu();
        } else {
            this.openMenu();
        }
    }
    
    openMenu() {
        this.menu.classList.add('show');
        this.toggle.classList.add('active');
        this.searchInput.value = '';
        this.filterOptions('');
        this.searchInput.focus();
    }
    
    closeMenu() {
        this.menu.classList.remove('show');
        this.toggle.classList.remove('active');
    }
    
    filterOptions(query) {
        const filtered = this.options.filter(opt => 
            opt.text.toLowerCase().includes(query.toLowerCase())
        );
        this.renderOptions(filtered);
    }
    
    renderOptions(options) {
        this.optionsContainer.innerHTML = '';
        
        if (options.length === 0) {
            this.optionsContainer.innerHTML = '<div class="simple-dropdown-no-result">Tidak ada hasil</div>';
            return;
        }
        
        const currentValue = this.select.value;
        
        options.forEach(option => {
            const item = document.createElement('div');
            item.className = 'simple-dropdown-option';
            if (option.value === currentValue) {
                item.classList.add('selected');
            }
            item.textContent = option.text;
            
            item.addEventListener('click', () => {
                this.selectOption(option);
            });
            
            this.optionsContainer.appendChild(item);
        });
    }
    
    selectOption(option) {
        this.select.value = option.value;
        this.displayText.textContent = option.text;
        this.displayText.classList.remove('placeholder');
        this.closeMenu();
        this.filterOptions('');
    }
    
    reset() {
        console.log('Resetting dropdown');
        this.select.value = '';
        this.updateDisplay();
    }
    
    updateDisplay() {
        const currentValue = this.select.value;
        
        if (!currentValue) {
            const placeholder = this.getPlaceholder();
            this.displayText.textContent = placeholder;
            this.displayText.classList.add('placeholder');
            console.log(`Set placeholder: ${placeholder}`);
        } else {
            const option = this.options.find(opt => opt.value === currentValue);
            if (option) {
                this.displayText.textContent = option.text;
                this.displayText.classList.remove('placeholder');
                console.log(`Set value: ${option.text}`);
            }
        }
    }
    
    getPlaceholder() {
        const firstOption = this.select.options[0];
        return firstOption ? firstOption.textContent : '-- Pilih --';
    }
    
    setValue(value) {
        console.log(`Setting value: ${value}`);
        this.select.value = value;
        this.updateDisplay();
        this.filterOptions('');
    }
}

// ==== GLOBAL VARIABLES DROPDOWN =====
let kegiatanDropdown, drppDropdown, sdDropdown, ppkDropdown;

// INISIALISASI DROPDOWN
function initSimpleSearchableDropdowns() {
    if (window.skipDropdownInit) {
        console.log('Dropdown init skipped for Ordner page');
        return;
    }
    
    console.log('=== Initializing Simple Searchable Dropdowns ===');
    console.log('Current page:', currentPage);
    
    setTimeout(() => {
        // Sumber Dana Dropdown - SEMUA HALAMAN
        if (document.getElementById('id_sd')) {
            console.log('Creating sumber dana dropdown...');
            sdDropdown = new SimpleSearchableDropdown('id_sd', 'sd-dropdown-wrapper');
        }
        
        // Kode PPK Dropdown - SEMUA HALAMAN
        if (document.getElementById('id_ppk')) {
            console.log('Creating ppk dropdown...');
            ppkDropdown = new SimpleSearchableDropdown('id_ppk', 'ppk-dropdown-wrapper');
        }
        
        // Kegiatan Dropdown - SEMUA HALAMAN
        if (document.getElementById('id_kegiatan')) {
            console.log('Creating kegiatan dropdown...');
            kegiatanDropdown = new SimpleSearchableDropdown('id_kegiatan', 'kegiatan-dropdown-wrapper');
        }
        
        // DRPP Dropdown - HANYA UP/TUP!
        if (currentPage === 'uptup') {
            if (document.getElementById('id_drpp')) {
                console.log('Creating drpp dropdown...');
                drppDropdown = new SimpleSearchableDropdown('id_drpp', 'drpp-dropdown-wrapper');
            } else {
                console.warn('DRPP element expected but not found!');
            }
        }
        
        console.log('Dropdown initialization complete');
        console.log('Page:', currentPage);
        console.log('sdDropdown:', sdDropdown ? '✅' : '❌');
        console.log('ppkDropdown:', ppkDropdown ? '✅' : '❌');
        console.log('kegiatanDropdown:', kegiatanDropdown ? '✅' : '❌');
        console.log('drppDropdown:', drppDropdown ? '✅' : '❌');
    }, 100);
}

// INISIALISASI TABEL
function initTable() {
    totalAllData = document.querySelectorAll('.all-data-row').length;
    updateFilterButton();
    renderTable();
}

// DOM LOADED - INISIALISASI SEMUA
document.addEventListener('DOMContentLoaded', () => {
    console.log('=== DOM Content Loaded ===');
    initTable();
    initMultiSelectKegiatan();
    initSimpleSearchableDropdowns();
});

console.log('Script loaded successfully');


// ==== FUNGSI USER MANAGEMENT ====
// SET MODE TAMBAH USER
function setTambahUser() {
    console.log('=== setTambahUser called');
    
    document.getElementById('modalTitle').textContent = 'Tambah User';
    document.getElementById('modalIcon').className = 'fas fa-plus-circle me-2';
    document.getElementById('formUser').action = '/admin/users/store';
    document.getElementById('userId').value = '';
    
    // Reset form
    document.getElementById('formUser').reset();
    document.getElementById('nama').value = '';
    document.getElementById('email').value = '';
    document.getElementById('password').value = '';
    document.getElementById('role').value = '';
    document.getElementById('status').value = 'aktif';
    
    // Show password field & make it required
    document.getElementById('passwordField').style.display = 'block';
    document.getElementById('password').required = true;
    document.getElementById('passwordRequired').style.display = 'inline';
    
    // Reset foto preview
    document.getElementById('fotoPreview').style.display = 'none';
    document.getElementById('fotoPreview').src = '';
    document.getElementById('fotoPlaceholder').style.display = 'flex';
    document.getElementById('foto_profil').value = '';
    
    console.log('✅ Tambah user mode set');
}

// SET MODE EDIT USER
function setEditUser(id) {
    console.log('=== setEditUser called for ID:', id);
    
    document.getElementById('modalTitle').textContent = 'Edit User';
    document.getElementById('modalIcon').className = 'fas fa-edit me-2';
    document.getElementById('formUser').action = '/admin/users/update/' + id;
    document.getElementById('userId').value = id;
    
    // Hide password field (tidak bisa edit password langsung)
    document.getElementById('passwordField').style.display = 'none';
    document.getElementById('password').required = false;
    
    // Fetch data user
    fetch(`/admin/users/getEdit/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert('User tidak ditemukan!');
                return;
            }
            
            console.log('Data loaded:', data);
            
            // Populate form
            document.getElementById('nama').value = data.nama;
            document.getElementById('email').value = data.email;
            document.getElementById('role').value = data.role;
            document.getElementById('status').value = data.status;
            
            // Show foto profil jika ada
            if (data.foto_profil) {
                document.getElementById('fotoPreview').src = '/' + data.foto_profil;
                document.getElementById('fotoPreview').style.display = 'block';
                document.getElementById('fotoPlaceholder').style.display = 'none';
            } else {
                document.getElementById('fotoPreview').style.display = 'none';
                document.getElementById('fotoPlaceholder').style.display = 'flex';
            }
            
            console.log('✅ Edit user data loaded');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengambil data user!');
        });
}

// RESET PASSWORD USER
function resetPassword(userId) {
    console.log('=== resetPassword called for ID:', userId);

    // Simpan userId di konfirmasi modal
    const confirmBtn = document.getElementById('confirmResetBtn');
    if (confirmBtn) {
        confirmBtn.dataset.userId = userId;
    }

    // Tampilkan modal konfirmasi
    const modal = new bootstrap.Modal(document.getElementById('resetPasswordConfirmModal'));
    modal.show();
}

// Event listener untuk tombol "Reset Password" di modal konfirmasi
document.getElementById('confirmResetBtn')?.addEventListener('click', function () {
    const userId = this.dataset.userId;
    
    // Tutup modal konfirmasi
    const confirmModal = bootstrap.Modal.getInstance(document.getElementById('resetPasswordConfirmModal'));
    confirmModal.hide();

    // Reset
    fetch(`/admin/users/resetPassword/${userId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Reset password response:', data);

        if (data.status === 'success') {
            // Tampilkan password baru di modal yang sudah ada
            document.getElementById('resetUserName').textContent = data.userName;
            document.getElementById('newPassword').value = data.newPassword;

            // Tampilkan modal password baru
            const successModal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
            successModal.show();

            console.log('✅ Password reset berhasil (manual)');
        } else {
            alert(data.message || 'Gagal mereset password!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mereset password!');
    });
});

// COPY PASSWORD
function copyPassword() {
    const passwordInput = document.getElementById('newPassword');
    passwordInput.select();
    passwordInput.setSelectionRange(0, 99999); // For mobile
    
    document.execCommand('copy');
    
    // Show feedback
    const copyBtn = event.target.closest('button');
    const originalHTML = copyBtn.innerHTML;
    copyBtn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
    copyBtn.classList.add('btn-success');
    copyBtn.classList.remove('btn-outline-secondary');
    
    setTimeout(() => {
        copyBtn.innerHTML = originalHTML;
        copyBtn.classList.remove('btn-success');
        copyBtn.classList.add('btn-outline-secondary');
    }, 2000);
    
    console.log('✅ Password copied to clipboard');
}

// TOGGLE STATUS USER (aktif <-> nonaktif)
function toggleUserStatus(userId) {
    console.log('=== toggleUserStatus called for ID:', userId);
    
    if (!confirm('Yakin ingin mengubah status user ini?')) {
        return;
    }
    
    fetch(`/admin/users/toggleStatus/${userId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Toggle status response:', data);
        
        if (data.status === 'success') {
            // Reload page untuk refresh tabel
            location.reload();
        } else {
            alert(data.message || 'Gagal mengubah status!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengubah status!');
    });
}

// SET DELETE USER
function setDeleteUser(url) {
    console.log('=== setDeleteUser called with URL:', url);
    document.getElementById('confirmDeleteBtn').href = url;
}

// PREVIEW FOTO PROFIL
function previewFoto(event) {
    const file = event.target.files[0];
    
    if (file) {
        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Tipe file tidak valid! Hanya JPG, PNG, GIF, WEBP yang diperbolehkan.');
            event.target.value = '';
            return;
        }
        
        // Validasi ukuran (max 2MB)
        if (file.size > 2048000) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            event.target.value = '';
            return;
        }
        
        // Preview foto
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('fotoPreview').src = e.target.result;
            document.getElementById('fotoPreview').style.display = 'block';
            document.getElementById('fotoPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(file);
        
        console.log('✅ Foto preview loaded');
    }
}

// LOAD ACTIVITY LOG (event listener untuk modal)
if (document.getElementById('activityLogModal')) {
    document.getElementById('activityLogModal').addEventListener('shown.bs.modal', function () {
        console.log('=== Loading activity log');
        
        fetch('/admin/users/activityLog', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Activity log data:', data);
            
            if (data.length === 0) {
                document.getElementById('activityLogContent').innerHTML = '<p class="text-center text-muted">Belum ada activity log</p>';
                return;
            }
            
            // Build table
            let html = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Admin</th>
                                <th>Aksi</th>
                                <th>Target User</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            data.forEach(log => {
                const actionBadge = {
                    'create': '<span class="badge bg-success">Create</span>',
                    'update': '<span class="badge bg-warning">Update</span>',
                    'delete': '<span class="badge bg-danger">Delete</span>',
                    'reset_password': '<span class="badge bg-info">Reset Password</span>',
                    'toggle_status': '<span class="badge bg-secondary">Toggle Status</span>'
                };
                
                html += `
                    <tr>
                        <td>${new Date(log.created_at).toLocaleString('id-ID')}</td>
                        <td>${log.admin_name || '-'}</td>
                        <td>${actionBadge[log.action] || log.action}</td>
                        <td>${log.target_user_name || '-'}</td>
                        <td>${log.description || '-'}</td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            document.getElementById('activityLogContent').innerHTML = html;
            console.log('✅ Activity log loaded');
        })
        .catch(error => {
            console.error('Error loading activity log:', error);
            document.getElementById('activityLogContent').innerHTML = '<p class="text-center text-danger">Gagal memuat activity log</p>';
        });
    });
}

// SEARCH USER (REAL-TIME) - hanya di halaman users
if (document.getElementById('tableSearch') && window.location.pathname.includes('/users')) {
    const userTableSearch = document.getElementById('tableSearch');
    const userClearSearch = document.getElementById('clearTableSearch');
    
    userTableSearch.addEventListener('keyup', function() {
        const query = this.value.toLowerCase().trim();
        
        // Show/hide clear button
        if (userClearSearch) {
            userClearSearch.style.display = query.length > 0 ? 'block' : 'none';
        }
        
        // Hide pagination saat search
        const paginationEl = document.querySelector('.pagination-modern');
        if (paginationEl) {
            paginationEl.style.display = query ? 'none' : 'block';
        }
        
        let visible = 0;
        
        if (query) {
            // Hide pagination rows, show all-data rows
            document.querySelectorAll('.pagination-row').forEach(row => row.style.display = 'none');
            
            document.querySelectorAll('.all-data-row').forEach((row, index) => {
                const text = row.textContent.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                    visible++;
                    // Update nomor urut
                    row.cells[0].textContent = (visible) + '.';
                } else {
                    row.style.display = 'none';
                }
            });
        } else {
            // Show pagination rows, hide all-data rows
            document.querySelectorAll('.pagination-row').forEach(row => row.style.display = '');
            document.querySelectorAll('.all-data-row').forEach(row => row.style.display = 'none');
            visible = document.querySelectorAll('.pagination-row').length;
        }
        
        // Update search info
        const searchInfo = document.getElementById('searchInfo');
        if (searchInfo) {
            if (visible === 0 && query) {
                searchInfo.textContent = 'Tidak ditemukan';
            } else if (query) {
                searchInfo.textContent = `Hasil: ${visible} users`;
            } else {
                const totalUsers = document.querySelectorAll('.all-data-row').length;
                searchInfo.textContent = `Total: ${totalUsers} users`;
            }
        }
        
        // Show/hide no data row
        const noDataRow = document.getElementById('noDataRow');
        if (noDataRow) {
            noDataRow.classList.toggle('d-none', visible > 0 || !query);
        }
    });
    
    // Clear search button
    if (userClearSearch) {
        userClearSearch.addEventListener('click', () => {
            userTableSearch.value = '';
            userTableSearch.dispatchEvent(new Event('keyup'));
            userTableSearch.focus();
        });
    }
}

console.log('✅ User management script loaded');

// ==== EDIT PROFIL =====
// Preview foto profil
function previewFotoProfile(event) {
    const file = event.target.files[0];
    
    if (file) {
        // Validasi tipe
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Tipe file tidak valid! Hanya JPG, PNG, GIF, WEBP yang diperbolehkan.');
            event.target.value = '';
            return;
        }
        
        // Validasi ukuran (max 2MB)
        if (file.size > 2048000) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            event.target.value = '';
            return;
        }
        
        // Preview
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('profilePhotoPreview');
            
            // Jika sebelumnya avatar placeholder
            if (preview.classList.contains('avatar-placeholder-xlarge')) {
                preview.outerHTML = `<img src="${e.target.result}" alt="Preview" class="profile-photo-xlarge" id="profilePhotoPreview">`;
            } else {
                preview.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
}

// Toggle password visibility
function togglePasswordVisibility(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '_icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Hapus foto profil
function deleteFotoProfil() {
    if (!confirm('Yakin ingin menghapus foto profil?')) {
        return;
    }
    
    fetch('/admin/profile/deleteFoto', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menghapus foto!');
    });
}