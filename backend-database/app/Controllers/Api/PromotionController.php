<?php

namespace App\Controllers\Api;

use App\Models\ProductModel;
use App\Models\PromotionModel;

class PromotionController extends BaseApiController
{
    public function index()
    {
        $includeAll = $this->request->getGet('all') === '1' && $this->requireAdmin() !== null;
        $model = new PromotionModel();
        if (!$includeAll) {
            $model->where('is_active', 1);
        }
        $promotions = $model->orderBy('id', 'ASC')->findAll();
        $products = (new ProductModel())->findAll();
        $productMap = [];
        foreach ($products as $p) {
            $productMap[(int) $p['id']] = $p;
        }
        foreach ($promotions as &$promo) {
            $pid = !empty($promo['product_id']) ? (int) $promo['product_id'] : null;
            $promo['product'] = $pid && isset($productMap[$pid]) ? $productMap[$pid] : null;
        }
        return $this->respondJson(['promotions' => $promotions]);
    }

    public function create()
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $input = $this->jsonInput();
        $offerName = trim((string) ($input['offer_name'] ?? ''));
        $discount = $input['discount_percent'] ?? null;
        $validFrom = trim((string) ($input['valid_from'] ?? date('Y-m-d')));

        if ($offerName === '' || !is_numeric($discount) || (float) $discount <= 0 || (float) $discount > 95) {
            return $this->respondError('Offer name and a discount between 1% and 95% are required.', 422);
        }

        $model = new PromotionModel();
        $id = $model->insert([
            'offer_name'       => $offerName,
            'product_id'       => !empty($input['product_id']) ? (int) $input['product_id'] : null,
            'discount_percent' => (float) $discount,
            'valid_from'       => $validFrom,
            'valid_to'         => !empty($input['valid_to']) ? trim((string) $input['valid_to']) : null,
            'is_active'        => isset($input['is_active']) ? ((int) $input['is_active'] ? 1 : 0) : 1,
        ]);

        return $this->respondJson(['promotion' => $model->find($id)], 201);
    }

    public function update($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $model = new PromotionModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            return $this->respondError('Promotion not found.', 404);
        }

        $input = $this->jsonInput();
        $discount = $input['discount_percent'] ?? $existing['discount_percent'];
        if (!is_numeric($discount) || (float) $discount <= 0 || (float) $discount > 95) {
            return $this->respondError('Discount must be between 1% and 95%.', 422);
        }

        $model->update((int) $id, [
            'offer_name'       => trim((string) ($input['offer_name'] ?? $existing['offer_name'])),
            'product_id'       => array_key_exists('product_id', $input) ? ($input['product_id'] ? (int) $input['product_id'] : null) : $existing['product_id'],
            'discount_percent' => (float) $discount,
            'valid_from'       => trim((string) ($input['valid_from'] ?? $existing['valid_from'])),
            'valid_to'         => array_key_exists('valid_to', $input) ? ($input['valid_to'] ?: null) : $existing['valid_to'],
            'is_active'        => isset($input['is_active']) ? ((int) $input['is_active'] ? 1 : 0) : $existing['is_active'],
        ]);

        return $this->respondJson(['promotion' => $model->find((int) $id)]);
    }

    public function delete($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $model = new PromotionModel();
        if (!$model->find((int) $id)) {
            return $this->respondError('Promotion not found.', 404);
        }
        $model->delete((int) $id);
        return $this->respondJson(['message' => 'Promotion deleted successfully.']);
    }
}
