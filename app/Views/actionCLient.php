<?= $this->include('header.php') ?>
<?= $this->include('navbar.php') ?>
<section>
    <?php if($type === 'acheter'):?>

  <div class="container mt-5">
  <div class="row">
    <!-- Card 1 -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <!-- Carousel -->
        <div id="carousel1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?= base_url('uploads/maisons/maison1.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison1.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison1.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel1" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel1" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <!-- Infos -->
        <div class="card-body">
          <h5 class="card-title">Maison Analakely</h5>
          <p class="card-text">Grande maison moderne avec 4 chambres et un jardin spacieux.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Superficie : 250 m²</li>
            <li class="list-group-item">Prix : 250 000 000 Ariary</li>
            <li class="list-group-item">Type : À vendre</li>
          </ul>
          <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <!-- Carousel -->
        <div id="carousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?= base_url('uploads/maisons/maison13.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison13.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison13.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel2" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel2" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <!-- Infos -->
        <div class="card-body">
          <h5 class="card-title">Appartement Ivandry</h5>
          <p class="card-text">Appartement moderne avec 2 chambres et une belle vue.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Superficie : 90 m²</li>
            <li class="list-group-item">Prix : 30 000 000 Ariary</li>
            <li class="list-group-item">Type : À vendre</li>
          </ul>
          <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
        </div>
      </div>
    </div>
  </div>
    <!-- Card 2 -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <!-- Carousel -->
        <div id="carousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?= base_url('uploads/maisons/maison12.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison12.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison12.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel2" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel2" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <!-- Infos -->
        <div class="card-body">
          <h5 class="card-title">Studio Ambohijanahary</h5>
          <p class="card-text">Appartement moderne avec 2 chambres et une belle vue.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Superficie : 90 m²</li>
            <li class="list-group-item">Prix : 30 000 000 Ariary</li>
            <li class="list-group-item">Type : À vendre</li>
          </ul>
          <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php elseif ($type === 'louer'):?>
   <div class="container mt-5">
  <div class="row">
    <!-- Card 1 -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <!-- Carousel -->
        <div id="carousel1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?= base_url('uploads/maisons/maison14.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison14.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison14.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel1" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel1" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <!-- Infos -->
        <div class="card-body">
          <h5 class="card-title">Studio Ambohijatovo</h5>
          <p class="card-text">Grande Studi moderne avec 4 chambres et un jardin spacieux.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Superficie : 250 m²</li>
            <li class="list-group-item">Prix : 250 000 000 Ariary</li>
            <li class="list-group-item">Type : À vendre</li>
          </ul>
          <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <!-- Carousel -->
        <div id="carousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?= base_url('uploads/maisons/maison11.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison11.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison11.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel2" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel2" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <!-- Infos -->
        <div class="card-body">
          <h5 class="card-title">Colocation Ambohijatovo</h5>
          <p class="card-text">Appartement moderne avec 2 chambres et une belle vue.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Superficie : 90 m²</li>
            <li class="list-group-item">Prix : 30 000 000 Ariary</li>
            <li class="list-group-item">Type : À vendre</li>
          </ul>
          <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php elseif($type === 'neuf'): ?>
   <div class="container mt-5">
  <div class="row">
    <!-- Card 1 -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <!-- Carousel -->
        <div id="carousel1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?= base_url('uploads/maisons/maison44.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison44.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison44.jpg') ?>" class="d-block w-100" alt="Maison 1">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel1" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel1" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <!-- Infos -->
        <div class="card-body">
          <h5 class="card-title">Maison Andranomanalina Isotry</h5>
          <p class="card-text">Grande maison moderne avec 4 chambres et un jardin spacieux.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Superficie : 250 m²</li>
            <li class="list-group-item">Prix : 250 000 000 Ariary</li>
            <li class="list-group-item">Type : À vendre</li>
          </ul>
          <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <!-- Carousel -->
        <div id="carousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?= base_url('uploads/maisons/maison22.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison22.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('uploads/maisons/maison22.jpg') ?>" class="d-block w-100" alt="Maison 2">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel2" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel2" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <!-- Infos -->
        <div class="card-body">
          <h5 class="card-title">Appartement Cite Ampefiloha</h5>
          <p class="card-text">Appartement moderne avec 2 chambres et une belle vue.</p>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Superficie : 90 m²</li>
            <li class="list-group-item">Prix : 30 000 000 Ariary</li>
            <li class="list-group-item">Type : À vendre</li>
          </ul>
          <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ;?>
</section>
<script>
  document.getElementById("btnContact").addEventListener("click", function() {
    document.getElementById("contact").scrollIntoView({ 
      behavior: "smooth" 
    });
  });
</script>
<?= $this->include('footer.php') ?>
