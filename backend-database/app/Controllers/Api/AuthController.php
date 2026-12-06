<?php

namespace App\Controllers\Api;

use App\Libraries\TokenAuth;
use App\Models\AdminModel;
use App\Models\CustomerModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\PromotionModel;

class AuthController extends BaseApiController
{
    public function register()
    {
        $input = $this->jsonInput();
        $name = trim((string) ($input['name'] ?? ''));
        $phone = trim((string) ($input['phone'] ?? ''));
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');
        $address = trim((string) ($input['address'] ?? ''));
        $city = trim((string) ($input['city'] ?? 'Akkaraipattu'));

        if ($name === '' || $phone === '' || $email === '' || $password === '') {
            return $this->respondError('Name, phone number, email, and password are required.', 422);
        }
        if (strlen($password) < 6) {
            return $this->respondError('Password must be at least 6 characters.', 422);
        }
        if (!in_array($city, self::ALLOWED_CITIES, true)) {
            return $this->respondError('Delivery is limited to Akkaraipattu, Addalaichenai, and Palamunai.', 422);
        }

        $customers = new CustomerModel();
        if ($customers->where('email', $email)->orWhere('phone', $phone)->first()) {
            return $this->respondError('An account with this email or phone number already exists.', 409);
        }

        $id = $customers->insert([
            'name'          => $name,
            'phone'         => $phone,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'address'       => $address,
            'city'          => $city,
        ]);

        $customer = $customers->find($id);
        unset($customer['password_hash']);
        $token = TokenAuth::issue(['id' => (int) $id, 'role' => 'customer', 'name' => $name]);

        return $this->respondJson(['token' => $token, 'user' => $customer, 'role' => 'customer'], 201);
    }

    public function login()
    {
        $input = $this->jsonInput();
        $identifier = trim((string) ($input['identifier'] ?? $input['email'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($identifier === '' || $password === '') {
            return $this->respondError('Email or phone number and password are required.', 422);
        }

        $customers = new CustomerModel();
        $customer = $customers->where('email', strtolower($identifier))
            ->orWhere('phone', $identifier)
            ->first();

        if (!$customer || !password_verify($password, $customer['password_hash'])) {
            return $this->respondError('Invalid email/phone number or password.', 401);
        }

        unset($customer['password_hash']);
        $token = TokenAuth::issue(['id' => (int) $customer['id'], 'role' => 'customer', 'name' => $customer['name']]);

        return $this->respondJson(['token' => $token, 'user' => $customer, 'role' => 'customer']);
    }

    public function adminLogin()
    {
        $input = $this->jsonInput();
        $username = trim((string) ($input['username'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($username === '' || $password === '') {
            return $this->respondError('Username and password are required.', 422);
        }

        $admins = new AdminModel();
        $admin = $admins->where('username', $username)->orWhere('email', strtolower($username))->first();

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            return $this->respondError('Invalid admin credentials.', 401);
        }

        unset($admin['password_hash']);
        $token = TokenAuth::issue(['id' => (int) $admin['id'], 'role' => 'admin', 'name' => $admin['name']]);

        return $this->respondJson(['token' => $token, 'admin' => $admin, 'role' => 'admin']);
    }

    public function logout()
    {
        return $this->respondJson(['message' => 'Logged out successfully.']);
    }

    public function forgotPassword()
    {
        $input = $this->jsonInput();
        $identifier = trim((string) ($input['identifier'] ?? ''));
        $newPassword = (string) ($input['new_password'] ?? '');

        if ($identifier === '' || strlen($newPassword) < 6) {
            return $this->respondError('Provide a valid email/phone and a new password (min 6 characters).', 422);
        }

        $customers = new CustomerModel();
        $customer = $customers->where('email', strtolower($identifier))->orWhere('phone', $identifier)->first();
        if (!$customer) {
            return $this->respondError('No customer account matched that email or phone number.', 404);
        }

        $customers->update($customer['id'], [
            'password_hash' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);

        return $this->respondJson(['message' => 'Password updated successfully. You may now log in.']);
    }

    public function me()
    {
        $auth = $this->authUser();
        if (!$auth) {
            return $this->respondError('Unauthorized.', 401);
        }
        if ($auth['role'] === 'admin') {
            $admin = (new AdminModel())->find($auth['id']);
            if (!$admin) {
                return $this->respondError('Admin not found.', 404);
            }
            unset($admin['password_hash']);
            return $this->respondJson(['user' => $admin, 'role' => 'admin']);
        }
        $customer = (new CustomerModel())->find($auth['id']);
        if (!$customer) {
            return $this->respondError('Customer not found.', 404);
        }
        unset($customer['password_hash']);
        return $this->respondJson(['user' => $customer, 'role' => 'customer']);
    }

    public function dashboard()
    {
        if (!$this->requireAdmin()) {
            return $this->respondError('Admin authentication required.', 403);
        }

        $products = (new ProductModel())->countAllResults();
        $offers = (new PromotionModel())->where('is_active', 1)->countAllResults();
        $ordersModel = new OrderModel();
        $ordersCount = $ordersModel->countAllResults();
        $customersCount = (new CustomerModel())->countAllResults();
        $recentOrders = $ordersModel->orderBy('id', 'DESC')->findAll(10);

        return $this->respondJson([
            'stats' => [
                'products'  => $products,
                'offers'    => $offers,
                'orders'    => $ordersCount,
                'customers' => $customersCount,
            ],
            'recent_orders' => $recentOrders,
        ]);
    }
}
