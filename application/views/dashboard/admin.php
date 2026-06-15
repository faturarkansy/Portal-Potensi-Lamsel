<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Data Administrator</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Admin</li>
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
                                                <h4 class="card-title">Data Admin Potensi Lampung Selatan</h4>
                                                <p class="card-title-desc">Pengeloaan data akun administrator pengelola aplikasi Potensi Lampung Selatan.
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
                                                    <th>NIP</th>
                                                    <th>Nama Pegawai</th>
                                                    <th>Email</th>
                                                    <th>Username</th>
                                                    <th>No Telepon</th>
                                                    <th>Status</th>
                                                    <th>Role</th>
                                                    <th>Keterangan</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $i = 1; ?>
                                                <?php foreach ($admin as $adm) : ?>
                                                    <tr style="font-size: 14px; text-align: center;">
                                                        <td><?= $i++; ?></td>
                                                        <td><?= $adm['nip']; ?></td>
                                                        <td><?= $adm['fullname']; ?></td>
                                                        <td><?= $adm['email']; ?></td>
                                                        <td><?= $adm['username']; ?></td>
                                                        <td><?= $adm['no_telepon']; ?></td>
                                                        <td><?= $adm['is_aktif']; ?></td>
                                                        <td><?= $adm['akses_id']; ?></td>
                                                        <td><?= $adm['keterangan']; ?></td>
                                                        <td>
                                                            <form action="<?= base_url()?>admin/deleteadmin" method="post">

                                                                <input type="hidden" class="form-control" id="id_user " name="id_user" placeholder="id_user " value="<?= $adm['id_user']; ?>" required>

                                                                <button type="button" class="btn btn-success waves-effect waves-light float-center btn-sm"
                                                            data-bs-toggle="modal" data-bs-target="#ubahdata<?= $adm['id_user']; ?>"> <i class="mdi mdi-account-edit-outline"></i> Ubah</button>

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
                        
                        
            <!-- modal tambah admin -->
                 <div class="modal fade bs-example-modal-center" id="staticBackdrop" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Data Administrator
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('admin/addadmin'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">NIP / NRK / ID Pegawai</label>
                                                <input type="text" id="nip" name="nip" class="form-control" required placeholder="Masukkan NIP/ID Pegawai"/>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Pegawai</label>
                                                <input type="text" id="fullname" name="fullname" class="form-control" required placeholder="Masukkan Nama Admin"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-122">
                                            <div class="mb-3">
                                                <label class="form-label">Username</label>
                                                <input type="text" id="username" name="username" class="form-control" required placeholder="Masukkan Username"/>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" required placeholder="Masukkan Email"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan Password"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">No Telepon</label>
                                                <input type="number" class="form-control" id="no_telepon" name="no_telepon" required placeholder="Masukkan Nomor Telepon"/>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Status Aktif</label>
                                                <select class="form-control" id="is_aktif" name="is_aktif" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="Aktif">Aktif</option>
                                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Status Akses</label>
                                                <select class="form-control" id="akses_id" name="akses_id" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="Administrator">Administrator</option>
                                                    <option value="User">User</option>
                                                </select>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Keterangan</label>
                                                <textarea required class="form-control" id="keterangan" name="keterangan" placeholder="Type here" rows="5"></textarea>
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
            <!-- batas modal tambah admin 2 -->
            
            <!-- modal Ubah admin -->
            <?php foreach ($admin as $adm) : ?>
                 <div class="modal fade bs-example-modal-center" id="ubahdata<?= $adm['id_user']; ?>" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Ubah Data Administrator
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('admin/editadmin'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">NIP / NRK / ID Pegawai</label>
                                                <input type="text" id="nip" name="nip" class="form-control" value="<?= $adm['nip']; ?>" required placeholder="Masukkan NIP/ID Pegawai"/>
                                                <input type="hidden" id="id_user" name="id_user" class="form-control" value="<?= $adm['id_user']; ?>"/>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Pegawai</label>
                                                <input type="text" id="fullname" name="fullname" value="<?= $adm['fullname']; ?>" class="form-control" required placeholder="Masukkan Nama Admin"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-122">
                                            <div class="mb-3">
                                                <label class="form-label">Username</label>
                                                <input type="text" id="username" name="username" class="form-control" value="<?= $adm['username']; ?>" required placeholder="Masukkan Username"/>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" value="<?= $adm['email']; ?>" required placeholder="Masukkan Email"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Password (Jangan diisi kalau tidak ingin diubah)</label>
                                                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password Baru"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">No Telepon</label>
                                                <input type="number" class="form-control" id="no_telepon" name="no_telepon" value="<?= $adm['no_telepon']; ?>" required placeholder="Masukkan Nomor Telepon"/>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Status Aktif</label>
                                                <select class="form-control" id="is_aktif" name="is_aktif" required>
                                                    <option selected value="<?= $adm['is_aktif']; ?>"><?= $adm['is_aktif']; ?></option>
                                                    <option value="">==================================</option>
                                                    <option value="Aktif">Aktif</option>
                                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Status Akses</label>
                                                <select class="form-control" id="akses_id" name="akses_id" required>
                                                    <option selected value="<?= $adm['akses_id']; ?>"><?= $adm['akses_id']; ?></option>
                                                    <option value="">==================================</option>
                                                    <option value="Administrator">Administrator</option>
                                                    <option value="User">User</option>
                                                </select>
                                            </div>
                                        </div>
                            
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Keterangan</label>
                                                <textarea required class="form-control" id="keterangan" name="keterangan" placeholder="Type here" rows="5"><?= $adm['keterangan']; ?></textarea>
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
            <!-- batas modal tambah admin 2 -->