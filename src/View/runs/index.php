<?php
declare(strict_types=1);
$title = 'Exécutions';
?>
<h1>Historique des runs</h1>
<p class="lead">Chaque visite sur le détail d’un run en file d’attente simule le passage à <code>done</code>.</p>

<?php if (empty($runs)): ?>
    <p class="card">Aucune exécution. Lancez un run depuis la fiche d’un <a href="<?= e(url_path('/agents')) ?>">agent</a>.</p>
<?php else: ?>
    <table class="table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Agent</th>
            <th>Statut</th>
            <th>Modèle</th>
            <th>Créé le</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($runs as $r): ?>
            <tr>
                <td><?= (int) $r['id'] ?></td>
                <td><?= e($r['agent_name']) ?></td>
                <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td><code><?= e($r['model_key']) ?></code></td>
                <td><?= e($r['created_at']) ?></td>
                <td><a href="<?= e(url_path('/runs/show', ['id' => $r['id']])) ?>">Détail</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
