<?php

namespace App\Controllers\Api;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\ProductModel;
use App\Models\PromotionModel;

class CartController extends BaseApiController
{
    private function getOrCreateCart(int $customerId): array
    {
        $cartModel = new CartModel();
        $cart = $cartModel->where('customer_id', $customerId)->first();
        if (!$cart) {
            $cartId = $cartModel->insert(['customer_id' => $customerId]);
            $cart = $cartModel->find($cartId);
        }
        return $cart;
    }

    private function buildCartResponse(int $cartId): array
    {
        $items = (new CartItemModel())->where('cart_id', $cartId)->findAll();
        $productModel = new ProductModel();
        $promos = (new PromotionModel())->where('is_active', 1)->findAll();
        $discountMap = [];
        foreach ($promos as $promo) {
            if (!empty($promo['product_id'])) {
                $pid = (int) $promo['product_id'];
                $discountMap[$pid] = max($discountMap[$pid] ?? 0, (float) $promo['discount_percent']);
            }
        }

        $detailed = [];
        $subtotal = 0.0;
        foreach ($items as $item) {
            $product = $productModel->find((int) $item['product_id']);
            if (!$product) {
                continue;
            }
            $pid = (int) $product['id'];
            $discount = $discountMap[$pid] ?? 0;
            $unitPrice = round((float) $product['price'] * (1 - $discount / 100), 2);
            $lineTotal = round($unitPrice * (int) $item['quantity'], 2);
            $subtotal += $lineTotal;
            $detailed[] = [
                'id'         => (int) $item['id'],
                'product_id' => $pid,
                'name'       => $product['name'],
                'image_url'  => $product['image_url'],
                'unit_price' => $unitPrice,
                'quantity'   => (int) $item['quantity'],
                'stock'      => (int) $product['stock'],
                'line_total' => $lineTotal,
            ];
        }

        return [
            'items'        => $detailed,
            'subtotal'     => round($subtotal, 2),
            'delivery_fee' => count($detailed) > 0 ? self::DELIVERY_FEE : 0.00,
            'total'        => count($detailed) > 0 ? round($subtotal + self::DELIVERY_FEE, 2) : 0.00,
        ];
    }

    public function index()
    {
        $user = $this->requireCustomer();
        if (!$user) {
            return $this->respondError('Customer login required.', 401);
        }
        $cart = $this->getOrCreateCart((int) $user['id']);
        return $this->respondJson($this->buildCartResponse((int) $cart['id']));
    }

    public function addItem()
    {
        $user = $this->requireCustomer();
        if (!$user) {
            return $this->respondError('Customer login required.', 401);
        }
        $input = $this->jsonInput();
        $productId = (int) ($input['product_id'] ?? 0);
        $quantity = (int) ($input['quantity'] ?? 1);

        if ($productId <= 0 || $quantity <= 0) {
            return $this->respondError('Valid product and positive quantity are required.', 422);
        }

        $product = (new ProductModel())->find($productId);
        if (!$product || (int) $product['is_available'] !== 1 || (int) $product['stock'] <= 0) {
            return $this->respondError('This product is currently out of stock.', 409);
        }

        $cart = $this->getOrCreateCart((int) $user['id']);
        $itemModel = new CartItemModel();
        $existing = $itemModel->where('cart_id', $cart['id'])->where('product_id', $productId)->first();
        $newQty = ($existing ? (int) $existing['quantity'] : 0) + $quantity;

        if ($newQty > (int) $product['stock']) {
            return $this->respondError("Only {$product['stock']} unit(s) available in stock.", 409);
        }

        if ($existing) {
            $itemModel->update($existing['id'], ['quantity' => $newQty]);
        } else {
            $itemModel->insert([
                'cart_id'    => $cart['id'],
                'product_id' => $productId,
                'quantity'   => $quantity,
            ]);
        }

        return $this->respondJson($this->buildCartResponse((int) $cart['id']), 201);
    }

    public function updateItem($id = null)
    {
        $user = $this->requireCustomer();
        if (!$user) {
            return $this->respondError('Customer login required.', 401);
        }
        $cart = $this->getOrCreateCart((int) $user['id']);
        $itemModel = new CartItemModel();
        $existing = $itemModel->where('id', (int) $id)->where('cart_id', $cart['id'])->first();
        if (!$existing) {
            return $this->respondError('Cart item not found.', 404);
        }

        $input = $this->jsonInput();
        $quantity = (int) ($input['quantity'] ?? 1);
        if ($quantity <= 0) {
            $itemModel->delete((int) $id);
            return $this->respondJson($this->buildCartResponse((int) $cart['id']));
        }

        $product = (new ProductModel())->find((int) $existing['product_id']);
        if ($product && $quantity > (int) $product['stock']) {
            return $this->respondError("Only {$product['stock']} unit(s) available in stock.", 409);
        }

        $itemModel->update((int) $id, ['quantity' => $quantity]);
        return $this->respondJson($this->buildCartResponse((int) $cart['id']));
    }

    public function deleteItem($id = null)
    {
        $user = $this->requireCustomer();
        if (!$user) {
            return $this->respondError('Customer login required.', 401);
        }
        $cart = $this->getOrCreateCart((int) $user['id']);
        $itemModel = new CartItemModel();
        $existing = $itemModel->where('id', (int) $id)->where('cart_id', $cart['id'])->first();
        if (!$existing) {
            return $this->respondError('Cart item not found.', 404);
        }
        $itemModel->delete((int) $id);
        return $this->respondJson($this->buildCartResponse((int) $cart['id']));
    }
}
