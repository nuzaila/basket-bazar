<?php

namespace App\Controllers\Api;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\PromotionModel;

class OrderController extends BaseApiController
{
    public function index()
    {
        $auth = $this->authUser();
        if (!$auth) {
            return $this->respondError('Authentication required.', 401);
        }

        $orderModel = new OrderModel();
        if ($auth['role'] === 'admin') {
            $orders = $orderModel->orderBy('id', 'DESC')->findAll();
        } else {
            $orders = $orderModel->where('customer_id', (int) $auth['id'])->orderBy('id', 'DESC')->findAll();
        }

        $itemModel = new OrderItemModel();
        foreach ($orders as &$order) {
            $order['items'] = $itemModel->where('order_id', (int) $order['id'])->findAll();
        }

        return $this->respondJson(['orders' => $orders]);
    }

    public function create()
    {
        $user = $this->requireCustomer();
        if (!$user) {
            return $this->respondError('Please log in before placing an order.', 401);
        }

        $input = $this->jsonInput();
        $fullName = trim((string) ($input['full_name'] ?? ''));
        $phone = trim((string) ($input['phone'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));
        $city = trim((string) ($input['city'] ?? ''));
        $clientItems = $input['items'] ?? null;

        if ($fullName === '' || $phone === '' || $address === '' || $city === '') {
            return $this->respondError('Full name, phone number, address, and city are required.', 422);
        }
        // FR10 / NFR05: Delivery strictly restricted to 3 towns
        if (!in_array($city, self::ALLOWED_CITIES, true)) {
            return $this->respondError('Delivery is only available in Akkaraipattu, Addalaichenai, and Palamunai.', 422);
        }

        $productModel = new ProductModel();
        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();

        $promos = (new PromotionModel())->where('is_active', 1)->findAll();
        $discountMap = [];
        foreach ($promos as $promo) {
            if (!empty($promo['product_id'])) {
                $pid = (int) $promo['product_id'];
                $discountMap[$pid] = max($discountMap[$pid] ?? 0, (float) $promo['discount_percent']);
            }
        }

        $orderItemsInput = [];
        if (is_array($clientItems) && count($clientItems) > 0) {
            $orderItemsInput = $clientItems;
        } else {
            $cart = $cartModel->where('customer_id', (int) $user['id'])->first();
            if ($cart) {
                $orderItemsInput = $cartItemModel->where('cart_id', $cart['id'])->findAll();
            }
        }

        if (empty($orderItemsInput)) {
            return $this->respondError('Your cart is empty.', 422);
        }

        $preparedItems = [];
        $subtotal = 0.0;
        foreach ($orderItemsInput as $entry) {
            $pid = (int) ($entry['product_id'] ?? 0);
            $qty = (int) ($entry['quantity'] ?? 0);
            if ($pid <= 0 || $qty <= 0) {
                return $this->respondError('Invalid product or quantity in cart.', 422);
            }
            $product = $productModel->find($pid);
            if (!$product || (int) $product['stock'] < $qty) {
                $pName = $product ? $product['name'] : "Product #{$pid}";
                return $this->respondError("Insufficient stock for {$pName}.", 409);
            }
            $discount = $discountMap[$pid] ?? 0;
            $unitPrice = round((float) $product['price'] * (1 - $discount / 100), 2);
            $lineTotal = round($unitPrice * $qty, 2);
            $subtotal += $lineTotal;
            $preparedItems[] = [
                'product'      => $product,
                'product_id'   => $pid,
                'product_name' => $product['name'],
                'unit_price'   => $unitPrice,
                'quantity'     => $qty,
                'line_total'   => $lineTotal,
            ];
        }

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $total = round($subtotal + self::DELIVERY_FEE, 2);

        $orderId = $orderModel->insert([
            'order_code'     => '#TMP' . time(),
            'customer_id'    => (int) $user['id'],
            'full_name'      => $fullName,
            'phone'          => $phone,
            'address'        => $address,
            'city'           => $city,
            'payment_method' => 'COD',
            'subtotal'       => $subtotal,
            'delivery_fee'   => self::DELIVERY_FEE,
            'total'          => $total,
            'status'         => 'Pending',
        ]);

        $orderCode = '#' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);
        $orderModel->update($orderId, ['order_code' => $orderCode]);

        foreach ($preparedItems as $item) {
            $orderItemModel->insert([
                'order_id'     => $orderId,
                'product_id'   => $item['product_id'],
                'product_name' => $item['product_name'],
                'unit_price'   => $item['unit_price'],
                'quantity'     => $item['quantity'],
                'line_total'   => $item['line_total'],
            ]);
            // Reduce stock upon placing order
            $remainingStock = max(0, (int) $item['product']['stock'] - $item['quantity']);
            $productModel->update($item['product_id'], [
                'stock'        => $remainingStock,
                'is_available' => $remainingStock > 0 ? 1 : 0,
            ]);
        }

        // Clear persisted cart if present
        $cart = $cartModel->where('customer_id', (int) $user['id'])->first();
        if ($cart) {
            $cartItemModel->where('cart_id', $cart['id'])->delete();
        }

        $order = $orderModel->find($orderId);
        $order['items'] = $orderItemModel->where('order_id', $orderId)->findAll();

        return $this->respondJson(['order' => $order], 201);
    }

    public function updateStatus($id = null)
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }
        $orderModel = new OrderModel();
        $existing = $orderModel->find((int) $id);
        if (!$existing) {
            return $this->respondError('Order not found.', 404);
        }

        $input = $this->jsonInput();
        $status = trim((string) ($input['status'] ?? ''));
        $allowed = ['Pending', 'Out for Delivery', 'Shipped', 'Delivered', 'Cancelled'];
        if (!in_array($status, $allowed, true)) {
            return $this->respondError('Invalid order status.', 422);
        }

        $orderModel->update((int) $id, ['status' => $status]);
        return $this->respondJson(['order' => $orderModel->find((int) $id)]);
    }
}
