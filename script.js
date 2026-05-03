// Restaurant data for Bangladesh
const restaurants = [
    {
        id: 1,
        name: "Star Kabab & Restaurant",
        cuisine: "Bengali, Kebab, Grill",
        rating: 4.8,
        reviews: 2543,
        time: "25-35 min",
        deliveryFee: "৳40",
        image: "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600",
        badge: "Popular",
        category: "bengali",
        hasOffer: true
    },
    {
        id: 2,
        name: "Nando's Dhaka",
        cuisine: "Chicken, Portuguese, Grill",
        rating: 4.6,
        reviews: 1876,
        time: "30-40 min",
        deliveryFee: "৳50",
        image: "https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600",
        badge: "Top Rated",
        category: "indian",
        hasOffer: false
    },
    {
        id: 3,
        name: "Pizza Hut Gulshan",
        cuisine: "Pizza, Italian, Fast Food",
        rating: 4.5,
        reviews: 3421,
        time: "35-45 min",
        deliveryFee: "৳60",
        image: "https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600",
        badge: "Free Delivery",
        category: "pizza",
        hasOffer: true
    },
    {
        id: 4,
        name: "KFC Banani",
        cuisine: "Burger, Chicken, Fast Food",
        rating: 4.4,
        reviews: 4532,
        time: "20-30 min",
        deliveryFee: "৳45",
        image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600",
        badge: "Fastest",
        category: "burger",
        hasOffer: false
    },
    {
        id: 5,
        name: "China Town Restaurant",
        cuisine: "Chinese, Asian, Noodles",
        rating: 4.7,
        reviews: 1987,
        time: "30-40 min",
        deliveryFee: "৳55",
        image: "https://images.unsplash.com/photo-1563245372-f21724e3856d?w=600",
        badge: "Best Seller",
        category: "chinese",
        hasOffer: true
    },
    {
        id: 6,
        name: "Sweet Chilli",
        cuisine: "Desserts, Ice Cream, Bakery",
        rating: 4.9,
        reviews: 876,
        time: "15-25 min",
        deliveryFee: "৳30",
        image: "https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?w=600",
        badge: "New",
        category: "desserts",
        hasOffer: false
    },
    {
        id: 7,
        name: "Spice & Rice",
        cuisine: "Bengali, Indian, Curry",
        rating: 4.6,
        reviews: 2134,
        time: "35-45 min",
        deliveryFee: "৳50",
        image: "https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600",
        badge: "Authentic",
        category: "bengali",
        hasOffer: true
    },
    {
        id: 8,
        name: "Shwapno Fresh Store",
        cuisine: "Groceries, Fresh, Organic",
        rating: 4.5,
        reviews: 1543,
        time: "40-50 min",
        deliveryFee: "৳35",
        image: "https://images.unsplash.com/photo-1542838132-92c53300491e?w=600",
        badge: "Fresh",
        category: "groceries",
        hasOffer: false
    },
    {
        id: 9,
        name: "Burger King BD",
        cuisine: "Burger, American, Fast Food",
        rating: 4.7,
        reviews: 3876,
        time: "25-35 min",
        deliveryFee: "৳45",
        image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600",
        badge: "Trending",
        category: "burger",
        hasOffer: true
    }
];

// DOM Elements
const restaurantsContainer = document.getElementById('restaurants-container');
const searchInput = document.getElementById('search-input');
const filterBtns = document.querySelectorAll('.filter-btn');
const categoryCards = document.querySelectorAll('.category-card');
const cartCountEl = document.querySelector('.cart-count');
const btnCart = document.querySelector('.btn-cart');

let cartItems = 0;
let currentFilter = 'all';
let currentCategory = 'all';

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    renderRestaurants(restaurants);
    setupEventListeners();
    setupScrollAnimations();
});

// Render Restaurants
function renderRestaurants(data) {
    if (data.length === 0) {
        restaurantsContainer.innerHTML = `
            <div style="grid-column: 1/-1; text-align: center; padding: 60px;">
                <i class="fas fa-search" style="font-size: 48px; color: #ccc; margin-bottom: 16px;"></i>
                <h3 style="color: #767676;">No restaurants found</h3>
                <p style="color: #999;">Try adjusting your search or filters</p>
            </div>
        `;
        return;
    }

    restaurantsContainer.innerHTML = data.map((restaurant, index) => `
        <div class="restaurant-card animate-on-scroll" style="transition-delay: ${index * 0.1}s">
            <div class="restaurant-image">
                <img src="${restaurant.image}" alt="${restaurant.name}" loading="lazy">
                ${restaurant.badge ? `<span class="restaurant-badge">${restaurant.badge}</span>` : ''}
                <button class="restaurant-favorite" onclick="toggleFavorite(this)">
                    <i class="far fa-heart"></i>
                </button>
            </div>
            <div class="restaurant-info">
                <h3 class="restaurant-name">${restaurant.name}</h3>
                <p class="restaurant-cuisine">${restaurant.cuisine}</p>
                <div class="restaurant-meta">
                    <div class="restaurant-rating">
                        <i class="fas fa-star"></i>
                        <span>${restaurant.rating}</span>
                        <span style="opacity: 0.7;">(${restaurant.reviews})</span>
                    </div>
                    <div class="restaurant-time">
                        <i class="far fa-clock"></i>
                        <span>${restaurant.time}</span>
                    </div>
                    <div class="restaurant-delivery">
                        <i class="fas fa-motorcycle"></i>
                        <span>${restaurant.deliveryFee}</span>
                    </div>
                </div>
            </div>
        </div>
    `).join('');

    // Re-setup scroll animations for new elements
    setupScrollAnimations();
}

