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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

</head>

    <!-- Logo WhatsApp -->
    <a href="https://wa.me/6281360453564?text=Halo,%20Klinik%20Prima%20Jaya%20Tj.%20Haloban%0A%0ANama%20Saya%20:%0A%0AKeperluan%20:%0A" class="whatsapp-float" target="_blank">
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
            <img src="<?= base_url ?>/img/logo kerinci.jpeg" alt="Logo" class="logo">
        </div>
        
        <!-- Menu Icon -->
        <div class="header-icon">
            <i class="bx bx-menu" id="menu-icon"></i>
            <!-- Links -->
            <ul class="navbar">
                <li><a href="<?= base_url ?>/frontend/#beranda" class="active">Beranda</a></li>
                <li><a href="<?= base_url ?>/frontend/#tentang-kami">Tentang Kami</a></li>
                <li><a href="<?= base_url ?>/frontend/#timmedis">Tim Medis</a></li>
                <li><a href="<?= base_url ?>/frontend/#fasilitaslayanan">Fasilitas Layanan</a></li>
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
    // Deteksi scroll untuk navbar yang mengikuti scroll halaman
    window.addEventListener('scroll', function() {
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.navbar a');
        let currentSection = '';

        // Menentukan bagian mana yang sedang aktif berdasarkan scroll
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;

            if (window.scrollY >= sectionTop - 100 && window.scrollY < sectionTop + sectionHeight - 100) {
                currentSection = section.getAttribute('id');
            }
        });

        // Menambahkan class 'active' pada navbar sesuai dengan bagian yang sedang tampil
        navLinks.forEach(link => {
            link.classList.remove('active'); // Menghapus class aktif dari semua link
            if (link.getAttribute('href').includes(currentSection)) {
                link.classList.add('active'); // Menambahkan class aktif pada link yang sesuai
            }
        });

        // Menyembunyikan atau menampilkan top bar dan mengubah posisi navbar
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


    <!-- Home (Slideshow Section) -->
    <section class="home" id="beranda">
        <div class="home-text">
            <h1>
                <?php if (!empty($data['beranda']['title'])): ?>
                    <?= $data['beranda']['title']; ?>
                <?php else: ?>
                    Selamat Datang di Klinik Prima Jaya
                <?php endif; ?>
            </h1>
            <p>
                <?php if (!empty($data['beranda']['subtitle'])): ?>
                    <?= $data['beranda']['subtitle']; ?>
                <?php else: ?>
                    Dengan komitmen tinggi, kami menghadirkan layanan kesehatan terbaik untuk Anda dan keluarga dalam suasana yang nyaman dan profesional.
                <?php endif; ?>
            </p>
        </div>
        <div class="slideshow-container">
            <?php foreach ($data['thumbnail'] as $row) : ?>
            <div class="slide">
                <img src="<?= base_url ?>/<?= htmlspecialchars($row['gambar']); ?>" alt="Thumbnail Image">
            </div>
            <?php endforeach; ?>
            <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
            <a class="next" onclick="changeSlide(1)">&#10095;</a>
        </div>
    </section>

    <script>
        // Toggle navbar on menu icon click
        const menuIcon = document.getElementById('menu-icon');
        const navbar = document.querySelector('.navbar');
        menuIcon.addEventListener('click', () => {
            navbar.classList.toggle('active');
        });

        // Scroll active link
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = document.querySelectorAll('.navbar a');
            const sections = document.querySelectorAll('section');

            // Menambahkan event listener klik pada setiap link
            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    navLinks.forEach(nav => nav.classList.remove('active'));
                    e.target.classList.add('active');
                });
            });

            function updateActiveLink() {
                let currentSection = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;

                    if (window.scrollY >= sectionTop - sectionHeight / 3 && window.scrollY < sectionTop + sectionHeight) {
                        currentSection = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href').substring(1) === currentSection) {
                        link.classList.add('active');
                    }
                });
            }

            window.addEventListener('scroll', updateActiveLink);
            updateActiveLink();
        });

        // Slideshow functionality
        let slideIndex = 0;

        function changeSlide(n) {
            const slides = document.querySelectorAll('.slideshow-container .slide');
            slideIndex += n;

            if (slideIndex < 0) slideIndex = slides.length - 1; // Jika kurang dari slide pertama, kembali ke slide terakhir
            if (slideIndex >= slides.length) slideIndex = 0;   // Jika melebihi slide terakhir, kembali ke slide pertama

            slides.forEach((slide, index) => {
                slide.style.display = index === slideIndex ? 'block' : 'none'; // Tampilkan slide aktif
            });
        }

    // Autoplay slideshow
    function autoPlaySlide() {
        changeSlide(1); // Pindah ke slide berikutnya
        setTimeout(autoPlaySlide, 5000); // Ganti slide setiap 5 detik
    }

    // Initial setup for slideshow
    document.addEventListener('DOMContentLoaded', () => {
        changeSlide(0); // Tampilkan slide pertama
        autoPlaySlide(); // Mulai autoplay
    });
    </script>
