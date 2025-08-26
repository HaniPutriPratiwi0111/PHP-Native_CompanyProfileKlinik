<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data <?= $data['title']; ?></h1>
                </div>
                <div class="col-sm-6 text-right">
                <p><a href="dashboard">Dashboard</a> / Tentang Kami</p>
            </div>  
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <div class="col-sm-12">
        <?php Flasher::Message(); ?>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title"><?= $data['title']; ?></h3>
            </div>
            <!-- /.card-header -->

            <!-- form start -->
            <form action="<?= base_url; ?>/tentangKami/updateTentangKami" method="POST" enctype="multipart/form-data">
                <!-- Input hidden untuk ID -->
                <input type="hidden" name="id" value="<?= $data['tentang_kami']['id'] ?? ''; ?>">
                <!-- Input hidden untuk menyimpan thumbnail lama -->
                <input type="hidden" name="current_thumbnail" value="<?= $data['tentang_kami']['thumbnail'] ?? ''; ?>">

                <div class="card-body">
                    <!-- Deskripsi Singkat -->
                    <div class="form-group">
                        <label for="deskripsi_singkat">Deskripsi Singkat</label>
                        <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="3" 
                                  placeholder="Masukkan Deskripsi Singkat" required><?= htmlspecialchars($data['tentang_kami']['deskripsi_singkat'] ?? '', ENT_QUOTES); ?></textarea>
                    </div>

                    <!-- Deskripsi Lengkap -->
                    <div class="form-group">
                        <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="3" 
                                  placeholder="Masukkan Deskripsi Lengkap" required><?= htmlspecialchars($data['tentang_kami']['deskripsi_lengkap'] ?? '', ENT_QUOTES); ?></textarea>
                    </div>

                    <!-- Thumbnail -->
                    <div class="form-group">
                        <label for="thumbnail">Foto Direktur Klinik</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">

                        <!-- Pratinjau Thumbnail Saat Ini -->
                        <?php if (!empty($data['tentang_kami']['thumbnail'])) : ?>
                            <img src="<?= base_url; ?>/<?= $data['tentang_kami']['thumbnail']; ?>" 
                                 alt="Thumbnail Saat Ini" 
                                 id="previewThumbnail" 
                                 style="max-height: 200px; display: block; margin-top: 10px; object-fit: cover;">
                        <?php else : ?>
                            <p class="text-muted mt-2">Tidak ada gambar.</p>
                        <?php endif; ?>
                        <small class="text-muted mt-2">Hanya file dengan format: jpg, jpeg, dan png. Maksimal ukuran: 2MB.</small>
                    </div>

                    <!-- Nama Direktur -->
                    <div class="form-group">
                        <label for="nama_direktur">Nama Direktur</label>
                        <input type="text" class="form-control" id="nama_direktur" name="nama_direktur" 
                               placeholder="Masukkan Nama Direktur" 
                               value="<?= htmlspecialchars($data['tentang_kami']['nama_direktur'] ?? '', ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Title Direktur -->
                    <div class="form-group">
                        <label for="title_direktur">Title Direktur</label>
                        <input type="text" class="form-control" id="title_direktur" name="title_direktur" 
                               placeholder="Masukkan Title Direktur" 
                               value="<?= htmlspecialchars($data['tentang_kami']['title_direktur'] ?? '', ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Deskripsi Direktur -->
                    <div class="form-group">
                        <label for="desk_direktur">Deskripsi Direktur</label>
                        <input type="text" class="form-control" id="desk_direktur" name="desk_direktur" 
                               placeholder="Masukkan Deskripsi Direktur Beranda" 
                               value="<?= htmlspecialchars($data['tentang_kami']['desk_direktur'] ?? '', ENT_QUOTES); ?>" required>
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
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
<script> 
    ClassicEditor
        .create(document.querySelector('#deskripsi_lengkap'), {
            toolbar: [
                'bold', 'italic', 'link', '|', 'undo', 'redo', '|',
                'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable',
                '|', 'mediaEmbed', 'imageUpload', '|', 'alignment:left', 'alignment:center', 'alignment:right', 'alignment:center' // Menambahkan opsi alignment
            ],
            alignment: {
                options: ['left', 'center', 'right', 'justify'] // Opsi alignment: kiri, tengah, kanan, dan justify
            },
            ckfinder: {
                uploadUrl: '<?= base_url ?>/tentangKami/updateTentangKami' // URL upload CKFinder
            },
            image: {
                toolbar: [
                    'imageTextAlternative', 'imageStyle:full', 'imageStyle:side'
                ]
            }
        })
        .catch(error => {
            console.error(error);
        });
</script>

