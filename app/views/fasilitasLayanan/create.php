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
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title"><?= $data['title']; ?></h3>
            </div>
            <!-- /.card-header -->
            <form role="form" action="<?= base_url; ?>/fasilitasLayanan/simpanFasilitasLayanan" method="POST" enctype="multipart/form-data">
                <div class="card-body">
            <!-- Nama -->
            <div class="form-group">
                <label for="nama">Nama Fasilitas</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama fasilitas" required>
            </div>
            
           <!-- Deskripsi Lengkap -->
           <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" 
                                  placeholder="Masukkan Deskripsi Lengkap" required><?= htmlspecialchars($data['fasilitas_layanan']['deskripsi'] ?? '', ENT_QUOTES); ?></textarea>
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
            </div>

            <!-- /.card-body -->
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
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
    let editorInstance;

    ClassicEditor
        .create(document.querySelector('#deskripsi'), {
            toolbar: [
                'bold', 'italic', 'link', '|', 'undo', 'redo', '|',
                'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable',
                '|', 'mediaEmbed', 'imageUpload', '|',
                'alignment:left', 'alignment:center', 'alignment:right', 'alignment:justify'
            ],
            ckfinder: {
                uploadUrl: '<?= base_url ?>/edukasi/updateEdukasi'
            },
            image: {
                toolbar: ['imageTextAlternative', 'imageStyle:full', 'imageStyle:side']
            }
        })
        .then(editor => {
            editorInstance = editor;

            // Sinkronisasi otomatis ke <textarea>
            editor.model.document.on('change:data', () => {
                document.querySelector('#deskripsi').value = editor.getData();
            });
        })
        .catch(error => {
            console.error('CKEditor initialization error:', error);
        });

    // Validasi Manual Sebelum Submit
    document.querySelector('#edukasiForm').addEventListener('submit', (e) => {
        const editorData = editorInstance.getData().trim();

        if (!editorData) {
            e.preventDefault();
            alert('Deskripsi Lengkap harus diisi!');
        }
    });

</script>
