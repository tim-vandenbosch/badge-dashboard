<?php
/**
 * @var \App\Entities\Project[] $projects
 */
?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0">My projects</h1>
    <button type="button" class="btn btn-primary bd-add-toggle" data-form="#add-project-form">
        <i class="bi bi-plus-lg"></i> Add project
    </button>
</div>

<form id="add-project-form"
      class="bd-card bd-add-form mb-4"
      data-async
      data-action="create"
      data-target="#project-list"
      action="<?= url_to('ProjectsController::store') ?>"
      method="post">
    <?= csrf_field() ?>
    <div class="card-body">
        <?= view('projects/_form_fields', ['project' => null]) ?>
        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Create project</button>
            <button type="button" class="btn btn-link bd-add-toggle" data-form="#add-project-form">Cancel</button>
        </div>
    </div>
</form>

<div id="project-list">
<?php if ($projects === []): ?>
    <div class="bd-card">
        <div class="card-body bd-empty">No projects yet. Add one to get started.</div>
    </div>
<?php endif; ?>

<?php foreach ($projects as $project): ?>
    <?= view('projects/_card', ['project' => $project]) ?>
<?php endforeach; ?>
</div>
