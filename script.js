/* script.js */

// Fungsi untuk Toggle Sidebar di Mobile
function toggleMenu() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        // Toggle posisi sidebar untuk mobile
        sidebar.classList.toggle('-translate-x-full');
        sidebar.classList.toggle('translate-x-0');
    }
}

// Menangani Menu Aktif berdasarkan URL halaman saat ini
document.addEventListener('DOMContentLoaded', () => {
    const currentLocation = window.location.pathname.split("/").pop();
    const menuItems = document.querySelectorAll('.sidebar-item');

    menuItems.forEach(item => {
        const href = item.getAttribute('href');
        // Jika file URL cocok dengan href, tambahkan class active
        if (currentLocation === href || (currentLocation === "" && href === "index.php")) {
            item.classList.add('active');
        }
    });
});

// Fungsi Logout dengan konfirmasi
function confirmLogout() {
    if (confirm("Apakah Anda yakin ingin keluar?")) {
        window.location.href = "logout.php";
    }
}