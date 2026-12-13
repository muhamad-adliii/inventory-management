document.addEventListener("DOMContentLoaded", function () {
    // ==========================================
    // ELEMEN
    // ==========================================
    const btnTambah = document.getElementById("btnTambah");
    const inProduk = document.getElementById("inProduk");
    const selSupplier = document.getElementById("id_supplier");
    const inQty = document.getElementById("inQty");
    const inHarga = document.getElementById("inHarga");
    const bodyItem = document.getElementById("bodyItem");
    const grandTotalTxt = document.getElementById("grandTotal");
    const hiddenInputs = document.getElementById("hiddenInputs");
    const pesanBaris = document.getElementById("pesanBaris");
    const formTransaksi = document.getElementById("formTransaksi");

    const STORAGE_KEY = "keranjangTM";

    // ==========================================
    // UTILITAS
    // ==========================================
    function formatRupiah(angka) {
        return new Intl.NumberFormat("id-ID").format(angka);
    }

    function esc(teks) {
        return String(teks)
            .replace(/&/g, "&amp;")
            .replace(/"/g, "&quot;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
    }

    function tampilPesan(teks) {
        if (!pesanBaris) return;
        pesanBaris.textContent = teks;
        pesanBaris.classList.toggle("hidden", !teks);
    }

    // ==========================================
    // 1. TAB
    // ==========================================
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

    // ==========================================
    // 2. KERANJANG BARANG MASUK
    // ==========================================
    let items = []; // daftar barang sementara

    // simpan ke sessionStorage supaya tidak hilang kalau halaman reload
    // (misalnya validasi server gagal)
    function simpanKeranjang() {
        try {
            sessionStorage.setItem(
                STORAGE_KEY,
                JSON.stringify({
                    supplier: selSupplier ? selSupplier.value : "",
                    items: items,
                }),
            );
        } catch (e) {
            /* storage tidak tersedia, abaikan */
        }
    }

    function hapusKeranjangTersimpan() {
        try {
            sessionStorage.removeItem(STORAGE_KEY);
        } catch (e) {
            /* abaikan */
        }
    }

    // simpan semua produk sekali di awal, lalu isi dropdown sesuai supplier.
    // Dropdown dibangun ulang (bukan hidden/disabled) supaya jalan di semua browser.
    const semuaProduk = [...inProduk.options]
        .filter((o) => o.value)
        .map((o) => ({
            value: o.value,
            text: o.textContent.trim(),
            supplier: o.dataset.supplier || "",
            harga: o.dataset.harga || "",
        }));

    function isiProdukSesuaiSupplier() {
        const supplierId = selSupplier ? selSupplier.value : "";
        inProduk.innerHTML = "";

        const placeholder = document.createElement("option");
        placeholder.value = "";
        placeholder.textContent = supplierId
            ? "Pilih Produk"
            : "Pilih supplier dulu";
        inProduk.appendChild(placeholder);

        semuaProduk
            .filter((p) => supplierId && p.supplier === supplierId)
            .forEach((p) => {
                const o = document.createElement("option");
                o.value = p.value;
                o.textContent = p.text;
                o.dataset.supplier = p.supplier;
                if (p.harga) o.dataset.harga = p.harga;
                inProduk.appendChild(o);
            });

        inProduk.disabled = !supplierId;
        inQty.value = "";
        inHarga.value = "";
    }

    function renderTable() {
        bodyItem.innerHTML = "";
        hiddenInputs.innerHTML = "";
        let grandTotal = 0;

        if (items.length === 0) {
            bodyItem.innerHTML = `<tr><td colspan="6" class="py-4 text-center text-gray-500 border-b border-gray-100">Tidak ada data produk</td></tr>`;
            grandTotalTxt.textContent = "Rp. 0";
            simpanKeranjang();
            return;
        }

        items.forEach((item, index) => {
            const subtotal = item.qty * item.harga;
            grandTotal += subtotal;

            const tr = document.createElement("tr");
            tr.className = "border-b border-gray-100";
            tr.innerHTML = `
                <td class="py-3 px-2">${index + 1}</td>
                <td class="py-3 px-2 font-medium">${esc(item.nama_produk)}</td>
                <td class="py-3 px-2">${item.qty}</td>
                <td class="py-3 px-2">Rp. ${formatRupiah(item.harga)}</td>
                <td class="py-3 px-2">Rp. ${formatRupiah(subtotal)}</td>
                <td class="py-3 px-2">
                    <button type="button" data-hapus="${index}" class="text-red-500 hover:text-red-700 font-medium text-xs cursor-pointer">Hapus</button>
                </td>
            `;
            bodyItem.appendChild(tr);

            hiddenInputs.insertAdjacentHTML(
                "beforeend",
                `
                <input type="hidden" name="items[${index}][id_produk]" value="${esc(item.id_produk)}">
                <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
                <input type="hidden" name="items[${index}][harga]" value="${item.harga}">
            `,
            );
        });

        grandTotalTxt.textContent = "Rp. " + formatRupiah(grandTotal);
        simpanKeranjang();
    }

    // ganti supplier: produk difilter, dan daftar barang dikosongkan
    // (satu transaksi hanya boleh berisi produk dari satu supplier)
    let supplierAktif = selSupplier ? selSupplier.value : "";

    // pop up konfirmasi (modal di blade), mengembalikan Promise true/false
    const modalGanti = document.getElementById("modalGantiSupplier");
    const btnLanjutGanti = document.getElementById("btnLanjutGanti");
    const btnBatalGanti = document.getElementById("btnBatalGanti");

    function konfirmasiGantiSupplier() {
        return new Promise((resolve) => {
            if (!modalGanti) {
                resolve(true); // modal tidak ada di halaman: langsung lanjut
                return;
            }

            const tutup = (hasil) => {
                modalGanti.classList.add("hidden");
                modalGanti.classList.remove("flex");
                btnLanjutGanti.removeEventListener("click", lanjut);
                btnBatalGanti.removeEventListener("click", batal);
                modalGanti.removeEventListener("click", klikLatar);
                document.removeEventListener("keydown", tekanEsc);
                resolve(hasil);
            };
            const lanjut = () => tutup(true);
            const batal = () => tutup(false);
            const klikLatar = (e) => {
                if (e.target === modalGanti) tutup(false);
            };
            const tekanEsc = (e) => {
                if (e.key === "Escape") tutup(false);
            };

            btnLanjutGanti.addEventListener("click", lanjut);
            btnBatalGanti.addEventListener("click", batal);
            modalGanti.addEventListener("click", klikLatar);
            document.addEventListener("keydown", tekanEsc);

            modalGanti.classList.remove("hidden");
            modalGanti.classList.add("flex");
            btnBatalGanti.focus();
        });
    }

    if (selSupplier) {
        selSupplier.addEventListener("change", async function () {
            const baru = this.value;
            if (items.length > 0 && baru !== supplierAktif) {
                const lanjut = await konfirmasiGantiSupplier();
                if (!lanjut) {
                    this.value = supplierAktif; // batal, kembali ke supplier lama
                    return;
                }
                items = [];
            }
            supplierAktif = baru;
            tampilPesan("");
            isiProdukSesuaiSupplier();
            renderTable();
        });
    }

    // pilih produk -> isi harga otomatis
    inProduk.addEventListener("change", function () {
        const opt = this.options[this.selectedIndex];
        const hargaDariDb = opt ? opt.getAttribute("data-harga") : null;

        inHarga.value = hargaDariDb ? parseFloat(hargaDariDb) : "";

        if (this.value) inQty.focus();
    });

    // tambah barang
    btnTambah.addEventListener("click", function () {
        const produkId = inProduk.value;
        const qty = parseInt(inQty.value, 10);
        const harga = parseFloat(inHarga.value);

        if (selSupplier && !selSupplier.value) {
            tampilPesan("Pilih supplier terlebih dahulu.");
            return;
        }

        if (!produkId || !qty || qty < 1 || isNaN(harga) || harga < 0) {
            tampilPesan(
                "Mohon lengkapi data produk, qty (min 1), dan harga dengan benar.",
            );
            return;
        }

        tampilPesan("");

        const produkText = inProduk.options[inProduk.selectedIndex].text.trim();
        const existingIndex = items.findIndex((i) => i.id_produk === produkId);

        if (existingIndex !== -1) {
            items[existingIndex].qty += qty;
            items[existingIndex].harga = harga;
        } else {
            items.push({
                id_produk: produkId,
                nama_produk: produkText,
                qty: qty,
                harga: harga,
            });
        }

        inProduk.value = "";
        inQty.value = "";
        inHarga.value = "";

        renderTable();
    });

    // hapus barang (event delegation)
    bodyItem.addEventListener("click", function (e) {
        const idx = e.target.dataset.hapus;
        if (idx !== undefined) {
            items.splice(Number(idx), 1);
            renderTable();
        }
    });

    // jangan simpan kalau keranjang kosong
    if (formTransaksi) {
        formTransaksi.addEventListener("submit", function (e) {
            if (items.length === 0) {
                e.preventDefault();
                tampilPesan("Tambahkan minimal satu produk ke tabel.");
            }
            // keranjang TIDAK dihapus di sini; dihapus oleh halaman
            // setelah server membalas sukses (lihat blade).
        });
    }

    // pulihkan keranjang kalau halaman ter-reload (mis. validasi gagal)
    try {
        const tersimpan = JSON.parse(sessionStorage.getItem(STORAGE_KEY));
        if (
            tersimpan &&
            Array.isArray(tersimpan.items) &&
            tersimpan.items.length
        ) {
            if (selSupplier) {
                selSupplier.value = tersimpan.supplier || "";
            }
            items = tersimpan.items;
        }
    } catch (e) {
        items = [];
    }
    supplierAktif = selSupplier ? selSupplier.value : "";
    isiProdukSesuaiSupplier();
    renderTable();

    // ==========================================
    // 3. DETAIL TRANSAKSI (AJAX)
    // ==========================================
    const btnDetails = document.querySelectorAll(".btn-detail");
    const detailTbody = document.getElementById("detailTbody");

    btnDetails.forEach((btn) => {
        btn.addEventListener("click", async function () {
            const idTransaksi = this.getAttribute("data-id");

            document.getElementById("detailId").textContent = "#" + idTransaksi;
            if (detailTbody) {
                detailTbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-gray-500">Memuat data...</td></tr>`;
            }

            try {
                const response = await fetch(
                    `/barang-masuk/${idTransaksi}/detail`,
                    {
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                            Accept: "application/json",
                        },
                    },
                );

                if (!response.ok) throw new Error("Gagal mengambil data");

                const data = await response.json();

                let totalKeseluruhan = 0;
                let jumlahBarang = 0;

                const supplierName = data.supplier
                    ? data.supplier.nama_supplier
                    : "-";
                const petugasName = data.akun
                    ? data.akun.nama_akun || data.akun.nama
                    : "-";

                document.getElementById("detailSupplier").textContent =
                    ": " + supplierName;
                document.getElementById('detailInvoice').textContent = ': ' + (data.no_invoice || '-');   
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

                // foto invoice
                const containerFoto = document.getElementById("containerFoto");
                const imgDetailFoto = document.getElementById("imgDetailFoto");
                const textNoFoto = document.getElementById("textNoFoto");

                if (data.foto_invoice_path) {
                    imgDetailFoto.src = `/storage/${data.foto_invoice_path}`;
                    containerFoto.classList.remove("hidden");
                    textNoFoto.classList.add("hidden");
                } else {
                    containerFoto.classList.add("hidden");
                    textNoFoto.classList.remove("hidden");
                    imgDetailFoto.src = "";
                }

                // tabel detail barang
                detailTbody.innerHTML = "";
                const detailArray =
                    data.detail_transaksi_masuk ||
                    data.detailTransaksiMasuk ||
                    [];

                if (detailArray.length === 0) {
                    detailTbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-gray-500">Tidak ada detail barang.</td></tr>`;
                } else {
                    detailArray.forEach((item, index) => {
                        totalKeseluruhan += parseFloat(item.sub_total || 0);
                        jumlahBarang += parseInt(item.jumlah_barang || 0, 10);

                        const tr = document.createElement("tr");
                        tr.className = "border-b border-gray-100";
                        tr.innerHTML = `
                            <td class="px-4 py-4">${index + 1}</td>
                            <td class="px-4 py-4">${item.produk ? esc(item.produk.nama_produk) : "Produk dihapus"}</td>
                            <td class="px-4 py-4">${item.jumlah_barang} ${item.produk ? esc(item.produk.satuan) : ""}</td>
                            <td class="px-4 py-4">Rp. ${formatRupiah(item.harga_beli)}</td>
                            <td class="px-4 py-4">Rp. ${formatRupiah(item.sub_total)}</td>
                        `;
                        detailTbody.appendChild(tr);
                    });
                }

                document.getElementById("detailJumlah").textContent =
                    ": " + jumlahBarang + " pcs";
                document.getElementById("detailTotal").textContent =
                    ": Rp. " + formatRupiah(totalKeseluruhan);
            } catch (error) {
                console.error(error);
                if (detailTbody) {
                    detailTbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-red-500">Gagal memuat detail transaksi.</td></tr>`;
                }
            }
        });
    });
});
