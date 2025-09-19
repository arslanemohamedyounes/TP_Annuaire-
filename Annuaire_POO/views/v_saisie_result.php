<div class="alert alert-success" role="alert">
    Opération effectuée avec succès.
    <br>
    <strong><?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?></strong>
    <?= (isset($_POST['mode']) && $_POST['mode']==='create') ? "a été ajouté." : "a été mis à jour." ?>
</div>
<ul>
    <li><a href='index.php?uc=gerer&action=lister'>Voir la liste</a></li>
    <li><a href='index.php'>retour accueil</a></li>
</ul>


