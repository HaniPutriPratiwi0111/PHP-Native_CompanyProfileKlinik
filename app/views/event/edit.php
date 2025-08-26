<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Informasi Event</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title">Form Edit Event</h3>
            </div>
            <!-- /.card-header -->

            <!-- form start -->
            <form action="<?= base_url; ?>/event/updateEvent" method="POST" enctype="multipart/form-data">
                <!-- Input hidden untuk ID -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['event']['id'], ENT_QUOTES); ?>">
                <!-- Input hidden untuk menyimpan thumbnail lama -->
                <input type="hidden" name="current_thumbnail" value="<?= htmlspecialchars($data['event']['thumbnail'], ENT_QUOTES); ?>">

                <div class="card-body">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="Masukkan judul event" 
                               value="<?= htmlspecialchars($data['event']['title'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="form-group">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" 
                               value="<?= htmlspecialchars($data['event']['tanggal_mulai'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Tanggal selesai -->
                    <div class="form-group">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" 
                               value="<?= htmlspecialchars($data['event']['tanggal_selesai'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- tempat -->
                    <div class="form-group">
                        <label for="tempat">Tempat</label>
                        <input type="text" class="form-control" id="tempat" name="tempat" 
                               placeholder="Masukkan tempat event" 
                               value="<?= htmlspecialchars($data['event']['tempat'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Waktu -->
                    <div class="form-group">
                        <label for="waktu">Waktu Mulai Event</label>
                        <input type="time" class="form-control" id="waktu" name="waktu" placeholder="Contoh: 11:00 WIB" value="<?= htmlspecialchars($data['event']['waktu'], ENT_QUOTES); ?>">
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status" disabled>
                            <option value="mendatang" <?= $data['event']['status'] == 'mendatang' ? 'selected' : ''; ?>>Mendatang</option>
                            <option value="berlangsung" <?= $data['event']['status'] == 'berlangsung' ? 'selected' : ''; ?>>Berlangsung</option>
                            <option value="selesai" <?= $data['event']['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>

                    <!-- Thumbnail -->
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">

                        <!-- Pratinjau Thumbnail Saat Ini -->
                        <?php if (!empty($data['event']['thumbnail'])) : ?>
                            <img src="<?= base_url; ?>/uploads/event/<?= basename($data['event']['thumbnail']); ?>" 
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
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url; ?>/event" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
    // Pratinjau gambar baru ketika memilih file
    document.getElementById('thumbnail').addEventListener('change', function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('previewThumbnail');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            // Jika tidak ada file dipilih, sembunyikan pratinjau
            document.getElementById('previewThumbnail').style.display = 'none';
        }
    });
</script>
