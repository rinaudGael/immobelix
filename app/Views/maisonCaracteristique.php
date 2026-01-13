<?= $this->include('header.php') ?>

<body>
    <section id="navigation">
       <?= $this->include('navbar.php') ?>

    </section>
    <section id="caracteristique">
        
          <!-- Chaque card occupe 6 colonnes de la row interne → 2 par ligne -->
          <div class="col-md-12 mb-4">
            <div class="card shadow-sm">

              <!-- Carousel photos -->
              <?php
                $photos = !empty($maison['photo']) 
                            ? explode(',', $maison['photo']) 
                            : [
                                "https://picsum.photos/600/400?random=" . (3+1),
                                "https://picsum.photos/600/400?random=" . (3+2),
                                "https://picsum.photos/600/400?random=" . (3+3)
                              ];
              ?>
              <div id="carouselMaison<?= $maison['id'] ?>" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  <?php foreach ($photos as $i => $photo): ?>
                    <div class="carousel-item <?= ($i == 0) ? 'active' : '' ?>">
                      <img src="<?= base_url($photo) ?>" class="d-block w-100" alt="Photo maison">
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
              <div class="container my-5">
  <div class="row">
    <div class="col-12">
      <!-- ✅ Infos détaillées en haut -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body">
          <h3 class="text-primary"><?= esc($maison['titre']) ?></h3>
          <p><?= esc($maison['description']) ?></p>

          <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>Prix :</strong> <?= esc($maison['prix']) ?> Ar</li>
            <li class="list-group-item"><strong>Surface :</strong> <?= esc($maison['surface']) ?> m²</li>
            <li class="list-group-item"><strong>Chambres :</strong> <?= esc($maison['chambre']) ?></li>
            <li class="list-group-item"><strong>Adresse :</strong> <?= esc($maison['adresse']) ?></li>
            <li class="list-group-item"><strong>Statut :</strong> <?= esc($maison['statut']) ?></li>
          </ul>

          <div class="d-flex justify-content-center">
            <a href="<?= site_url('carte') ?>" class="btn btn-secondary me-2">Retour</a>
            <button type="button" class="btn btn-primary" id="btnContact">
              Contacter l’agence
            </button>
          </div>
        </div>
      </div>

       <!-- ✅ Graphiques sur la même ligne -->
      <div class="d-flex justify-content-around flex-wrap">
        <canvas id="prixChart" class="chart-canvas"></canvas>
        <canvas id="surfaceChart" class="chart-canvas"></canvas>
        <canvas id="chambresChart" class="chart-canvas"></canvas>
      </div>

      </div>
    </div>

            </div>
          </div>
          </div>
    </section>
    <?= $this->include('footer') ?>

    <style>
      .chart-canvas {
        width: 300px !important;
        height: 300px !important;
      }

    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  new Chart(document.getElementById("prixChart"), {
    type: "bar",
    data: {
      labels: ["Prix"],
      datasets: [{ label: "Prix (Ar)", data: [<?= esc($maison['prix']) ?>], backgroundColor: "rgba(54, 162, 235, 0.6)" }]
    }
  });

  new Chart(document.getElementById("surfaceChart"), {
    type: "doughnut",
    data: {
      labels: ["Surface", "Reste max"],
      datasets: [{ data: [<?= esc($maison['surface']) ?>, 200], backgroundColor: ["rgba(75, 192, 192, 0.6)", "rgba(220,220,220,0.3)"] }]
    }
  });

  new Chart(document.getElementById("chambresChart"), {
    type: "pie",
    data: {
      labels: ["Chambres", "Reste max"],
      datasets: [{ data: [<?= esc($maison['chambre']) ?>, 10-<?= esc($maison['chambre']) ?>], backgroundColor: ["rgba(255, 206, 86, 0.6)", "rgba(220,220,220,0.3)"] }]
    }
  });
  document.getElementById("btnContact").addEventListener("click", function() {
    document.getElementById("contact").scrollIntoView({ 
      behavior: "smooth" 
    });
  });
</script>


</body>
</html>