<?php
/**
 * @var \App\Entities\Project  $project
 * @var \App\Entities\Category $category
 */
?>
<div class="bd-cat" data-category-id="<?= (int) $category->id ?>">
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="h6 mb-0"><?= esc($category->name) ?></h3>
        <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-outline-primary btn-sm bd-add-toggle"
                    data-form="#add-badge-<?= (int) $category->id ?>-form">
                <i class="bi bi-plus-lg"></i> Add badge
            </button>
            <a class="btn btn-outline-secondary btn-sm"
               href="<?= url_to('CategoriesController::edit', $category->id) ?>">
                <i class="bi bi-pencil"></i>
            </a>
            <form action="<?= url_to('CategoriesController::delete', $category->id) ?>"
                  method="post" class="d-inline" data-async data-action="delete-category"
                  data-target="[data-category-id='<?= (int) $category->id ?>']">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="delete">
                <button type="submit" class="btn btn-outline-danger btn-sm"
                        onclick="return confirm('Delete this category and all its badges?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </div>

    <form id="add-badge-<?= (int) $category->id ?>-form"
          class="bd-add-form"
          data-async
          data-action="create-badge"
          data-target="#badge-list-<?= (int) $category->id ?>"
          action="<?= url_to('BadgesController::store', $category->id) ?>"
          method="post">
        <?= csrf_field() ?>
        <div class="row g-2 align-items-end mt-2">
            <div class="col-md-4">
                <label class="form-label small">Label</label>
                <input type="text" name="label" class="form-control" required maxlength="120">
            </div>
            <div class="col-md-4">
                <label class="form-label small">Workflow file</label>
                <input type="text" name="workflow_file" class="form-control"
                       placeholder="production.yml" required maxlength="120">
            </div>
            <div class="col-md-1">
                <label class="form-label small">Order</label>
                <input type="number" name="sort_order" class="form-control" value="0">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Create</button>
                <button type="button" class="btn btn-link bd-add-toggle"
                        data-form="#add-badge-<?= (int) $category->id ?>-form">Cancel</button>
            </div>
        </div>
    </form>

    <div id="badge-list-<?= (int) $category->id ?>" class="mt-2">
    <?php if (empty($category->badges)): ?>
        <div class="bd-empty">No badges yet.</div>
    <?php endif; ?>
    <?php foreach ($category->badges as $badge): ?>
        <?= view('badges/_row', [
            'project' => $project,
            'category' => $category,
            'badge' => $badge,
        ]) ?>
    <?php endforeach; ?>
    </div>
</div>
