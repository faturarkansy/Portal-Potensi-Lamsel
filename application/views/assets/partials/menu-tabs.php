 <!-- Navigation Tabs -->
<div class="container px-0" style="border-radius:20%;">
    <div class=" row g-0">
        <div class="col-12 col-lg-4  col-xl-3  order-1 order-lg-1" style="background-color: white;">
            <div class="jargon-container">
                <a href="<?= base_url() ?>"><img src="<?= base_url() ?>assets_new/Jargon.svg" alt="Jargon" class="jargon-logo"></a>
            </div>
        </div>
        <div class="col-12 col-lg-8  col-xl-9  order-2 order-lg-2" style="font-family: 'Montserrat', sans-serif;">
            <div
                style="background-color: #1a4785; height: 80px; border-top-left-radius: 20px; border-top-right-radius: 20px; z-index: 999999999 !important;">
                <div style="display: flex; height: 100%;">
                    <button class="menu-button"
                        style="flex: 1; border: none; background-color: transparent; color: white; border-right: 1px solid white; padding: 10px 20px; font-weight: bold">
                        <img src="<?= base_url() ?>assets_new/Menu 1 Icon.svg" alt="Menu 1 Icon" height="30">
                        PETA INVESTASI
                    </button>
                    <a class="menu-button middle" href="<?php echo base_url() ?>test/statistik"
                        style="flex: 1; border: none; background-color: transparent; color: white; border-left: 1px solid white; border-right: 1px solid white; padding: 10px 20px; font-weight: bold">
                        <img src="<?= base_url() ?>assets_new/Menu 2 Icon.svg" alt="Menu 2 Icon" height="30" class="fw-bold">
                        STATISTIK INVESTASI
                    </a>
                    <a class="menu-button middle" href="<?php echo base_url() ?>test/berita"
                        style="flex: 1; border: none; background-color: transparent; color: white; border-left: 1px solid white; border-right: 1px solid white; padding: 10px 20px; font-weight: bold">
                        <img src="<?= base_url() ?>assets_new/Menu 3 Icon.svg" alt="Menu 3 Icon" height="30" class="fw-bold">
                        BERITA
                    </a>
                    <button id="menuButton" class="menu-button middle menu-dropdown-container menu-informasi;" style="flex: 1; border: none; background-color: transparent; color: white; border-left: 1px
                        solid white; padding: 10px 20px;  position: relative; font-weight: bold">
                        <img src="<?= base_url() ?>assets_new/Menu 4 Icon.svg" alt="Menu 4 Icon" height="30" class="fw-bold">
                        INFORMASI LAINNYA
                        <img src="<?= base_url() ?>assets_new/Dropdown Icon.svg" alt="Dropdown Icon" class="fw-bold dropdown">
                        <!-- Dropdown -->
                        <ul id="dropdownMenu" class="dropdown-menu"
                            style="display: none; position: absolute; left: 0; top: 100%; margin-top: 10px; background: white; z-index: 999999999 !important; list-style: none; padding: 10px 0; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); min-width: 200px;">
                            <li><a class="dropdown-item" href="https://dpmpptsp.lampungselatankab.go.id/"
                                    style="display: block; padding: 8px 20px; color: black; text-decoration: none;">DPMPTSP
                                    Lamsel</a></li>
                            <li><a class="dropdown-item" href="https://mpp.lampungselatankab.go.id/public/home/halaman/4/SOP%20PELAYANAN"
                                    style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Proses
                                    Perizinan</a></li>
                            <li><a class="dropdown-item" href="https://oss.go.id/regulasi"
                                    style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Regulasi</a>
                            </li>
                            <li><a class="dropdown-item" href="https://oss.go.id/informasi/kbli-berbasis-risiko"
                                    style="display: block; padding: 8px 20px; color: black; text-decoration: none;">KBLI
                                    2020</a></li>
                            <li><a class="dropdown-item" href="https://www.lampungselatankab.go.id/web/selayang-pandang/"
                                    style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Profil
                                    Daerah</a></li>
                            <li><a class="dropdown-item" href="https://mpp.lampungselatankab.go.id/public/home/blog"
                                    style="display: block; padding: 8px 20px; color: black; text-decoration: none;">Artikel
                                    Berita</a></li>
                        </ul>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div style="background-color: #1a4785; height: 15px"></div>