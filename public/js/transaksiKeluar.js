document.addEventListener("DOMContentLoaded", function () {
    const inProduk = document.getElementById("inProdukKeluar");
    const inQty = document.getElementById("inQtyKeluar");
    const inHarga = document.getElementById("inHargaKeluar");
    const inStok = document.getElementById("inStokKeluar");
    const btnTambah = document.getElementById("btnTambahKeluar");
    const bodyItem = document.getElementById("bodyItemKeluar");
    const grandTotalTxt = document.getElementById("grandTotalKeluar");
    const hiddenInputs = document.getElementById("hiddenInputsKeluar");
    const pesanBaris = document.getElementById("pesanBarisKeluar");

    let items = [];

    // --- FITUR TAB ---
    const tombol = document.querySelectorAll("[data-tab]");
    const halaman = document.querySelectorAll(".tab-section");

    tombol.forEach((btn) => {
        btn.addEventListener("click", () => {
            const tujuan = btn.dataset.tab;
            halaman.forEach((h) =>
                h.classList.toggle("hidden", h.id !== tujuan),
            );
            document.querySelectorAll(".border-b-2[data-tab]").forEach((t) => {
                const aktif = t.dataset.tab === tujuan;
                t.classList.toggle("border-black", aktif);
                t.classList.toggle("font-medium", aktif);
                t.classList.toggle("border-transparent", !aktif);
                t.classList.toggle("text-gray-500", !aktif);
            });
        });
    });

    // --- FITUR INPUT TRANSAKSI ---
    inProduk.addEventListener("change", function () {
        const opt = this.options[this.selectedIndex];
        inHarga.value = opt.getAttribute("data-harga") || "";
        inStok.value = opt.getAttribute("data-stok") || "";
        if (this.value) inQty.focus();
    });

    btnTambah.addEventListener("click", function () {
        const produkId = inProduk.value;
        const namaProduk = inProduk.options[inProduk.selectedIndex].text;
        const qty = parseInt(inQty.value);
        const harga = parseFloat(inHarga.value);
        const stokTersedia = parseInt(inStok.value);

        if (!produkId || !qty || qty < 1 || isNaN(harga)) {
            pesanBaris.textContent =
                "Lengkapi data produk dan qty dengan benar.";
            pesanBaris.classList.remove("hidden");
            return;
        }

        const existingIndex = items.findIndex((i) => i.id_produk === produkId);
        const currentQtyInTable =
            existingIndex !== -1 ? items[existingIndex].qty : 0;

        if (qty + currentQtyInTable > stokTersedia) {
            pesanBaris.textContent = `Stok tidak cukup! Sisa stok: ${stokTersedia}`;
            pesanBaris.classList.remove("hidden");
            return;
        }

        pesanBaris.classList.add("hidden");

        if (existingIndex !== -1) {
            items[existingIndex].qty += qty;
        } else {
            items.push({
                id_produk: produkId,
                nama_produk: namaProduk,
                qty: qty,
                harga: harga,
            });
        }

        inProduk.value = "";
        inQty.value = "";
        inHarga.value = "";
        inStok.value = "";
        renderTable();
    });

    function renderTable() {
        bodyItem.innerHTML = "";
        hiddenInputs.innerHTML = "";
        let grandTotal = 0;

        if (items.length === 0) {
            bodyItem.innerHTML = `<tr><td colspan="6" class="py-4 text-center text-gray-500 border-b border-gray-100">Tidak ada data produk</td></tr>`;
            grandTotalTxt.textContent = "0";
            return;
        }

        items.forEach((item, index) => {
            const subtotal = item.qty * item.harga;
            grandTotal += subtotal;

            const tr = document.createElement("tr");
            tr.className = "border-b border-gray-100";
            tr.innerHTML = `
                <td class="py-3 px-2">${index + 1}</td>
                <td class="py-3 px-2 font-medium">${item.nama_produk}</td>
                <td class="py-3 px-2">${item.qty}</td>
                <td class="py-3 px-2">Rp. ${formatRupiah(item.harga)}</td>
                <td class="py-3 px-2">Rp. ${formatRupiah(subtotal)}</td>
                <td class="py-3 px-2">
                    <button type="button" class="text-red-500 font-medium text-xs" onclick="hapusItemKeluar(${index})">Hapus</button>
                </td>
            `;
            bodyItem.appendChild(tr);

            hiddenInputs.innerHTML += `
                <input type="hidden" name="items[${index}][id_produk]" value="${item.id_produk}">
                <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
                <input type="hidden" name="items[${index}][harga]" value="${item.harga}">
            `;
        });

        grandTotalTxt.textContent = "Rp. " + formatRupiah(grandTotal);
    }

    window.hapusItemKeluar = function (index) {
        items.splice(index, 1);
        renderTable();
    };

    function formatRupiah(angka) {
        return new Intl.NumberFormat("id-ID").format(angka);
    }

    // =======================================================
    // FITUR DETAIL TRANSAKSI & RENDER NOTA
    // =======================================================
    const btnDetails = document.querySelectorAll(".btn-detail");
    const detailTbody = document.getElementById("detailTbody");
    const areaNota = document.getElementById("areaNota");
    const notaContainer = document.getElementById("notaContainer");

    btnDetails.forEach((btn) => {
        btn.addEventListener("click", async function () {
            const idTransaksi = this.getAttribute("data-id");

            if (areaNota) areaNota.classList.add("hidden");
            if (detailTbody)
                detailTbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-gray-500">Memuat data...</td></tr>`;

            try {
                const response = await fetch(
                    `/transaksi-keluar/${idTransaksi}/detail`,
                    {
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            Accept: "application/json",
                        },
                    },
                );

                if (!response.ok) throw new Error("Gagal mengambil data");
                const data = await response.json();

                // --- 1. ISI INFO TRANSAKSI ---
                document.getElementById("detailId").textContent =
                    "#" + idTransaksi;

                const customerName = data.customer
                    ? data.customer.nama_customer
                    : "-";
                const petugasName = data.akun
                    ? data.akun.nama || data.akun.username
                    : "-";

                document.getElementById("detailCustomer").textContent =
                    ": " + customerName;
                document.getElementById("detailKontak").textContent =
                    ": " +
                    (data.customer && data.customer.no_telp
                        ? data.customer.no_telp
                        : "-");
                document.getElementById("detailAlamat").textContent =
                    ": " +
                    (data.customer && data.customer.alamat
                        ? data.customer.alamat
                        : "-");

                document.getElementById("detailPetugas").textContent =
                    ": " + petugasName;

                const d = new Date(data.tanggal);
                const tgl = d.toLocaleDateString("id-ID", {
                    weekday: "long",
                    year: "numeric",
                    month: "long",
                    day: "numeric",
                    timeZone: "Asia/Jakarta",
                });
                const jam = d.toLocaleTimeString("en-GB", {
                    hour: "2-digit",
                    minute: "2-digit",
                    timeZone: "Asia/Jakarta",
                });
                document.getElementById("detailTanggal").textContent =
                    ": " + tgl + " " + jam;

                // --- 2. ISI TABEL BARANG & HITUNG TOTAL ---
                if (detailTbody) {
                    detailTbody.innerHTML = "";
                    const detailArray =
                        data.detail_transaksi_keluar ||
                        data.detailTransaksiKeluar ||
                        [];

                    let totalBarang = 0;
                    let grandTotal = 0;

                    if (detailArray.length === 0) {
                        detailTbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-gray-500">Tidak ada detail barang.</td></tr>`;
                    } else {
                        detailArray.forEach((item, index) => {
                            totalBarang += parseInt(item.jumlah_barang);
                            grandTotal += parseFloat(item.sub_total);

                            // PAKAI item.harga_satuan (sesuai database)
                            const tr = document.createElement("tr");
                            tr.className = "border-b border-gray-100";
                            tr.innerHTML = `
                                    <td class="px-4 py-4">${index + 1}</td>
                                    <td class="px-4 py-4">${item.produk ? item.produk.nama_produk : "Produk dihapus"}</td>
                                    <td class="px-4 py-4">${item.jumlah_barang}</td>
                                    <td class="px-4 py-4">Rp. ${formatRupiah(item.harga_satuan)}</td>
                                    <td class="px-4 py-4">Rp. ${formatRupiah(item.sub_total)}</td>
                                `;
                            detailTbody.appendChild(tr);
                        });
                    }

                    // Set Jumlah Barang & Total Harga di Header Detail
                    document.getElementById("detailJumlah").textContent =
                        ": " + totalBarang + " pcs";
                    document.getElementById("detailTotal").textContent =
                        ": Rp. " + formatRupiah(grandTotal);
                }

                // --- 3. RENDER NOTA DI BAWAH TABEL ---
                if (areaNota && notaContainer) {
                    areaNota.classList.remove("hidden");

                    let notaHTML = `
                            <div class="text-center mb-6 border-b pb-4">
                                <h2 class="text-xl font-bold uppercase text-gray-800">Stockly</h2>
                                <p class="text-xs text-gray-500">Jl. Contoh Alamat No. 123, Jakarta</p>
                            </div>
                            <div class="flex justify-between mb-4 text-xs text-gray-700">
                                <div>
                                    <p><strong>ID Transaksi:</strong> ${data.id_transaksi_keluar}</p>
                                    <p><strong>Tanggal:</strong> ${new Date(data.tanggal).toLocaleDateString("id-ID")}</p>
                                </div>
                                <div class="text-right">
                                    <p><strong>Customer:</strong> ${customerName}</p>
                                    <p><strong>Admin:</strong> ${petugasName}</p>
                                </div>
                            </div>
                            <table class="w-full text-xs mb-4 border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-800 text-left">
                                        <th class="py-2">Barang</th>
                                        <th class="py-2 text-center">Qty</th>
                                        <th class="py-2 text-right">Harga</th>
                                        <th class="py-2 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;

                    const detailArrayNota =
                        data.detail_transaksi_keluar ||
                        data.detailTransaksiKeluar ||
                        [];
                    detailArrayNota.forEach((item) => {
                        notaHTML += `
                                <tr class="border-b border-gray-200 text-gray-700">
                                    <td class="py-2">${item.produk ? item.produk.nama_produk : "-"}</td>
                                    <td class="py-2 text-center">${item.jumlah_barang}</td>
                                    <td class="py-2 text-right">Rp ${formatRupiah(item.harga_satuan)}</td>
                                    <td class="py-2 text-right">Rp ${formatRupiah(item.sub_total)}</td>
                                </tr>
                            `;
                    });

                    notaHTML += `
                                </tbody>
                            </table>
                            <div class="flex justify-end border-t border-gray-800 pt-2">
                                <p class="text-sm font-bold text-gray-800">Total: Rp ${formatRupiah(data.total_harga)}</p>
                            </div>
                            <div class="text-center mt-6 text-xs text-gray-500">
                                <p>Terima kasih telah berbelanja!</p>
                            </div>
                        `;

                    notaContainer.innerHTML = notaHTML;
                }
            } catch (error) {
                console.error(error);
                if (detailTbody) {
                    detailTbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-red-500">Gagal memuat detail transaksi.</td></tr>`;
                }
            }
        });
    });
    // =======================================================
    // FITUR CETAK NOTA
    // =======================================================
    const btnCetakNota = document.getElementById("btnCetakNota");

    if (btnCetakNota) {
        btnCetakNota.addEventListener("click", function () {
            // 1. Ambil isi dari container nota
            const notaContent =
                document.getElementById("notaContainer").innerHTML;

            // 2. Simpan halaman asli ke dalam variabel
            const originalContent = document.body.innerHTML;

            // 3. Ganti seluruh body dengan HTML nota (dibungkus div biar rapi)
            document.body.innerHTML = `
                <div style="max-width: 700px; margin: 0 auto; padding: 40px; font-family: sans-serif;">
                    ${notaContent}
                </div>
            `;

            // 4. Panggil fungsi print bawaan browser
            window.print();

            // 5. Kembalikan halaman seperti semula setelah print selesai/dibatalkan
            document.body.innerHTML = originalContent;

            // 6. Reload halaman biar event listener (klik detail, dll) jalan lagi
            window.location.reload();
        });
    }
});
