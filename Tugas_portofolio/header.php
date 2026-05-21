<!-- ====== CAROUSEL BOOTSTRAP ====== -->
<div id="mainCarousel" class="carousel slide carousel-fade mb-4" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
    </div>
    
    <!-- Carousel Inner -->
    <div class="carousel-inner rounded-4 shadow-lg">
        <div class="carousel-item active">
            <img src="assets/images/portofolio.jfif" class="d-block w-100" alt="Slide 1" style="height: 400px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                <h3 class="fw-bold">Welcome to My Portfolio</h3>
                <p class="lead">Hi, Saya Aiman - Web Developer & UI Enthusiast</p>
                <a href="?page=about" class="btn btn-primary btn-sm">Tentang Saya</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="assets/images/port2.jfif" class="d-block w-100" alt="Slide 2" style="height: 400px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                <h3 class="fw-bold">Web Development</h3>
                <p class="lead">Membangun website modern dengan teknologi terbaru</p>
                <a href="?page=contact" class="btn btn-primary btn-sm">Hubungi Saya</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="assets/images/download (7).jfif" class="d-block w-100" alt="Slide 3" style="height: 400px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                <h3 class="fw-bold">My Studies</h3>
                <p class="lead">Lihat riwayat pendidikan saya</p>
                <a href="?page=level" class="btn btn-primary btn-sm">Lihat Studies</a>
            </div>
        </div>
    </div>
    
    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>