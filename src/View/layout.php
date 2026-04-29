<?php
declare(strict_types=1);
$title = $title ?? 'AgentFlow';
$uiClass = ($uiMode ?? 'comfortable') === 'compact' ? 'ui-compact' : 'ui-comfortable';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
if ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '') {
    $assetHref = '/assets/style.css';
} else {
    $assetHref = rtrim($scriptDir, '/') . '/assets/style.css';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> — AgentFlow</title>
    <link rel="stylesheet" href="<?= e($assetHref) ?>">
</head>
<body class="<?= e($uiClass) ?>">
<header class="top">
    <div class="brand"><a href="<?= e(url_path('/agents')) ?>">AgentFlow</a></div>
    <nav>
        <a href="<?= e(url_path('/agents')) ?>">Agents</a>
        <a href="<?= e(url_path('/agents/new')) ?>">Nouvel agent</a>
        <a href="<?= e(url_path('/runs')) ?>">Exécutions</a>
    </nav>
    <div class="ui-toggle" role="group" aria-label="Densité d’affichage">
        <span class="muted">Affichage :</span>
        <a class="btn btn-sm <?= ($uiMode ?? '') === 'compact' ? 'active' : '' ?>"
           href="<?= e(url_path('/settings/ui-mode', ['mode' => 'compact', 'return' => '/agents'])) ?>">Mode compact</a>
        <a class="btn btn-sm <?= ($uiMode ?? '') === 'comfortable' ? 'active' : '' ?>"
           href="<?= e(url_path('/settings/ui-mode', ['mode' => 'comfortable', 'return' => '/agents'])) ?>">Mode confortable</a>
    </div>
</header>
<main class="main">
    <?= $content ?>
</main>
<footer class="footer muted">
    AgentFlow — orchestration d’agents simulée (aucune API IA réelle).
</footer>
</body>
</html>
