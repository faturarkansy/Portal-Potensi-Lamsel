<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Master Data KBLI</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Klasifikasi Baku Lapangan Usaha Indonesia</li>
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
                                                <h4 class="card-title">Master Kelurahan</h4>
                                                <p class="card-title-desc">Pengeloaan data Klasifikasi Baku Lapangan Usaha Indonesia pengelolaan aplikasi Potensi Lampung Selatan.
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
                                                    <th>Kode KBLI</th>
                                                    <th>Judul KBLI</th>
                                                    <th>Tahun</th>
                                                    <th>Kode Kategori</th>
                                                    <th>Sub Kategori</th>
                                                    <th>Uraian KBLI</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($admin as $adm) : ?>
                                                    <tr style="font-size: 14px; text-align: center;">
                                                        <td><?= $i++; ?></td>
                                                        <td><?= $adm['kode_kbli']; ?></td>
                                                        <td><?= $adm['judul_kbli']; ?></td>
                                                        <td><?= $adm['tahun']; ?></td>
                                                        <td><?= $adm['kode_sub']; ?></td>
                                                        <td><?= $adm['sub_kategori']; ?></td>
                                                        <td><?= $adm['uraian_kbli']; ?></td>
                                                        <td>
                                                            <form action="<?= base_url('master/deletekbli'); ?>" method="post">

                                                                <input type="hidden" class="form-control" id="kode_kbli" name="kode_kbli" value="<?= $adm['kode_kbli']; ?>" required>

                                                                <button type="button" class="btn btn-success waves-effect waves-light float-center btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#ubahdata<?= $adm['kode_kbli']; ?>"> <i class="mdi mdi-account-edit-outline"></i> Ubah</button>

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
                        
                        
            <!-- modal tambah KBLI -->
                 <div class="modal fade bs-example-modal-center" id="staticBackdrop" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-book-multiple"></i>&nbsp;Master Data KBLI
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('master/addkbli'); ?>
                                    <div class="row">
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kode KBLI</label>
                                                <input type="text" id="kode_kbli" name="kode_kbli" class="form-control" required placeholder="Kode KBLI"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Judul KBLI</label>
                                                <input type="text" id="judul_kbli" name="judul_kbli" class="form-control" required placeholder="Judul KBLI"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Tahun</label>
                                                <input type="number" id="tahun" name="tahun" class="form-control" required placeholder="Tahun"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kategori KBLI</label>
                                                <select class="form-control select2" id="kode_sub" name="kode_sub" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <?php foreach ($sub as $sb) : ?>
                                                        <option value="<?= $sb['kode_sub']; ?>"><?= $sb['kode_sub']; ?> | <?= $sb['sub_kategori']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian KBLI</label>
                                                <textarea required class="form-control" id="uraian_kbli" name="uraian_kbli" placeholder="Type here" rows="5"></textarea>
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
            <!-- batas modal tambah KBLI -->
            
            
            <!-- modal UBAH KBLI -->
            <?php foreach ($admin as $adm) : ?>
                 <div class="modal fade bs-example-modal-center" id="ubahdata<?= $adm['kode_kbli']; ?>" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-book-multiple"></i>&nbsp;Ubah Master Data KBLI
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('master/editkbli'); ?>
                                    <div class="row">
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kode KBLI</label>
                                                <input type="text" id="kode_kbli" name="kode_kbli" class="form-control" value="<?= $adm['kode_kbli']; ?>" readonly required placeholder="Kode KBLI"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Judul KBLI</label>
                                                <input type="text" id="judul_kbli" name="judul_kbli" class="form-control" value="<?= $adm['judul_kbli']; ?>" required placeholder="Judul KBLI"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Tahun</label>
                                                <input type="number" id="tahun" name="tahun" class="form-control" value="<?= $adm['tahun']; ?>" required placeholder="Tahun"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kategori KBLI</label>
                                                <select class="form-control select2" id="kode_sub" name="kode_sub" required>
                                                    <option selected value="<?= $adm['kode_sub']; ?>"><?= $adm['kode_sub']; ?>  | <?= $adm['sub_kategori']; ?></option>
                                                    <option value="">======================================================</option>
                                                    <?php foreach ($sub as $sb) : ?>
                                                        <option value="<?= $sb['kode_sub']; ?>"><?= $sb['kode_sub']; ?> | <?= $sb['sub_kategori']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian KBLI</label>
                                                <textarea required class="form-control" id="uraian_kbli" name="uraian_kbli" placeholder="Type here" rows="5"><?= $adm['uraian_kbli']; ?></textarea>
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
            <?php endforeach ?> 
            <!-- batas modal tubah kbli -->