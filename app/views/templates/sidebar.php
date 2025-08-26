<?php
// Menentukan halaman aktif berdasarkan URL atau routing
$activePage = basename($_SERVER['REQUEST_URI'], ".php");
$role = $_SESSION['role'] ?? '';
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4" style="position: fixed; background: linear-gradient(to bottom, rgb(69, 111, 146), rgb(98, 143, 170)); color: white; display: flex; flex-direction: column; height: 100vh; overflow-y: auto;">    <!-- Brand Logo -->
    <a href="#" class="brand-link text-center" style="display: flex; flex-direction: column; align-items: center; padding: 20px 0; border-bottom: 2px solid rgba(255, 255, 255, 0.7);">
    <div style="width: 80px; height: 80px; background: white; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2); border-radius: 15px;">
        <img src="<?= base_url; ?>/img/logo11.png" alt="Klinik Logo" style="width: 70%; height: auto; object-fit: contain; border-radius: 15px;">
    </div>
    <span class="brand-text font-weight-bold mt-2" style="color: white; font-size: 1.2rem;">Klinik Prima Jaya</span>
    </a>


    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex" style="border-bottom: 2px solid rgba(255, 255, 255, 0.7); justify-content: center; text-align: center;">          
          <span class="text-light" style="font-weight: bold;">Welcome, <?= $_SESSION['nama'] ?? 'Guest'; ?></span>
        </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-header text-light">MENU</li>
            <?php if ($role === 'Direktur'): ?>
            <li class="nav-item">
                <a href="<?= base_url; ?>/user" class="nav-link <?= ($activePage === 'user') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'user') ? 'background-color: rgba(255, 255, 255, 0.3); color: white; ' : ''; ?>">
                    <i class="nav-icon fas fa-user"></i>
                    <p>User</p>
                </a>
            </li>
            <?php endif; ?>
            <?php if ($role === 'Admin'): ?>
            <li class="nav-item">
                <a href="<?= base_url; ?>/dashboard" class="nav-link <?= ($activePage === 'dashboard') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'dashboard') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>Dashboard</p>
                </a>
            </li>
        <?php 
        // Periksa apakah dropdown beranda harus terbuka
        $isBerandaDropdownOpen = in_array($activePage, ['beranda', 'thumbnail']);
        ?>
        <li class="nav-item has-treeview <?= $isBerandaDropdownOpen ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link <?= $isBerandaDropdownOpen ? 'active' : 'text-light'; ?>" style="<?= $isBerandaDropdownOpen ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>" onclick="toggleDropdown('beranda-dropdown')">
                <i class="nav-icon fas fa-home"></i>
                <p>
                    Beranda
                    <i class="right fas fa-angle-down"></i>
                </p>
            </a>
            <ul id="beranda-dropdown" class="nav nav-treeview <?= $isBerandaDropdownOpen ? 'd-block' : 'd-none'; ?>" style="padding-left: 20px;">
                <li class="nav-item">
                    <a href="<?= base_url; ?>/beranda" class="nav-link <?= ($activePage === 'beranda') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'beranda') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                        <i class="nav-icon fas fa-info-circle"></i>
                        <p>Title & Subtitle</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url; ?>/thumbnail" class="nav-link <?= ($activePage === 'thumbnail') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'thumbnail') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                        <i class="nav-icon fas fa-image"></i>
                        <p>Thumbnail</p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="<?= base_url; ?>/tentangKami" class="nav-link <?= ($activePage === 'tentangKami') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'tentangKami') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                <i class="nav-icon fas fa-hospital"></i>
                <p>Tentang Kami</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url; ?>/timMedis" class="nav-link <?= ($activePage === 'timMedis') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'timMedis') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                <i class="nav-icon fas fa-user-md"></i>
                <p>Tim Medis</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url; ?>/jadwalMedis" class="nav-link <?= ($activePage === 'jadwalMedis') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'jadwalMedis') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                <i class="nav-icon fas fa-calendar-alt"></i>
                <p>Jadwal Medis</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url; ?>/fasilitasLayanan" class="nav-link <?= ($activePage === 'fasilitasLayanan') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'fasilitasLayanan') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                <i class="nav-icon fas fa-stethoscope"></i>
                <p>Fasilitas & Layanan</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url; ?>/event" class="nav-link <?= ($activePage === 'event') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'event') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                <i class="nav-icon fas fa-calendar-check"></i>
                <p>Event</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url; ?>/edukasi" class="nav-link <?= ($activePage === 'edukasi') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'edukasi') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                <i class="nav-icon fas fa-book-reader"></i>
                <p>Edukasi</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url; ?>/hubungiKami" class="nav-link <?= ($activePage === 'hubungiKami') ? 'active' : 'text-light'; ?>" style="<?= ($activePage === 'hubungiKami') ? 'background-color: rgba(255, 255, 255, 0.3); color: white;' : ''; ?>">
                <i class="nav-icon fas fa-phone-alt"></i>
                <p>Hubungi Kami</p>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<!-- /.sidebar-menu -->

<script>
    function toggleDropdown(id) {
        const dropdown = document.getElementById(id);
        dropdown.classList.toggle('d-block');
        dropdown.classList.toggle('d-none');
    }
</script>
<!-- /.sidebar -->
</aside>
