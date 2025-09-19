<form method="post" action="index.php?uc=gerer&action=supprimerConfirme">
    <div class="mb-3">
        <label class="form-label">Choisir un membre à supprimer</label>
        <select class="form-select" name="id" required>
            <?php foreach ($les_membres as $un_membre) : ?>
                <option value="<?= $un_membre['id'] ?>">
                    <?= $un_membre['id'] . ' - ' . htmlspecialchars($un_membre['nom']) . ' ' . htmlspecialchars($un_membre['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-danger" onclick="return confirm('Confirmer la suppression ?');">Supprimer</button>
</form>
<ul>
    <li><a href='index.php'>retour accueil</a></li>
</ul>


