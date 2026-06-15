<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Data Perusahaan</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Perusahaan</li>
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
                                                <h4 class="card-title">Data Perusahaan</h4>
                                                <p class="card-title-desc">Pengeloaan data perusahaan pengelolaan aplikasi Potensi Lampung Selatan.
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
                                                    <th>NIB</th>
                                                    <th>Nama Perusahaan</th>
                                                    <th>Tanggal Terbit OSS</th>
                                                    <th>Uraian Status Penanaman Modal</th>
                                                    <th>Uraian Skala Usaha</th>
                                                    <th>Jenis Perusahaan</th>
                                                    <th>Email</th>
                                                    <th>No Telepon</th>
                                                    <th>Nama User</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($admin as $adm) : ?>
                                                    <tr style="font-size: 14px; text-align: center;">
                                                        <td><?= $i++; ?></td>
                                                        <td><?= $adm['nib']; ?></td>
                                                        <td><?= $adm['nama_perusahaan']; ?></td>
                                                        <td>
                                                            <?=
                                                                format_indo(date('Y-m-d', strtotime($adm['tanggal_terbit'])));
                                                            ?>
                                                        </td>
                                                        <td><?= $adm['uraian_status']; ?></td>
                                                        <td><?= $adm['skala_usaha']; ?></td>
                                                        <td><?= $adm['jenis_perusahaan']; ?></td>
                                                        <td><?= $adm['email']; ?></td>
                                                        <td><?= $adm['no_telepon']; ?></td>
                                                        <td><?= $adm['nama_user']; ?></td>
                                                        <td>
                                                            <form action="<?= base_url('perusahaan/deleteperusahaan'); ?>" method="post">

                                                                <input type="hidden" class="form-control" id="nib" name="nib" value="<?= $adm['nib']; ?>" required>

                                                                <button type="button" class="btn btn-success waves-effect waves-light float-center btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#ubahdata<?= $adm['nib']; ?>"> <i class="mdi mdi-account-edit-outline"></i> Ubah</button>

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
                        
                        
            <!-- modal tambah perusahaan -->
                 <div class="modal fade bs-example-modal-center" id="staticBackdrop" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-home-group"></i>&nbsp;Data Perusahaan
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('perusahaan/addperusahaan'); ?>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">NIB</label>
                                                <input type="text" id="nib" name="nib" class="form-control" required placeholder="NIB"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Perusahaan</label>
                                                <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control" required placeholder="Nama Perusahaan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Tanggal Terbit OSS</label>
                                                <input type="date" id="tanggal_terbit" name="tanggal_terbit" class="form-control" required placeholder="Tanggal Terbit OSS"/>
                                            </div>
                                        </div>
                                    
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian Status Penanaman Modal</label>
                                                <select class="form-control" id="uraian_status" name="uraian_status" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="PMA">Penanaman Modal Asing (PMA)</option>
                                                    <option value="PMDN">Penanaman Modal Dalam Negeri (PMDN)</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian Skala Usaha</label>
                                                <select class="form-control" id="skala_usaha" name="skala_usaha" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="Usaha Mikro">Usaha Mikro</option>
                                                    <option value="Usaha Kecil">Usaha Kecil</option>
                                                    <option value="Usaha Menengah">Usaha Menengah</option>
                                                    <option value="Usaha Besar">Usaha Besar</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian Jenis Perusahaan</label>
                                                <select class="form-control select2" id="id_jenisperusahaan" name="id_jenisperusahaan" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <?php foreach ($jenis as $jns) : ?>
                                                        <option value="<?= $jns['id_jenisperusahaan']; ?>"><?= $jns['jenis_perusahaan']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Email Perusahaan</label>
                                                <input type="email" id="email" name="email" class="form-control" required placeholder="Email Perusahaan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">No Telepon Perusahaan</label>
                                                <input type="number" id="no_telepon" name="no_telepon" class="form-control" required placeholder="No Telepon Perusahaan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama User</label>
                                                <input type="text" id="nama_user" name="nama_user" class="form-control" required placeholder="Nama User"/>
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
            <!-- batas modal tambah perusahaan -->
            
            
            <!-- modal edit perusahaan -->
            <?php foreach ($admin as $adm) : ?>
                 <div class="modal fade bs-example-modal-center" id="ubahdata<?= $adm['nib']; ?>" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-home-group"></i>&nbsp;Ubah Data Perusahaan
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('perusahaan/editperusahaan'); ?>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">NIB</label>
                                                <input type="text" id="nib" name="nib" class="form-control" value="<?= $adm['nib']; ?>" readonly required placeholder="NIB"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Perusahaan</label>
                                                <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control" value="<?= $adm['nama_perusahaan']; ?>" required placeholder="Nama Perusahaan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Tanggal Terbit OSS</label>
                                                <input type="date" id="tanggal_terbit" name="tanggal_terbit" class="form-control" value="<?= $adm['tanggal_terbit']; ?>" required placeholder="Tanggal Terbit OSS"/>
                                            </div>
                                        </div>
                                    
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian Status Penanaman Modal</label>
                                                <select class="form-control" id="uraian_status" name="uraian_status" required>
                                                    <option selected value="<?= $adm['uraian_status']; ?>"><?= $adm['uraian_status']; ?></option>
                                                    <option value="">==============================</option>
                                                    <option value="PMA">Penanaman Modal Asing (PMA)</option>
                                                    <option value="PMDN">Penanaman Modal Dalam Negeri (PMDN)</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian Skala Usaha</label>
                                                <select class="form-control" id="skala_usaha" name="skala_usaha" required>
                                                    <option selected value="<?= $adm['skala_usaha']; ?>"><?= $adm['skala_usaha']; ?></option>
                                                    <option selected value="">==============================</option>
                                                    <option value="Usaha Mikro">Usaha Mikro</option>
                                                    <option value="Usaha Kecil">Usaha Kecil</option>
                                                    <option value="Usaha Menengah">Usaha Menengah</option>
                                                    <option value="Usaha Besar">Usaha Besar</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian Jenis Perusahaan</label>
                                                <select class="form-control select2" id="id_jenisperusahaan" name="id_jenisperusahaan" required>
                                                    <option selected value="<?= $adm['id_jenisperusahaan']; ?>"><?= $adm['jenis_perusahaan']; ?></option>
                                                    <option value="">==============================</option>
                                                    <?php foreach ($jenis as $jns) : ?>
                                                        <option value="<?= $jns['id_jenisperusahaan']; ?>"><?= $jns['jenis_perusahaan']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Email Perusahaan</label>
                                                <input type="email" id="email" name="email" value="<?= $adm['email']; ?>" class="form-control" required placeholder="Email Perusahaan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">No Telepon Perusahaan</label>
                                                <input type="number" id="no_telepon" name="no_telepon" class="form-control" value="<?= $adm['no_telepon']; ?>" required placeholder="No Telepon Perusahaan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama User</label>
                                                <input type="text" id="nama_user" name="nama_user" class="form-control" value="<?= $adm['nama_user']; ?>" required placeholder="Nama User"/>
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
            <!-- batas modal edit perusahaan -->
            
            
            
           