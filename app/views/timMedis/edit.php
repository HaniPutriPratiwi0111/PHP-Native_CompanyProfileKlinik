<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Informasi Tim Medis</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title">Form Edit Tim Medis</h3>
            </div>
            <!-- /.card-header -->

            <!-- Backend: Ambil nilai ahli_bidang yang sudah disimpan -->
            <?php
            $selectedAhliBidang = $data['tim_medis']['ahli_bidang'] ?? ''; // Ambil data dari array $data
            ?>

            <!-- form start -->
            <form action="<?= base_url; ?>/timMedis/updateTimMedis" method="POST" enctype="multipart/form-data">
                <!-- Input hidden untuk ID -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['tim_medis']['id'], ENT_QUOTES); ?>">
                <!-- Input hidden untuk menyimpan thumbnail lama -->
                <input type="hidden" name="current_thumbnail" value="<?= htmlspecialchars($data['tim_medis']['thumbnail'], ENT_QUOTES); ?>">

                <div class="card-body">
                    <!-- Nama -->
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               placeholder="Masukkan nama tim medis" 
                               value="<?= htmlspecialchars($data['tim_medis']['nama'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Lulusan -->
                    <div class="form-group">
                        <label for="lulusan">Lulusan</label>
                        <input type="text" class="form-control" id="lulusan" name="lulusan" 
                               placeholder="Masukkan lulusan tim medis" 
                               value="<?= htmlspecialchars($data['tim_medis']['lulusan'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Ahli Bidang -->
                    <div class="form-group">
                        <label for="ahli_bidang">Ahli Bidang</label>
                        <select class="form-control" id="ahli_bidang" name="ahli_bidang" required>
                            <option value="" disabled <?= empty($selectedAhliBidang) ? 'selected' : '' ?>>Pilih ahli bidang</option>
                            <option value="Dokter Umum" <?= $selectedAhliBidang === 'Dokter Umum' ? 'selected' : '' ?>>Dokter Umum</option>
                            <option value="Bidan" <?= $selectedAhliBidang === 'Bidan' ? 'selected' : '' ?>>Bidan</option>
                            <option value="Perawat" <?= $selectedAhliBidang === 'Perawat' ? 'selected' : '' ?>>Perawat</option>
                        </select>
                    </div>

                    <!-- Tahun Pengalaman -->
                    <div class="form-group">
                        <label for="tahun_pengalaman">Tahun Pengalaman</label>
                        <input type="number" class="form-control" id="tahun_pengalaman" name="tahun_pengalaman" 
                            value="<?= htmlspecialchars($data['tim_medis']['tahun_pengalaman'], ENT_QUOTES); ?>" 
                            placeholder="Masukkan jumlah tahun pengalaman" min="0" max="50" required>
                        <small class="text-muted">
                            Masukkan jumlah tahun pengalaman tenaga medis, misalnya: 10 untuk pengalaman 10 tahun. Bukan tahun seperti 2025.
                        </small>
                    </div>

                    <!-- Thumbnail -->
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">

                        <!-- Pratinjau Thumbnail Saat Ini -->
                        <?php if (!empty($data['tim_medis']['thumbnail'])) : ?>
                            <img src="<?= base_url; ?>/uploads/tim-medis/<?= basename($data['tim_medis']['thumbnail']); ?>" 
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
                    <a href="<?= base_url; ?>/timMedis" class="btn btn-danger">Batal</a>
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
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!allowedTypes.includes(file.type)) {
                alert('File yang diunggah harus berupa gambar dengan format jpg, jpeg, atau png.');
                return;
            }
            if (file.size > 2 * 1024 * 1024) { // Maksimal 2MB
                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('previewThumbnail');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
