<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Informasi Edukasi</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title">Form Edit Edukasi</h3>
            </div>
            <!-- /.card-header -->

            <!-- form start -->
            <form enctype="multipart/form-data">
              
                <div class="card-body">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="Masukkan title edukasi" 
                               value="<?= htmlspecialchars($data['edukasi']['title'], ENT_QUOTES); ?>" readonly>
                    </div>

                    <!-- Deskripsi Singkat -->
                    <div class="form-group">
                        <label for="deskripsi_singkat">Deskripsi Singkat</label>
                        <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="3" 
                                  placeholder="Masukkan deskripsi singkat edukasi" readonly><?= htmlspecialchars($data['edukasi']['deskripsi_singkat'], ENT_QUOTES); ?></textarea>
                    </div>

                <!-- Deskripsi Lengkap -->
                <div class="form-group">
                    <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
                    <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="6" 
                            placeholder="Masukkan deskripsi lengkap edukasi" readonly><?= strip_tags($data['edukasi']['deskripsi_lengkap']); ?></textarea>
                </div>

                    <!-- Tanggal Publish -->
                    <div class="form-group">
                        <label for="tanggal_publish">Tanggal Publish</label>
                        <input type="date" class="form-control" id="tanggal_publish" name="tanggal_publish" 
                               value="<?= htmlspecialchars($data['edukasi']['tanggal_publish'], ENT_QUOTES); ?>" readonly>
                    </div>

                    <!-- Thumbnail -->
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">

                        <!-- Pratinjau Thumbnail Saat Ini -->
                        <?php if (!empty($data['edukasi']['thumbnail'])) : ?>
                            <img src="<?= base_url; ?>/uploads/edukasi/<?= basename($data['edukasi']['thumbnail']); ?>" 
                                 alt="Thumbnail Saat Ini" 
                                 id="previewThumbnail" 
                                 style="max-height: 150px; display: block; margin-top: 10px; object-fit: cover;">
                        <?php else : ?>
                            <p class="text-muted mt-2">Tidak ada gambar.</p>
                        <?php endif; ?>
                        <small class="text-muted mt-2">Hanya file dengan format: jpg, jpeg, dan png.</small>
                    </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <a href="<?= base_url; ?>/edukasi" class="btn btn-danger">kembali</a>
                </div>
            </form>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

