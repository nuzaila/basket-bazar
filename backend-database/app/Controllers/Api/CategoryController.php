<?php

namespace App\Controllers\Api;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseApiController
{
    public function index()
    {
        $categories = (new CategoryModel())->orderBy('id', 'ASC')->findAll();
        $productModel = new ProductModel();
        foreach ($categories as &$category) {
            $category['item_count'] = $productModel->where('category_id', $category['id'])->countAllResults();
        }
        return $this->respondJson(['categories' => $categories]);
    }

    public function create()
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $input = $this->jsonInput();
        $name = trim((string) ($input['name'] ?? ''));
        if ($name === '') {
            return $this->respondError('Category name is required.', 422);
        }
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
        $model = new CategoryModel();
        $id = $model->insert([
            'name'        => $name,
            'slug'        => $slug,
            'image_url'   => trim((string) ($input['image_url'] ?? '/images/categories/groceries.svg')),
            'description' => trim((string) ($input['description'] ?? '')),
        ]);
        return $this->respondJson(['category' => $model->find($id)], 201);
    }

    public function update($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $model = new CategoryModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            return $this->respondError('Category not found.', 404);
        }
        $input = $this->jsonInput();
        $name = trim((string) ($input['name'] ?? $existing['name']));
        if ($name === '') {
            return $this->respondError('Category name cannot be empty.', 422);
        }
        $model->update((int) $id, [
            'name'        => $name,
            'image_url'   => trim((string) ($input['image_url'] ?? $existing['image_url'])),
            'description' => trim((string) ($input['description'] ?? $existing['description'])),
        ]);
        return $this->respondJson(['category' => $model->find((int) $id)]);
    }

    public function delete($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $model = new CategoryModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            return $this->respondError('Category not found.', 404);
        }
        // US17 / UC10: Prevent category removal when products are still assigned to it
        $assignedCount = (new ProductModel())->where('category_id', (int) $id)->countAllResults();
        if ($assignedCount > 0) {
            return $this->respondError(
                "Cannot delete '{$existing['name']}': {$assignedCount} product(s) are still assigned to this category.",
                409
            );
        }
        $model->delete((int) $id);
        return $this->respondJson(['message' => 'Category deleted successfully.']);
    }
}
