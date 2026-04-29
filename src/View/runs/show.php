<?php
declare(strict_types=1);
$title = 'Run #' . $run['id'];
?>
<h1>Exécution #<?= (int) $run['id'] ?></h1>
<p class="muted">Agent : <?= e($run['agent_name']) ?> — statut : <span class="badge badge-<?= e($run['status']) ?>"><?= e($run['status']) ?></span></p>

<section class="card stack">
    <h2>Entrée</h2>
    <pre class="pre"><?= e($run['input_text']) ?></pre>
</section>

<?php if (($run['rendered_prompt'] ?? '') !== ''): ?>
<section class="card stack">
    <h2>Prompt rendu</h2>
    <pre class="pre"><?= e($run['rendered_prompt']) ?></pre>
</section>
<?php endif; ?>

<?php if (($run['result_text'] ?? '') !== ''): ?>
<section class="card stack">
    <h2>Résultat simulé</h2>
    <pre class="pre"><?= e($run['result_text']) ?></pre>
</section>
<?php endif; ?>

<p><a href="<?= e(url_path('/runs')) ?>">← Toutes les exécutions</a></p>
