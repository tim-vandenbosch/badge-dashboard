<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProjectModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

final class ProjectsController extends BaseController
{
    public function index(): string
    {
        $projects = model(ProjectModel::class)
            ->forUser($this->currentUserId());

        return view('layout', [
            'pageTitle' => 'Projects · Badge Dashboard',
            'content'   => view('projects/index', ['projects' => $projects]),
        ]);
    }

    public function create(): string
    {
        return $this->renderForm();
    }

    public function store(): ResponseInterface
    {
        return $this->save(null);
    }

    public function edit(int $id): ResponseInterface|string
    {
        $project = model(ProjectModel::class)->findOwned($id, $this->currentUserId());
        if ($project === null) {
            return $this->notFound();
        }

        return $this->renderForm($project);
    }

    public function update(int $id): ResponseInterface
    {
        return $this->save($id);
    }

    public function delete(int $id): ResponseInterface
    {
        $projectModel = model(ProjectModel::class);
        $project = $projectModel->findOwned($id, $this->currentUserId());
        if ($project === null) {
            return $this->jsonOk(['status' => 'error', 'message' => 'Not found.'], 404);
        }

        $projectModel->delete($id);

        if ($this->request->isAJAX()) {
            return $this->jsonOk(['status' => 'ok', 'id' => $id]);
        }

        return $this->redirectHome();
    }

    private function save(?int $id): ResponseInterface
    {
        $rules = config('Validation')->project;
        $data  = $this->request->getPost();

        if (! $this->validateData($data, $rules)) {
            $errors = $this->validator->getErrors();
            if ($this->request->isAJAX()) {
                return $this->jsonValidationError($errors);
            }

            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $valid = $this->validator->getValidated();
        $payload = [
            'user_id'      => $this->currentUserId(),
            'name'         => $valid['name'] ?? '',
            'github_owner' => $valid['github_owner'] ?? '',
            'github_repo'  => $valid['github_repo'] ?? '',
            'sort_order'   => (int) ($valid['sort_order'] ?? 0),
        ];

        $projectModel = model(ProjectModel::class);

        if ($id === null) {
            $newId = $projectModel->insert($payload, true);
            $project = $projectModel->find($newId);
        } else {
            $existing = $projectModel->findOwned($id, $this->currentUserId());
            if ($existing === null) {
                return $this->jsonOk(['status' => 'error', 'message' => 'Not found.'], 404);
            }
            $projectModel->update($id, $payload);
            $project = $projectModel->find($id);
        }

        if ($this->request->isAJAX()) {
            return $this->jsonOk([
                'status'  => 'ok',
                'project' => $project,
                'isNew'   => $id === null,
            ]);
        }

        return $this->redirectHome();
    }

    private function renderForm($project = null): string
    {
        return view('layout', [
            'pageTitle' => $project ? 'Edit project' : 'New project',
            'content'   => view('projects/_form', [
                'project' => $project,
                'action'  => $project
                    ? url_to('ProjectsController::update', $project->id)
                    : url_to('ProjectsController::store'),
                'method'  => 'post',
            ]),
        ]);
    }

    private function notFound(): RedirectResponse
    {
        return $this->redirectHome()->with('error', 'Project not found.');
    }
}
