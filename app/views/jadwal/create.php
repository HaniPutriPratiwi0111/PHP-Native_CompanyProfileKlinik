<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Jadwal Medis</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title">Form Tambah Jadwal Medis</h3>
            </div>
            <!-- /.card-header -->

            <!-- Form Create Jadwal Medis -->
            <form role="form" action="<?= base_url; ?>/jadwalMedis/simpanJadwal" method="POST" enctype="multipart/form-data">
            <div class="card-body">
                <div class="form-group">
                    <label for="id_tim_medis">Pilih Tim Medis</label>
                    <select name="id_tim_medis" id="id_tim_medis" class="form-control">
                        <option value="" disabled selected>Pilih Tim Medis</option>
                        <?php foreach ($data['tim_medis'] as $dokter) : ?>
                            <option value="<?= htmlspecialchars($dokter['id'], ENT_QUOTES); ?>">
                                <?= htmlspecialchars($dokter['nama'], ENT_QUOTES); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="senin">Senin <small>(Contoh: 08:00-10:00)</small></label>
                    <input type="text" name="senin" id="senin" class="form-control" placeholder="Masukkan Jam Mulai-Selesai" required>
                </div>
                <div class="form-group">
                    <label for="selasa">Selasa <small>(Contoh: 08:00-10:00)</small></label>
                    <input type="text" name="selasa" id="selasa" class="form-control" placeholder="Masukkan Jam Mulai-Selesai" required>
                </div>
                <div class="form-group">
                    <label for="rabu">Rabu <small>(Contoh: 08:00-10:00)</small></label>
                    <input type="text" name="rabu" id="rabu" class="form-control" placeholder="Masukkan Jam Mulai-Selesai" required>
                </div>
                <div class="form-group">
                    <label for="kamis">Kamis <small>(Contoh: 08:00-10:00)</small></label>
                    <input type="text" name="kamis" id="kamis" class="form-control" placeholder="Masukkan Jam Mulai-Selesai" required>
                </div>
                <div class="form-group">
                    <label for="jumat">Jum'at <small>(Contoh: 08:00-10:00)</small></label>
                    <input type="text" name="jumat" id="jumat" class="form-control" placeholder="Masukkan Jam Mulai-Selesai" required>
                </div>
                <div class="form-group">
                    <label for="sabtu">Sabtu <small>(Contoh: 08:00-10:00)</small></label>
                    <input type="text" name="sabtu" id="sabtu" class="form-control" placeholder="Masukkan Jam Mulai-Selesai" required>
                </div>
                <div class="form-group">
                    <label for="minggu">Minggu <small>(Contoh: 08:00-10:00)</small></label>
                    <input type="text" name="minggu" id="minggu" class="form-control" placeholder="Masukkan Jam Mulai-Selesai" required>
                </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url; ?>/jadwalMedis" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </section>
</div>