// Filter Restaurants
function filterRestaurants() {
    let filtered = [...restaurants];

    // Apply category filter
    if (currentCategory !== 'all') {
        filtered = filtered.filter(r => r.category === currentCategory);
    }

    // Apply search filter
    const searchTerm = searchInput.value.toLowerCase().trim();
    if (searchTerm) {
        filtered = filtered.filter(r => 
            r.name.toLowerCase().includes(searchTerm) ||
            r.cuisine.toLowerCase().includes(searchTerm)
        );
    }

    // Apply sort filter
    if (currentFilter === 'fastest') {
        filtered.sort((a, b) => parseInt(a.time) - parseInt(b.time));
    } else if (currentFilter === 'rated') {
        filtered.sort((a, b) => b.rating - a.rating);
    } else if (currentFilter === 'offers') {
        filtered = filtered.filter(r => r.hasOffer);
    }

    renderRestaurants(filtered);
}

// Toggle Favorite
function toggleFavorite(btn) {
    btn.classList.toggle('active');
    const icon = btn.querySelector('i');
    if (btn.classList.contains('active')) {
        icon.classList.remove('far');
        icon.classList.add('fas');
        showToast('Added to favorites!', 'success');
    } else {
        icon.classList.remove('fas');
        icon.classList.add('far');
    }
}

// Add to Cart Animation
function addToCart() {
    cartItems++;
    cartCountEl.textContent = cartItems;
    btnCart.style.transform = 'scale(1.2)';
    setTimeout(() => {
        btnCart.style.transform = 'scale(1)';
    }, 200);
    showToast('Item added to cart!', 'success');
}

// Show Toast Notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <i class="fas fa-check-circle"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Setup Event Listeners
function setupEventListeners() {
    // Search input
    searchInput.addEventListener('input', filterRestaurants);

    // Filter buttons
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.filter;
            filterRestaurants();
        });
    });

    // Category cards
    categoryCards.forEach(card => {
        card.addEventListener('click', () => {
            categoryCards.forEach(c => c.classList.remove('active'));
            card.classList.add('active');
            currentCategory = card.dataset.category;
            filterRestaurants();
        });
    });

    // Location selector
    const locationSelector = document.querySelector('.location-selector');
    locationSelector.addEventListener('click', () => {
        const locations = [
            'Dhaka, Gulshan-1',
            'Dhaka, Banani',
            'Dhaka, Dhanmondi',
            'Chittagong, Agrabad',
            'Sylhet, Zindabazar'
        ];
        const currentLocation = locationSelector.querySelector('.location-value').textContent;
        const currentIndex = locations.indexOf(currentLocation);
        const nextIndex = (currentIndex + 1) % locations.length;
        locationSelector.querySelector('.location-value').textContent = locations[nextIndex];
        showToast(`Delivery location updated to ${locations[nextIndex]}`, 'success');
    });

    // Cart button
    btnCart.addEventListener('click', () => {
        if (cartItems > 0) {
            showToast(`You have ${cartItems} items in cart`, 'success');
        } else {
            showToast('Your cart is empty', 'success');
        }
    });

    // Offer buttons
    document.querySelectorAll('.btn-offer').forEach(btn => {
        btn.addEventListener('click', () => {
            showToast('Offer applied! Browse restaurants to order.', 'success');
        });
    });

    // Restaurant cards click
    restaurantsContainer.addEventListener('click', (e) => {
        const card = e.target.closest('.restaurant-card');
        if (card && !e.target.closest('.restaurant-favorite')) {
            const name = card.querySelector('.restaurant-name').textContent;
            showToast(`Opening menu for ${name}`, 'success');
        }
    });
}

// Scroll Animations
function setupScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
}

// Navbar scroll effect
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.15)';
    } else {
        navbar.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.08)';
    }
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Keyboard navigation
searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        filterRestaurants();
        searchInput.blur();
    }
});

// Loading animation simulation
window.addEventListener('load', () => {
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.3s ease';
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});

// Performance: Lazy load images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src || img.src;
                img.classList.add('loaded');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[loading="lazy"]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Mobile menu toggle (for future expansion)
function toggleMobileMenu() {
    const navCenter = document.querySelector('.nav-center');
    navCenter.classList.toggle('active');
}

// Currency formatter for Bangladeshi Taka
function formatCurrency(amount) {
    return `৳${amount.toLocaleString('en-BD')}`;
}

// Export for potential module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { restaurants, filterRestaurants, toggleFavorite };
}
