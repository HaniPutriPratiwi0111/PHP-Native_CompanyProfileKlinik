<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Profile Klinik Prima Jaya</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz, wght, FILL, GRAD@24,400,0,0" />
    <link rel="stylesheet" href="<?= base_url ?>/style.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

    <!-- Logo WhatsApp -->
    <a href="https://wa.me/628123456781?text=Halo,%20Klinik%20Prima%20Jaya%20Tj.%20Haloban%0A%0ANama%20Saya%20:%0A%0AKeperluan%20:%0A" class="whatsapp-float" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="Chat via WhatsApp">
    </a>

<body>
    <!-- Tombol Scroll ke Atas -->
    <button id="scrollToTopBtn" title="Go to top" ><i class="fas fa-chevron-up"></i></button>
    <script>
        // Mendapatkan referensi tombol
        var mybutton = document.getElementById("scrollToTopBtn");

        // Ketika pengguna scroll ke bawah 20px dari atas dokumen, tampilkan tombol
        window.onscroll = function () {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                mybutton.style.display = "block"; // Tampilkan tombol
            } else {
                mybutton.style.display = "none"; // Sembunyikan tombol
            }
        };

        // Ketika tombol diklik, scroll ke atas
        mybutton.onclick = function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth" // Smooth scroll
            });
        }
    </script>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-bar-left">
        <i class="far fa-clock"></i>            
        <span>Senin - Minggu: 24 Jam</span>
    </div>
    <div class="top-bar-right">
        <p>
            <a href="<?= $data['hubungi_kami']['facebook']; ?>" target="_blank">
                <i class="fab fa-facebook"></i> 
            </a>
        </p>              
        <p>
            <a href="<?= $data['hubungi_kami']['instagram']; ?>" target="_blank">
                <i class="fab fa-instagram"></i> 
            </a>
        </p>
        </div>
    </div>

    <!-- Navbar -->
    <header>
        <div class="logo-container">
            <img src="<?= base_url ?>/img/logo11.png" alt="Logo" class="logo">
        </div>
        
        <!-- Menu Icon -->
        <div class="header-icon">
            <i class="bx bx-menu" id="menu-icon"></i>
            <!-- Links -->
            <ul class="navbar">
                <li><a href="<?= base_url ?>/frontend/#beranda">Beranda</a></li>
                <li><a href="<?= base_url ?>/frontend/#tentang-kami">Tentang Kami</a></li>
                <li><a href="<?= base_url ?>/frontend/#timmedis" class="active">Tim Medis</a></li>
                <li><a href="<?= base_url ?>/frontend/#fasilitaslayanan">Fasilitas & Layanan</a></li>
                <li><a href="<?= base_url ?>/frontend/#event">Event</a></li>
                <li><a href="<?= base_url ?>/frontend/#edukasi">Edukasi</a></li>
                <li><a href="<?= base_url ?>/frontend/#contact">Hubungi Kami</a></li>
            </ul>
            <!-- Bagian Login -->
            <li class="login">
                <a href="<?= base_url ?>/login.php" target="_blank">Login</a> <!-- Ini target login -->
            </li>
        </div>
    </header>
    <script>
        // Deteksi scroll
        window.addEventListener('scroll', function() {
            const topBar = document.querySelector('.top-bar');
            const header = document.querySelector('header');
            
            if (window.scrollY > 50) {
                topBar.classList.add('hidden'); // Sembunyikan top bar
                header.classList.add('scrolled'); // Naikkan navbar
            } else {
                topBar.classList.remove('hidden'); // Tampilkan top bar
                header.classList.remove('scrolled'); // Kembalikan navbar ke posisi semula
            }
        });
</script>

<script>
    const menuIcon = document.getElementById('menu-icon');
    const navbar = document.querySelector('.navbar');

    menuIcon.addEventListener('click', () => {
        navbar.classList.toggle('active');
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navLinks = document.querySelectorAll('.navbar a');

        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                // Remove active class from all links
                navLinks.forEach(nav => nav.classList.remove('active'));

                // Add active class to the clicked link
                e.target.classList.add('active');
            });
        });
    });
