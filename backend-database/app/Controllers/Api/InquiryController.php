<?php

namespace App\Controllers\Api;

use App\Models\InquiryModel;

class InquiryController extends BaseApiController
{
    public function index()
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $inquiries = (new InquiryModel())->orderBy('id', 'DESC')->findAll();
        return $this->respondJson(['inquiries' => $inquiries]);
    }

    public function create()
    {
        $input = $this->jsonInput();
        $name = trim((string) ($input['name'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));
        $phone = trim((string) ($input['phone'] ?? ''));
        $message = trim((string) ($input['message'] ?? ''));

        if ($name === '' || $phone === '' || $message === '') {
            return $this->respondError('Name, phone number, and message are required.', 422);
        }

        $model = new InquiryModel();
        $id = $model->insert([
            'name'    => $name,
            'address' => $address,
            'phone'   => $phone,
            'message' => $message,
            'status'  => 'Pending',
        ]);

        return $this->respondJson([
            'message' => 'Your inquiry has been sent. Our team will get back to you soon!',
            'inquiry' => $model->find($id),
        ], 201);
    }

    public function respond($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $model = new InquiryModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            return $this->respondError('Inquiry not found.', 404);
        }

        $input = $this->jsonInput();
        $responseText = trim((string) ($input['admin_response'] ?? ''));
        if ($responseText === '') {
            return $this->respondError('Response message cannot be empty.', 422);
        }

        $model->update((int) $id, [
            'admin_response' => $responseText,
            'status'         => 'Resolved',
            'responded_at'   => date('Y-m-d H:i:s'),
        ]);

        return $this->respondJson(['inquiry' => $model->find((int) $id)]);
    }
}
