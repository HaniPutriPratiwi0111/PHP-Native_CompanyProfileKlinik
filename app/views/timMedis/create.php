<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Tim Medis</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title">Form Tambah Tim Medis</h3>
            </div>
            <!-- /.card-header -->

            <!-- Form Create Tim Medis -->
            <form role="form" action="<?= base_url; ?>/timMedis/simpanTimMedis" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                    <!-- Nama -->
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama" required>
                    </div>

                    <!-- Lulusan -->
                    <div class="form-group">
                        <label for="lulusan">Lulusan</label>
                        <input type="text" class="form-control" id="lulusan" name="lulusan" placeholder="Masukkan lulusan" required>
                    </div>

                    <!-- Ahli Bidang -->
                    <div class="form-group">
                        <label for="ahli_bidang">Ahli Bidang</label>
                        <select class="form-control" id="ahli_bidang" name="ahli_bidang" required>
                            <option value="" disabled selected>Pilih ahli bidang</option>
                            <option value="Dokter Umum">Dokter Umum</option>
                            <option value="Bidan">Bidan</option>
                            <option value="Perawat">Perawat</option>
                        </select>
                    </div>

                    <!-- Tahun Pengalaman -->
                    <div class="form-group">
                        <label for="tahun_pengalaman">Tahun Pengalaman</label>
                        <input type="number" class="form-control" id="tahun_pengalaman" name="tahun_pengalaman" placeholder="Masukkan jumlah tahun pengalaman" min="0" max="50" required>
                        <small class="text-muted">
                            Masukkan jumlah tahun pengalaman tenaga medis, misalnya: 10 untuk pengalaman 10 tahun. Bukan tahun seperti 2025.
                        </small>
                    </div>

                    <!-- Thumbnail -->
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*" required>
                        <small class="text-muted mt-2">Hanya file dengan format: jpg, jpeg, dan png.</small>
                        <!-- Elemen untuk preview gambar -->
                        <img id="previewThumbnail" src="#" alt="Preview Gambar" style="display: none; margin-top: 10px; max-width: 200px; height: auto; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                    </div>
                </div>

                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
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

