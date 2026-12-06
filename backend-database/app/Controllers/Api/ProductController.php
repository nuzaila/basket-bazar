<?php

namespace App\Controllers\Api;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\PromotionModel;

class ProductController extends BaseApiController
{
    private function enrichProducts(array $products): array
    {
        $categories = (new CategoryModel())->findAll();
        $catMap = [];
        foreach ($categories as $cat) {
            $catMap[(int) $cat['id']] = $cat['name'];
        }

        $today = date('Y-m-d');
        $promos = (new PromotionModel())->where('is_active', 1)->findAll();
        $promoByProduct = [];
        foreach ($promos as $promo) {
            if (!empty($promo['product_id']) && ($promo['valid_from'] <= $today) && (empty($promo['valid_to']) || $promo['valid_to'] >= $today)) {
                $pid = (int) $promo['product_id'];
                if (!isset($promoByProduct[$pid]) || (float) $promo['discount_percent'] > (float) $promoByProduct[$pid]['discount_percent']) {
                    $promoByProduct[$pid] = $promo;
                }
            }
        }

        foreach ($products as &$p) {
            $pid = (int) $p['id'];
            $price = (float) $p['price'];
            $p['price'] = $price;
            $p['stock'] = (int) $p['stock'];
            $p['category_name'] = $catMap[(int) $p['category_id']] ?? 'General';
            $p['in_stock'] = ((int) $p['is_available'] === 1) && ((int) $p['stock'] > 0);
            if (isset($promoByProduct[$pid])) {
                $discount = (float) $promoByProduct[$pid]['discount_percent'];
                $p['discount_percent'] = $discount;
                $p['offer_name'] = $promoByProduct[$pid]['offer_name'];
                $p['discounted_price'] = round($price * (1 - $discount / 100), 2);
            } else {
                $p['discount_percent'] = 0;
                $p['offer_name'] = null;
                $p['discounted_price'] = $price;
            }
        }
        return $products;
    }

    public function index()
    {
        $categoryId = $this->request->getGet('category_id');
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $sort = (string) ($this->request->getGet('sort') ?? '');
        $offersOnly = $this->request->getGet('offers_only');

        $model = new ProductModel();
        if ($categoryId !== null && $categoryId !== '') {
            $model->where('category_id', (int) $categoryId);
        }
        if ($search !== '') {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('subtitle', $search)
                ->orLike('description', $search)
                ->groupEnd();
        }

        $products = $this->enrichProducts($model->findAll());
        if ($offersOnly === '1' || $offersOnly === 'true') {
            $products = array_values(array_filter($products, static fn($p) => $p['discount_percent'] > 0));
        }

        if ($sort === 'price_asc') {
            usort($products, static fn($a, $b) => $a['discounted_price'] <=> $b['discounted_price']);
        } elseif ($sort === 'price_desc') {
            usort($products, static fn($a, $b) => $b['discounted_price'] <=> $a['discounted_price']);
        } elseif ($sort === 'name_asc') {
            usort($products, static fn($a, $b) => strcasecmp($a['name'], $b['name']));
        }

        return $this->respondJson(['products' => $products]);
    }

    public function show($id = null)
    {
        $product = (new ProductModel())->find((int) $id);
        if (!$product) {
            return $this->respondError('Product not found.', 404);
        }
        $enriched = $this->enrichProducts([$product]);
        return $this->respondJson(['product' => $enriched[0]]);
    }

    public function create()
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $input = $this->jsonInput();
        $name = trim((string) ($input['name'] ?? ''));
        $price = $input['price'] ?? null;
        $stock = $input['stock'] ?? 0;
        $categoryId = (int) ($input['category_id'] ?? 1);

        if ($name === '' || !is_numeric($price) || (float) $price < 0 || !is_numeric($stock) || (int) $stock < 0) {
            return $this->respondError('Valid product name, non-negative price, and non-negative stock are required.', 422);
        }

        $model = new ProductModel();
        $id = $model->insert([
            'category_id'  => $categoryId,
            'name'         => $name,
            'subtitle'     => trim((string) ($input['subtitle'] ?? '')),
            'description'  => trim((string) ($input['description'] ?? 'Fresh quality product from Basket Bazaar.')),
            'price'        => (float) $price,
            'stock'        => (int) $stock,
            'image_url'    => trim((string) ($input['image_url'] ?? '/images/products/apple.svg')),
            'is_available' => ((int) $stock > 0 && ($input['is_available'] ?? true)) ? 1 : 0,
        ]);

        $created = $this->enrichProducts([$model->find($id)]);
        return $this->respondJson(['product' => $created[0]], 201);
    }

    public function update($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $model = new ProductModel();
        $existing = $model->find((int) $id);
        if (!$existing) {
            return $this->respondError('Product not found.', 404);
        }

        $input = $this->jsonInput();
        $price = $input['price'] ?? $existing['price'];
        $stock = $input['stock'] ?? $existing['stock'];
        if (!is_numeric($price) || (float) $price < 0 || !is_numeric($stock) || (int) $stock < 0) {
            return $this->respondError('Price and stock must be valid non-negative numbers.', 422);
        }

        $model->update((int) $id, [
            'category_id'  => (int) ($input['category_id'] ?? $existing['category_id']),
            'name'         => trim((string) ($input['name'] ?? $existing['name'])),
            'subtitle'     => trim((string) ($input['subtitle'] ?? $existing['subtitle'])),
            'description'  => trim((string) ($input['description'] ?? $existing['description'])),
            'price'        => (float) $price,
            'stock'        => (int) $stock,
            'image_url'    => trim((string) ($input['image_url'] ?? $existing['image_url'])),
            'is_available' => isset($input['is_available']) ? ((int) $input['is_available'] ? 1 : 0) : ((int) $stock > 0 ? 1 : 0),
        ]);

        $updated = $this->enrichProducts([$model->find((int) $id)]);
        return $this->respondJson(['product' => $updated[0]]);
    }

    public function delete($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $model = new ProductModel();
        if (!$model->find((int) $id)) {
            return $this->respondError('Product not found.', 404);
        }
        $model->delete((int) $id);
        return $this->respondJson(['message' => 'Product removed successfully.']);
    }
}
