<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Fasilitas & Layanan</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title">Form Edit Fasilitas & Layanan</h3>
            </div>
            <!-- /.card-header -->

            <!-- form start -->
            <form action="<?= base_url; ?>/fasilitasLayanan/updateFasilitasLayanan" method="POST" enctype="multipart/form-data">
                <!-- Input hidden untuk ID -->
                <input type="hidden" name="id" value="<?= $data['fasilitas_layanan']['id']; ?>">
                <!-- Input hidden untuk menyimpan thumbnail lama -->
                <input type="hidden" name="current_thumbnail" value="<?= $data['fasilitas_layanan']['thumbnail']; ?>">

                <div class="card-body">
                    <!-- Nama -->
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               placeholder="Masukkan nama fasilitas atau layanan" 
                               value="<?= htmlspecialchars($data['fasilitas_layanan']['nama'], ENT_QUOTES); ?>" required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" 
                        placeholder="Masukkan deskripsi fasilitas atau layanan" required><?=$data['fasilitas_layanan']['deskripsi']; ?></textarea>
                    </div>

                    <!-- Thumbnail -->
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">

                        <!-- Pratinjau Thumbnail Saat Ini -->
                        <?php if (!empty($data['fasilitas_layanan']['thumbnail'])) : ?>
                            <img src="<?= base_url; ?>/uploads/fasilitas/<?= basename($data['fasilitas_layanan']['thumbnail']); ?>" 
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
                    <a href="<?= base_url; ?>/fasilitasLayanan" class="btn btn-danger">Batal</a>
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
        }
    });
</script>

<script> 
    ClassicEditor
        .create(document.querySelector('#deskripsi'), {
            toolbar: [
                'bold', 'italic', 'link', '|', 'undo', 'redo', '|',
                'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable',
                '|', 'mediaEmbed', 'imageUpload', '|', 'alignment:left', 'alignment:center', 'alignment:right', 'alignment:center' // Menambahkan opsi alignment
            ],
            alignment: {
                options: ['left', 'center', 'right', 'justify'] // Opsi alignment: kiri, tengah, kanan, dan justify
            },
            ckfinder: {
                uploadUrl: '<?= base_url ?>/fasilitasLayanan/updateFasilitasLayanan' // URL upload CKFinder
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

