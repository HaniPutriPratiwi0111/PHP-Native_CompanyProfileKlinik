<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Jadwal Medis</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card card-primary">
            <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
                <h3 class="card-title">Form Edit Jadwal Medis</h3>
            </div>

            <!-- Form Update Jadwal -->
            <form role="form" action="<?= base_url; ?>/jadwalMedis/updateJadwal" method="POST" enctype="multipart/form-data">
            <!-- Tambahkan input hidden untuk ID jadwal -->
            <input type="hidden" name="id" value="<?= htmlspecialchars($data['jadwal_medis']['id'], ENT_QUOTES); ?>">
            <div class="card-body">
            <div class="form-group">
                <label for="id_tim_medis">Pilih Dokter:</label>
                <select name="id_tim_medis" id="id_tim_medis" class="form-control" required>
                    <?php foreach ($data['tim_medis'] as $dokter) : ?>
                        <option value="<?= htmlspecialchars($dokter['id'], ENT_QUOTES); ?>" <?= ($dokter['id'] == $data['jadwal_medis']['id_tim_medis']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($dokter['nama'], ENT_QUOTES); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Input jadwal harian -->
            <div class="form-group">
                <label for="senin">Jadwal Senin:</label>
                <input type="text" name="senin" id="senin" class="form-control" value="<?= htmlspecialchars($data['jadwal_medis']['senin'], ENT_QUOTES); ?>" required>
            </div>
            <div class="form-group">
                <label for="selasa">Jadwal Selasa:</label>
                <input type="text" name="selasa" id="selasa" class="form-control" value="<?= htmlspecialchars($data['jadwal_medis']['selasa'], ENT_QUOTES); ?>" required>
            </div>
            <div class="form-group">
                <label for="rabu">Jadwal Rabu:</label>
                <input type="text" name="rabu" id="rabu" class="form-control" value="<?= htmlspecialchars($data['jadwal_medis']['rabu'], ENT_QUOTES); ?>" required>
            </div>
            <div class="form-group">
                <label for="kamis">Jadwal Kamis:</label>
                <input type="text" name="kamis" id="kamis" class="form-control" value="<?= htmlspecialchars($data['jadwal_medis']['kamis'], ENT_QUOTES); ?>" required>
            </div>
            <div class="form-group">
                <label for="jumat">Jadwal Jumat:</label>
                <input type="text" name="jumat" id="jumat" class="form-control" value="<?= htmlspecialchars($data['jadwal_medis']['jumat'], ENT_QUOTES); ?>" required>
            </div>
            <div class="form-group">
                <label for="sabtu">Jadwal Sabtu:</label>
                <input type="text" name="sabtu" id="sabtu" class="form-control" value="<?= htmlspecialchars($data['jadwal_medis']['sabtu'], ENT_QUOTES); ?>" required>
            </div>
            <div class="form-group">
                <label for="minggu">Jadwal Minggu:</label>
                <input type="text" name="minggu" id="minggu" class="form-control" value="<?= htmlspecialchars($data['jadwal_medis']['minggu'], ENT_QUOTES); ?>" required>
            </div>
            </div>
            <!-- /.card-body -->
            <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url; ?>/jadwalMedis" class="btn btn-danger">Batal</a>
                </div>        
            </form>
        </div>
    </section>
</div>
