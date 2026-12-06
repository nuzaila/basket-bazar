<?php

namespace App\Controllers\Api;

use App\Libraries\TokenAuth;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Shared base controller providing JSON parsing, auth enforcement, and validation helpers.
 */
class BaseApiController extends Controller
{
    protected const ALLOWED_CITIES = ['Akkaraipattu', 'Addalaichenai', 'Palamunai'];
    protected const DELIVERY_FEE = 100.00;

    protected function jsonInput(): array
    {
        $raw = $this->request->getBody();
        if (!$raw) {
            return $this->request->getPost() ?: [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    protected function respondJson($data, int $status = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setHeader('Content-Type', 'application/json')
            ->setJSON($data);
    }

    protected function respondError(string $message, int $status = 400): ResponseInterface
    {
        return $this->respondJson(['error' => $message], $status);
    }

    protected function authUser(): ?array
    {
        $header = $this->request->getHeaderLine('Authorization');
        return TokenAuth::verify($header);
    }

    protected function requireCustomer(): ?array
    {
        $user = $this->authUser();
        if (!$user || ($user['role'] ?? '') !== 'customer') {
            return null;
        }
        return $user;
    }

    protected function requireAdmin(): ?array
    {
        $user = $this->authUser();
        if (!$user || ($user['role'] ?? '') !== 'admin') {
            return null;
        }
        return $user;
    }
}
