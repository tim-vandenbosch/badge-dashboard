<?php
/**
 * @var \App\Entities\Project  $project
 * @var \App\Entities\Category[] $categories
 */
?>
<a href="<?= url_to('DashboardController::index') ?>" class="btn btn-link p-0 mb-2">
    <i class="bi bi-arrow-left"></i> Dashboard
</a>
<h1 class="h3"><?= esc($project->name) ?> <small class="text-muted">categories</small></h1>

<div class="bd-card">
    <div class="card-body">
        <button type="button" class="btn btn-primary bd-add-toggle" data-form="#add-category">
            <i class="bi bi-plus-lg"></i> Add category
        </button>
        <form id="add-category"
              class="bd-add-form mt-3"
              data-async
              data-action="create-category"
              data-target="#cat-list"
              action="<?= url_to('CategoriesController::store', $project->id) ?>"
              method="post">
            <?= csrf_field() ?>
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small">Name</label>
                    <input type="text" name="name" class="form-control" required maxlength="120">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Create</button>
                    <button type="button" class="btn btn-link bd-add-toggle" data-form="#add-category">Cancel</button>
                </div>
            </div>
        </form>

        <div id="cat-list" class="mt-3">
        <?php if ($categories === []): ?>
            <p class="bd-empty mb-0">No categories yet.</p>
        <?php endif; ?>
        <?php foreach ($categories as $category): ?>
            <?= view('categories/_block', [
                'project'  => $project,
                'category' => $category,
            ]) ?>
        <?php endforeach; ?>
        </div>
    </div>
</div>
