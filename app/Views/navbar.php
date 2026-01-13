<!-- NAVBAR -->
<nav class="navbar site-navbar navbar-expand-lg sticky-top py-2">
  <div class="container-fluid">
    <!-- LOGO -->
    <a class="navbar-brand brand-logo d-flex align-items-center" href="<?= site_url('/')  ?>">
      <!-- Remplace par ton image si tu veux -->
        <h2>IMM<span id="red">OBELIX</span></h2>
    </a>

    <!-- Bouton collapse mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Contenu collapse -->
    <div class="collapse navbar-collapse" id="mainNav">
      <!-- Links (left / under desktop search) -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 nav-links align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="<?=  site_url('acheter')?>">Acheter</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=  site_url('louer')?>">Louer</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=  site_url('neuf')?>">Neuf</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="exploreDrop" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Plus
          </a>
          <ul class="dropdown-menu" aria-labelledby="exploreDrop">
            <li><a class="dropdown-item" href="#">Simulateur de prêt</a></li>
            <li><a class="dropdown-item" href="#">Estimer mon bien</a></li>
            <li><a class="dropdown-item" href="#">Guides</a></li>
          </ul>
        </li>
      </ul>

      <!-- Search (center) -->
      <!-- Search (center) -->
<form action="<?= base_url('/search') ?>" method="get" 
      class="d-flex align-items-center ms-lg-3" role="search" style="max-width:900px;">
  <div class="search-box d-flex align-items-center w-100">
    <div class="d-flex align-items-center gap-2 flex-grow-1">
      <i class="bi bi-search ms-2"></i>
      <input type="search" name="q" class="form-control" 
             placeholder="Ville, quartier, adresse — ex : Analakely" 
             aria-label="Recherche lieu ou ville" id="search-location">
    </div>

    <div class="search-sep d-none d-md-block mx-2" aria-hidden="true"></div>

    <div class="d-none d-md-flex align-items-center gap-2">
      <i class="bi bi-house-door"></i>
      <select name="type" class="form-select form-select-sm border-0" 
              aria-label="Type de bien" id="property-type" style="max-width:120px;">
        <option value="">Tous</option>
        <option value="appartement">Appartement</option>
        <option value="maison">Maison</option>
        <option value="studio">Studio</option>
        <option value="colocation">Colocation</option>
      </select>
    </div>

    <button class="btn btn-danger ms-2 d-flex align-items-center" type="submit">
      <i class="bi bi-search me-2"></i>Rechercher
    </button>
  </div>
</form>


    </div>
  </div>
</nav>