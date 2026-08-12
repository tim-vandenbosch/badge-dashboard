<?php
/** @var \App\Entities\Project[] $projects */
?>
<h1 class="h3 mb-4">All projects</h1>
<?php if ($projects === []): ?>
    <div class="bd-card"><div class="card-body bd-empty">No projects yet.</div></div>
<?php endif; ?>
<?php foreach ($projects as $project): ?>
    <?= view('projects/_card', ['project' => $project]) ?>
<?php endforeach; ?>
