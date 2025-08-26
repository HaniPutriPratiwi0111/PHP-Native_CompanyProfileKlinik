<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
     <!-- Content Header (Page header) -->
     <section class="content-header">
         <div class="container-fluid">
             <div class="row mb-2">
                 <div class="col-sm-6">
                     <h1><?= $data['title']; ?></h1>
                 </div>
                 <div class="col-sm-6 text-right">
                <p><a href="dashboard">Dashboard</a> / Event</p>
            </div>  
             </div>
         </div><!-- /.container-fluid -->
     </section>
     <!-- Main content -->
     <section class="content">
         <div class="row">
             <div class="col-sm-12">
             <?php Flasher::Message(); ?>
            </div>
         </div>
         <!-- Default box -->
        <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
            <h3 class="card-title"><?= $data['title'] ?></h3>
            <a href="<?= base_url; ?>/event/tambah" class="btn float-right btn-xs" style="background-color: #ffffff; color: #486e86; border: 1px solid #ffffff;">
                <i class="fas fa-plus"></i> Tambah Event
            </a>
        </div>
             <!-- Form Pencarian -->
             <div class="card-body">

            <form action="<?= base_url; ?>/event/cari" method="post">
                <div class="row mb-3">
                    <div class="col-lg-6">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Cari berdasarkan judul..." name="key">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                                <a class="btn btn-outline-danger" href="<?= base_url; ?>/event">Reset</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    <!-- Tabel Data -->
    <div class="table-responsive" style="background-color:rgb(241, 245, 250); padding: 15px; border-radius: 5px;">
    <table class="table table-bordered">
        <thead style="background-color:rgb(96, 149, 182); color: white; text-align: center;">
            <tr>
                <th style="width: 10px">No</th>
                <th>Title</th>
                <th>Thumbnail</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Tempat</th>
                <th>Waktu</th>
                <th>Status</th> <!-- Kolom Status -->
                <th style="width: 150px">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['event'])) : ?>
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data event.</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; ?>
                <?php foreach ($data['event'] as $row) : ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $row['title']; ?></td>
                        <td style="text-align: center;">
                            <?php if (!empty($row['thumbnail']) && file_exists('uploads/event/' . basename($row['thumbnail']))) : ?>
                                <img src="<?= base_url; ?>/uploads/event/<?= basename($row['thumbnail']); ?>" alt="<?= $row['title']; ?>" width="150" height="100" style="object-fit: contain; display: block; margin: 0 auto;">
                            <?php else : ?>
                                <span class="text-muted">Tidak ada gambar</span>
                            <?php endif; ?>
                        </td>
                        <td><?= !empty($row['tanggal_mulai']) ? date('d-m-Y', strtotime($row['tanggal_mulai'])) : 'Tanggal tidak tersedia'; ?></td>
                        <td><?= !empty($row['tanggal_selesai']) ? date('d-m-Y', strtotime($row['tanggal_selesai'])) : 'Tanggal tidak tersedia'; ?></td>
                        <td><?= $row['tempat']; ?></td>
                        <td><?= !empty($row['waktu']) ? date('H:i', strtotime($row['waktu'])) : 'Waktu tidak tersedia'; ?></td>                        
                        <!-- Menambahkan Status -->
                        <td>
                            <?php
                                $current_date = date('Y-m-d'); // Mendapatkan tanggal sekarang
                                $start_date = date('Y-m-d', strtotime($row['tanggal_mulai']));
                                $end_date = date('Y-m-d', strtotime($row['tanggal_selesai']));

                                if ($current_date < $start_date) {
                                    echo '<span class="badge badge-warning">Belum Dimulai</span>';
                                } elseif ($current_date > $end_date) {
                                    echo '<span class="badge badge-danger">Selesai</span>';
                                } else {
                                    echo '<span class="badge badge-success">Berlangsung</span>';
                                }
                            ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="<?= base_url; ?>/event/edit/<?= $row['id'] ?>" class="btn btn-sm btn-info">Edit</a>                                    
                                <a href="<?= base_url; ?>/event/hapus/<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus informasi?');">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php $no++; 
                endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- /.card-body -->
</div>
         <!-- /.card -->
     </section>
     <!-- /.content -->
 </div>
 <!-- /.content-wrapper -->
