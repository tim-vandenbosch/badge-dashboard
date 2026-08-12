<?php
/** @var \App\Entities\Badge|null $badge */
$label  = old('label')         ?? ($badge->label         ?? '');
$file   = old('workflow_file') ?? ($badge->workflow_file ?? '');
$order  = old('sort_order')    ?? ($badge->sort_order    ?? 0);
$errors = session('errors') ?? [];
?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Label</label>
        <input type="text" name="label" value="<?= esc($label) ?>" class="form-control" required maxlength="120">
        <?php if (isset($errors['label'])): ?>
            <div class="bd-field-error"><?= esc($errors['label']) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-md-4">
        <label class="form-label">Workflow file</label>
        <input type="text" name="workflow_file" value="<?= esc($file) ?>" class="form-control"
               placeholder="production.yml" required maxlength="120">
        <?php if (isset($errors['workflow_file'])): ?>
            <div class="bd-field-error"><?= esc($errors['workflow_file']) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-md-2">
        <label class="form-label">Order</label>
        <input type="number" name="sort_order" value="<?= esc($order) ?>" class="form-control" value="0">
    </div>
</div>
