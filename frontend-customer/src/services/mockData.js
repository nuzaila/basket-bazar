export const ALLOWED_CITIES = ['Akkaraipattu', 'Addalaichenai', 'Palamunai']
export const DELIVERY_FEE = 100

export const SEED_CATEGORIES = [
  { id: 1, name: 'Groceries', slug: 'groceries', image_url: '/images/categories/groceries.svg', item_count: 4 },
  { id: 2, name: 'Fruits & Veg', slug: 'fruits-veg', image_url: '/images/categories/fruits-veg.svg', item_count: 9 },
  { id: 3, name: 'Beverages', slug: 'beverages', image_url: '/images/categories/beverages.svg', item_count: 1 },
  { id: 4, name: 'Household', slug: 'household', image_url: '/images/categories/household.svg', item_count: 1 },
  { id: 5, name: 'Personal Care', slug: 'personal-care', image_url: '/images/categories/personal-care.svg', item_count: 1 },
  { id: 6, name: 'Snacks', slug: 'snacks', image_url: '/images/categories/snacks.svg', item_count: 2 },
  { id: 7, name: 'Dairy & Eggs', slug: 'dairy-eggs', image_url: '/images/categories/dairy-eggs.svg', item_count: 2 },
]

export const SEED_PRODUCTS = [
  { id: 1, category_id: 2, category_name: 'Fruits & Veg', name: 'Apple', subtitle: 'Apple - Red', description: 'Sweet, Juicy apple, Picked fresh', price: 150, stock: 75, image_url: '/images/products/apple.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 150 },
  { id: 2, category_id: 2, category_name: 'Fruits & Veg', name: 'Orange', subtitle: 'Fresh Valencia Orange', description: 'Sweet citrus oranges rich in Vitamin C, hand-picked daily.', price: 120, stock: 90, image_url: '/images/products/orange.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 120 },
  { id: 3, category_id: 2, category_name: 'Fruits & Veg', name: 'Pomegranate', subtitle: 'Ruby Pomegranate', description: 'Juicy ruby-red pomegranates packed with antioxidants.', price: 600, stock: 40, image_url: '/images/products/pomegranate.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 600 },
  { id: 4, category_id: 2, category_name: 'Fruits & Veg', name: 'Dragon Fruit', subtitle: 'Fresh Dragon Fruit', description: 'Vibrant tropical dragon fruit with refreshing sweet pulp.', price: 500, stock: 30, image_url: '/images/products/dragon-fruit.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 500 },
  { id: 5, category_id: 2, category_name: 'Fruits & Veg', name: 'Watermelon', subtitle: 'Sweet Red Watermelon', description: 'Crisp, hydrating red watermelon ideal for warm Akkaraipattu days.', price: 130, stock: 52, image_url: '/images/products/watermelon.svg', in_stock: true, discount_percent: 20, offer_name: 'Watermelon Flash Offer', discounted_price: 104 },
  { id: 6, category_id: 2, category_name: 'Fruits & Veg', name: 'Grapes', subtitle: 'Black Seedless Grapes', description: 'Sweet seedless grapes, chilled and ready to serve.', price: 1100, stock: 28, image_url: '/images/products/grapes.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 1100 },
  { id: 7, category_id: 2, category_name: 'Fruits & Veg', name: 'Pineapple', subtitle: 'Sweet Sri Lankan Pineapple', description: 'Aromatic golden pineapple, ripe and naturally sweet.', price: 450, stock: 36, image_url: '/images/products/pineapple.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 450 },
  { id: 8, category_id: 2, category_name: 'Fruits & Veg', name: 'Pears', subtitle: 'Green Juicy Pears', description: 'Crisp and tender green pears, great for snacking.', price: 550, stock: 32, image_url: '/images/products/pears.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 550 },
  { id: 9, category_id: 2, category_name: 'Fruits & Veg', name: 'Mango', subtitle: 'Karthakolomban Mango', description: 'Richly fragrant ripe local mangoes.', price: 350, stock: 60, image_url: '/images/products/mango.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 350 },
  { id: 10, category_id: 7, category_name: 'Dairy & Eggs', name: 'Ambewala Milk', subtitle: '1L UHT Fresh Milk', description: 'Pure Ambewela full cream fresh milk, 1 Litre pack.', price: 600, stock: 86, image_url: '/images/products/ambewala-milk.svg', in_stock: true, discount_percent: 10, offer_name: 'Ambewala Milk Offer', discounted_price: 540 },
  { id: 11, category_id: 1, category_name: 'Groceries', name: 'Watawala Tea', subtitle: 'Watawala Kahata 400g', description: 'Rich Ceylon black tea blend for a refreshing morning cup.', price: 610, stock: 70, image_url: '/images/products/watawala-tea.svg', in_stock: true, discount_percent: 10, offer_name: 'Watawala Tea Offer', discounted_price: 549 },
  { id: 12, category_id: 1, category_name: 'Groceries', name: 'Kiri Samba Rice 5kg', subtitle: 'Premium Kiri Samba', description: 'Aromatic Sri Lankan Kiri Samba rice, 5kg family pack.', price: 1450, stock: 120, image_url: '/images/products/rice.svg', in_stock: true, discount_percent: 15, offer_name: 'Weekend Sale', discounted_price: 1232.5 },
  { id: 13, category_id: 7, category_name: 'Dairy & Eggs', name: 'Fresh Milk 1L', subtitle: 'Daily Dairy Milk', description: 'Farm-fresh pasteurized milk 1L bottle.', price: 380, stock: 86, image_url: '/images/products/fresh-milk.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 380 },
  { id: 14, category_id: 1, category_name: 'Groceries', name: 'Ambul Bananas 1Kg', subtitle: 'Fresh Farm Bananas', description: 'Naturally ripened sweet Ambul bananas, 1Kg bunch.', price: 290, stock: 45, image_url: '/images/products/bananas.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 290 },
  { id: 15, category_id: 1, category_name: 'Groceries', name: 'Tomatoes 500g', subtitle: 'Ripe Red Tomatoes', description: 'Fresh garden tomatoes for curries and salads, 500g pack.', price: 220, stock: 64, image_url: '/images/products/tomatoes.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 220 },
  { id: 16, category_id: 6, category_name: 'Snacks', name: 'Sandwich Bread', subtitle: 'Soft White Loaf', description: 'Freshly baked soft sandwich bread loaf.', price: 190, stock: 38, image_url: '/images/products/bread.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 190 },
  { id: 17, category_id: 6, category_name: 'Snacks', name: 'Chocolate', subtitle: 'Dark Milk Chocolate Bar', description: 'Smooth creamy chocolate bar for everyday treats.', price: 200, stock: 95, image_url: '/images/products/chocolate.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 200 },
  { id: 18, category_id: 3, category_name: 'Beverages', name: 'Orange Juice 1L', subtitle: '100% Citrus Blend', description: 'Chilled refreshing orange fruit drink, 1L.', price: 480, stock: 50, image_url: '/images/products/beverage.svg', in_stock: true, discount_percent: 25, offer_name: 'Mega Sale', discounted_price: 360 },
  { id: 19, category_id: 4, category_name: 'Household', name: 'Dishwash Liquid 500ml', subtitle: 'Lemon Fresh Clean', description: 'Concentrated grease-cutting dishwashing liquid.', price: 360, stock: 55, image_url: '/images/products/household.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 360 },
  { id: 20, category_id: 5, category_name: 'Personal Care', name: 'Herbal Care Soap', subtitle: '3-Pack Bath Soap', description: 'Gentle moisturizing herbal bath soap pack of 3.', price: 420, stock: 65, image_url: '/images/products/personal-care.svg', in_stock: true, discount_percent: 0, offer_name: null, discounted_price: 420 },
]

export const SEED_PROMOTIONS = [
  { id: 1, offer_name: 'Ambewala Milk Offer', product_id: 10, discount_percent: 10, valid_from: '2026-06-01', valid_to: '2026-12-31', is_active: 1 },
  { id: 2, offer_name: 'Watawala Tea Offer', product_id: 11, discount_percent: 10, valid_from: '2026-06-01', valid_to: '2026-12-31', is_active: 1 },
  { id: 3, offer_name: 'Watermelon Flash Offer', product_id: 5, discount_percent: 20, valid_from: '2026-06-01', valid_to: '2026-12-31', is_active: 1 },
  { id: 4, offer_name: 'Summer Fresh', product_id: 1, discount_percent: 10, valid_from: '2026-06-01', valid_to: '2026-12-31', is_active: 1 },
  { id: 5, offer_name: 'Weekend Sale', product_id: 12, discount_percent: 15, valid_from: '2026-07-15', valid_to: '2026-12-31', is_active: 1 },
  { id: 6, offer_name: 'Mega Sale', product_id: 18, discount_percent: 25, valid_from: '2026-08-05', valid_to: '2026-12-31', is_active: 1 },
]

export const SEED_ORDERS = [
  {
    id: 1,
    order_code: '#0032',
    customer_id: 1,
    full_name: 'Fernando',
    phone: '0771234567',
    address: '42 Main Street',
    city: 'Akkaraipattu',
    payment_method: 'COD',
    subtotal: 350,
    delivery_fee: 100,
    total: 450,
    status: 'Delivered',
    created_at: '2026-10-08 10:15:00',
    items: [
      { product_id: 1, product_name: 'Apple', unit_price: 150, quantity: 1, line_total: 150 },
      { product_id: 17, product_name: 'Chocolate', unit_price: 200, quantity: 1, line_total: 200 },
    ],
  },
]
