<?php
/** @var \App\Entities\Project|null $project */
/** @var \App\Entities\Category|null $category */
$name  = old('name')       ?? ($category->name       ?? '');
$order = old('sort_order') ?? ($category->sort_order ?? 0);
$errors = session('errors') ?? [];
?>
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="<?= esc($name) ?>" class="form-control" required maxlength="120">
        <?php if (isset($errors['name'])): ?>
            <div class="bd-field-error"><?= esc($errors['name']) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-md-2">
        <label class="form-label">Order</label>
        <input type="number" name="sort_order" value="<?= esc($order) ?>" class="form-control" value="0">
    </div>
</div>
