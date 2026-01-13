<?= $this->include('header.php') ?>
<div class="container-fluid">
  <!-- NAVBAR -->
<?= $this->include('navbar.php') ?>

<!-- Exemple de contenu pour scroll -->
 <section>
<div class="container-fluid">
  <div class="row">

    <!-- Colonne gauche : maisons -->
    <div class="col-md-6 p-4 ">
      <div class="row">
        <?php foreach($maisons as $index => $maison): ?>
          <!-- Chaque card occupe 6 colonnes de la row interne → 2 par ligne -->
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">

              <!-- Carousel photos -->
              <?php
                $photos = !empty($maison['photo']) 
                            ? explode(',', $maison['photo']) 
                            : [
                                "https://picsum.photos/600/400?random=" . ($index*3+1),
                                "https://picsum.photos/600/400?random=" . ($index*3+2),
                                "https://picsum.photos/600/400?random=" . ($index*3+3)
                              ];
              ?>
              <div id="carouselMaison<?= $maison['id'] ?>" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <?php foreach ($photos as $i => $photo): ?>
                    <div class="carousel-item <?= ($i == 0) ? 'active' : '' ?>">
                      <img src="<?= $photo ?>" class="d-block w-100" alt="Photo maison">
                    </div>
                  <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselMaison<?= $maison['id'] ?>" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselMaison<?= $maison['id'] ?>" data-bs-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </button>
              </div>

              <!-- Infos maison -->
              <div class="card-body">
                <h5 class="card-title"><?= esc($maison['titre']) ?></h5>
                <p class="card-text">
                  Statut : 
                  <?php
                    $classe = '';
                    switch($maison['statut']){
                        case 'Maison':      $classe='bg-warning text-dark'; break;
                        case 'Appartement': $classe='bg-danger'; break;
                        case 'Studio':      $classe='bg-success'; break;
                        default:            $classe='bg-primary';
                    }
                  ?>
                  <span class="badge <?= $classe ?>"><?= esc($maison['statut']) ?></span>
                </p>
                
                  <p><strong>Prix :</strong>5 Millions  Ar</p>
                  <a href="<?= site_url('maisonCaracteristique/'.$maison['id']) ?>" class="btn btn-primary">
                      Voir détails
                  </a>
              </div>

            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
  <nav aria-label="Page navigation example">
    <ul class="pagination justify-content-center">
      <?php for($p=1; $p<=$totalPages; $p++): ?>
        <li class="page-item <?= ($p==$page)?'active':'' ?>">
          <a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
    </div>

    <!-- Colonne droite : carte -->
    <div class="col-md-6 p-0">
      <div id="map" style="height:124vh;"></div>
    </div>

  </div>
</div>
</section>
<section class="logo-slider  py-2">
  <div class="container-fluid">
    <div class="slider d-flex align-items-center">
      <div class="slide-track d-flex">
        <!-- Répète les logos autant que nécessaire -->
        <div class="pub"><img src="<?= base_url('uploads/maisons/aro.png')?>" alt="Logo1"></div>
        <div class="pub"><img src="<?= base_url('uploads/maisons/baobab.png')?>" alt="Logo2"></div>
        <div class="Pub"><img src="<?= base_url('uploads/maisons/innova.png')?>" alt="Logo3"></div>
        <div class="pub"><img src="<?= base_url('uploads/maisons/bred.png')?>" alt="Logo4"></div>
        <div class="pub"><img src="<?= base_url('uploads/maisons/outsourcia.png')?>" alt="Logo5"></div>
        <!-- Répéter les mêmes logos pour un défilement continu -->
        <div class="pub"><img src="<?= base_url('uploads/maisons/aro.png')?>" alt="Logo1"></div>
        <div class="pub"><img src="<?= base_url('uploads/maisons/baobab.png')?>" alt="Logo2"></div>
        <div class="pub"><img src="<?= base_url('uploads/maisons/colas.png')?>" alt="Logo3"></div>
        <div class="pub"><img src="<?= base_url('uploads/maisons/bred.png')?>" alt="Logo4"></div>
        <div class="pub"><img src="<?= base_url('uploads/maisons/outsourcia.png')?>" alt="Logo5"></div>
      </div>
    </div>
  </div>
  
