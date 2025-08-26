<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= $data['title']; ?></h1>
                    <p>Dashboard Admin - Kelola website dan pantau semua aktivitas</p>
                </div>
                <div class="col-sm-6 text-right">
                    <p><a href=""></a> / Dashboard</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Fasilitas & Layanan -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info transition-box">
                        <div class="inner">
                            <h3><?= isset($data['fasilitas_layanan']) ? $data['fasilitas_layanan'] : '0'; ?></h3>
                            <p>Fasilitas & Layanan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <a href="fasilitasLayanan" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- Event -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-green transition-box">
                        <div class="inner">
                            <h3><?= isset($data['event']) ? $data['event'] : '0'; ?></h3>
                            <p>Event</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <a href="event" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- Edukasi -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-purple transition-box">
                        <div class="inner">
                            <h3><?= isset($data['edukasi']) ? $data['edukasi'] : '0'; ?></h3>
                            <p>Edukasi</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <a href="edukasi" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- Tim Medis -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-maroon transition-box">
                        <div class="inner">
                            <h3><?= isset($data['tim_medis']) ? $data['tim_medis'] : '0'; ?></h3>
                            <p>Tim Medis</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <a href="timMedis" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Panduan -->
            <div class="row mt-4">
                <div class="col-lg-8 offset-lg-2">
                    <div class="alert">
                        <h5><i class="fas fa-info-circle"></i> Panduan Penggunaan Dashboard</h5>
                        <p>Berikut adalah panduan singkat untuk membantu Anda mengelola setiap bagian di dashboard ini:</p>
                        <ul>
                            <li><i class="fas fa-stethoscope"></i> <strong>Fasilitas & Layanan</strong>: Menampilkan jumlah fasilitas dan layanan yang tersedia di klinik Anda.</li>
                            <li><i class="fas fa-calendar-check"></i> <strong>Event</strong>: Menampilkan daftar event yang akan datang.</li>
                            <li><i class="fas fa-book-reader"></i> <strong>Edukasi</strong>: Bagian ini menunjukkan jumlah artikel edukasi yang telah diterbitkan.</li>
                            <li><i class="fas fa-user-md"></i> <strong>Tim Medis</strong>: Menampilkan jumlah anggota tim medis yang ada.</li>
                        </ul>
                        <p>Gunakan menu di atas untuk mengelola setiap kategori dan pastikan semua informasi tetap terupdate!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- CSS -->
<style>
    .transition-box {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        padding: 20px;
        background-color: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .transition-box:hover {
        transform: translateY(-10px);
        box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.15);
    }

    .alert {
        background: linear-gradient(to bottom,rgb(231, 234, 240),rgb(230, 237, 252));
        border: 1px solid #d1e7ff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        padding: 15px;
        font-size: 14px;
    }

    .alert h5 {
        font-weight: bold;
        color: #333;
    }

    .alert ul li {
        padding-left: 10px;
        margin-bottom: 5px;
    }

    .small-box-footer {
        display: block;
        text-align: center;
        background: rgba(255, 255, 255, 0.2);
        padding: 10px;
        border-radius: 0 0 15px 15px;
    }

    .col-lg-3 .small-box.bg-green {
        background: linear-gradient(135deg, #00b894, #00cec9);
    }

    .col-lg-3 .small-box.bg-purple {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
    }

    .col-lg-3 .small-box.bg-maroon {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
    }

    .text-right small a {
        text-decoration: none;
        color: #3498db;
    }

    .text-right small a:hover {
        text-decoration: underline;
    }
</style>
