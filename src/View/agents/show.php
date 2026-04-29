<?php
declare(strict_types=1);
$title = 'Agent : ' . $agent['name'];
$models = $models ?? [];
$label = $models[$agent['model_key']] ?? $agent['model_key'];
?>
<h1><?= e($agent['name']) ?></h1>
<p class="muted">Modèle : <code><?= e($label) ?></code></p>
<?php if (($agent['description'] ?? '') !== ''): ?>
    <p><?= nl2br(e($agent['description'])) ?></p>
<?php endif; ?>

<section class="card stack">
    <h2>Prompt modèle</h2>
    <pre class="pre"><?= e($agent['prompt_template']) ?></pre>
</section>

<section class="card stack">
    <h2>Lancer un run</h2>
    <form method="post" action="<?= e(url_path('/runs/create')) ?>" class="stack">
        <input type="hidden" name="agent_id" value="<?= (int) $agent['id'] ?>">
        <label>
            Texte d’entrée
            <textarea name="input_text" rows="6" required placeholder="Collez ou saisissez le texte à traiter…"></textarea>
        </label>
        <button type="submit" class="btn btn-primary">Créer l’exécution</button>
    </form>
</section>

<p><a href="<?= e(url_path('/agents')) ?>">← Retour aux agents</a></p>