</section>

    <!-- About -->
    <section class="tentang-kami" id="tentang-kami" data-aos="fade-up">
        <div class="heading" data-aos="fade-right">
            <h2>Tentang Kami</h2>
            <p class="subtitle">Melayani dengan Dedikasi dan Profesionalisme</p>
        </div>
        <div class="about-container">
            <!-- Kolom Deskripsi -->
            <div class="about-text" data-aos="fade-left">
                <p>
                <?php if (!empty($data['tentang_kami']['deskripsi_singkat'])): ?>
        <?= $data['tentang_kami']['deskripsi_singkat']; ?>
        <?php else: ?>
        <?php endif; ?>
                </p>
                <a href="<?= base_url ?>/frontend/tentang_kami" class="btn-btn">Lihat Selengkapnya</a>
            </div>
            <!-- Kolom Foto Direktur -->
            <div class="about-img" data-aos="zoom-in">
            <?php if (!empty($data['tentang_kami']['thumbnail'])) : ?>
                <img src="<?= base_url; ?>/<?= $data['tentang_kami']['thumbnail']; ?>" alt="Foto Direktur" style="width: 270px; height: 270px; border-radius: 50%; object-fit: cover;">
            <?php endif; ?>

                <div class="director-details" data-aos="fade-up">
                    <p class="director-name">
                        <?php if (!empty($data['tentang_kami']['nama_direktur'])): ?>
                            <?= $data['tentang_kami']['nama_direktur']; ?>
                        <?php else: ?>
                            dr. Goodman P. Sinurat
                        <?php endif; ?>
                    </p>

                    <p class="director-title">
                        <?php if (!empty($data['tentang_kami']['title_direktur'])): ?>
                            <?= $data['tentang_kami']['title_direktur']; ?>
                        <?php else: ?>
                            Lulusan IT Medika Indonesia<br>(Direktur Klinik Prima Jaya)
                        <?php endif; ?>
                    </p>
                </div>

                <div class="hover-message" data-aos="fade-up">
                    <?php if (!empty($data['tentang_kami']['desk_direktur'])): ?>
                        <?= $data['tentang_kami']['desk_direktur']; ?>
                    <?php else: ?>
                        "Sebagai direktur Klinik Prima Jaya, saya berkomitmen untuk memastikan setiap pasien mendapatkan perawatan yang terbaik dengan sentuhan profesionalisme dan empati. Kami ada di sini untuk mendukung kesehatan Anda dan keluarga."
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

   <!-- Tim Medis -->
    <section class="timmedis" id="timmedis" data-aos="fade-up">
        <div class="heading" data-aos="fade-right">
            <h2>Tim Medis</h2>
            <p class="subtitle">Berkenalan dengan tim medis profesional kami</p>
        </div>
        <div class="timmedis-container">
            <?php 
            $limit = 4;
            $dokterCount = 0;
            foreach($data['tim_medis'] as $row): 
                if ($dokterCount >= $limit) break;
                $dokterCount++;
            ?>
            <div class="card" onclick="showSchedule(<?= $row['id'] ?>, '<?= $row['nama'] ?>')" data-aos="zoom-in">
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
        <div class="lihat-selengkapnya" data-aos="fade-up">
            <a href="<?= base_url ?>/frontend/tim_medis/<?= $row['id'] ?>" class="btn-lengkap">Lihat Selengkapnya</a>
        </div>
    </section>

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

<script>
    // Inisialisasi AOS
    AOS.init({
        duration: 1000, // Durasi animasi (ms)
        once: true      // Animasi hanya diputar sekali
    });
