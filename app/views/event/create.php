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

            <!-- Form Create Event -->
            <form role="form" action="<?= base_url; ?>/event/simpanEvent" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <div class="card-body">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">Judul Event</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Masukkan judul event" required>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="form-group">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                    </div>

                    <!-- Tanggal Berakhir -->
                    <div class="form-group">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                    </div>

                    <!-- Lokasi -->
                    <div class="form-group">
                        <label for="tempat">Tempat</label>
                        <input type="text" class="form-control" id="tempat" name="tempat" placeholder="Masukkan tempat event" required>
                    </div>

                    <!-- Waktu -->
                    <div class="form-group">
                        <label for="waktu">Waktu Mulai Event</label>
                        <input type="time" class="form-control" id="waktu" name="waktu" placeholder="Contoh: 10:00" value="<?= isset($row['waktu']) ? $row['waktu'] : ''; ?>">
                    </div>
                    
                    <!-- Status -->
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status" id="status" disabled>
                            <option value="mendatang">Akan Datang</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="selesai">Selesai</option>
                        </select>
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
    // Fungsi otomatis untuk memilih status berdasarkan tanggal
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');
        const currentDate = new Date().toISOString().split('T')[0];

        function updateStatus() {
            const mulai = tanggalMulai.value;
            const selesai = tanggalSelesai.value;

            if (mulai && selesai) {
                if (mulai > currentDate) {
                    statusSelect.value = 'mendatang';
                } else if (mulai <= currentDate && selesai >= currentDate) {
                    statusSelect.value = 'berlangsung';
                } else {
                    statusSelect.value = 'selesai';
                }
            }
        }

        tanggalMulai.addEventListener('change', updateStatus);
        tanggalSelesai.addEventListener('change', updateStatus);

        updateStatus();
    });

    // Validasi Form Tambahan
    function validateForm() {
        const tanggalMulai = document.getElementById('tanggal_mulai').value;
        const tanggalSelesai = document.getElementById('tanggal_selesai').value;
        const thumbnail = document.getElementById('thumbnail').files[0];

        // Validasi Tanggal
        if (tanggalMulai > tanggalSelesai) {
            alert("Tanggal mulai tidak boleh lebih besar dari tanggal selesai.");
            return false;
        }

        // Validasi Thumbnail Size
        if (thumbnail.size > 2097152) { // 2MB
            alert("Ukuran file thumbnail maksimal 2MB.");
            return false;
        }

        return true;
    }
</script>
