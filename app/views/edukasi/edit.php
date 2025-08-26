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
            <form action="<?= base_url; ?>/edukasi/updateEdukasi" method="POST" enctype="multipart/form-data">
                <!-- Input hidden untuk ID -->
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['edukasi']['id'], ENT_QUOTES); ?>">
                <!-- Input hidden untuk menyimpan thumbnail lama -->
                <input type="hidden" name="current_thumbnail" value="<?= htmlspecialchars($data['edukasi']['thumbnail'], ENT_QUOTES); ?>">

                <div class="card-body">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="Masukkan title edukasi" 
                               value="<?= htmlspecialchars($data['edukasi']['title'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Deskripsi Singkat -->
                    <div class="form-group">
                        <label for="deskripsi_singkat">Deskripsi Singkat</label>
                        <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="3" 
                                  placeholder="Masukkan deskripsi singkat edukasi" required><?= htmlspecialchars($data['edukasi']['deskripsi_singkat'], ENT_QUOTES); ?></textarea>
                    </div>

                    <!-- Deskripsi Lengkap -->
                    <div class="form-group">
                        <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="6" 
                                  placeholder="Masukkan deskripsi lengkap edukasi" required><?= htmlspecialchars($data['edukasi']['deskripsi_lengkap'], ENT_QUOTES); ?></textarea>
                    </div>

                    <!-- Tanggal Publish -->
                    <div class="form-group">
                        <label for="tanggal_publish">Tanggal Publish</label>
                        <input type="date" class="form-control" id="tanggal_publish" name="tanggal_publish" 
                               value="<?= htmlspecialchars($data['edukasi']['tanggal_publish'], ENT_QUOTES); ?>" required>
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
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url; ?>/edukasi" class="btn btn-danger">Batal</a>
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
                uploadUrl: '<?= base_url ?>/edukasi/updateEdukasi' // URL upload CKFinder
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
