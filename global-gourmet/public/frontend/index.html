<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Gourmet - Bangladesh's Premium Food Delivery</title>
    
    <!-- React & ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    
    <!-- Babel for JSX -->
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#06C167',
                        'primary-dark': '#05A357',
                        secondary: '#FF5722',
                        dark: '#1F2937',
                        light: '#F9FAFB'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect, useCallback } = React;
        
        // API Base URL
        const API_BASE = '/api';
        
        // Icon Components using Lucide
        const StarIcon = ({ filled }) => (
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill={filled ? "#FFB800" : "none"} stroke="#FFB800" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
            </svg>
        );
        
        const ClockIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
        );
        
        const BikeIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/><path d="M12 17.5V14l-3-3 4-3 2 3h2"/>
            </svg>
        );
        
        const SearchIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
        );
        
        const CartIcon = ({ count }) => (
            <div className="relative">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                    <circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                </svg>
                {count > 0 && (
                    <span className="absolute -top-2 -right-2 bg-secondary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                        {count}
                    </span>
                )}
            </div>
        );
        
        const LocationIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
            </svg>
        );
        
        const LeafIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#06C167" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
            </svg>
        );
        
        const CloseIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
        );
        
        const PlusIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M5 12h14"/><path d="M12 5v14"/>
            </svg>
        );
        
        const MinusIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M5 12h14"/>
            </svg>
        );
        
        const ChevronLeftIcon = () => (
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        );
        
        // Header Component
        const Header = ({ cartCount, onCartClick, searchQuery, onSearchChange, currentLocation, onLocationClick }) => {
            return (
                <header className="sticky top-0 z-50 bg-white shadow-sm">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex items-center justify-between h-16 md:h-20">
                            {/* Logo */}
                            <div className="flex items-center space-x-2">
                                <div className="w-10 h-10 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center">
                                    <span className="text-white font-bold text-lg">GG</span>
                                </div>
                                <div>
                                    <h1 className="text-xl font-bold text-dark">Global Gourmet</h1>
                                    <p className="text-xs text-gray-500 hidden sm:block">Bangladesh's Finest Food Delivery</p>
                                </div>
                            </div>
                            
                            {/* Search Bar */}
                            <div className="flex-1 max-w-xl mx-4 md:mx-8">
                                <div className="relative">
                                    <input
                                        type="text"
                                        placeholder="Search restaurants or cuisines..."
                                        value={searchQuery}
                                        onChange={(e) => onSearchChange(e.target.value)}
                                        className="w-full pl-10 pr-4 py-2.5 bg-gray-100 border-0 rounded-full focus:ring-2 focus:ring-primary focus:bg-white transition-all"
                                    />
                                    <div className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                        <SearchIcon />
                                    </div>
                                </div>
                            </div>
                            
                            {/* Right Actions */}
                            <div className="flex items-center space-x-4">
                                <button 
                                    onClick={onLocationClick}
                                    className="hidden md:flex items-center space-x-1 text-gray-600 hover:text-primary transition-colors"
                                >
                                    <LocationIcon />
                                    <span className="text-sm font-medium truncate max-w-[150px]">{currentLocation}</span>
                                </button>
                                <button 
                                    onClick={onCartClick}
                                    className="text-gray-600 hover:text-primary transition-colors p-2"
                                >
                                    <CartIcon count={cartCount} />
                                </button>
                            </div>
                        </div>
                    </div>
                </header>
            );
        };
        
        // Restaurant Card Component
        const RestaurantCard = ({ restaurant, onClick }) => {
            return (
                <div 
                    onClick={() => onClick(restaurant)}
                    className="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer overflow-hidden group"
                >
                    <div className="relative h-48 overflow-hidden">
                        <img 
                            src={restaurant.image_url || 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=400'} 
                            alt={restaurant.name}
                            className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                        />
                        <div className="absolute top-3 right-3 bg-white px-2 py-1 rounded-full flex items-center space-x-1 shadow-md">
                            <StarIcon filled={true} />
                            <span className="text-sm font-semibold">{restaurant.rating}</span>
                        </div>
                    </div>
                    <div className="p-4">
                        <h3 className="text-lg font-bold text-dark mb-1">{restaurant.name}</h3>
                        <p className="text-sm text-gray-500 mb-3 line-clamp-2">{restaurant.description}</p>
                        <div className="flex items-center justify-between text-xs text-gray-500">
                            <div className="flex items-center space-x-1">
                                <ClockIcon />
                                <span>{restaurant.estimated_delivery_time} min</span>
                            </div>
                            <div className="flex items-center space-x-1">
                                <BikeIcon />
                                <span>৳{restaurant.delivery_fee} delivery</span>
                            </div>
                        </div>
                    </div>
                </div>
            );
        };
        
        // Menu Item Component
        const MenuItemCard = ({ item, onAddToCart }) => {
            return (
                <div className="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-100 hover:border-primary/30 transition-all">
                    <div className="flex-1 pr-4">
                        <div className="flex items-center space-x-2 mb-1">
                            <h4 className="font-semibold text-dark">{item.name}</h4>
                            {item.is_vegetarian && <LeafIcon />}
                        </div>
                        <p className="text-sm text-gray-500 mb-2 line-clamp-2">{item.description}</p>
                        <div className="flex items-center justify-between">
                            <span className="text-lg font-bold text-primary">৳{item.price}</span>
                            <span className="text-xs text-gray-400">{item.preparation_time} min</span>
                        </div>
                    </div>
                    <div className="relative w-28 h-28 flex-shrink-0">
                        <img 
                            src={item.image_url || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200'} 
                            alt={item.name}
                            className="w-full h-full object-cover rounded-lg"
                        />
                        <button 
                            onClick={() => onAddToCart(item)}
                            className="absolute -bottom-2 left-1/2 -translate-x-1/2 bg-primary hover:bg-primary-dark text-white p-2 rounded-full shadow-lg transition-colors"
                        >
                            <PlusIcon />
                        </button>
                    </div>
                </div>
            );
        };
        
        // Cart Sidebar Component
        const CartSidebar = ({ isOpen, onClose, cart, onUpdateQuantity, onCheckout, total }) => {
            if (!isOpen) return null;
            
            return (
                <>
                    <div className="fixed inset-0 bg-black/50 z-50" onClick={onClose}></div>
                    <div className="fixed right-0 top-0 h-full w-full max-w-md bg-white z-50 shadow-2xl flex flex-col">
                        <div className="p-4 border-b flex items-center justify-between">
                            <h2 className="text-xl font-bold">Your Order</h2>
                            <button onClick={onClose} className="p-2 hover:bg-gray-100 rounded-full">
                                <CloseIcon />
                            </button>
                        </div>
                        
                        <div className="flex-1 overflow-y-auto p-4">
                            {cart.length === 0 ? (
                                <div className="text-center py-12">
                                    <div className="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <CartIcon count={0} />
                                    </div>
                                    <p className="text-gray-500">Your cart is empty</p>
                                </div>
                            ) : (
                                <div className="space-y-4">
                                    {cart.map((item, index) => (
                                        <div key={`${item.id}-${index}`} className="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl">
                                            <img src={item.image_url || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100'} className="w-16 h-16 object-cover rounded-lg" />
                                            <div className="flex-1">
                                                <h4 className="font-medium text-sm">{item.name}</h4>
                                                <p className="text-primary font-bold">৳{item.price}</p>
                                            </div>
                                            <div className="flex items-center space-x-2">
                                                <button 
                                                    onClick={() => onUpdateQuantity(index, -1)}
                                                    className="w-8 h-8 bg-white border rounded-full flex items-center justify-center hover:bg-gray-100"
                                                >
                                                    <MinusIcon />
                                                </button>
                                                <span className="w-8 text-center font-medium">{item.quantity}</span>
                                                <button 
                                                    onClick={() => onUpdateQuantity(index, 1)}
                                                    className="w-8 h-8 bg-white border rounded-full flex items-center justify-center hover:bg-gray-100"
                                                >
                                                    <PlusIcon />
                                                </button>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                        
                        {cart.length > 0 && (
                            <div className="p-4 border-t bg-gray-50">
                                <div className="space-y-2 mb-4">
                                    <div className="flex justify-between text-sm">
                                        <span className="text-gray-500">Subtotal</span>
                                        <span>৳{total.subtotal.toFixed(2)}</span>
                                    </div>
                                    <div className="flex justify-between text-sm">
                                        <span className="text-gray-500">Delivery Fee</span>
                                        <span>৳{total.deliveryFee.toFixed(2)}</span>
                                    </div>
                                    <div className="flex justify-between text-sm">
                                        <span className="text-gray-500">Tax (5%)</span>
                                        <span>৳{total.tax.toFixed(2)}</span>
                                    </div>
                                    <div className="flex justify-between text-lg font-bold pt-2 border-t">
                                        <span>Total</span>
                                        <span className="text-primary">৳{total.total.toFixed(2)}</span>
                                    </div>
                                </div>
                                <button 
                                    onClick={onCheckout}
                                    className="w-full bg-primary hover:bg-primary-dark text-white py-3 rounded-xl font-semibold transition-colors"
                                >
                                    Proceed to Checkout
                                </button>
                            </div>
                        )}
                    </div>
                </>
            );
        };
        
        // Restaurant Detail View
        const RestaurantDetail = ({ restaurant, onBack, onAddToCart }) => {
            const [selectedCategory, setSelectedCategory] = useState(null);
            
            const categories = restaurant.categories || [];
            const allItems = categories.flatMap(cat => cat.menu_items || []);
            const displayedItems = selectedCategory 
                ? (categories.find(c => c.id === selectedCategory)?.menu_items || [])
                : allItems;
            
            return (
                <div className="min-h-screen bg-gray-50">
                    {/* Banner */}
                    <div className="relative h-48 md:h-64">
                        <img 
                            src={restaurant.banner_image_url || restaurant.image_url} 
                            alt={restaurant.name}
                            className="w-full h-full object-cover"
                        />
                        <div className="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <button 
                            onClick={onBack}
                            className="absolute top-4 left-4 bg-white/90 hover:bg-white p-2 rounded-full transition-colors"
                        >
                            <ChevronLeftIcon />
                        </button>
                        <div className="absolute bottom-4 left-4 right-4 text-white">
                            <h1 className="text-2xl md:text-3xl font-bold mb-2">{restaurant.name}</h1>
                            <p className="text-sm opacity-90">{restaurant.description}</p>
                        </div>
                    </div>
                    
                    {/* Info Bar */}
                    <div className="bg-white border-b sticky top-16 z-40">
                        <div className="max-w-7xl mx-auto px-4 py-3">
                            <div className="flex items-center space-x-6 text-sm">
                                <div className="flex items-center space-x-1">
                                    <StarIcon filled={true} />
                                    <span className="font-semibold">{restaurant.rating}</span>
                                    <span className="text-gray-400">(500+ ratings)</span>
                                </div>
                                <div className="flex items-center space-x-1">
                                    <ClockIcon />
                                    <span>{restaurant.estimated_delivery_time} min</span>
                                </div>
                                <div className="flex items-center space-x-1">
                                    <BikeIcon />
                                    <span>৳{restaurant.delivery_fee} delivery</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {/* Categories Tabs */}
                    {categories.length > 0 && (
                        <div className="bg-white border-b sticky top-24 z-30">
                            <div className="max-w-7xl mx-auto px-4">
                                <div className="flex space-x-2 overflow-x-auto scrollbar-hide py-3">
                                    <button
                                        onClick={() => setSelectedCategory(null)}
                                        className={`px-4 py-2 rounded-full whitespace-nowrap text-sm font-medium transition-colors ${
                                            !selectedCategory 
                                                ? 'bg-primary text-white' 
                                                : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
                                        }`}
                                    >
                                        All Items
                                    </button>
                                    {categories.map(category => (
                                        <button
                                            key={category.id}
                                            onClick={() => setSelectedCategory(category.id)}
                                            className={`px-4 py-2 rounded-full whitespace-nowrap text-sm font-medium transition-colors ${
                                                selectedCategory === category.id 
                                                    ? 'bg-primary text-white' 
                                                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
                                            }`}
                                        >
                                            {category.name}
                                        </button>
                                    ))}
                                </div>
                            </div>
                        </div>
                    )}
                    
                    {/* Menu Items */}
                    <div className="max-w-7xl mx-auto px-4 py-6">
                        <div className="grid gap-4 md:grid-cols-2">
                            {displayedItems.map(item => (
                                <MenuItemCard key={item.id} item={item} onAddToCart={onAddToCart} />
                            ))}
                        </div>
                    </div>
                </div>
            );
        };
        
        // Main App Component
        const App = () => {
            const [restaurants, setRestaurants] = useState([]);
            const [loading, setLoading] = useState(true);
            const [searchQuery, setSearchQuery] = useState('');
            const [selectedRestaurant, setSelectedRestaurant] = useState(null);
            const [cart, setCart] = useState([]);
            const [isCartOpen, setIsCartOpen] = useState(false);
            const [currentLocation, setCurrentLocation] = useState('Dhaka, Bangladesh');
            
            // Fetch restaurants
            useEffect(() => {
                fetchRestaurants();
            }, []);
            
            const fetchRestaurants = async () => {
                try {
                    const response = await fetch(`${API_BASE}/restaurants`);
                    const data = await response.json();
                    setRestaurants(data.data || []);
                } catch (error) {
                    console.error('Error fetching restaurants:', error);
                } finally {
                    setLoading(false);
                }
            };
            
            // Filter restaurants based on search
            const filteredRestaurants = restaurants.filter(restaurant => 
                restaurant.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                restaurant.description?.toLowerCase().includes(searchQuery.toLowerCase()) ||
                restaurant.city?.toLowerCase().includes(searchQuery.toLowerCase())
            );
            
            // Add to cart
            const addToCart = (item) => {
                setCart(prevCart => {
                    const existingIndex = prevCart.findIndex(cartItem => cartItem.id === item.id);
                    if (existingIndex >= 0) {
                        const newCart = [...prevCart];
                        newCart[existingIndex].quantity += 1;
                        return newCart;
                    }
                    return [...prevCart, { ...item, quantity: 1 }];
                });
            };
            
            // Update quantity
            const updateQuantity = (index, delta) => {
                setCart(prevCart => {
                    const newCart = [...prevCart];
                    newCart[index].quantity += delta;
                    if (newCart[index].quantity <= 0) {
                        newCart.splice(index, 1);
                    }
                    return newCart;
                });
            };
            
            // Calculate totals
            const calculateTotals = () => {
                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const deliveryFee = selectedRestaurant?.delivery_fee || 0;
                const tax = subtotal * 0.05;
                return {
                    subtotal,
                    deliveryFee,
                    tax,
                    total: subtotal + deliveryFee + tax
                };
            };
            
            // Handle checkout
            const handleCheckout = async () => {
                if (!selectedRestaurant || cart.length === 0) return;
                
                const orderData = {
                    restaurant_id: selectedRestaurant.id,
                    items: cart.map(item => ({
                        menu_item_id: item.id,
                        quantity: item.quantity,
                        special_instructions: '',
                        customizations: {}
                    })),
                    delivery_address: currentLocation,
                    customer_name: 'Guest User',
                    customer_phone: '+8801XXXXXXXXX',
                    payment_method: 'cash_on_delivery',
                    special_instructions: ''
                };
                
                try {
                    const response = await fetch(`${API_BASE}/orders`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(orderData)
                    });
                    
                    if (response.ok) {
                        const order = await response.json();
                        alert(`Order placed successfully! Order Number: ${order.order_number}`);
                        setCart([]);
                        setIsCartOpen(false);
                        setSelectedRestaurant(null);
                    } else {
                        const error = await response.json();
                        alert('Failed to place order: ' + (error.error || 'Unknown error'));
                    }
                } catch (error) {
                    console.error('Checkout error:', error);
                    alert('Failed to place order. Please try again.');
                }
            };
            
            const totals = calculateTotals();
            
            return (
                <div className="min-h-screen">
                    <Header 
                        cartCount={cart.reduce((sum, item) => sum + item.quantity, 0)}
                        onCartClick={() => setIsCartOpen(true)}
                        searchQuery={searchQuery}
                        onSearchChange={setSearchQuery}
                        currentLocation={currentLocation}
                        onLocationClick={() => setCurrentLocation(prompt('Enter your location:', currentLocation) || currentLocation)}
                    />
                    
                    {selectedRestaurant ? (
                        <RestaurantDetail 
                            restaurant={selectedRestaurant}
                            onBack={() => setSelectedRestaurant(null)}
                            onAddToCart={addToCart}
                        />
                    ) : (
                        <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                            {/* Hero Section */}
                            <div className="bg-gradient-to-r from-primary to-primary-dark rounded-3xl p-8 md:p-12 mb-8 text-white">
                                <h2 className="text-3xl md:text-4xl font-bold mb-4">
                                    Delicious Food Delivered<br/>to Your Doorstep
                                </h2>
                                <p className="text-lg opacity-90 mb-6 max-w-xl">
                                    Order from the best restaurants in Bangladesh. Fresh food, fast delivery, unforgettable taste.
                                </p>
                                <div className="flex flex-wrap gap-4">
                                    <div className="flex items-center space-x-2 bg-white/20 px-4 py-2 rounded-full">
                                        <BikeIcon />
                                        <span>Fast Delivery</span>
                                    </div>
                                    <div className="flex items-center space-x-2 bg-white/20 px-4 py-2 rounded-full">
                                        <StarIcon filled={true} />
                                        <span>Top Restaurants</span>
                                    </div>
                                    <div className="flex items-center space-x-2 bg-white/20 px-4 py-2 rounded-full">
                                        <LeafIcon />
                                        <span>Fresh Ingredients</span>
                                    </div>
                                </div>
                            </div>
                            
                            {/* Restaurants Grid */}
                            <div>
                                <div className="flex items-center justify-between mb-6">
                                    <h3 className="text-2xl font-bold text-dark">
                                        {searchQuery ? `Search Results for "${searchQuery}"` : 'Popular Restaurants'}
                                    </h3>
                                    <span className="text-gray-500">{filteredRestaurants.length} restaurants</span>
                                </div>
                                
                                {loading ? (
                                    <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                                        {[...Array(6)].map((_, i) => (
                                            <div key={i} className="bg-white rounded-2xl h-64 animate-pulse"></div>
                                        ))}
                                    </div>
                                ) : filteredRestaurants.length > 0 ? (
                                    <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                                        {filteredRestaurants.map(restaurant => (
                                            <RestaurantCard 
                                                key={restaurant.id} 
                                                restaurant={restaurant}
                                                onClick={setSelectedRestaurant}
                                            />
                                        ))}
                                    </div>
                                ) : (
                                    <div className="text-center py-12">
                                        <p className="text-gray-500 text-lg">No restaurants found matching your search.</p>
                                    </div>
                                )}
                            </div>
                        </main>
                    )}
                    
                    <CartSidebar 
                        isOpen={isCartOpen}
                        onClose={() => setIsCartOpen(false)}
                        cart={cart}
                        onUpdateQuantity={updateQuantity}
                        onCheckout={handleCheckout}
                        total={totals}
                    />
                </div>
            );
        };
        
        // Render the app
        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<App />);
    </script>
</body>
</html>
