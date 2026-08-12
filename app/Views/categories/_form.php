<?php
/** @var \App\Entities\Project|null $project */
/** @var \App\Entities\Category|null $category */
$action = $action ?? '';
?>
<form action="<?= esc($action) ?>" method="post" data-async data-action="save-category">
    <input type="hidden" name="_method" value="post">
    <?= csrf_field() ?>
    <?= view('categories/_form_fields', ['category' => $category]) ?>
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><?= $category ? 'Save changes' : 'Create category' ?></button>
        <a class="btn btn-link" href="<?= $project ? url_to('CategoriesController::index', $project->id) : url_to('DashboardController::index') ?>">Cancel</a>
    </div>
</form>
