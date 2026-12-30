


<?php if (isset($message)): ?>
    <div class="alert alert-success" role="alert">
        <?= e($message) ?>
    </div>
<?php endif; ?>
<?php if ($flash = recuperer_flash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
<!-- <div class="mt-4 mb-3">
    <form action="/equipements" method="get">
        <div class="input-group">
            <input type="text"  name="q" placeholder="Rechercher un équipement..." value="<?= e($_GET['search'] ?? '') ?>">
            <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
        </div>
    </form>
</div> -->
<table class="table table-striped table-hover">
<thead>
    <tr>
    <th>Référence</th>
    <th>Désignation</th>
    <th>Emprunteur</th>
    <th>Date de sortie</th>
    <th>Date de retour prévue</th>
    </tr>
</thead>
<tbody>
    <?php if(empty($Prets)): ?>
        <tr>
            <td colspan="4" class="text-center">Aucun prêt en retard.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($Prets as $pret): ?>
            <tr>
            <td><?= e($pret['id']) ?></td>
            <td><?= e($pret['designation']) ?></td>
            <td><?= e($pret['emprunteur']) ?></td>
            <td><?= e($pret['date_sortie']) ?></td>
            <td><?= e($pret['date_retour_prevue']) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
</table>
