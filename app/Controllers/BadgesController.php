<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BadgeModel;
use App\Models\CategoryModel;
use App\Models\ProjectModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

final class BadgesController extends BaseController
{
    public function index(int $categoryId): ResponseInterface|string
    {
        $userId       = $this->currentUserId();
        $category     = model(CategoryModel::class)->findOwned($categoryId, $userId);
        if ($category === null) {
            return $this->notFound();
        }

        $project  = model(ProjectModel::class)->find($category->project_id);
        $badges   = model(BadgeModel::class)->forCategory($categoryId, $userId);

        return view('layout', [
            'pageTitle' => $category->name . ' · Badges',
            'content'   => view('badges/index', [
                'project'  => $project,
                'category' => $category,
                'badges'   => $badges,
            ]),
        ]);
    }

    public function create(int $categoryId): ResponseInterface|string
    {
        $category = model(CategoryModel::class)->findOwned($categoryId, $this->currentUserId());
        if ($category === null) {
            return $this->notFound();
        }
        $project = model(ProjectModel::class)->find($category->project_id);

        return $this->renderForm($project, $category);
    }

    public function store(int $categoryId): ResponseInterface
    {
        return $this->save($categoryId, null);
    }

    public function edit(int $id): ResponseInterface|string
    {
        $badge = model(BadgeModel::class)->findOwned($id, $this->currentUserId());
        if ($badge === null) {
            return $this->notFound();
        }

        $category = model(CategoryModel::class)->find($badge->category_id);
        $project  = model(ProjectModel::class)->find($category->project_id);

        return $this->renderForm($project, $category, $badge);
    }

    public function update(int $id): ResponseInterface
    {
        $badge = model(BadgeModel::class)->findOwned($id, $this->currentUserId());
        if ($badge === null) {
            return $this->jsonOk(['status' => 'error', 'message' => 'Not found.'], 404);
        }

        return $this->save($badge->category_id, $id);
    }

    public function delete(int $id): ResponseInterface
    {
        $badge = model(BadgeModel::class)->findOwned($id, $this->currentUserId());
        if ($badge === null) {
            return $this->jsonOk(['status' => 'error', 'message' => 'Not found.'], 404);
        }

        $categoryId = $badge->category_id;
        model(BadgeModel::class)->delete($id);

        if ($this->request->isAJAX()) {
            return $this->jsonOk(['status' => 'ok', 'id' => $id, 'category_id' => $categoryId]);
        }

        return $this->redirectHome();
    }

    private function save(int $categoryId, ?int $id): ResponseInterface
    {
        $category = model(CategoryModel::class)->findOwned($categoryId, $this->currentUserId());
        if ($category === null) {
            return $this->jsonOk(['status' => 'error', 'message' => 'Category not found.'], 404);
        }

        $rules = config('Validation')->badge;
        $data  = $this->request->getPost();

        if (! $this->validateData($data, $rules)) {
            $errors = $this->validator->getErrors();
            if ($this->request->isAJAX()) {
                return $this->jsonValidationError($errors);
            }

            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $valid   = $this->validator->getValidated();
        $payload = [
            'category_id'   => $category->id,
            'label'         => $valid['label'] ?? '',
            'workflow_file' => self::normalizeWorkflowFile($valid['workflow_file'] ?? ''),
            'sort_order'    => (int) ($valid['sort_order'] ?? 0),
        ];

        $model = model(BadgeModel::class);
        if ($id === null) {
            $newId = $model->insert($payload, true);
            $badge = $model->find($newId);
        } else {
            $model->update($id, $payload);
            $badge = $model->find($id);
        }

        if ($this->request->isAJAX()) {
            return $this->jsonOk([
                'status' => 'ok',
                'badge'  => $badge,
                'isNew'  => $id === null,
            ]);
        }

        return $this->redirectHome();
    }

    private function renderForm($project, $category, $badge = null): string
    {
        return view('layout', [
            'pageTitle' => $badge ? 'Edit badge' : 'New badge for ' . $category->name,
            'content'   => view('badges/_form', [
                'project'  => $project,
                'category' => $category,
                'badge'    => $badge,
                'action'   => $badge
                    ? url_to('BadgesController::update', $badge->id)
                    : url_to('BadgesController::store', $category->id),
                'method'   => 'post',
            ]),
        ]);
    }

    private function notFound(): RedirectResponse
    {
        return $this->redirectHome()->with('error', 'Badge not found.');
    }

    /**
     * If the user pasted a full GitHub Actions URL, extract just the
     * workflow-file path so it can be combined with the project's
     * owner/repo to build the badge image/action link consistently.
     */
    private static function normalizeWorkflowFile(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        if (preg_match('#^https?://github\.com/[^/]+/[^/]+/actions/workflows/(.+)$#i', $value, $m)) {
            return '/' . ltrim($m[1], '/');
        }
        return $value;
    }
}
