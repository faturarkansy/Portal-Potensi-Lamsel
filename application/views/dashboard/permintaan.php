<!-- start page title -->
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="page-title-box">
                                    <h4>Data Permintaan Investasi</h4>
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item active">Kelola Data Permintaan Investasi</li>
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
                                                <h4 class="card-title">Data Permintaan Investasi</h4>
                                                <p class="card-title-desc">Pengeloaan data permintaan investasi aplikasi Potensi Lampung Selatan.
                                                </p>
                                            </div>
                                        </div>

                                        <?= $this->session->flashdata('message'); ?>
                                        <table id="permintaan" class="table table-bordered dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="bg-primary text-white" style="font-size: 14px; text-align: center;">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Tanggal Dibuat</th>
                                                    <th>Nama</th>
                                                    <th>Estimasi Area</th>
                                                    <th>Perusahaan</th>
                                                    <th>Lokasi</th>
                                                    <th>Email</th>
                                                    <th>Sektor Investasi</th>
                                                    <th>Nomor Telepon</th>
                                                    <th>Jenis Informasi</th>
                                                    <th>Sektor Perusahaan</th>
                                                    <th>Status</th>
                                                    <th>Catatan Tambahan</th>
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
                        
                        