</script>

    <!-- Fasilitas Layanan -->
    <section class="fasilitaslayanan" id="fasilitaslayanan" data-aos="fade-up" data-aos-duration="1000">
        <div class="heading">
            <h2>Fasilitas & Layanan</h2>
            <p class="subtitle">Layanan lengkap dengan fasilitas terbaik untuk kesehatan Anda</p>
        </div>

        <!-- Container Fasilitas layanan -->
        <div class="fasilitaslayanan-container" data-aos="fade-up" data-aos-duration="1500">
            <?php if (!empty($data['fasilitas_layanan']) && is_array($data['fasilitas_layanan'])): ?>
                <?php foreach ($data['fasilitas_layanan'] as $row): ?>
                    <div class="box" data-aos="fade-up" data-aos-duration="2000">
                        <!-- Trigger Modal -->
                        <div class="open-modal-btn" 
                            data-id="<?= htmlspecialchars($row['id']) ?>" 
                            data-thumbnail="<?= htmlspecialchars(base_url . '/' . $row['thumbnail']) ?>" 
                            data-nama="<?= htmlspecialchars($row['nama']) ?>" 
                            data-deskripsi="<?= htmlspecialchars(strip_tags($row['deskripsi'])) ?>">
                            <div class="image-container">
                                <img src="<?= htmlspecialchars(base_url . '/' . $row['thumbnail']) ?>" 
                                    alt="<?= htmlspecialchars($row['nama']) ?>" 
                                    class="thumbnail">
                                <!-- Ikon dan Overlay -->
                                <div class="overlay">
                                    <i class="icon fas fa-stethoscope"></i>
                                </div>
                            </div>
                            <div class="title-container">
                                <h3><?= htmlspecialchars($row['nama']) ?></h3>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align:center;">
                    <p style="background-color:red; display:inline-block; padding:10px 20px;">
                        Data fasilitas dan layanan tidak tersedia.
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Modal Pop-Up -->
        <div id="facilityModal" class="modal-overlay" style="display: none;">
            <div class="modal-container">
                <span id="closeFacilityModal" class="close-btn">&times;</span>
                <div class="modal-content">
                    <img id="facilityImage" src="" alt="Modal Thumbnail" class="modal-image">
                    <h3 id="facilityTitle" class="modal-title"></h3>
                    <p id="facilityDescription" class="modal-description"></p>
                </div>
            </div>
        </div>
    </section>

<!-- // Modal Handling -->
<script>
// Modal Handling
let openModalButtons = document.querySelectorAll('.open-modal-btn');
let closeFacilityModal = document.querySelector('#closeFacilityModal');
let modalOverlay = document.querySelector('#facilityModal');

// Elemen Konten Modal
let modalImage = document.querySelector('#facilityImage');
let facilityTitle = document.querySelector('#facilityTitle');
let facilityDescription = document.querySelector('#facilityDescription');

// Section fasilitaslayanan untuk scroll
let sectionFasilitas = document.querySelector('.fasilitaslayanan');

// Buka Modal
openModalButtons.forEach(button => {
    button.addEventListener('click', () => {
        // Ambil data dari atribut data-*
        let imageSrc = button.getAttribute('data-thumbnail');
        let title = button.getAttribute('data-nama');
        let description = button.getAttribute('data-deskripsi');

        // Isi modal dengan data dinamis
        modalImage.src = imageSrc;
        facilityTitle.textContent = title;
        facilityDescription.textContent = description;

        // Tampilkan modal dan kunci scroll halaman
        modalOverlay.classList.add('show');
        modalOverlay.style.display = 'flex'; // Rata tengah
        document.body.classList.add('modal-open'); // Nonaktifkan scroll body

        // Aktifkan scroll hanya pada section fasilitas
        sectionFasilitas.style.overflowY = 'auto';
    });
});

// Tutup Modal
closeFacilityModal.addEventListener('click', () => {
    // Sembunyikan modal
    modalOverlay.classList.remove('show');
    modalOverlay.style.display = 'none'; // Sembunyikan kembali

    // Aktifkan kembali scroll halaman
    document.body.classList.remove('modal-open'); // Aktifkan scroll body
    sectionFasilitas.style.overflowY = 'hidden';
});