</script>

    <script>
    $(document).ready(function () {
    $('#loginForm').submit(function (e) {
        e.preventDefault(); // Menghentikan reload halaman
        var formData = $(this).serialize(); // Mengambil data form

        $.ajax({
            type: 'POST',
            url: '<?= base_url; ?>/login/prosesLogin',
            data: formData,
            success: function (response) {
                if (response.trim() === "admin") {
                    window.open("<?= base_url; ?>/dashboard", "_blank");
                } else if (response.trim() === "direktur") {
                    window.open("<?= base_url; ?>/user", "_blank");
                } else {
                    alert('Username atau Password salah!'); // Menggunakan alert untuk notifikasi error
                }
            }
        });
    });
});
</script>

    <section class="detail-timmedis">
        <div class="heading">
            <h2>Para Profesional di Klinik Prima Jaya</h2>
            <p class="subtitle">Klinik Prima Jaya berkomitmen untuk memberikan pelayanan terbaik bagi Anda. Temui dokter, bidan, dan perawat <br>kami yang siap melayani dengan penuh kasih sayang dan profesionalisme.</p>
        </div>
        <div class="timmedis-container">
                <?php foreach($data['tim_medis'] as $row): ?>
                    <div class="card" onclick="showSchedule(<?= $row['id'] ?>, '<?= $row['nama'] ?>', '<?= $row['ahli_bidang'] ?>')">
                    <div class="card-image">
                    <img src="<?= base_url ?>/<?= $row['thumbnail'] ?>" alt="Foto <?= $row['nama'] ?>">
                </div>
                <div class="card-content">
                    <h3><i class="fas fa-user-md"></i> <?= $row['nama'] ?></h3> 
                    <p class="lulusan"><i class="fas fa-graduation-cap"></i> <?= $row['lulusan'] ?></p>
                    <p class="speciality"><i class="fas fa-stethoscope"></i> <?= $row['ahli_bidang'] ?></p>
                    <p class="description"><i class="fas fa-quote-left"></i> Berpengalaman lebih dari <?= $row['tahun_pengalaman'] ?> tahun melayani pasien di bidang <?= $row['ahli_bidang'] ?>.</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="content">
            <a href="<?= base_url ?>/frontend#timmedis" class="btn-btn">Kembali</a>
        </div> 
    </section>
    <!-- Modal untuk Jadwal Dokter -->
    <div id="scheduleModal" class="modal">
    <div class="modal-konten" data-aos="fade-in">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Jadwal Dokter: <span id="doctorName"></span></h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Senin</th>
                    <th>Selasa</th>
                    <th>Rabu</th>
                    <th>Kamis</th>
                    <th>Jum'at</th>
                    <th>Sabtu</th>
                    <th>Minggu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['jadwal_medis'] as $jadwal) : ?>
                    <tr>
                        <td><?= !empty($jadwal['senin']) ? $jadwal['senin'] : 'Tidak tersedia'; ?></td>
                        <td><?= !empty($jadwal['selasa']) ? $jadwal['selasa'] : 'Tidak tersedia'; ?></td>
                        <td><?= !empty($jadwal['rabu']) ? $jadwal['rabu'] : 'Tidak tersedia'; ?></td>
                        <td><?= !empty($jadwal['kamis']) ? $jadwal['kamis'] : 'Tidak tersedia'; ?></td>
                        <td><?= !empty($jadwal['jumat']) ? $jadwal['jumat'] : 'Tidak tersedia'; ?></td>
                        <td><?= !empty($jadwal['sabtu']) ? $jadwal['sabtu'] : 'Tidak tersedia'; ?></td>
                        <td><?= !empty($jadwal['minggu']) ? $jadwal['minggu'] : 'Tidak tersedia'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Fungsi untuk menampilkan jadwal dokter berdasarkan ID
