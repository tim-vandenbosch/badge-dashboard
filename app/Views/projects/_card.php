<?php
/**
 * @var \App\Entities\Project $project
 */
?>
<div class="bd-card" data-project-id="<?= (int) $project->id ?>">
    <div class="bd-card-header">
        <div>
            <h2><?= esc($project->name) ?></h2>
            <div class="text-muted small">
                <a href="<?= esc($project->getActionsUrl()) ?>" target="_blank" rel="noopener">
                    <?= esc($project->github_owner) ?>/<?= esc($project->github_repo) ?>
                </a>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-outline-primary btn-sm bd-add-toggle"
                    data-form="#add-cat-<?= (int) $project->id ?>-form">
                <i class="bi bi-plus-lg"></i> Add category
            </button>
            <a class="btn btn-outline-secondary btn-sm"
               href="<?= url_to('ProjectsController::edit', $project->id) ?>"
               data-action="edit-project"
               data-project-id="<?= (int) $project->id ?>">
                <i class="bi bi-pencil"></i>
            </a>
            <form action="<?= url_to('ProjectsController::delete', $project->id) ?>"
                  method="post" class="d-inline" data-async data-action="delete-project"
                  data-target="[data-project-id='<?= (int) $project->id ?>']">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="delete">
                <button type="submit" class="btn btn-outline-danger btn-sm"
                        onclick="return confirm('Delete this project and all its categories / badges?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="card-body">
        <form id="add-cat-<?= (int) $project->id ?>-form"
              class="bd-add-form"
              data-async
              data-action="create-category"
              data-target="#cat-list-<?= (int) $project->id ?>"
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
                    <button type="button" class="btn btn-link bd-add-toggle"
                            data-form="#add-cat-<?= (int) $project->id ?>-form">Cancel</button>
                </div>
            </div>
        </form>

        <div id="cat-list-<?= (int) $project->id ?>">
        <?php if (empty($project->categories)): ?>
            <p class="bd-empty mb-0">No categories yet.</p>
        <?php endif; ?>

        <?php foreach ($project->categories as $category): ?>
            <?= view('categories/_block', [
                'project'  => $project,
                'category' => $category,
            ]) ?>
        <?php endforeach; ?>
        </div>
    </div>
</div>
