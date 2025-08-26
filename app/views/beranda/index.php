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
                <p><a href="dashboard">Dashboard</a> / Beranda</p>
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
            <form action="<?= base_url; ?>/beranda/updateBeranda" method="POST" enctype="multipart/form-data">
    <!-- Input hidden untuk ID -->
    <input type="hidden" name="id" value="<?= $data['beranda'][0]['id'] ?? ''; ?>">

    <div class="card-body">
        <!-- Title -->
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" 
                   placeholder="Masukkan title beranda" 
                   value="<?= !empty($data['beranda'][0]['title']) ? $data['beranda'][0]['title'] : 'Selamat Datang di Klinik Prima Jaya'; ?>" required>
        </div>

        <!-- Subtitle -->
        <div class="form-group">
            <label for="subtitle">Subtitle</label>
            <textarea class="form-control" id="subtitle" name="subtitle" rows="3" 
                      placeholder="Masukkan subtitle beranda" required><?= !empty($data['beranda'][0]['subtitle']) ? $data['beranda'][0]['subtitle'] : 'Dengan komitmen tinggi, kami menghadirkan layanan kesehatan terbaik untuk Anda dan keluarga dalam suasana yang nyaman dan profesional.'; ?></textarea>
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