</section>
 <!-- Services-->
        <section class="page-section my-3" id="services">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Services</h2>
                    <h3 class="section-subheading text-muted">Investissez dans un de nos bien Immobilier.</h3>
                </div>
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="icon-container" style="width: 120px; height: 120px; margin: 0 auto;">
                          <img src="<?= base_url('uploads/maisons/forSale.png') ?>" alt="Maison" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <h4 class="my-3">Vendre</h4>
                        <p class="text-muted">“Investissez dès aujourd’hui dans un bien qui prendra de la valeur demain.”

                          “Votre futur chez-vous n’attend que vous, faites le pas vers la propriété.”

                          “Devenez propriétaire en toute confiance grâce à notre accompagnement personnalisé.”</p>
                    </div>
                    <div class="col-md-4">
                        <div class="icon-container" style="width: 120px; height: 120px; margin: 0 auto;">
                          <img src="<?= base_url('uploads/maisons/louer.png') ?>" alt="Maison" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <h4 class="my-3">Louer</h4>
                        <p class="text-muted">“Trouvez facilement le logement qui correspond à votre style de vie et à votre budget.”

                          “Avec nous, louer devient simple, rapide et sécurisé.”

                          “Installez-vous dès aujourd’hui dans un cadre agréable et prêt à vivre.”</p>
                    </div>
                    <div class="col-md-4">
                        <div class="icon-container" style="width: 120px; height: 120px; margin: 0 auto;">
                          <img src="<?= base_url('uploads/maisons/achete.png') ?>" alt="Maison" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <h4 class="my-3">Reserver</h4>
                        <p class="text-muted">“Ne laissez pas passer l’opportunité, réservez votre logement avant qu’il ne soit trop tard !”

                          “Avec une simple réservation, votre futur espace de vie est déjà assuré.”

                          “Garantissez-vous confort et tranquillité en réservant dès maintenant votre bien.”</p>
                    </div>
                </div>
            </div>
        </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Small enhancement : ajouter ombre au scroll
  const navbar = document.querySelector('.site-navbar');
  const observerOptions = { root: null, threshold: 0, rootMargin: "0px" };

  const obs = new IntersectionObserver( entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) {
        navbar.classList.add('sticky-shadow');
      } else {
        navbar.classList.remove('sticky-shadow');
      }
    });
  }, observerOptions);

  // observe a tiny element at top of page (or observe body)
  const sentinel = document.createElement('div');
  sentinel.style.position = 'absolute';
  sentinel.style.top = '0';
  document.body.prepend(sentinel);
  obs.observe(sentinel);

  // Exemple simple d'autocomplétion (démo)
  const input = document.getElementById('search-location');
  input.addEventListener('input', (e) => {
    // ici : tu peux appeler ton API de géocoding ou autocomplete
    // Ex : fetch('/api/autocomplete?q=' + encodeURIComponent(e.target.value))...
    // pour l'instant on affiche juste dans la console
    console.log('Query:', e.target.value);
  });
</script>
//.....................................................................//
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([-18.8792, 47.5079], 13);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
  }).addTo(map);

  // Données envoyées par le contrôleur CI4
  var maisons = <?= json_encode($maisons) ?>;

  maisons.forEach(function(maison) {
    var position = [parseFloat(maison.latitude), parseFloat(maison.longitude)];
    var iconColor;

    if (maison.statut === "Maison") {
      iconColor = "https://maps.google.com/mapfiles/ms/icons/yellow-dot.png";
    } else if (maison.statut === "Appartement") {
      iconColor = "https://maps.google.com/mapfiles/ms/icons/red-dot.png";
    } else if(maison.statut === "Studio") {
      iconColor = "https://maps.google.com/mapfiles/ms/icons/green-dot.png";
    }else if(maison.statut ==="Colocation"){
      iconColor = "https://maps.google.com/mapfiles/ms/icons/blue-dot.png";

    }

    var marker = L.marker(position, {
      icon: L.icon({
        iconUrl: iconColor,
        iconSize: [32, 32]
      })
    }).addTo(map);

    marker.bindPopup("<b>" + maison.titre + "</b><br>Statut : " + maison.statut);
  });
</script>
  


  

<?= $this->include('footer') ?>
<script src="<?= base_url('js/script.js') ?>"></script>
</body>
</html>
