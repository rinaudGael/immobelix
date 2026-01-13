<?= $this->include('header.php') ?>
<?= $this->include('navbar.php') ?>

<div class="container mt-4">
    <h3>Résultats pour : "<?= esc($search) ?>"</h3>

    <?php if (!empty($resultats)): ?>
        <div class="row">
            <?php foreach ($resultats as $index => $maison): ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">

                        <!-- ✅ Carrousel -->
                        <?php 
                            // on suppose que la colonne `photo` contient une liste séparée par des virgules
                            $photos = !empty($maison->photo) 
                                ? explode(',', $maison->photo) 
                                : ['https://picsum.photos/600/400?random=' . $index];
                        ?>

                        <div id="carousel<?= $index ?>" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($photos as $i => $photo): ?>
                                    <div class="carousel-item <?= ($i == 0) ? 'active' : '' ?>">
                                        <img src="<?= base_url($photo) ?>" 
                                             class="d-block w-100" 
                                             alt="photo de <?= esc($maison->titre) ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- contrôles du carrousel -->
                            <?php if (count($photos) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= $index ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Précédent</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= $index ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Suivant</span>
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- ✅ Infos maison -->
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= esc($maison->titre) ?> - <?= esc($maison->description) ?>
                            </h5>
                            <p class="card-text">
                                <strong>Adresse :</strong> <?= esc($maison->adresse) ?><br>
                                <strong>Type :</strong> <?= esc($maison->type) ?><br>
                                <strong>Prix :</strong> <?= number_format($maison->prix, 0, ',', ' ') ?> Ar
                            </p>
                            <a href="<?= base_url('maison/detail/'.$maison->id) ?>" class="btn btn-primary">
                                Voir détails
                            </a>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning mt-3">Aucun résultat trouvé.</div>
    <?php endif; ?>
</div>
