<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Detail Data Proyek V2</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Proyek</li>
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
                                                <h4 class="card-title">Data Proyek <?= $dtl['id_proyek']; ?> | <?= $dtl['nama_proyek']; ?></h4>
                                                <p class="card-title-desc">Pengeloaan data proyek pengelolaan aplikasi Potensi Lampung Selatan.
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <?= form_open_multipart('proyek/ubah'); ?>
                                                <div class="row">
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">ID Proyek</label>
                                                            <input type="text" id="id_proyek" name="id_proyek" class="form-control" value="<?= $dtl['id_proyek']; ?>" required readonly placeholder="ID Proyek"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Jenis Proyek</label>
                                                            <input type="text" id="jenis_proyek" name="jenis_proyek" class="form-control" value="<?= $dtl['jenis_proyek']; ?>" required placeholder="Jenis Proyek"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">NIB</label>
                                                            <input type="text" id="nib" name="nib" class="form-control" placeholder="NIB" required value="<?= $dtl['nib']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Perusahaan</label>
                                                            <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control" required placeholder="Nama Perusahaan" value="<?= $dtl['nama_perusahaan']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal Terbit OSS (Tanggal/Bulan/Tahun)</label>
                                                            <input type="text" id="tanggal_terbit_oss" name="tanggal_terbit_oss" class="form-control" required placeholder="Tanggal Terbit OSS (Tanggal/Bulan/Tahun)" value="<?= $dtl['tanggal_terbit_oss']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status Penanaman Modal</label>
                                                            <input type="text" id="status_penanaman_modal" name="status_penanaman_modal" required value="<?= $dtl['status_penanaman_modal']; ?>" class="form-control" placeholder="Status Penanaman Modal"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Jenis Perusahaan</label>
                                                            <input type="text" id="jenis_perusahaan" name="jenis_perusahaan" value="<?= $dtl['jenis_perusahaan']; ?>" required class="form-control" placeholder="Jenis Perusahaan"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Resiko Proyek</label>
                                                            <input type="text" id="risiko_proyek" name="risiko_proyek" class="form-control" placeholder="Resiko Proyek" required value="<?= $dtl['risiko_proyek']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Proyek</label>
                                                            <input type="text" id="nama_proyek" name="nama_proyek" value="<?= $dtl['nama_proyek']; ?>" class="form-control" required placeholder="Nama Proyek"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Skala Usaha</label>
                                                            <input type="text" id="skala_usaha" name="skala_usaha" class="form-control" value="<?= $dtl['skala_usaha']; ?>" required placeholder="Skala Usaha"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Alamat Usaha</label>
                                                            <input type="text" id="alamat_usaha" name="alamat_usaha" value="<?= $dtl['alamat_usaha']; ?>" class="form-control" required placeholder="Alamat Usaha"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Kota Usaha</label>
                                                            <input type="text" id="kab_kota" name="kab_kota" value="<?= $dtl['kab_kota']; ?>" class="form-control" required placeholder="Kota Usaha"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Kecamatan Usaha</label>
                                                            <input type="text" id="kecamatan_usaha" name="kecamatan_usaha" value="<?= $dtl['kecamatan_usaha']; ?>" required class="form-control" placeholder="Kecamatan Usaha"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Kelurahan Usaha</label>
                                                            <input type="text" id="kelurahan_usaha" name="kelurahan_usaha" value="<?= $dtl['kelurahan_usaha']; ?>" required class="form-control" placeholder="Kelurahan Usaha"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Longitude</label>
                                                            <input type="text" id="longitude" name="longitude" value="<?= $dtl['longitude']; ?>" class="form-control" required placeholder="Longitude"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Latitude</label>
                                                            <input type="text" id="latitude" name="latitude" value="<?= $dtl['latitude']; ?>" class="form-control" required placeholder="Latitude"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal Pengajuan Proyek</label>
                                                            <input type="text" id="tanggal_pengajuan_proyek" name="tanggal_pengajuan_proyek" value="<?= $dtl['tanggal_pengajuan_proyek']; ?>" required class="form-control" placeholder="Tanggal Pengajuan Proyek"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">KBLI</label>
                                                            <input type="text" id="kbli" name="kbli" class="form-control" placeholder="KBLI" required value="<?= $dtl['kbli']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Judul KBLI</label>
                                                            <input type="text" id="judul_kbli" name="judul_kbli" class="form-control" placeholder="Judul KBLI" required value="<?= $dtl['judul_kbli']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Sektor Pembina</label>
                                                            <input type="text" id="sektor_pembina" name="sektor_pembina" class="form-control" placeholder="Sektor Pembina" required value="<?= $dtl['sektor_pembina']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama User</label>
                                                            <input type="text" id="nama_user" name="nama_user" class="form-control" placeholder="Nama User" required value="<?= $dtl['nama_user']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">email</label>
                                                            <input type="email" id="email" name="email" class="form-control" placeholder="Email" required value="<?= $dtl['email']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">No Telepon</label>
                                                            <input type="text" id="no_telepon" name="no_telepon" class="form-control" required placeholder="No Telepon" value="<?= $dtl['no_telepon']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Luas Tanah</label>
                                                            <input type="text" id="luas_tanah" name="luas_tanah" class="form-control" required placeholder="Luas Tanah" value="<?= $dtl['luas_tanah']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Satuan Tanah</label>
                                                            <input type="text" id="satuan_tanah" name="satuan_tanah" class="form-control" required placeholder="Satuan Tanah" value="<?= $dtl['satuan_tanah']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Jumlah Investasi</label>
                                                            <input type="text" id="jumlah_investasi" name="jumlah_investasi" class="form-control" required placeholder="Jumlah Investasi" value="<?= $dtl['jumlah_investasi']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">TKI</label>
                                                            <input type="text" id="tki" name="tki" class="form-control" placeholder="TKI" required value="<?= $dtl['tki']; ?>"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select class="select2 form-control" id="statusa" name="statusa" required>
                                                                <option selected value="<?= $dtl['status']; ?>"><?= $dtl['status']; ?></option>
                                                                <option value="">=====================================</option>
                                                                <option value="Show">Show</option>
                                                                <option value="Hide">Hide</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                          
                                        </div>
                                    </div>
                                    
                                     <div class="modal-footer">
                                        <button type="submit"
                                            class="btn btn-primary waves-effect waves-light">Ubah Data</button>
                                    </div>
                                      </form>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- Batas data admin -->
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
           