function showSchedule(id, name) {
    // Ambil data jadwal dari PHP (data sudah di-encode ke JSON di PHP view)
    const jadwalData = <?= json_encode($data['jadwal_medis']); ?>;

    // Filter data berdasarkan ID
    const jadwal = jadwalData.find(item => item.id_tim_medis == id);

    // Update modal dengan data jadwal
    const doctorName = document.getElementById('doctorName');
    doctorName.textContent = name;

    const jadwalTable = document.querySelector('table tbody');
    if (jadwal) {
        jadwalTable.innerHTML = `
            <tr>
                <td>${jadwal.senin || 'Tidak tersedia'}</td>
                <td>${jadwal.selasa || 'Tidak tersedia'}</td>
                <td>${jadwal.rabu || 'Tidak tersedia'}</td>
                <td>${jadwal.kamis || 'Tidak tersedia'}</td>
                <td>${jadwal.jumat || 'Tidak tersedia'}</td>
                <td>${jadwal.sabtu || 'Tidak tersedia'}</td>
                <td>${jadwal.minggu || 'Tidak tersedia'}</td>
            </tr>
        `;
    } else {
        jadwalTable.innerHTML = `<tr><td colspan="7">Jadwal tidak ditemukan</td></tr>`;
    }

    // Tampilkan modal
    document.getElementById('scheduleModal').style.display = 'block';
}

// Fungsi untuk menampilkan jadwal dan modal
// function showSchedule(name, speciality, jadwal) {
//     let role;
//     if (speciality.toLowerCase().includes('dokter')) {
//         role = 'Dokter';
//     } else if (speciality.toLowerCase().includes('bidan')) {
//         role = 'Bidan';
//     } else if (speciality.toLowerCase().includes('perawat')) {
//         role = 'Perawat';
//     } else {
//         role = 'Tenaga Medis';
//     }

//     // Update judul modal
//     const doctorName = document.getElementById('doctorName');
//     doctorName.textContent = name;

//     // Update jadwal dokter
//     const jadwalTable = document.querySelector('table tbody');
//     jadwalTable.innerHTML = `
//         <tr>
//             <td>${jadwal.senin || 'Tidak tersedia'}</td>
//             <td>${jadwal.selasa || 'Tidak tersedia'}</td>
//             <td>${jadwal.rabu || 'Tidak tersedia'}</td>
//             <td>${jadwal.kamis || 'Tidak tersedia'}</td>
//             <td>${jadwal.jumat || 'Tidak tersedia'}</td>
//             <td>${jadwal.sabtu || 'Tidak tersedia'}</td>
//             <td>${jadwal.minggu || 'Tidak tersedia'}</td>
//         </tr>
//     `;

//     // Tampilkan modal
//     document.getElementById('scheduleModal').style.display = 'block';
// }

// Fungsi untuk menutup modal
function closeModal() {
    document.getElementById('scheduleModal').style.display = 'none';
}

// Tutup modal jika klik di luar area modal
window.addEventListener('click', function(event) {
    const modal = document.getElementById('scheduleModal');
    if (event.target === modal) {
        closeModal();
    }
});
</script>

    <!-- footer.php -->
    <div class="copyright" style="display: flex; justify-content: space-between; align-items: center; background-color: rgb(116, 136, 148); padding: 25px 25px;">
        <p>&#169; Copyright 2024 Klinik Prima Jaya. All rights reserved.</p>
        <p><i class='fas fa-users'></i> Total Pengunjung Website: <strong><?= $data['total_visitors']; ?></strong></p>
    </div>
    <script>
        // Ambil elemen tombol dan footer
        var scrollToTopBtn = document.getElementById("scrollToTopBtn");
        var footer = document.querySelector(".copyright");
        var whatsappBtn = document.querySelector(".whatsapp-float");

        // Menampilkan tombol saat scroll ke bawah
        window.onscroll = function () {
            if (window.scrollY > 630) {
                scrollToTopBtn.style.display = "flex"; // Tampilkan tombol scroll
            } else {
                scrollToTopBtn.style.display = "none"; // Sembunyikan tombol scroll
            }

            // Deteksi jika mendekati footer
            var footerTop = footer.getBoundingClientRect().top; // Jarak footer dari viewport
            var windowHeight = window.innerHeight;

            if (footerTop <= windowHeight) {
                // Pindahkan tombol scroll di atas footer
                scrollToTopBtn.style.bottom = (windowHeight - footerTop + 20) + "px";
                whatsappBtn.style.bottom = (windowHeight - footerTop + 80) + "px"; // WhatsApp tetap di atas tombol scroll
            } else {
                // Kembalikan posisi tetap
                scrollToTopBtn.style.bottom = "20px";
                whatsappBtn.style.bottom = "80px"; // Posisi WhatsApp tetap di atas tombol
            }
        };

        // Fungsi untuk scroll ke atas dengan efek smooth
        scrollToTopBtn.onclick = function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        };
    </script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>