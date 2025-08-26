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
                <p><a href="dashboard">Dashboard</a> / Beranda</p>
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
        <div class="card">
        <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
            <h3 class="card-title"><?= $data['title'] ?></h3>
            <a href="<?= base_url; ?>/thumbnail/tambah" class="btn float-right btn-xs" style="background-color: #ffffff; color: #486e86; border: 1px solid #ffffff;">
                <i class="fas fa-plus"></i> Tambah Gambar
            </a>
        </div>
            <div class="card-body">

                <!-- Tabel Data -->
                <div class="table-responsive" style="background-color:rgb(241, 246, 248); padding: 15px; border-radius: 5px;">
                    <table class="table table-bordered">
                    <thead style="background-color:rgb(96, 149, 182); color: white; text-align: center;">
                            <tr>
                                <th style="width: 10px">No</th>
                                <th>Thumbnail</th>
                                <th style="width: 150px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['thumbnail'])) : ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak Ada Gambar Thumbnail</td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($data['thumbnail'] as $row) : ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td style="text-align: center;">
                                            <?php if (!empty($row['gambar']) && file_exists('uploads/thumbnail/' . basename($row['gambar']))) : ?>
                                                <img src="<?= base_url; ?>/uploads/thumbnail/<?= basename($row['gambar']); ?>" alt="gambar" width="150" height="100" style="object-fit: contain; display: block; margin: 0 auto;">
                                            <?php else : ?>
                                                <span class="text-muted">Tidak ada gambar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?= base_url; ?>/thumbnail/edit/<?= $row['id'] ?>" class="btn btn-sm btn-info">Edit</a>
                                                <a href="<?= base_url; ?>/thumbnail/hapus/<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus gambar?');">Hapus</a>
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
