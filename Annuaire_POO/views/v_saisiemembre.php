<form method="post" action="index.php?uc=gerer&action=enregistrer">
    <input type="hidden" name="mode" value="<?= empty($unMembre['nom']) && empty($unMembre['prenom']) ? 'create' : 'update' ?>">
    <div class="mb-3">
        <label class="form-label">Identifiant</label>
        <input type="number" class="form-control" name="id" value="<?= $unMembre['id'] ?>" <?= empty($unMembre['nom']) && empty($unMembre['prenom']) ? '' : 'readonly' ?>>
    </div>
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($unMembre['nom']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Prénom</label>
        <input type="text" class="form-control" name="prenom" value="<?= htmlspecialchars($unMembre['prenom']) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
<ul>
    <li><a href='index.php'>retour accueil</a></li>
</ul>


