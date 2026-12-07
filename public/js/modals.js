const openButtons = document.querySelectorAll("[data-modal-target]");
const closeButtons = document.querySelectorAll("[data-close-modal]");
const btnLogoutSidebar = document.getElementById("btnLogoutSidebar");
const logoutModal = document.getElementById("logoutModal");
const logoutModalContent = document.getElementById("logoutModalContent");
const btnBatalLogout = document.getElementById("btnBatalLogout");
const btnYaLogout = document.getElementById("btnYaLogout");
const formLogout = document.getElementById("formLogout");

// buka modal
openButtons.forEach((button) => {
    button.addEventListener("click", () => {
        const modalId = button.dataset.modalTarget;
        const modal = document.getElementById(modalId);

        modal.classList.remove("hidden");
        modal.classList.add("flex");
    });
});

// tutup modal tombol
closeButtons.forEach((button) => {
    button.addEventListener("click", () => {
        const modalId = button.dataset.closeModal;
        const modal = document.getElementById(modalId);

        modal.classList.remove("flex");
        modal.classList.add("hidden");
    });
});

// klik overlay
document.querySelectorAll(".modal-overlay").forEach((overlay) => {
    overlay.addEventListener("click", (e) => {
        if (e.target === overlay) {
            overlay.classList.remove("flex");
            overlay.classList.add("hidden");
        }
    });
});

btnLogoutSidebar.addEventListener("click", function () {
    logoutModal.classList.remove("hidden");
    logoutModal.classList.add("flex");

    // Animasi Masuk (Scale up & Fade in)
    setTimeout(() => {
        logoutModalContent.classList.remove("scale-95", "opacity-0");
        logoutModalContent.classList.add("scale-100", "opacity-100");
    }, 10);
});

// Tutup Modal (Batal)
btnBatalLogout.addEventListener("click", function () {
    // Animasi Keluar
    logoutModalContent.classList.remove("scale-100", "opacity-100");
    logoutModalContent.classList.add("scale-95", "opacity-0");

    setTimeout(() => {
        logoutModal.classList.add("hidden");
        logoutModal.classList.remove("flex");
    }, 300); // Sesuaikan dengan durasi transition
});

// Proses Logout (Ya)
btnYaLogout.addEventListener("click", function () {
    formLogout.submit(); // Submit form
});

// (Opsional) Tutup modal kalau klik di luar area kotak modal
logoutModal.addEventListener("click", function (e) {
    if (e.target === logoutModal) {
        btnBatalLogout.click();
    }
});
