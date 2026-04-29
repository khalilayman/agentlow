<?php
declare(strict_types=1);
$title = 'Agents';
?>
<h1>Agents</h1>
<p class="lead">Liste des agents IA fictifs configurés dans AgentFlow.</p>

<?php if (empty($agents)): ?>
    <p class="card">Aucun agent pour le moment. <a href="<?= e(url_path('/agents/new')) ?>">Créer un agent</a>.</p>
<?php else: ?>
    <table class="table">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Modèle</th>
            <th>Créé le</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($agents as $a): ?>
            <tr>
                <td><?= e($a['name']) ?></td>
                <td><code><?= e($a['model_key']) ?></code></td>
                <td><?= e($a['created_at']) ?></td>
                <td><a href="<?= e(url_path('/agents/show', ['id' => $a['id']])) ?>">Détails</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
