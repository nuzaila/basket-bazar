<?php

namespace App\Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/**
 * Basket Bazaar REST API Routes (27 REST endpoints)
 */
class Routes
{
    public static function setup(RouteCollection $routes): void
    {
        $routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
            // 1-5: Customer & Admin Auth (AuthController)
            $routes->post('auth/register', 'AuthController::register');
            $routes->post('auth/login', 'AuthController::login');
            $routes->post('auth/logout', 'AuthController::logout');
            $routes->post('auth/forgot-password', 'AuthController::forgotPassword');
            $routes->get('auth/me', 'AuthController::me');

            // 6-7: Admin Login & Dashboard
            $routes->post('admin/login', 'AuthController::adminLogin');
            $routes->get('admin/dashboard', 'AuthController::dashboard');

            // 8-11: Categories (CategoryController)
            $routes->get('categories', 'CategoryController::index');
            $routes->post('categories', 'CategoryController::create');
            $routes->put('categories/(:num)', 'CategoryController::update/$1');
            $routes->delete('categories/(:num)', 'CategoryController::delete/$1');

            // 12-16: Products (ProductController)
            $routes->get('products', 'ProductController::index');
            $routes->get('products/(:num)', 'ProductController::show/$1');
            $routes->post('products', 'ProductController::create');
            $routes->put('products/(:num)', 'ProductController::update/$1');
            $routes->delete('products/(:num)', 'ProductController::delete/$1');

            // 17-20: Promotions / Offers (PromotionController)
            $routes->get('promotions', 'PromotionController::index');
            $routes->post('promotions', 'PromotionController::create');
            $routes->put('promotions/(:num)', 'PromotionController::update/$1');
            $routes->delete('promotions/(:num)', 'PromotionController::delete/$1');

            // 21-24: Shopping Cart (CartController)
            $routes->get('cart', 'CartController::index');
            $routes->post('cart/items', 'CartController::addItem');
            $routes->put('cart/items/(:num)', 'CartController::updateItem/$1');
            $routes->delete('cart/items/(:num)', 'CartController::deleteItem/$1');

            // 25-27: Orders (OrderController)
            $routes->get('orders', 'OrderController::index');
            $routes->post('orders', 'OrderController::create');
            $routes->put('orders/(:num)/status', 'OrderController::updateStatus/$1');

            // 28-30: Inquiries (InquiryController)
            $routes->get('inquiries', 'InquiryController::index');
            $routes->post('inquiries', 'InquiryController::create');
            $routes->put('inquiries/(:num)/respond', 'InquiryController::respond/$1');
        });
    }
}
