?>
<div class="card alert alert-error">
    <h1>400 — Requête invalide</h1>
    <p><?= e($message ?? 'Une erreur est survenue.') ?></p>
    <p><a href="<?= e(url_path('/agents')) ?>">Retour à l’accueil</a></p>
</div>
