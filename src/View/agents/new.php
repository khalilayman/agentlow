<?php
declare(strict_types=1);
$title = 'Nouvel agent';
$old = $old ?? [];
$val = static fn(string $k, string $d = '') => e($old[$k] ?? $d);
$promptValue = ($old['prompt_template'] ?? '') !== '' ? $old['prompt_template'] : $defaultPrompt;
?>
<h1>Créer un agent</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error" role="alert">
        <strong>Erreurs :</strong>
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url_path('/agents/create')) ?>" class="stack">
    <label>
        Nom
        <input type="text" name="name" value="<?= $val('name') ?>" required maxlength="255">
    </label>
    <label>
        Description
        <textarea name="description" rows="3"><?= $val('description') ?></textarea>
    </label>
    <label>
        Modèle LLM
        <select name="model_key" required>
            <option value="">— Choisir —</option>
            <?php foreach ($models as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= (($old['model_key'] ?? '') === $key) ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Prompt (modèle)
        <textarea name="prompt_template" rows="14" required><?= e($promptValue) ?></textarea>
    </label>
    <div class="actions">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a class="btn" href="<?= e(url_path('/agents')) ?>">Annuler</a>
    </div>
</form>
