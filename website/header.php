<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<style>
  .carousel-banner {
    height: 60vh; 
    min-height: 400px;
    background: radial-gradient(circle at center, #2c3e50 0%, #000000 100%);
    position: relative;
    overflow: hidden;
  }
  .display-title-lux {
    font-family: 'Playfair Display', serif;
    color: #c5a059;
    letter-spacing: 3px;
    text-transform: uppercase;
  }
  .divider-gold {
    width: 60px;
    height: 2px;
    background-color: #c5a059;
    margin: 1.5rem auto;
  }
  .btn-gold-outline {
    color: #c5a059;
    border: 1px solid #c5a059;
    border-radius: 0;
    padding: 12px 30px;
    font-size: 0.8rem;
    letter-spacing: 2px;
    text-decoration: none;
    transition: 0.3s;
  }
  .btn-gold-outline:hover {
    background: #c5a059;
    color: #fff;
  }
</style>

<div class="container-fluid p-0">
  <div class="row g-0">
    <div class="col-12">
      <div id="carouselHeader" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselHeader" data-bs-slide-to="0" class="active"></button>
          <button type="button" data-bs-target="#carouselHeader" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#carouselHeader" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="carousel-banner d-flex align-items-center text-center">
              <div class="container">
                <p class="text-white-50 text-uppercase small mb-2" style="letter-spacing: 4px;">Excellence in Digital</p>
                <h1 class="display-3 fw-bold display-title-lux">Selamat Datang</h1>
                <div class="divider-gold"></div>
                <p class="text-white opacity-75 mb-4 px-md-5">Membangun pengalaman digital yang tak terlupakan dengan sentuhan presisi.</p>
                <a href="#" class="btn-gold-outline">MULAI PENJELAJAHAN</a>
              </div>
            </div>
          </div>
          </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselHeader" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselHeader" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
      </div>
    </div>
  </div>
</div>