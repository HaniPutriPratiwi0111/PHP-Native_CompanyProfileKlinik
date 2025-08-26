<!-- Main Content -->
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= htmlspecialchars($data['title'], ENT_QUOTES); ?></h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title"><?= htmlspecialchars($data['title'], ENT_QUOTES); ?></h3>
            </div>
            <!-- Form Create Edukasi -->
            <form id="edukasiForm" action="<?= base_url; ?>/edukasi/simpanEdukasi" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Masukkan title edukasi" required>
                    </div>

                    <!-- Deskripsi Singkat -->
                    <div class="form-group">
                        <label for="deskripsi_singkat">Deskripsi Singkat</label>
                        <textarea class="form-control" id="deskripsi_singkat" name="deskripsi_singkat" rows="6" placeholder="Masukkan deskripsi singkat edukasi" required></textarea>
                    </div>

                    <!-- Deskripsi Lengkap -->
                    <div class="form-group">
                        <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="3" 
                                  placeholder="Masukkan Deskripsi Lengkap" required><?= htmlspecialchars($data['edukasi']['deskripsi_lengkap'] ?? '', ENT_QUOTES); ?></textarea>
                    </div>

                    <!-- Tanggal Publish -->
                    <div class="form-group">
                        <label for="tanggal_publish">Tanggal Publish</label>
                        <input type="date" class="form-control" id="tanggal_publish" name="tanggal_publish" required>
                    </div>

                    <!-- Thumbnail -->
                    <div class="form-group">
                        <label for="thumbnail">Thumbnail</label>
                        <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*" required>
                        <small class="text-muted mt-2">Hanya file dengan format: jpg, jpeg, dan png.</small>
                        <img id="previewThumbnail" src="#" alt="Preview Gambar" style="display: none; margin-top: 10px; max-width: 200px; height: auto; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                    </div>
                </div>
                <!-- Card Footer -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url; ?>/edukasi" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </section>
</div>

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
        .create(document.querySelector('#deskripsi_lengkap'), {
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
                document.querySelector('#deskripsi_lengkap').value = editor.getData();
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

    // Preview Gambar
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


