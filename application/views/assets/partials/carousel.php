<!-- Carousel Section -->
<div class="container-fluid p-0 m-0 ">
    <div class="carousel-container">
        <div class="carousel-wrapper">
            <!-- Tombol Prev -->
            <button class="carousel-control-custom prev" type="button" data-bs-target="#carouselPotensi" data-bs-slide="prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z" />
                </svg>
            </button>

            <!-- Carousel -->
            <div id="carouselPotensi" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-inner">
                    <!-- Slide 1 -->
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-md-3 position-relative">
                                <img src="<?= base_url() ?>assets_new/caraousel/pertanian.jpg" class="d-block w-100" alt="Pertanian" />
                                <div class="category-label2">
                                    <a href="#">Pertanian <span style="font-size: 8px;;">4 Titik Proyek</span></a>
                                    <img src="<?= base_url() ?>assets_new/caraousel/icon_pertanian.svg" />
                                </div>
                            </div>

                            <div class="col-md-3 position-relative">
                                <img src="<?= base_url() ?>assets_new/caraousel/kehutanan.jpg" class="d-block w-100" alt="Pertanian" />
                                <div class="category-label2">
                                    <a href="#">Kehutanan <span style="font-size: 8px;;">3 Titik Proyek</span></a>
                                    <img src="<?= base_url() ?>assets_new/caraousel/icon_kehutanan.svg" />
                                </div>
                            </div>

                            <div class="col-md-3 position-relative">
                                <img src="<?= base_url() ?>assets_new/caraousel/perikanan.jpg" class="d-block w-100" alt="Pertanian" />
                                <div class="category-label2">
                                    <a href="#">Perikanan <span style="font-size: 8px;;">1 Titik Proyek</span></a>
                                    <img src="<?= base_url() ?>assets_new/caraousel/icon_perikanan.svg" />
                                </div>
                            </div>

                            <div class="col-md-3 position-relative">
                                <img src="<?= base_url() ?>assets_new/caraousel/pertambangan.jpg" class="d-block w-100" alt="Pertanian" />
                                <div class="category-label2">
                                    <a href="#">Pertambangan <span style="font-size: 8px;;">3 Titik Proyek</span></a>
                                    <img src="<?= base_url() ?>assets_new/caraousel/icon_pertambangan.svg" />
                                </div>
                            </div>
                            <!-- Other carousel items... -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Next -->
            <button class="carousel-control-custom next" type="button" data-bs-target="#carouselPotensi" data-bs-slide="next">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('carouselPotensi');

        function animateActiveSlide() {
            const activeSlide = carousel.querySelector('.carousel-item.active');
            const items = activeSlide.querySelectorAll('.col-md-3');

            items.forEach((item, index) => {
                item.classList.remove('fade-in-seq'); // Reset dulu
                setTimeout(() => {
                    item.classList.add('fade-in-seq');
                }, index * 200); // Delay bertahap
            });
        }

        // Jalankan saat pertama kali load
        animateActiveSlide();

        // Jalankan setiap slide berpindah
        carousel.addEventListener('slid.bs.carousel', animateActiveSlide);
    });
</script>