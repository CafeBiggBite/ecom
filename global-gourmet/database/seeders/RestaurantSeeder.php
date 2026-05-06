<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\MenuItem;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bangladeshi Restaurants
        $restaurants = [
            [
                'name' => 'Star Kabab',
                'description' => 'Famous for authentic Bangladeshi kebabs and grills',
                'address' => 'House 12, Road 2, Dhanmondi',
                'city' => 'Dhaka',
                'phone' => '+8801712345678',
                'email' => 'info@starkabab.com.bd',
                'image_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400',
                'banner_image_url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800',
                'delivery_fee' => 40,
                'min_order' => 200,
                'estimated_delivery_time' => 35,
                'rating' => 4.5,
                'is_active' => true,
            ],
            [
                'name' => 'Biryani House',
                'description' => 'Authentic Kachi and Tehari Biryani specialists',
                'address' => 'Plot 5, Block A, Gulshan Avenue',
                'city' => 'Dhaka',
                'phone' => '+8801812345679',
                'email' => 'contact@biryanihouse.bd',
                'image_url' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=400',
                'banner_image_url' => 'https://images.unsplash.com/photo-1552566626-52f8b828add9?w=800',
                'delivery_fee' => 50,
                'min_order' => 300,
                'estimated_delivery_time' => 40,
                'rating' => 4.7,
                'is_active' => true,
            ],
            [
                'name' => 'Spice & Rice',
                'description' => 'Traditional Bengali cuisine with modern twist',
                'address' => 'Road 11, Sector 4, Uttara',
                'city' => 'Dhaka',
                'phone' => '+8801912345680',
                'email' => 'hello@spiceandrice.bd',
                'image_url' => 'https://images.unsplash.com/photo-1555126634-323283e090fa?w=400',
                'banner_image_url' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800',
                'delivery_fee' => 35,
                'min_order' => 250,
                'estimated_delivery_time' => 30,
                'rating' => 4.3,
                'is_active' => true,
            ],
            [
                'name' => 'Chittagong Delight',
                'description' => 'Authentic Chittagonian cuisine - Mezban specialties',
                'address' => 'Nasirabad Housing, Chittagong',
                'city' => 'Chittagong',
                'phone' => '+8801612345681',
                'email' => 'info@chittagongdelight.bd',
                'image_url' => 'https://images.unsplash.com/photo-1565557623-a6c911392548?w=400',
                'banner_image_url' => 'https://images.unsplash.com/photo-1514933651103-005eec06ec04?w=800',
                'delivery_fee' => 45,
                'min_order' => 200,
                'estimated_delivery_time' => 35,
                'rating' => 4.6,
                'is_active' => true,
            ],
            [
                'name' => 'Sylheti Spice',
                'description' => 'Famous for Hatim and traditional Sylheti dishes',
                'address' => 'Zindabazar, Sylhet',
                'city' => 'Sylhet',
                'phone' => '+8801512345682',
                'email' => 'contact@sylhetispice.bd',
                'image_url' => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=400',
                'banner_image_url' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800',
                'delivery_fee' => 40,
                'min_order' => 200,
                'estimated_delivery_time' => 35,
                'rating' => 4.4,
                'is_active' => true,
            ],
            [
                'name' => 'Pizza Palace',
                'description' => 'Wood-fired pizzas and Italian favorites',
                'address' => 'Banani Commercial Area, Dhaka',
                'city' => 'Dhaka',
                'phone' => '+8801412345683',
                'email' => 'orders@pizzapalace.bd',
                'image_url' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=400',
                'banner_image_url' => 'https://images.unsplash.com/photo-1517996348476-5b28ba6935f5?w=800',
                'delivery_fee' => 60,
                'min_order' => 400,
                'estimated_delivery_time' => 45,
                'rating' => 4.2,
                'is_active' => true,
            ],
        ];

        foreach ($restaurants as $restaurantData) {
            $restaurant = Restaurant::create($restaurantData);
            
            // Create categories and menu items for each restaurant
            $this->createMenuForRestaurant($restaurant);
        }
    }

    private function createMenuForRestaurant(Restaurant $restaurant): void
    {
        $menus = $this->getMenuByRestaurantType($restaurant->name);
        
        foreach ($menus as $categoryData) {
            $category = Category::create([
                'name' => $categoryData['name'],
                'description' => $categoryData['description'] ?? null,
                'image_url' => $categoryData['image_url'] ?? null,
                'restaurant_id' => $restaurant->id,
                'sort_order' => $categoryData['sort_order'],
                'is_active' => true,
            ]);

            foreach ($categoryData['items'] as $itemData) {
                MenuItem::create([
                    'name' => $itemData['name'],
                    'description' => $itemData['description'],
                    'price' => $itemData['price'],
                    'image_url' => $itemData['image_url'] ?? null,
                    'category_id' => $category->id,
                    'restaurant_id' => $restaurant->id,
                    'is_available' => true,
                    'is_vegetarian' => $itemData['is_vegetarian'] ?? false,
                    'preparation_time' => $itemData['preparation_time'] ?? 20,
                    'customizations' => $itemData['customizations'] ?? null,
                ]);
            }
        }
    }

    private function getMenuByRestaurantType(string $restaurantName): array
    {
        if (str_contains($restaurantName, 'Kabab')) {
            return [
                [
                    'name' => 'Signature Kebabs',
                    'description' => 'Our famous grilled specialties',
                    'image_url' => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=300',
                    'sort_order' => 1,
                    'items' => [
                        ['name' => 'Beef Seekh Kabab', 'description' => 'Minced beef skewers with spices', 'price' => 380, 'is_vegetarian' => false, 'preparation_time' => 25],
                        ['name' => 'Chicken Tikka', 'description' => 'Boneless chicken marinated in yogurt and spices', 'price' => 420, 'is_vegetarian' => false, 'preparation_time' => 20],
                        ['name' => 'Mutton Chop', 'description' => 'Tender mutton chops grilled to perfection', 'price' => 650, 'is_vegetarian' => false, 'preparation_time' => 30],
                        ['name' => 'Fish Kabab', 'description' => 'Rui fish kabab with mustard flavor', 'price' => 480, 'is_vegetarian' => false, 'preparation_time' => 25],
                    ]
                ],
                [
                    'name' => 'Main Course',
                    'description' => 'Complete meals',
                    'image_url' => 'https://images.unsplash.com/photo-1565557623-a6c911392548?w=300',
                    'sort_order' => 2,
                    'items' => [
                        ['name' => 'Kacchi Biryani', 'description' => 'Traditional layered rice with marinated beef', 'price' => 550, 'is_vegetarian' => false, 'preparation_time' => 35],
                        ['name' => 'Beef Tehari', 'description' => 'Spiced rice with tender beef', 'price' => 480, 'is_vegetarian' => false, 'preparation_time' => 30],
                        ['name' => 'Chicken Roast', 'description' => 'Half chicken roasted with Bengali spices', 'price' => 520, 'is_vegetarian' => false, 'preparation_time' => 40],
                        ['name' => 'Vegetable Pulao', 'description' => 'Fragrant rice with mixed vegetables', 'price' => 280, 'is_vegetarian' => true, 'preparation_time' => 25],
                    ]
                ],
            ];
        }

        if (str_contains($restaurantName, 'Biryani')) {
            return [
                [
                    'name' => 'Premium Biryani',
                    'description' => 'Our signature biryani varieties',
                    'image_url' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=300',
                    'sort_order' => 1,
                    'items' => [
                        ['name' => 'Kacchi Biryani (Beef)', 'description' => 'Layered rice with marinated beef, served with borhani', 'price' => 580, 'is_vegetarian' => false, 'preparation_time' => 40],
                        ['name' => 'Kacchi Biryani (Mutton)', 'description' => 'Traditional mutton kacchi with aromatic rice', 'price' => 650, 'is_vegetarian' => false, 'preparation_time' => 40],
                        ['name' => 'Chicken Biryani', 'description' => 'Classic chicken biryani with saffron', 'price' => 420, 'is_vegetarian' => false, 'preparation_time' => 35],
                        ['name' => 'Vegetable Biryani', 'description' => 'Fragrant rice with mixed vegetables and paneer', 'price' => 320, 'is_vegetarian' => true, 'preparation_time' => 30],
                    ]
                ],
                [
                    'name' => 'Sides & Drinks',
                    'description' => 'Complements to your meal',
                    'image_url' => 'https://images.unsplash.com/photo-1596797038530-2c107229654b?w=300',
                    'sort_order' => 2,
                    'items' => [
                        ['name' => 'Beef Borhani', 'description' => 'Traditional yogurt drink with beef', 'price' => 120, 'is_vegetarian' => false, 'preparation_time' => 5],
                        ['name' => 'Chicken Jhal', 'description' => 'Spicy chicken curry', 'price' => 280, 'is_vegetarian' => false, 'preparation_time' => 20],
                        ['name' => 'Mixed Salad', 'description' => 'Fresh garden salad', 'price' => 80, 'is_vegetarian' => true, 'preparation_time' => 5],
                        ['name' => 'Soft Drinks', 'description' => 'Coke, Sprite, Fanta', 'price' => 50, 'is_vegetarian' => true, 'preparation_time' => 2],
                    ]
                ],
            ];
        }

        // Default menu for other restaurants
        return [
            [
                'name' => 'Popular Items',
                'description' => 'Customer favorites',
                'image_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=300',
                'sort_order' => 1,
                'items' => [
                    ['name' => 'Chef Special', 'description' => 'Today\'s special dish', 'price' => 450, 'is_vegetarian' => false, 'preparation_time' => 30],
                    ['name' => 'Grilled Chicken', 'description' => 'Perfectly seasoned grilled chicken', 'price' => 380, 'is_vegetarian' => false, 'preparation_time' => 25],
                    ['name' => 'Vegetable Curry', 'description' => 'Mixed vegetables in spicy gravy', 'price' => 220, 'is_vegetarian' => true, 'preparation_time' => 20],
                    ['name' => 'Dal & Rice', 'description' => 'Traditional lentil soup with steamed rice', 'price' => 180, 'is_vegetarian' => true, 'preparation_time' => 15],
                ]
            ],
            [
                'name' => 'Rice & Bread',
                'description' => 'Staple accompaniments',
                'image_url' => 'https://images.unsplash.com/photo-1586816879360-004f5b0c51e3?w=300',
                'sort_order' => 2,
                'items' => [
                    ['name' => 'Steamed Rice', 'description' => 'Freshly cooked basmati rice', 'price' => 60, 'is_vegetarian' => true, 'preparation_time' => 15],
                    ['name' => 'Jeera Rice', 'description' => 'Cumin flavored rice', 'price' => 120, 'is_vegetarian' => true, 'preparation_time' => 20],
                    ['name' => 'Naan', 'description' => 'Traditional flatbread', 'price' => 50, 'is_vegetarian' => true, 'preparation_time' => 10],
                    ['name' => 'Garlic Naan', 'description' => 'Naan topped with garlic and butter', 'price' => 70, 'is_vegetarian' => true, 'preparation_time' => 12],
                ]
            ],
        ];
    }
}
