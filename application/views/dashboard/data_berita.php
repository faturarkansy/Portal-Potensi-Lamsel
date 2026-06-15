<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Master  Data Kecamatan</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Berita</li>
                                        </ol>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <!-- Data Admin -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-8">
                                                <h4 class="card-title">Master Berita</h4>
                                                <p class="card-title-desc">Pengeloaan data berita pengelolaan aplikasi Potensi Lampung Selatan.
                                                </p>
                                                
                                            </div>

                                            <div class="col-4">
                                                <!-- <button class="btn btn-primary float-end">Tambah Data</button> -->
                                                <!-- button modal -->
                                               
                                                <a href="<?php echo site_url('berita/addberita'); ?>" class="btn btn-primary waves-effect waves-light float-end">Buat Berita</a>
                                                <!-- batas button modal -->
                                            </div>
                                        </div>

                                        <?= $this->session->flashdata('message'); ?>
                                        <table id="datatable" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="bg-primary text-white" style="font-size: 14px; text-align: center;">
                                                <tr>
                                                    <th>ID Berita</th>
                                                    <th>Judul Berita</th>
                                                    <th>Tanggal Dibuat</th>
                                                    <th>Tanggal Diubah</th>
                                                    <th>Kategori</th>
                                                    <th>Penulis</th>
                                                    <th>Status</th>
                                                    <th>View</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($berita as $brt) : ?>
                                                    <tr style="font-size: 14px; text-align: center;">
                                                        <td><?= $brt['id_berita']; ?></td>
                                                        <td><?= $brt['judul_berita']; ?></td>
                                                        <td>
                                                            <?=
                                                                format_indo(date('Y-m-d h:i:s', strtotime($brt['created_at'])));
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?=
                                                                format_indo(date('Y-m-d h:i:s', strtotime($brt['updated_at'])));
                                                            ?>
                                                        </td>
                                                        <td><?= $brt['kategori']; ?></td>
                                                        <td><?= $brt['penulis']; ?></td>
                                                        <td><?= $brt['status']; ?></td>
                                                        <td><?= $brt['views']; ?></td>
                                                        <td>
                                                            <form action="<?= base_url('berita/delete'); ?>" method="post">

                                                                <input type="hidden" class="form-control" id="id_berita" name="id_berita" value="<?= $brt['id_berita']; ?>" required>
                                                                
                                                                <a href="<?php echo site_url('berita/detail/') . $brt['id_berita']; ?>" class="btn btn-success waves-effect waves-light float-center btn-sm"><i class="mdi mdi-account-edit-outline"></i>Ubah</a>

                                                                <button type="submit" class="btn btn-danger waves-effect waves-light float-center btn-sm" style="height: 30px; text-align: center; font-size: 12px;" onclick="if(confirm('Apakah anda yakin menghapus data admin ini?')){}else{return false;};"> <i class="mdi mdi-delete-alert-outline"></i>
                                                                Hapus
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach ?>  
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- Batas data admin -->
                        
                        