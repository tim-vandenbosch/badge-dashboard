<?php
/** @var \App\Entities\Category|null $category */
/** @var \App\Entities\Badge|null $badge */
$action = $action ?? '';
$back   = $category
    ? url_to('BadgesController::index', $category->id)
    : url_to('DashboardController::index');
?>
<form action="<?= esc($action) ?>" method="post" data-async data-action="save-badge">
    <input type="hidden" name="_method" value="post">
    <?= csrf_field() ?>
    <?= view('badges/_form_fields', ['badge' => $badge]) ?>
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><?= $badge ? 'Save changes' : 'Create badge' ?></button>
        <a class="btn btn-link" href="<?= esc($back) ?>">Cancel</a>
    </div>
</form>