// Tutup modal jika klik di luar konten
window.addEventListener('click', (e) => {
    if (e.target === modalOverlay) {
        modalOverlay.classList.remove('show');
        modalOverlay.style.display = 'none'; // Sembunyikan kembali

        // Aktifkan kembali scroll halaman
        document.body.classList.remove('modal-open');
        sectionFasilitas.style.overflowY = 'hidden';
    }
});
</script>

<!-- Event -->
<?php if (empty($data['event'])) : ?>
    <section class="event" id="event" data-aos="fade-up" data-aos-duration="1000">
        <div class="heading">
            <h2>Event</h2>
            <p class="subtitle">Jangan lewatkan event menarik yang kami adakan di Klinik Prima Jaya.</p>
            <p class="no-event-message">Belum ada event terbaru atau semua event telah selesai.</p>
        </div>
        <div class="lihat-galeri" data-aos="fade-up" data-aos-duration="2000">
            <a href="<?= base_url; ?>/frontend/gallery_event" class="btn-galeri">Lihat Semua Event</a>
        </div>
    </section>
<?php else : ?>
    <section class="event" id="event" data-aos="fade-up" data-aos-duration="1000">
        <div class="heading" data-aos="fade-up" data-aos-duration="1500">
            <h2>Event</h2>
            <p class="subtitle">Jangan lewatkan event menarik yang kami adakan di Klinik Prima Jaya.</p>
        </div>
        <div class="lihat-galeri" data-aos="fade-up" data-aos-duration="2000">
            <a href="<?= base_url; ?>/frontend/gallery_event" class="btn-galeri">Lihat Galeri Event</a>
        </div>
        <div class="event-container">
            <?php foreach ($data['event'] as $row) : ?>
                <div class="event-card" data-id="<?= $row['id'] ?>" data-start="<?= $row['tanggal_mulai'] ?>" data-end="<?= $row['tanggal_selesai'] ?>" data-aos="fade-up" data-aos-duration="2500">
                    <div class="event-image">
                        <?php if (!empty($row['thumbnail']) && file_exists('uploads/event/' . basename($row['thumbnail']))) : ?>
                            <img src="<?= base_url; ?>/uploads/event/<?= basename($row['thumbnail']); ?>" alt="Event <?= $row['title'] ?>">
                        <?php else : ?>
                            <span class="text-muted">Tidak ada gambar</span>
                        <?php endif; ?>
                    </div>
                    <div class="event-info border p-3 mb-3">
                        <p style="text-transform: uppercase; text-align:center; margin-bottom: 20px;"><strong><?= $row['title'] ?></strong></p>
                        <p><strong>Tanggal Mulai:</strong> <?= !empty($row['tanggal_mulai']) ? date('d M Y', strtotime($row['tanggal_mulai'])) : 'Tanggal tidak tersedia'; ?></p>
                        <p><strong>Tanggal Selesai:</strong> <?= !empty($row['tanggal_selesai']) ? date('d M Y', strtotime($row['tanggal_selesai'])) : 'Tanggal tidak tersedia'; ?></p>
                        <p><strong>Waktu:</strong> <?= !empty($row['waktu']) ? date('H:i', strtotime($row['waktu'])) : 'Waktu tidak tersedia'; ?></p>
                        <p><strong>Tempat:</strong> <?= $row['tempat'] ?></p>
                        <div class="event-status" style="
                            <?php
                                $current_date = date('Y-m-d');
                                $start_date = date('Y-m-d', strtotime($row['tanggal_mulai']));
                                $end_date = date('Y-m-d', strtotime($row['tanggal_selesai']));
                                $day_difference = (strtotime($current_date) - strtotime($start_date)) / (60 * 60 * 24) + 1;

                                if ($current_date < $start_date) {
                                    echo 'color: #ffcc00;'; // Warna untuk event yang akan datang (Mendatang)
                                } elseif ($current_date > $end_date) {
                                    echo 'color: #dc3545;'; // Warna untuk event yang sudah selesai (Selesai)
                                } else {
                                    echo 'color: #28a745;'; // Warna untuk event yang sedang berlangsung (Sedang berlangsung)
                                }
                            ?>
                        ">
                            <?php
                                if ($current_date < $start_date) {
                                    $days_until_start = (strtotime($start_date) - strtotime($current_date)) / (60 * 60 * 24);
                                    echo 'Mendatang (Dimulai ' . $days_until_start . ' hari lagi)';
                                } elseif ($current_date > $end_date) {
                                    echo 'Selesai (Event ini telah selesai)';
                                } else {
                                    echo 'Sedang berlangsung (Hari ke-' . $day_difference . ')';
                                }
                            ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <script>
        // Fungsi untuk menghitung selisih hari antara dua tanggal
        function calculateDaysDifference(startDate, endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            const difference = (end - start) / (1000 * 3600 * 24); // Menghitung selisih dalam hari
            return difference;
        }

        // Menyembunyikan event yang sudah selesai lebih dari 2 hari
        document.addEventListener("DOMContentLoaded", function() {
            const eventCards = document.querySelectorAll('.event-card');

            eventCards.forEach(function(card) {
                const endDate = card.getAttribute('data-end');
                const currentDate = new Date();
                const eventEndDate = new Date(endDate);

                // Menambahkan 2 hari ke tanggal selesai event
                eventEndDate.setDate(eventEndDate.getDate() + 2);

                // Jika tanggal selesai lebih dari 2 hari yang lalu, sembunyikan card
                if (currentDate > eventEndDate) {
                    card.style.display = 'none';
                }
            });
        });
    </script>


