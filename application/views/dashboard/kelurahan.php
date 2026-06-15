<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Master Data Kelurahan</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Kelurahan</li>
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
                                                <p class="card-title-desc">Pengeloaan data kelurahan pengelolaan aplikasi Potensi Lampung Selatan.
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
                                                    <th>Nama Kelurahan</th>
                                                    <th>Nama Kecamatan</th>
                                                    <th>Nama Lurah</th>
                                                    <th>Nama Wakil Lurah</th>
                                                    <th>No Telepon</th>
                                                    <th>Email</th>
                                                    <th>Situs</th>
                                                    <th>Deskripsi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($admin as $adm) : ?>
                                                    <tr style="font-size: 14px; text-align: center;">
                                                        <td><?= $i++; ?></td>
                                                        <td><?= $adm['nama_kelurahan']; ?></td>
                                                        <td><?= $adm['nama_kecamatan']; ?></td>
                                                        <td><?= $adm['lurah']; ?></td>
                                                        <td><?= $adm['wakil_lurah']; ?></td>
                                                        <td><?= $adm['no_telepon']; ?></td>
                                                        <td><?= $adm['email']; ?></td>
                                                        <td><?= $adm['situs']; ?></td>
                                                        <td><?= $adm['deskripsi']; ?></td>
                                                        <td>
                                                            <form action="<?= base_url('master/deletekelurahan'); ?>" method="post">

                                                                <input type="hidden" class="form-control" id="id_kelurahan" name="id_kelurahan" value="<?= $adm['id_kelurahan']; ?>" required>

                                                                <button type="button" class="btn btn-success waves-effect waves-light float-center btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#ubahdata<?= $adm['id_kelurahan']; ?>"> <i class="mdi mdi-account-edit-outline"></i> Ubah</button>
                                                            
                                                                <button type="button" class="btn btn-info waves-effect waves-light float-center btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#foto<?= $adm['id_kelurahan']; ?>"> <i class="mdi mdi-account-edit-outline"></i> Lihat Foto</button>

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
                        
                        
            <!-- modal tambah kecamatan -->
                 <div class="modal fade bs-example-modal-center" id="staticBackdrop" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-office-building"></i>&nbsp;Master Data Kecamatan
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('master/addkelurahan'); ?>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kecamatan</label>
                                                <select class="select2 form-control" id="id_kecamatan" name="id_kecamatan" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <?php foreach ($kecamatan as $kcm) : ?>
                                                        <option value="<?= $kcm['id_kecamatan']; ?>"><?= $kcm['nama_kecamatan']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Kelurahan</label>
                                                <input type="text" id="nama_kelurahan" name="nama_kelurahan" class="form-control" required placeholder="Nama Kelurahan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Lurah / Pimpinan Wilayah</label>
                                                <input type="text" id="lurah" name="lurah" class="form-control" required placeholder="Nama Lurah"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Wakil Lurah / Wakil Pimpinan Wilayah</label>
                                                <input type="text" id="wakil_lurah" name="wakil_lurah" class="form-control" required placeholder="Nama Wakil Lurah"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">No Telepon</label>
                                                <input type="number" id="no_telepon" name="no_telepon" class="form-control" required placeholder="Nomor Telepon Kelurahan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" id="email" name="email" class="form-control" required placeholder="Email Kelurahan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Situs Kecamatan</label>
                                                <input type="text" id="situs" name="situs" class="form-control" required placeholder="Situs Kelurahan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Gambar Kelurahan</label>
                                                <input type="file" id="gambar" name="gambar" class="form-control" required placeholder="Gambar"/>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi Kecamatan</label>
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
            
            
            
            <!-- modal foto kelurahan -->
             <?php foreach ($admin as $adm) : ?>
                 <div class="modal fade bs-example-modal-center" id="foto<?= $adm['id_kelurahan']; ?>" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Foto Kelurahan <?= $adm['nama_kelurahan']; ?>
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                    <img src="<?= base_url('assets_new/dashboard/images/kelurahan/' . $adm['gambar']); ?>" alt="Gambar" class="img-fluid rounded" />
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light waves-effect"
                                    data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>  
            <!-- batas modal foto kelurahan -->
            
            
            
            
            
            <!-- modal ubah kelurahan -->
            <?php foreach ($admin as $adm) : ?>
                 <div class="modal fade bs-example-modal-center" id="ubahdata<?= $adm['id_kelurahan']; ?>" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-office-building"></i>&nbsp;Ubah Master Data Kecamatan
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('master/editkelurahan'); ?>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kecamatan</label>
                                                <select class="form-control select2-kelurahan" id="id_kecamatan" name="id_kecamatan" required>
                                                    <option selected value="<?= $adm['id_kecamatan']; ?>"><?= $adm['nama_kecamatan']; ?></option>
                                                    <option value="">==================================</option>
                                                    <?php foreach ($kecamatan as $kcm) : ?>
                                                        <option value="<?= $kcm['id_kecamatan']; ?>"><?= $kcm['nama_kecamatan']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Kelurahan</label>
                                                <input type="text" id="nama_kelurahan" name="nama_kelurahan" value="<?= $adm['nama_kelurahan']; ?>" class="form-control" required placeholder="Nama Kelurahan"/>
                                                <input type="hidden" id="id_kelurahan" name="id_kelurahan" class="form-control" value="<?= $adm['id_kelurahan']; ?>"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Lurah / Pimpinan Wilayah</label>
                                                <input type="text" id="lurah" name="lurah" class="form-control" value="<?= $adm['lurah']; ?>" required placeholder="Nama Lurah"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Wakil Lurah / Wakil Pimpinan Wilayah</label>
                                                <input type="text" id="wakil_lurah" name="wakil_lurah" class="form-control" value="<?= $adm['wakil_lurah']; ?>" required placeholder="Nama Wakil Lurah"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">No Telepon</label>
                                                <input type="number" id="no_telepon" name="no_telepon" class="form-control" value="<?= $adm['no_telepon']; ?>" required placeholder="Nomor Telepon Kelurahan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" id="email" name="email" class="form-control" required value="<?= $adm['email']; ?>" placeholder="Email Kelurahan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Situs Kecamatan</label>
                                                <input type="text" id="situs" name="situs" class="form-control" value="<?= $adm['situs']; ?>" required placeholder="Situs Kelurahan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Gambar Kelurahan (kosongkan bila tidak ingin diubah) </label>
                                                <input type="file" id="gambar" name="gambar" class="form-control" placeholder="Gambar"/>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi Kecamatan</label>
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
            <!-- batas modal ubah kelurahan -->
            

            
            