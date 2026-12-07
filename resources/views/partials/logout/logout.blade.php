<div id="logoutModal" data-modal-target="logoutModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-xl w-11/12 max-w-md p-6 transform transition-transform duration-300 scale-95 opacity-0"
        id="logoutModalContent">

        <!-- Icon Peringatan -->
        <div class="flex items-center justify-center w-16 h-16 mx-auto bg-red-100 rounded-full mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" class="size-8 text-red-600">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>

        <!-- Text -->
        <div class="text-center">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Yakin Ingin Keluar?</h3>
            <!-- <p class="text-gray-500 text-sm mb-6">Apakah kamu yakin ingin keluar dari sistem? Kamu harus login kembali untuk mengakses halaman ini.</p> -->
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-center gap-3" style="margin-top: 20px">
            <button type="button" id="btnBatalLogout"
                class="flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition duration-200">
                Batal
            </button>
            <button type="button" id="btnYaLogout"
                class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition duration-200 shadow-lg shadow-red-500/30">
                Ya
            </button>
        </div>
    </div>
</div>