<?php endif; ?>

<!-- Edukasi -->
<section class="edukasi" id="edukasi" data-aos="fade-up" data-aos-duration="1000">
    <div class="heading" data-aos="fade-up" data-aos-duration="1500">
        <h2>Edukasi</h2>
        <p class="subtitle">Informasi Terpercaya untuk Hidup Sehat dan Berkualitas</p>
    </div>
    <div class="carousel-container" data-aos="fade-up" data-aos-duration="2000">
        <button class="carousel-btn prev" id="prevBtn" style="display: none;">❮</button>
        <div class="carousel">
            <?php foreach ($data['edukasi'] as $row): ?>
                <div class="carousel-item" data-aos="zoom-in" data-aos-duration="1000">
                    <img src="<?= base_url ?>/<?= $row['thumbnail'] ?>" alt="Thumbnail">
                    <h3><?= $row['title'] ?></h3>
                    <p class="description-edukasi"><?= $row['deskripsi_singkat'] ?></p>
                    <a href="<?= base_url ?>/frontend/edukasi/<?= $row['id'] ?>" class="btn-btn">Lihat Selengkapnya</a>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-btn next" id="nextBtn">❯</button>
    </div>
    <div class="carousel-indicators" id="carouselIndicators" data-aos="fade-up" data-aos-duration="2500"></div>
