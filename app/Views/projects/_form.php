<?php
/** @var \App\Entities\Project|null $project */
$isNew = $project === null;
$action = $action ?? '';
$method = strtoupper($method ?? 'post');
?>
<form action="<?= esc($action) ?>" method="post" data-async data-action="save-project">
    <input type="hidden" name="_method" value="<?= esc(strtolower($method)) ?>">
    <?= csrf_field() ?>
    <?= view('projects/_form_fields', ['project' => $project]) ?>
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><?= $isNew ? 'Create project' : 'Save changes' ?></button>
        <a class="btn btn-link" href="<?= url_to('ProjectsController::index') ?>">Cancel</a>
    </div>
</form>
