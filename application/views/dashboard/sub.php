<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Master Data Kategori KBLI</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Kategori KBLI</li>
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
                                                <h4 class="card-title">Master Data Kategori KBLI</h4>
                                                <p class="card-title-desc">Pengeloaan data kategori KBLI pengelolaan aplikasi Potensi Lampung Selatan.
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
                                                    <th>Kode Kategori KBLI</th>
                                                    <th>Nama Kategori KBLI</th>
                                                    <th>Deskripsi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($admin as $adm) : ?>
                                                    <tr style="font-size: 14px; text-align: center;">
                                                        <td><?= $i++; ?></td>
                                                        <td><?= $adm['kode_sub']; ?></td>
                                                        <td><?= $adm['sub_kategori']; ?></td>
                                                        <td><?= $adm['deskripsi']; ?></td>
                                                        <td>
                                                            <form action="<?= base_url('master/deletesub'); ?>" method="post">

                                                                <input type="hidden" class="form-control" id="kode_sub" name="kode_sub" value="<?= $adm['kode_sub']; ?>" required>

                                                                <button type="button" class="btn btn-success waves-effect waves-light float-center btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#ubahdata<?= $adm['kode_sub']; ?>"> <i class="mdi mdi-account-edit-outline"></i> Ubah</button>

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
                        <!-- Batas data sub kategori -->
                        
                        
            <!-- modal tambah sub kategori -->
                 <div class="modal fade bs-example-modal-center" id="staticBackdrop" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-format-list-numbered"></i>&nbsp;Master Sub Kategori KBLI
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('master/addsub'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kode Sub Kategori KBLI</label>
                                                <input type="text" id="kode_sub" name="kode_sub" class="form-control" required placeholder="Kode Sub Kategori KBLI"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Sub Kategori</label>
                                                <input type="text" id="sub_kategori" name="sub_kategori" class="form-control" required placeholder="Nama Sub Kategori"/>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi Sub Kategori</label>
                                                <textarea required class="form-control" id="deskripsi" name="deskripsi" placeholder="Type here" rows="5"></textarea>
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
            <!-- batas modal tambah kecamatan -->
            
            
            <!-- modal ubah sub kategori -->
            <?php foreach ($admin as $adm) : ?>
                 <div class="modal fade bs-example-modal-center" id="ubahdata<?= $adm['kode_sub']; ?>" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-format-list-numbered"></i>&nbsp;Ubah Master Sub Kategori KBLI
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('master/editsub'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kode Sub Kategori KBLI</label>
                                                <input type="text" id="kode_sub" name="kode_sub" class="form-control" value="<?= $adm['kode_sub']; ?>" required readonly placeholder="Kode Sub Kategori KBLI"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Sub Kategori</label>
                                                <input type="text" id="sub_kategori" name="sub_kategori" value="<?= $adm['sub_kategori']; ?>" class="form-control" required placeholder="Nama Sub Kategori"/>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi Sub Kategori</label>
                                                <textarea required class="form-control" id="deskripsi" name="deskripsi" placeholder="Type here" rows="5"><?= $adm['deskripsi']; ?></textarea>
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
            <!-- batas modal ubah sub kategori -->
            
            
           