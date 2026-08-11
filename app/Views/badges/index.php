<?php
/**
 * @var \App\Entities\Project  $project
 * @var \App\Entities\Category $category
 * @var \App\Entities\Badge[]  $badges
 */
?>
<a href="<?= url_to('CategoriesController::index', $project->id) ?>" class="btn btn-link p-0 mb-2">
    <i class="bi bi-arrow-left"></i> <?= esc($project->name) ?> categories
</a>
<h1 class="h3"><?= esc($category->name) ?> <small class="text-muted">badges</small></h1>

<div class="bd-card">
    <div class="card-body">
        <button type="button" class="btn btn-primary bd-add-toggle" data-form="#add-badge">
            <i class="bi bi-plus-lg"></i> Add badge
        </button>
        <form id="add-badge"
              class="bd-add-form mt-3"
              data-async
              data-action="create-badge"
              data-target="#badge-list"
              action="<?= url_to('BadgesController::store', $category->id) ?>"
              method="post">
            <?= csrf_field() ?>
            <div class="row g-2 align-items-end">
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
                    <button type="button" class="btn btn-link bd-add-toggle" data-form="#add-badge">Cancel</button>
                </div>
            </div>
        </form>

        <div id="badge-list" class="mt-3">
        <?php if ($badges === []): ?>
            <p class="bd-empty mb-0">No badges yet.</p>
        <?php endif; ?>
        <?php foreach ($badges as $badge): ?>
            <?= view('badges/_row', [
                'project'  => $project,
                'category' => $category,
                'badge'    => $badge,
            ]) ?>
        <?php endforeach; ?>
        </div>
    </div>
</div>
