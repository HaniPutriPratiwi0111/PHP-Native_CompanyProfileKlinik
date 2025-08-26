<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data <?= $data['title']; ?></h1>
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
            <form action="<?= base_url; ?>/hubungiKami/updateHubungiKami" method="POST" enctype="multipart/form-data">
    <!-- Input hidden untuk ID -->
    <input type="hidden" name="id" value="<?= $data['hubungi_kami']['id'] ?? ''; ?>">
    <div class="card-body">
        <!-- Nomor Kontak -->
        <div class="form-group">
            <label for="nomor_kontak">Nomor Whatsapp</label>
            <input type="text" class="form-control" id="nomor_kontak" name="nomor_kontak" 
                   placeholder="Masukkan nomor kontak klinik" 
                   value="<?= htmlspecialchars($data['hubungi_kami']['nomor_kontak'] ?? '', ENT_QUOTES); ?>" required>
        </div>

        <div class="form-group">
            <label for="link_wa">Link Whatsapp</label>
            <input type="text" class="form-control" id="link_wa" name="link_wa" 
                   placeholder="Masukkan nomor kontak klinik" 
                   value="<?= htmlspecialchars($data['hubungi_kami']['link_wa'] ?? '', ENT_QUOTES); ?>" readonly>
        </div>
        

        <div class="form-group">
            <label for="email">Email</label>
            <textarea class="form-control" id="email" name="email" rows="3" 
                      placeholder="Masukkan alamat email klinik" required><?= htmlspecialchars($data['hubungi_kami']['email'] ?? '', ENT_QUOTES); ?></textarea>
        </div>

        <!-- Alamat -->
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" 
                      placeholder="Masukkan alamat klinik" required><?= htmlspecialchars($data['hubungi_kami']['alamat'] ?? '', ENT_QUOTES); ?></textarea>
        </div>

        <!-- Facebook -->
        <div class="form-group">
            <label for="facebook">Facebook</label>
            <textarea class="form-control" id="facebook" name="facebook" rows="3" 
                      placeholder="Masukkan url facebook klinik" required><?= htmlspecialchars($data['hubungi_kami']['facebook'] ?? '', ENT_QUOTES); ?></textarea>
        </div>

        <!-- Instagram -->
        <div class="form-group">
            <label for="instagram">Instagram</label>
            <textarea class="form-control" id="instagram" name="instagram" rows="3" 
                      placeholder="Masukkan url instagram klinik" required><?= htmlspecialchars($data['hubungi_kami']['instagram'] ?? '', ENT_QUOTES); ?></textarea>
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
