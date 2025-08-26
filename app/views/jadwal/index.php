<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= $data['title']; ?></h1>
                </div>
                <div class="col-sm-6 text-right">
                    <p><a href="dashboard">Dashboard</a> / Jadwal Medis</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <?php Flasher::Message(); ?>
            </div>
        </div>

        <!-- Card -->
        <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
            <h3 class="card-title"><?= $data['title']; ?></h3>
            <a href="<?= base_url; ?>/jadwalMedis/tambah" class="btn float-right btn-xs" style="background-color: #ffffff; color: #486e86; border: 1px solid #ffffff;">
                <i class="fas fa-plus"></i> Tambah Jadwal Medis
            </a>
        </div>
        <div class="card-body">
            <!-- Form Pencarian -->
            <form action="<?= base_url; ?>/jadwalMedis/cari" method="post">
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cari berdasarkan nama tim medis" name="key" value="<?= htmlspecialchars($_POST['key'] ?? '', ENT_QUOTES); ?>">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                                    <a class="btn btn-outline-danger" href="<?= base_url; ?>/jadwalMedis">Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- Tabel Data -->
            <div class="table-responsive" style="background-color:rgb(241, 245, 250); padding: 15px; border-radius: 5px;">
                <table class="table table-bordered">
                    <thead style="background-color:rgb(96, 149, 182); color: white; text-align: center;">
                        <tr>
                            <th style="width: 10px">No</th>
                            <th>Nama Tim Medis</th>
                            <th>Senin</th>
                            <th>Selasa</th>
                            <th>Rabu</th>
                            <th>Kamis</th>
                            <th>Jum'at</th>
                            <th>Sabtu</th>
                            <th>Minggu</th>
                            <th style="width: 150px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['jadwal_medis'])) : ?>
                            <tr>
                                <td colspan="10" class="text-center">Tidak ada data jadwal medis.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; ?>
                            <?php foreach ($data['jadwal_medis'] as $row) : ?>
                                <tr>
                                    <td><?= $no++; ?></td> <!-- Nomor urut bertambah otomatis -->
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['senin']; ?></td>
                                    <td><?= $row['selasa']; ?></td>
                                    <td><?= $row['rabu']; ?></td>
                                    <td><?= $row['kamis']; ?></td>
                                    <td><?= $row['jumat']; ?></td>
                                    <td><?= $row['sabtu']; ?></td>
                                    <td><?= $row['minggu']; ?></td>
                                    <td style="text-align: center;">
                                        <div class="btn-group">
                                            <a href="<?= base_url; ?>/jadwalMedis/edit/<?= $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                            <a href="<?= base_url; ?>/jadwalMedis/hapus/<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus tim medis?');">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
