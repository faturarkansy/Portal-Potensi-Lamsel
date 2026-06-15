<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Data KL/Sektor Pembina</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data KL/Sektor Pembina</li>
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
                                                <h4 class="card-title">Data KL/Sektor Pembina Potensi Lampung Selatan</h4>
                                                <p class="card-title-desc">Pengeloaan data KL/Sektor Pembina pengelola aplikasi Potensi Lampung Selatan.
                                                </p>
                                                
                                            </div>

                                            <div class="col-4">
                                                <!-- <button class="btn btn-primary float-end">Tambah Data</button> -->
                                                <!-- button modal -->
                                                <button type="button" class="btn btn-primary waves-effect waves-light float-end"
                                                        data-bs-toggle="modal" data-bs-target="#staticBackdrop"> <i class="mdi mdi-account-multiple-plus"></i> Tambah Data</button>
                                                <!-- batas button modal -->
                                            </div>
                                        </div>

                                        <?= $this->session->flashdata('message'); ?>
                                        <table id="datatable" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="bg-primary text-white" style="font-size: 14px; text-align: center;">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama KL/Sektor Pembina</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($admin as $adm) : ?>
                                                    <tr style="font-size: 14px; text-align: center;">
                                                        <td><?= $i++; ?></td>
                                                        <td><?= $adm['nama_sektor']; ?></td>
                                                        <td>
                                                            <form action="<?= base_url()?>new/master/deletesektor" method="post">

                                                                <input type="hidden" class="form-control" id="id_sektor " name="id_sektor" placeholder="id_user " value="<?= $adm['id_sektor']; ?>" required>

                                                                <button type="button" class="btn btn-success waves-effect waves-light float-center btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#ubahdata<?= $adm['id_sektor']; ?>"> <i class="mdi mdi-account-edit-outline"></i> Ubah</button>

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
                        
                        
            <!-- modal tambah sektor -->
                 <div class="modal fade bs-example-modal-center" id="staticBackdrop" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Data KL/Sektor Pembina
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('master/addsektor'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama KL/Sektor Pembina</label>
                                                <input type="text" id="nama_sektor" name="nama_sektor" class="form-control" required placeholder="Nama Sektor"/>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light waves-effect"
                                    data-bs-dismiss="modal">Close</button>
                                <button type="submit"
                                    class="btn btn-primary waves-effect waves-light">Tambah Data</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            <!-- batas modal tambah sektor -->
            
            
            <!-- modal ubah sektor -->
            <?php foreach ($admin as $adm) : ?>
                 <div class="modal fade bs-example-modal-center" id="ubahdata<?= $adm['id_sektor']; ?>" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Ubah Data KL/Sektor Pembina
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('master/editsektor'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">ID KL/Sektor Pembina</label>
                                                <input type="text" id="id_sektor" name="id_sektor" class="form-control" value="<?= $adm['id_sektor']; ?>" readonly required placeholder="ID Sektor"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama KL/Sektor Pembina</label>
                                                <input type="text" id="nama_sektor" name="nama_sektor" class="form-control" value="<?= $adm['nama_sektor']; ?>" required placeholder="Nama Sektor"/>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light waves-effect"
                                    data-bs-dismiss="modal">Close</button>
                                <button type="submit"
                                    class="btn btn-primary waves-effect waves-light">Ubah Data</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
            <!-- batas modal ubah sektor -->
            
          