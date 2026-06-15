<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Tambah Data Berita</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Buat Berita</li>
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
                                            <h4 class="card-title">Buat Berita</h4>
                                            <p class="card-title-desc">Menambahkan Berita pada website Potensi Lampung Selatan</p>
    
                                            <div class="row">
                                                <?= $this->session->flashdata('message'); ?>
                                                <?= form_open_multipart('berita/inputberita'); ?>
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Judul Berita</label>
                                                            <input type="text" id="judul_berita" name="judul_berita" class="form-control" required placeholder="Judul Berita"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Gambar Tumbnail Berita</label>
                                                            <input type="file" id="gambar" name="gambar" class="form-control" required placeholder="Gambar Berita"/>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Kategori Berita</label>
                                                             <select class="select2 form-control" id="kategori" name="kategori" required>
                                                                <option selected value="">Masukkan Pilihan</option>
                                                                <option value="Peluang Investasi">Peluang Investasi</option>
                                                                <option value="Regulasi & Perizinan">Regulasi & Perizinan</option>
                                                                <option value="Kebijakan Pemerintah">Kebijakan Pemerintah</option>
                                                                <option value="Kegiatan Dinas">Kegiatan Dinas</option>
                                                                <option value="Berita Daerah">Berita Daerah</option>
                                                                <option value="Event & Forum Investasi">Event & Forum Investasi</option>
                                                                <option value="Publikasi & Dokumentasi">Publikasi & Dokumentasi</option>
                                                                <option value="Investor Relations">Investor Relations</option>
                                                                <option value="Statistik & Data">Statistik & Data</option>
                                                                <option value="Lainnya">Lainnya</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Penulis</label>
                                                            <input type="text" id="Penulis" name="penulis" class="form-control" required placeholder="Penulis"/>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select class="select2 form-control" id="status_berita" name="status_berita" required>
                                                                <option selected value="">Masukkan Pilihan</option>
                                                                <option value="Draft">Draft</option>
                                                                <option value="Publish">Publish</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12 col-sm-12">
                                                        <div class="mb-3">
                                                            <label class="form-label">Isi Berita</label>
                                                            <textarea id="elm1" name="elm1"></textarea>
                                                        </div>
                                                    </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="submit"
                                            class="btn btn-primary waves-effect waves-light">Buat Berita</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- Batas data admin -->
                        
                        
            