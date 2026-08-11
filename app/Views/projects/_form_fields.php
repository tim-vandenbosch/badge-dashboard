<?php
/** @var \App\Entities\Project|null $project */
$name   = old('name')   ?? ($project->name         ?? '');
$owner  = old('github_owner') ?? ($project->github_owner ?? '');
$repo   = old('github_repo')  ?? ($project->github_repo  ?? '');
$order  = old('sort_order')   ?? ($project->sort_order   ?? 0);
$errors = session('errors') ?? [];
?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="<?= esc($name) ?>" class="form-control" required maxlength="120">
        <?php if (isset($errors['name'])): ?>
            <div class="bd-field-error"><?= esc($errors['name']) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-md-3">
        <label class="form-label">GitHub owner</label>
        <input type="text" name="github_owner" value="<?= esc($owner) ?>" class="form-control" required maxlength="80">
        <?php if (isset($errors['github_owner'])): ?>
            <div class="bd-field-error"><?= esc($errors['github_owner']) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-md-3">
        <label class="form-label">GitHub repo</label>
        <input type="text" name="github_repo" value="<?= esc($repo) ?>" class="form-control" required maxlength="120">
        <?php if (isset($errors['github_repo'])): ?>
            <div class="bd-field-error"><?= esc($errors['github_repo']) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-md-2">
        <label class="form-label">Order</label>
        <input type="number" name="sort_order" value="<?= esc($order) ?>" class="form-control" value="0">
    </div>
</div>
