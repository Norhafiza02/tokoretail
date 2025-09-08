@extends('TokoRetail.layouts.main')
@section('container')
    <div class="container">
        <div class="jumbotron jumbotron-fluid">
            <div class="container">
                <a href="/kasir/keluar" class="btn icon"><i class="fa fa-left-long size"></i></a>
                <img src="{{ asset('img/logo.png') }}" class="mx-auto d-block" width="180" height="180" alt="Logo">
                <h3 class="text-center">Tambah Barang Keluar</h3>
            </div>
        </div>
    </div>
    <div class="col-lg-8 container">
        <form action="/kasir/keluar/store" method="post" id="barangKeluarForm">
            @csrf
            <div class="mb-3">
                <label for="kode_bk" class="form-label">Kode Barang Keluar</label>
                <input type="text" class="form-control @error('kode_bk') is-invalid @enderror" readonly
                    value="{{ 'BK-' . $kd }}" id="kode_bk" name="kode_bk">
                @error('kode_bk')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div id="itemsContainer">
                <!-- Item template will be inserted here -->
            </div>

            <button type="button" id="addItem" class="btn btn-secondary mb-3">Tambah Item</button>

            <div class="mb-3">
                <label for="totalKeseluruhan" class="form-label">Total Keseluruhan</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="text" readonly class="form-control" id="totalKeseluruhan" name="totalKeseluruhan"
                        required>
                </div>
            </div>

            <div class="text-center mb-5">
                <button type="submit" class="btn btn-primary">Tambah Transaksi</button>
            </div>
        </form>
    </div>

    <template id="itemTemplate">
        <div class="item-row mb-4 pt-3">
            <h4>Item <span class="item-number"></span></h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kode_barang" class="form-label">Kode Barang</label>
                        <input type="number" class="form-control" id="kode_barang" name="kode_barang[]" autocomplete="off"
                            autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang[]" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="stok" class="form-label">Jumlah <span id="stokHelp" class="form-text text-danger"
                                style="display:none; font-size:12px;"></span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="stok" name="stok[]" value="1"
                                min="1">
                            <span class="input-group-text" id="satuan">Pcs</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">Total</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" readonly class="form-control" id="total" name="total[]" required>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" id="harga" name="harga[]">
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemCount = 0;
            const itemsContainer = document.getElementById('itemsContainer');
            const addItemButton = document.getElementById('addItem');
            const itemTemplate = document.getElementById('itemTemplate').content;

            function showAlert(message) {
                return Swal.fire({
                    title: 'Perhatian',
                    text: message,
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(() => {
                    return new Promise(resolve => setTimeout(resolve, 250));
                });
            }

            function addItem() {
                itemCount++;
                const newItem = document.importNode(itemTemplate, true);
                newItem.querySelector('.item-number').textContent = itemCount;

                newItem.querySelectorAll('[id]').forEach(el => {
                    el.id = el.id + '_' + itemCount;
                });

                itemsContainer.appendChild(newItem);
                initializeItemListeners(itemCount);
                return itemCount;
            }

            addItemButton.addEventListener('click', addItem);

            function initializeItemListeners(index) {
                const kodeBarangInput = document.getElementById(`kode_barang_${index}`);
                const namaBarangInput = document.getElementById(`nama_barang_${index}`);
                const stokInput = document.getElementById(`stok_${index}`);
                const totalInput = document.getElementById(`total_${index}`);
                const stokHelp = document.getElementById(`stokHelp_${index}`);
                const hargaInput = document.getElementById(`harga_${index}`);
                const satuanInput = document.getElementById(`satuan_${index}`);

                let typingTimer;
                const doneTypingInterval = 500;

                let lastInputValue = '';
                let lastInputTime = 0;
                const scannerThreshold = 20; // milliseconds between inputs to consider as scanner

                kodeBarangInput.addEventListener('input', function(event) {
                    clearTimeout(typingTimer);

                    const currentTime = new Date().getTime();
                    const timeDiff = currentTime - lastInputTime;

                    if (timeDiff < scannerThreshold) {
                        // Likely scanner input
                        if (kodeBarangInput.value.length === 13) { // Assuming barcode is 13 digits
                            doneTyping(index);
                        }
                    } else {
                        // Manual typing or paste
                        typingTimer = setTimeout(() => doneTyping(index), doneTypingInterval);
                    }

                    lastInputTime = currentTime;
                    lastInputValue = kodeBarangInput.value;
                });

                kodeBarangInput.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        clearTimeout(typingTimer);
                        doneTyping(index);
                    }
                });

                // Prevent the input from resetting
                kodeBarangInput.addEventListener('blur', function() {
                    setTimeout(() => {
                        if (kodeBarangInput.value === '') {
                            kodeBarangInput.value = lastInputValue;
                        }
                    }, 10);
                });

                stokInput.addEventListener('input', function() {
                    updateTotal(index);
                });

                function doneTyping(itemIndex) {
                    const kodeBarangInput = document.getElementById(`kode_barang_${itemIndex}`);
                    const id = kodeBarangInput.value;
                    const existingItem = findExistingItem(id);

                    if (existingItem && existingItem !== kodeBarangInput.closest('.item-row')) {
                        // Update existing item
                        const existingStokInput = existingItem.querySelector('[id^="stok_"]');
                        const newStok = parseInt(existingStokInput.value) + 1;
                        existingStokInput.value = newStok;
                        updateTotal(existingItem.dataset.itemIndex);

                        // Clear the current row and focus on it for the next scan
                        clearItemRow(itemIndex);
                        kodeBarangInput.focus();
                    } else {
                        // Fetch and populate new item data
                        fetch(`/gudang/persediaan/show?kode_barang=${id}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.length > 0) {
                                    if (data[0].stok == 0) {
                                        showAlert(`Stok ${data[0].nama_barang} telah habis! Silakan pilih barang lain atau tambahkan stok barang terlebih dahulu.`)
                                            .then(() => {
                                                clearItemRow(itemIndex);
                                                kodeBarangInput.focus();
                                            });
                                    } else {
                                        const namaBarangInput = document.getElementById(
                                            `nama_barang_${itemIndex}`);
                                        const hargaInput = document.getElementById(`harga_${itemIndex}`);
                                        const satuanInput = document.getElementById(`satuan_${itemIndex}`);
                                        const stokInput = document.getElementById(`stok_${itemIndex}`);

                                        namaBarangInput.value = data[0].nama_barang;
                                        hargaInput.value = data[0].harga_jual;
                                        satuanInput.textContent = data[0].satuan;
                                        stokInput.setAttribute('max', data[0].stok);
                                        kodeBarangInput.closest('.item-row').dataset.itemIndex = itemIndex;
                                        updateTotal(itemIndex);

                                        // Add a new row only if this is the last row
                                        if (itemIndex === itemCount) {
                                            addItem();
                                        }

                                        // Focus on the next empty kode_barang input
                                        focusNextEmptyInput();
                                    }
                                } else {
                                    console.log('Error: barang dengan kode ' + id + ' tidak ditemukan');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                clearItemRow(itemIndex);
                                kodeBarangInput.focus();
                            });
                    }
                }
            }

            function findExistingItem(kodeBarang) {
                const existingItems = itemsContainer.querySelectorAll('.item-row');
                for (let item of existingItems) {
                    const kodeInput = item.querySelector('[id^="kode_barang_"]');
                    if (kodeInput && kodeInput.value === kodeBarang) {
                        return item;
                    }
                }
                return null;
            }

            function clearItemRow(index) {
                document.getElementById(`kode_barang_${index}`).value = '';
                document.getElementById(`nama_barang_${index}`).value = '';
                document.getElementById(`stok_${index}`).value = '1';
                document.getElementById(`total_${index}`).value = '';
                document.getElementById(`harga_${index}`).value = '';
                document.getElementById(`satuan_${index}`).textContent = 'Pcs';
            }

            function focusNextEmptyInput() {
                const inputs = document.querySelectorAll('[id^="kode_barang_"]');
                for (let input of inputs) {
                    if (input.value === '') {
                        input.focus();
                        break;
                    }
                }
            }

            function updateTotal(itemIndex) {
                const harga = parseInt(document.getElementById(`harga_${itemIndex}`).value) || 0;
                const stok = parseInt(document.getElementById(`stok_${itemIndex}`).value) || 0;
                const max = parseInt(document.getElementById(`stok_${itemIndex}`).getAttribute('max')) || Infinity;
                const totalInput = document.getElementById(`total_${itemIndex}`);
                const stokHelp = document.getElementById(`stokHelp_${itemIndex}`);
                const satuanInput = document.getElementById(`satuan_${itemIndex}`);

                if (stok > max) {
                    document.getElementById(`stok_${itemIndex}`).value = max;
                    stokHelp.textContent =
                        `Maksimum stok untuk produk ini adalah: ${max} ${satuanInput.textContent}`;
                    stokHelp.style.display = '';
                } else {
                    stokHelp.style.display = 'none';
                    totalInput.value = harga * stok;
                }

                updateTotalKeseluruhan();
            }

            function updateTotalKeseluruhan() {
                let total = 0;
                document.querySelectorAll('[id^="total_"]').forEach(el => {
                    total += parseInt(el.value) || 0;
                });
                document.getElementById('totalKeseluruhan').value = total;
            }

            // Add the first item by default
            addItem();

            // Add this new function
            function removeEmptyItems() {
                const itemRows = document.querySelectorAll('.item-row');
                let validItemCount = 0;

                // First, count valid items
                itemRows.forEach(row => {
                    const totalInput = row.querySelector('[id^="total_"]');
                    if (totalInput && totalInput.value.trim() !== '' && totalInput.value.trim() !== '0') {
                        validItemCount++;
                    }
                });

                // Only remove empty items if there's at least one valid item
                if (validItemCount > 0) {
                    itemRows.forEach(row => {
                        const totalInput = row.querySelector('[id^="total_"]');
                        if (!totalInput || totalInput.value.trim() === '' || totalInput.value.trim() ===
                            '0') {
                            row.remove();
                        }
                    });
                }
            }

            function validateForm() {
                let isValid = true;
                clearErrors();
                
                // Validate items
                const itemRows = document.querySelectorAll('.item-row');
                itemRows.forEach((row, index) => {
                    const kodeBarang = row.querySelector('[id^="kode_barang_"]');
                    const stok = row.querySelector('[id^="stok_"]');

                    if (itemRows.length === 1 && !kodeBarang.value.trim()) {
                        isValid = false;
                        showError(kodeBarang, 'Kode barang tidak boleh kosong');
                    }
                    if (!stok.value.trim() || parseInt(stok.value) < 1) {
                        isValid = false;
                        showError(stok, 'Stok harus diisi dan minimal 1');
                    }
                });

                return isValid;
            }

            function showError(element, message) {
                element.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger mt-2';
                errorDiv.textContent = message;
                element.parentNode.appendChild(errorDiv);
            }

            function clearErrors() {
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                document.querySelectorAll('.alert-danger').forEach(el => el.remove());
            }

            // Add this event listener to the form
            document.getElementById('barangKeluarForm').addEventListener('submit', function(e) {
                e.preventDefault();
                if (validateForm()) {
                    removeEmptyItems();
                    this.submit();
                }
            });
        });
    </script>

    <style>
        .size {
            font-size: 30px;
        }
    </style>
@endsection
