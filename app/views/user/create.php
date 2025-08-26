<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= $data['title']; ?></h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><?= $data['title']; ?></h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form role="form" action="<?= base_url; ?>/user/simpanUser" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama..." name="nama">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" placeholder="Masukkan username..." name="username">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" placeholder="Masukkan password..." name="password">
                    </div>
                    <div class="form-group">
                        <label>Ulangi Password</label>
                        <input type="password" class="form-control" name="ulangi_password">
                    </div>
                    <!-- Tambahkan dropdown Role -->
                    <div class="form-group">
                        <label>Role</label>
                        <select class="form-control" name="role">
                            <option value="Admin">Admin</option>
                            <option value="Direktur">Direktur</option>
                        </select>
                    </div>
                    <!-- Foto -->
                    <div class="form-group">
                        <label for="foto">Foto</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                        <small class="text-muted mt-2">Hanya file dengan format: jpg, jpeg, dan png.</small>
                        <!-- Elemen untuk preview gambar -->
                        <img id="previewFoto" src="#" alt="Preview Gambar" style="display: none; margin-top: 10px; max-width: 200px; height: auto; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url; ?>/user" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
    // Pratinjau gambar baru ketika memilih file
    document.getElementById('foto').addEventListener('change', function (event) {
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
                const preview = document.getElementById('previewFoto');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>