</section>

    <!-- Script -->
    <script>
        const carousel = document.querySelector('.carousel');
        const prevButton = document.getElementById('prevBtn');
        const nextButton = document.getElementById('nextBtn');
        const items = document.querySelectorAll('.carousel-item');
        const indicatorsContainer = document.getElementById('carouselIndicators');

        let currentIndex = 0;
        const totalItems = items.length;
        const itemsToShow = 3; // Menampilkan 3 item
        const totalSlides = totalItems - itemsToShow + 1; // Total slide yang bisa ditampilkan

        // Fungsi untuk memperbarui tampilan tombol
        const updateButtonsVisibility = () => {
            if (totalItems <= itemsToShow) {
                prevButton.style.display = 'none';
                nextButton.style.display = 'none';
            } else {
                prevButton.style.display = currentIndex === 0 ? 'none' : 'block';
                nextButton.style.display = currentIndex === totalSlides - 1 ? 'none' : 'block';
            }
        };

        // Membuat indikator bulat
        const createIndicators = () => {
            indicatorsContainer.innerHTML = '';
            if (totalItems > itemsToShow) { // Tampilkan indikator hanya jika slide lebih dari yang ditampilkan
                for (let i = 0; i < totalSlides; i++) {
                    const dot = document.createElement('span');
                    dot.classList.add('indicator-dot');
                    if (i === currentIndex) dot.classList.add('active');
                    dot.addEventListener('click', () => {
                        currentIndex = i;
                        updateCarousel();
                    });
                    indicatorsContainer.appendChild(dot);
                }
            }
        };

        // Fungsi untuk memperbarui tampilan carousel
        const updateCarousel = () => {
            const itemWidth = items[0].clientWidth + 20; // Lebar item + margin
            carousel.style.transform = `translateX(-${currentIndex * itemWidth}px)`;

            // Perbarui tombol navigasi
            updateButtonsVisibility();

            // Perbarui indikator
            document.querySelectorAll('.indicator-dot').forEach((dot, index) => {
                dot.classList.toggle('active', index === currentIndex);
            });
        };

        // Event listener untuk tombol prev dan next
        prevButton.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateCarousel();
            }
        });

        nextButton.addEventListener('click', () => {
            if (currentIndex < totalSlides - 1) {
                currentIndex++;
                updateCarousel();
            }
        });

        // Inisialisasi carousel
        window.addEventListener('load', () => {
            createIndicators();
            updateCarousel();
        });
        window.addEventListener('resize', updateCarousel);
    </script>


   <!-- Hubungi Kami -->
    <section id="contact" data-aos="fade-up" data-aos-duration="1000">
        <h2 data-aos="fade-right" data-aos-duration="1200">Hubungi Kami</h2>
        <p class="subtitle" data-aos="fade-right" data-aos-duration="1400">Hubungi Kami untuk Layanan Lebih Lanjut</p>
        <div class="contact-container">
            <!-- Kolom kiri: Informasi Kontak -->
            <div class="contact-detail" data-aos="fade-left" data-aos-duration="1600">
                <?php if (!empty($data['hubungi_kami'])): ?>            
                    <h3>Alamat Klinik</h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($data['hubungi_kami']['alamat'] ?? 'Alamat belum tersedia'); ?></p>
                    <br>
                    <h3>Kontak Whatsapp</h3>
                    <p><i class="fas fa-phone"></i> 
                        <a href="<?= $data['hubungi_kami']['link_wa']; ?>"><?= $data['hubungi_kami']['nomor_kontak']; ?></a>
                    </p>
                    <br>
                    <h3>Email</h3>
                    <p><i class="fas fa-envelope"></i>
                        <a href="mailto:<?= htmlspecialchars($data['hubungi_kami']['email'] ?? ''); ?>" target="_blank">
                            <?= htmlspecialchars($data['hubungi_kami']['email'] ?? 'Email belum tersedia'); ?>
                        </a>
                    </p>
                    <br>
                    <h3>Akun Sosial Media Kami :</h3>

                    <p>
                        <a href="<?= $data['hubungi_kami']['facebook']; ?>" target="_blank">
                        <i class="fab fa-facebook"></i> 
                            Facebook
                        </a>
                    </p>
                    
                    <p>
                        <a href="<?= $data['hubungi_kami']['instagram']; ?>" target="_blank">
                        <i class="fab fa-instagram"></i> 
                            Instagram
                        </a>
                    </p>
                <?php else: ?>
                    <p>Informasi kontak tidak tersedia.</p>
                <?php endif; ?>
            </div>
            <!-- Kolom kanan: Peta -->
            <div class="contact-map" data-aos="zoom-in" data-aos-duration="1800">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.218809899164!2d100.08750397396192!3d2.433971257134621!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30329d000360d6b1%3A0x7da14b5603a5a255!2sKlinik%20Prima%20Jaya%20Tanjung%20Haloban!5e0!3m2!1sid!2sid!4v1732202241936!5m2!1sid!2sid" 
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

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

    <!-- Home -->
     <script src="<?= base_url?>/main.js"></script>
     <script>
        let currentSlideIndex = 0;

        function showSlide(index) {
            const slides = document.querySelectorAll('.slide');
            console.log("Current slide index:", index); // Log index slide
            if (index >= slides.length) currentSlideIndex = 0;
            if (index < 0) currentSlideIndex = slides.length - 1;

            slides.forEach((slide, i) => {
                slide.style.display = i === currentSlideIndex ? 'block' : 'none';
            });
            }


            function changeSlide(step) {
            currentSlideIndex += step;
            showSlide(currentSlideIndex);
            }

            // Tampilkan slide pertama saat halaman dimuat
            showSlide(currentSlideIndex);

            // Tambahkan auto-slide (opsional)
            setInterval(() => changeSlide(1), 5000); // Ganti slide setiap 5 detik
     </script>
</body>
</html>