<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Galery Foto</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Galery Foto</li>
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
                                                <h4 class="card-title">Galery Foto</h4>
                                                <p class="card-title-desc">Galery Foto pada website Potensi Lampung Selatan</p>
                                            </div>
                                            
                                            <div class="col-4">
                                                <!-- <button class="btn btn-primary float-end">Tambah Data</button> -->
                                                <!-- button modal -->
                                                <button type="button" class="btn btn-primary waves-effect waves-light float-end"
                                                        data-bs-toggle="modal" data-bs-target="#staticBackdrop"> <i class="mdi mdi-account-multiple-plus"></i> Tambah Gambar</button>
                                                <!-- batas button modal -->
                                            </div>
    
                                            <div class="row">
                                                <?php foreach ($galery as $glr) : ?>
                                                    <div class="col-lg-3 col-sm-6">
                                                        <div class="card mx-auto">
                                                          <img src="<?= $glr['link'] ?>" class="card-img-top" alt="...">
                                                          <div class="card-body text-center">
                                                            <button 
                                                                class="btn btn-primary w-100" 
                                                                onclick="copyImageLink('<?= $glr['link'] ?>')">
                                                                Copy Link Gambar
                                                            </button>
                                                             
                                                            <div class="row">
                                                                <form action="<?= base_url('master/deletegambar'); ?>" method="post">
    
                                                                    <input type="hidden" class="form-control" id="id_gambar" name="id_gambar" value="<?= $glr['id_gambar'] ?>" required>
    
                                                                    <button type="submit" class="btn btn-danger waves-effect waves-light float-center w-100 mt-2" onclick="if(confirm('Apakah anda yakin menghapus data admin ini?')){}else{return false;};"> <i class="mdi mdi-delete-alert-outline"></i>
                                                                    Hapus
                                                                    </button>
                                                                </form>
                                                            </div>  
                                                          </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach ?> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- Batas data admin -->
                        
                        <script>
                          function copyImageLink(url) {
                            navigator.clipboard.writeText(url).then(() => {
                              alert("Link gambar telah disalin");
                            }).catch(err => {
                              console.error('Gagal menyalin: ', err);
                            });
                          }
                        </script>
                        
                <!-- modal tambah kecamatan -->
                 <div class="modal fade bs-example-modal-center" id="staticBackdrop" data-bs-backdrop="static"
                    data-bs-keyboard="false" tabindex="-1" role="dialog"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="staticBackdropLabel"><i class="mdi mdi-account-edit-outline"></i>&nbsp;Upload Gambar
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?= form_open_multipart('master/uploadfoto'); ?>
                                    <div class="row">
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Gambar</label>
                                                <input type="text" id="nama_gambar" name="nama_gambar" class="form-control" required placeholder="Nama Gambar"/>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-sm-12">
                                            <div class="mb-3">
                                                <label class="form-label">Gambar</label>
                                                <input type="file" id="gambar" name="gambar" class="form-control" required placeholder="Gambar"/>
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
                        
            