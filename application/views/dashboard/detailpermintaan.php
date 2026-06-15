<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Detail Data Permintaab Investasi</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Permintaan</li>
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
                                                <h4 class="card-title">ID Permohonan <?= $dtl['id']; ?> | <?= $dtl['nama']; ?></h4>
                                                <p class="card-title-desc">Pengeloaan data permintaan investasi aplikasi Potensi Lampung Selatan.
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <?= form_open_multipart('PermintaanInvestasi/ubah'); ?>
                                                <div class="row">
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">ID Permintaan</label>
                                                            <input type="text" id="id" name="id" class="form-control" value="<?= $dtl['id']; ?>" required readonly placeholder="ID Proyek"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal Pengajuan</label>
                                                            <input type="date" id="tanggal_dibuat" name="tanggal_dibuat" class="form-control" value="<?= $dtl['tanggal_dibuat']; ?>" required readonly placeholder="Tanggal Pengajuan"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Pemohon</label>
                                                            <input type="text" id="nama" name="nama" class="form-control" value="<?= $dtl['nama']; ?>" required readonly placeholder="Nama Pemohon"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Estimasi Area (Ha)</label>
                                                            <input type="text" id="estimasi_area" name="estimasi_area" class="form-control" value="<?= $dtl['estimasi_area']; ?>" required readonly placeholder="Estimasi Area"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Perusahaan</label>
                                                            <input type="text" id="perusahaan" name="perusahaan" class="form-control" value="<?= $dtl['perusahaan']; ?>" required readonly placeholder="Perusahaan"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Lokasi</label>
                                                            <input type="text" id="lokasi" name="lokasi" class="form-control" value="<?= $dtl['lokasi']; ?>" required readonly placeholder="Lokasi"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Email</label>
                                                            <input type="text" id="email" name="email" class="form-control" value="<?= $dtl['email']; ?>" required readonly placeholder="Email"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Sektor Investasi</label>
                                                            <input type="text" id="sektor_investasi" name="sektor_investasi" class="form-control" value="<?= $dtl['sektor_investasi']; ?>" required readonly placeholder="Sektor Investasi"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nomor Telepon</label>
                                                            <input type="text" id="nomor_telepon" name="nomor_telepon" class="form-control" value="<?= $dtl['nomor_telepon']; ?>" required readonly placeholder="Nomor Telepon"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-6 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Informasi Dibutuhkan</label>
                                                            <input type="text" id="informasi_dibutuhkan" name="informasi_dibutuhkan" class="form-control" value="<?= $dtl['informasi_dibutuhkan']; ?>" required readonly placeholder="Informasi Dibutuhkan"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Sektor Perusahaan</label>
                                                            <input type="text" id="sektor_perusahaan" name="sektor_perusahaan" class="form-control" value="<?= $dtl['sektor_perusahaan']; ?>" required readonly placeholder="Sektor Perusahaan"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Catatan Tambahan</label>
                                                            <textarea required class="form-control" id="catatan_tambahan" name="catatan_tambahan" placeholder="Type here" rows="5" readonly><?= $dtl['catatan_tambahan']; ?></textarea>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status Pengajuan</label>
                                                            <select class="select2 form-control" id="statusa" name="statusa" required>
                                                                <option selected value="<?= $dtl['status']; ?>"><?= $dtl['status']; ?></option>
                                                                <option value="">=====================================</option>
                                                                <option value="Diajukan">Diajukan</option>
                                                                <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                                                                <option value="Selesai">Selesai</option>
                                                                <option value="Tertunda">Tertunda</option>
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
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
           