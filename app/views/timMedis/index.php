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
                <p><a href="dashboard">Dashboard</a> / Tim Medis</p>
            </div>  
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <?php Flasher::Message(); ?>
            </div>
        </div>

        <!-- Default box -->
        <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
            <h3 class="card-title"><?= $data['title'] ?></h3>
            <a href="<?= base_url; ?>/timMedis/tambah" class="btn float-right btn-xs" style="background-color: #ffffff; color: #486e86; border: 1px solid #ffffff;">
                <i class="fas fa-plus"></i> Tambah Tim Medis
            </a>
        </div>
            <div class="card-body">
                <!-- Form Pencarian -->
                <form action="<?= base_url; ?>/timMedis/cari" method="post">
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cari berdasarkan nama tim medis" name="key" value="<?= htmlspecialchars($_POST['key'] ?? '', ENT_QUOTES); ?>">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                                    <a class="btn btn-outline-danger" href="<?= base_url; ?>/timMedis">Reset</a>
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
                                <th>Nama</th>
                                <th>Lulusan</th>
                                <th>Ahli Bidang</th>
                                <th>Berapa Tahun Pengalaman</th>
                                <th>Foto</th>
                                <th style="width: 150px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['tim_medis'])) : ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data tim medis.</td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($data['tim_medis'] as $row) : ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $row['nama']; ?></td>
                                        <td><?= $row['lulusan']; ?></td>
                                        <td><?= $row['ahli_bidang']; ?></td>
                                        <td><?= $row['tahun_pengalaman']; ?></td>
                                        <td style="text-align: center;">
                                            <?php if (!empty($row['thumbnail']) && file_exists('uploads/tim-medis/' . basename($row['thumbnail']))) : ?>
                                                <img src="<?= base_url; ?>/uploads/tim-medis/<?= basename($row['thumbnail']); ?>" alt="<?= $row['nama']; ?>" width="150" height="100" style="object-fit: contain; display: block; margin: 0 auto;">
                                            <?php else : ?>
                                                <span class="text-muted">Tidak ada gambar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?= base_url; ?>/timMedis/edit/<?= $row['id'] ?>" class="btn btn-sm btn-info">Edit</a>
                                                <a href="<?= base_url; ?>/timMedis/hapus/<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus tim medis?');">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $no++; endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
