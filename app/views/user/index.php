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
         <div class="row">
             <div class="col-sm-12">
             <?php Flasher::Message(); ?>
            </div>
         </div>
          <!-- Default box -->
        <div class="card-header" style="background-color: rgb(84, 129, 156); color: white;">
            <h3 class="card-title"><?= $data['title'] ?></h3>
            <a href="<?= base_url; ?>/user/tambah" class="btn float-right btn-xs" style="background-color: #ffffff; color: #486e86; border: 1px solid #ffffff;">
                <i class="fas fa-plus"></i> Tambah User
            </a>
        </div>

        <div class="card-body">
                <!-- Form Pencarian -->
                <form action="<?= base_url; ?>/user/cari" method="post">
                    <div class="row mb-3">
                        <div class="col-lg-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Cari berdasarkan nama" name="key" value="<?= htmlspecialchars($_POST['key'] ?? '', ENT_QUOTES); ?>">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="submit">Cari Data</button>
                                    <a class="btn btn-outline-danger" href="<?= base_url; ?>/user">Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                 <!-- Tabel Data -->
                <div class="table-responsive" style="background-color:rgb(241, 245, 250); padding: 15px; border-radius: 5px;">
                    <table class="table table-bordered">
                        <thead style="background-color:rgb(96, 149, 182); color: white;">
                            <tr>
                             <th style="width: 10px">No</th>
                             <th>Nama</th>
                             <th>Username</th>
                             <th>Role</th>
                             <th>Foto</th>
                             <th style="width: 150px"  class="text-center">Action</th>
                         </tr>
                     </thead>
                     <tbody>
                         <?php $no = 1; ?>
                         <?php foreach ($data['user'] as $row) : ?>
                             <tr>
                                 <td><?= $no; ?></td>
                                 <td><?= $row['nama']; ?></td>
                                 <td><?= $row['username']; ?></td>
                                 <td><?= $row['role']; ?></td>
                                 <td style="text-align: center;">
                                            <?php if (!empty($row['foto']) && file_exists('uploads/profiles/' . basename($row['foto']))) : ?>
                                                <img src="<?= base_url; ?>/uploads/profiles/<?= basename($row['foto']); ?>" alt="<?= $row['nama']; ?>" width="150" height="100" style="object-fit: contain; display: block; margin: 0 auto;">
                                            <?php else : ?>
                                                <span class="text-muted">Tidak ada gambar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                        <div class="btn-group text-center">
                                            <a href="<?= base_url; ?>/user/edit/<?= $row['id'] ?>" class="btn btn-sm btn-info ">Edit</a>
                                            <a href="<?= base_url; ?>/user/hapus/<?= $row['id'] ?>" class="btn btn-sm btn-danger ml-2" onclick="return confirm('Hapus informasi?');">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $no++; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
             <!-- /.card-body -->
         </div>
         <!-- /.card -->
     </section>
     <!-- /.content -->
 </div>
 <!-- /.content-wrapper -->