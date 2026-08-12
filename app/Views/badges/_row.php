<?php
/**
 * @var \App\Entities\Project  $project
 * @var \App\Entities\Category $category
 * @var \App\Entities\Badge    $badge
 */
$badgeUrl  = $badge->getBadgeUrl($project->github_owner, $project->github_repo);
$actionUrl = $badge->getActionUrl($project->github_owner, $project->github_repo);
?>
<div class="bd-badge-row" data-badge-id="<?= (int) $badge->id ?>">
    <a href="<?= esc($actionUrl) ?>" target="_blank" rel="noopener">
        <img src="<?= esc($badgeUrl) ?>" alt="<?= esc($badge->label) ?>" loading="lazy">
    </a>
    <div class="flex-grow-1">
        <div class="fw-semibold"><?= esc($badge->label) ?></div>
        <div class="text-muted small"><code><?= esc($badge->workflow_file) ?></code></div>
    </div>
    <a class="btn btn-link btn-sm"
       href="<?= url_to('BadgesController::edit', $badge->id) ?>">
        <i class="bi bi-pencil"></i>
    </a>
    <form action="<?= url_to('BadgesController::delete', $badge->id) ?>"
          method="post" class="d-inline" data-async data-action="delete-badge"
          data-target="[data-badge-id='<?= (int) $badge->id ?>']">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="delete">
        <button type="submit" class="btn btn-link btn-sm text-danger"
                onclick="return confirm('Delete this badge?')">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
