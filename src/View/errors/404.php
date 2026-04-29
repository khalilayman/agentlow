?>
<div class="card alert alert-error">
    <h1>404 — Non trouvé</h1>
    <p><?= e($message ?? 'Ressource introuvable.') ?></p>
    <p><a href="<?= e(url_path('/agents')) ?>">Retour à l’accueil</a></p>
</div>
