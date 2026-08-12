<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    /** @var list<string> */
    protected $helpers = ['form', 'url'];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        // Prevent the browser from caching dashboard pages so validation
        // fixes and JS updates go live immediately on next refresh.
        $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $this->response->setHeader('Pragma', 'no-cache');
    }

    /**
     * Build a JSON response for the async layer.
     */
    protected function jsonOk(array $payload, int $code = 200): ResponseInterface
    {
        return $this->response->setStatusCode($code)->setJSON($payload);
    }

    /**
     * Build a JSON validation error response.
     */
    protected function jsonValidationError(array $errors, int $code = 422): ResponseInterface
    {
        return $this->response->setStatusCode($code)->setJSON([
            'status' => 'error',
            'errors' => $errors,
        ]);
    }

    protected function currentUserId(): int
    {
        $id = auth()->id();

        if ($id === null) {
            throw new \RuntimeException('No authenticated user.');
        }

        return (int) $id;
    }

    protected function redirectHome(): RedirectResponse
    {
        return redirect()->to('/');
    }
}
