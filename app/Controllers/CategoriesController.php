<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProjectModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

final class CategoriesController extends BaseController
{
    public function index(int $projectId): ResponseInterface|string
    {
        $userId       = $this->currentUserId();
        $projectModel = model(ProjectModel::class);
        $project      = $projectModel->findOwned($projectId, $userId);

        if ($project === null) {
            return $this->notFound();
        }

        $categories = model(CategoryModel::class)->forProject($projectId, $userId);

        return view('layout', [
            'pageTitle' => $project->name . ' · Categories',
            'content'   => view('categories/index', [
                'project'   => $project,
                'categories' => $categories,
            ]),
        ]);
    }

    public function create(int $projectId): ResponseInterface|string
    {
        $project = model(ProjectModel::class)->findOwned($projectId, $this->currentUserId());
        if ($project === null) {
            return $this->notFound();
        }

        return $this->renderForm($project);
    }

    public function store(int $projectId): ResponseInterface
    {
        return $this->save($projectId, null);
    }

    public function edit(int $id): ResponseInterface|string
    {
        $category = model(CategoryModel::class)->findOwned($id, $this->currentUserId());
        if ($category === null) {
            return $this->notFound();
        }

        $project = model(ProjectModel::class)->find($category->project_id);

        return $this->renderForm($project, $category);
    }

    public function update(int $id): ResponseInterface
    {
        $category = model(CategoryModel::class)->findOwned($id, $this->currentUserId());
        if ($category === null) {
            return $this->jsonOk(['status' => 'error', 'message' => 'Not found.'], 404);
        }

        return $this->save($category->project_id, $id);
    }

    public function delete(int $id): ResponseInterface
    {
        $category = model(CategoryModel::class)->findOwned($id, $this->currentUserId());
        if ($category === null) {
            return $this->jsonOk(['status' => 'error', 'message' => 'Not found.'], 404);
        }

        model(CategoryModel::class)->delete($id);

        if ($this->request->isAJAX()) {
            return $this->jsonOk(['status' => 'ok', 'id' => $id]);
        }

        return $this->redirectHome();
    }

    private function save(int $projectId, ?int $id): ResponseInterface
    {
        $project = model(ProjectModel::class)->findOwned($projectId, $this->currentUserId());
        if ($project === null) {
            return $this->jsonOk(['status' => 'error', 'message' => 'Project not found.'], 404);
        }

        $rules = config('Validation')->category;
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
            'project_id' => $project->id,
            'name'       => $valid['name'] ?? '',
            'sort_order' => (int) ($valid['sort_order'] ?? 0),
        ];

        $model = model(CategoryModel::class);
        if ($id === null) {
            $newId = $model->insert($payload, true);
            $category = $model->find($newId);
        } else {
            $model->update($id, $payload);
            $category = $model->find($id);
        }

        if ($this->request->isAJAX()) {
            return $this->jsonOk([
                'status'   => 'ok',
                'category' => $category,
                'isNew'    => $id === null,
            ]);
        }

        return $this->redirectHome();
    }

    private function renderForm($project, $category = null): string
    {
        return view('layout', [
            'pageTitle' => $category ? 'Edit category' : 'New category for ' . $project->name,
            'content'   => view('categories/_form', [
                'project'  => $project,
                'category' => $category,
                'action'   => $category
                    ? url_to('CategoriesController::update', $category->id)
                    : url_to('CategoriesController::store', $project->id),
                'method'   => 'post',
            ]),
        ]);
    }

    private function notFound(): RedirectResponse
    {
        return $this->redirectHome()->with('error', 'Category not found.');
    }
}
