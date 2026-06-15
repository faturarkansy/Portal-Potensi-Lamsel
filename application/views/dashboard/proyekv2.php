<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Data Proyek V2</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Proyek Versi 2 Upload</li>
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
                                                <h4 class="card-title">Data Proyek V2</h4>
                                                <p class="card-title-desc">Pengeloaan data proyek pengelolaan aplikasi Potensi Lampung Selatan.
                                                </p>
                                                
                                            </div>

                                            <div class="col-4">
                                                <!-- <button class="btn btn-primary float-end">Tambah Data</button> -->
                                                <!-- button modal -->
                                                <button type="button" class="btn btn-primary waves-effect waves-light float-end"
                                                        data-bs-toggle="modal" data-bs-target="#staticBackdrop"> <i class="mdi mdi-account-multiple-plus"></i> Upload Data</button>
                                                <!-- batas button modal -->
                                            </div>
                                        </div>

                                        <?= $this->session->flashdata('message'); ?>
                                        <table id="dataproyek" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="bg-primary text-white" style="font-size: 14px; text-align: center;">
                                                <tr>
                                                    <th>ID Proyek</th>
                                                    <th>Jenis Proyek</th>
                                                    <th>NIB</th>
                                                    <th>Nama Perusahaan</th>
                                                    <th>Tanggal Terbit OSS</th>
                                                    <th>Status Penanaman Modal</th>
                                                    <th>Jenis Perusahaan</th>
                                                    <th>Risiko Proyek</th>
                                                    <th>Nama Proyek</th>
                                                    <th>Skala Usaha</th>
                                                    <th>Alamat Usaha</th>
                                                    <th>Kabupaten Kota</th>
                                                    <th>Kecamatan</th>
                                                    <th>Kelurahan</th>
                                                    <th>Longitude</th>
                                                    <th>Latitude</th>
                                                    <th>Tanggal Pengajuan Proyek</th>
                                                    <th>KBLI</th>
                                                    <th>Judul KBLI</th>
                                                    <th>Sektor Pembina</th>
                                                    <th>Nama User</th>
                                                    <th>Email</th>
                                                    <th>No Telepon</th>
                                                    <th>Luas Tanah</th>
                                                    <th>Satuan Tanah</th>
                                                    <th>Jumlah Investasi</th>
                                                    <th>TKI</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                   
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
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Upload Data (hanya 5000 data)
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('proyek/upload'); ?>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">ID Proyek</label>
                                                <input type="file" id="nama_file" name="nama_file" class="form-control" required placeholder="ID Proyek"/>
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
            
            <!-- modal tambah kecamatan -->
                 <div class="modal fade bs-example-modal-center" id="ubahdata" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-fullscreen" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Data Proyek
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('proyek/addproyek'); ?>
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">ID Proyek</label>
                                                <input type="text" id="id_proyek" name="id_proyek" class="form-control" required placeholder="ID Proyek"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Jenis Proyek</label>
                                                <select class="form-control select2" id="jenis_proyek" name="jenis_proyek" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <option value="Kantor Cab Administrasi">Kantor Cab Administrasi</option>
                                                    <option value="Pendukung">Pendukung</option>
                                                    <option value="Pendukung UMKU">Pendukung UMKU</option>
                                                    <option value="Perluasan">Perluasan</option>
                                                    <option value="Satu Lini Produksi">Satu Lini Produksi</option>
                                                    <option value="Utama">Utama</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">NIB</label>
                                                <select class="form-control select2" id="nib" name="nib" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <?php foreach ($perusahaan as $prs) : ?>
                                                        <option value="<?= $prs['nib']; ?>"><?= $prs['nib']; ?> | <?= $prs['nama_perusahaan']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Resiko Proyek</label>
                                                <select class="form-control select2" id="resiko_proyek" name="resiko_proyek" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <option value="Menengah Rendah">Menengah Rendah</option>
                                                    <option value="Menengah Tinggi">Menengah Tinggi</option>
                                                    <option value="Rendah">Rendah</option>
                                                    <option value="Tinggi">Tinggi</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Proyek</label>
                                                <input type="text" id="nama_proyek" name="nama_proyek" class="form-control" required placeholder="Nama Proyek"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Alamat Usaha</label>
                                                <input type="text" id="alamat_usaha" name="alamat_usaha" class="form-control" required placeholder="Alamat Usaha"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kota Usaha</label>
                                                <select class="form-control select2" id="kota_usaha" name="kota_usaha" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <option value="Kab. Lampung Selatan">Kab. Lampung Selatan</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kecamatan</label>
                                                <select class="form-control select2" id="id_kecamatan" name="id_kecamatan" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <?php foreach ($kecamatan as $kct) : ?>
                                                        <option value="<?= $kct['id_kecamatan']; ?>"><?= $kct['nama_kecamatan']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Kelurahan</label>
                                                <select class="form-control select2" id="id_kelurahan" name="id_kelurahan" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <?php foreach ($kelurahan as $klr) : ?>
                                                        <option value="<?= $klr['id_kelurahan']; ?>"><?= $klr['nama_kelurahan']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Longitude</label>
                                                <input type="text" id="longitude" name="longitude" class="form-control" required placeholder="Longitude"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Latitude</label>
                                                <input type="text" id="latitude" name="latitude" class="form-control" required placeholder="Latitude"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Tanggal Pengajuan</label>
                                                <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan" class="form-control" required placeholder="Tanggal Pengajuan"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">KBLI</label>
                                                <select class="form-control select2" id="kode_kbli" name="kode_kbli" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <?php foreach ($kbli as $kli) : ?>
                                                        <option value="<?= $kli['kode_kbli']; ?>"><?= $kli['kode_kbli']; ?> | <?= $kli['judul_kbli']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">KL / Sektor Pembina</label>
                                                <select class="form-control select2" id="id_sektor" name="id_sektor" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <?php foreach ($sektor as $skr) : ?>
                                                        <option value="<?= $skr['id_sektor']; ?>"><?= $skr['nama_sektor']; ?></option>
                                                    <?php endforeach ?> 
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Luas Tanah</label>
                                                <input type="text" id="luas_tanah" name="luas_tanah" class="form-control" required placeholder="Luas Tanah"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Satuan Tanah</label>
                                                <select class="form-control select2" id="satuan_tanah" name="satuan_tanah" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <option value="Ha">Ha</option>
                                                    <option value="m2">m2</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah Investasi</label>
                                                <input type="text" id="jumlah_investasi" name="jumlah_investasi" class="form-control" required placeholder="Jumlah Investasi"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">TKI</label>
                                                <input type="text" id="tki" name="tki" class="form-control" required placeholder="TKI"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Status Data (Sembunyikan data bila ingin tidak ditampilkan di peta Potensi) </label>
                                                <select class="form-control select2" id="statusa" name="statusa" required>
                                                    <option selected value="">Masukkan Pilihan</option>
                                                    <option value="">==================================</option>
                                                    <option value="1">Tampilkan Data</option>
                                                    <option value="0">Sembunyikan Data</option>
                                                </select>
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
            