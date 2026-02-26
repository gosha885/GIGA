/**
 * GIGA Shop - Main JavaScript
 * Cart, favorites, and AJAX handlers
 */

// API Helper
const API = {
    async request(endpoint, method = 'GET', data = null) {
        const options = {
            method,
            headers: { 'Content-Type': 'application/json' }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(endpoint, options);
        return response.json();
    }
};

// Cart Management
const CartManager = {
    async addToCart(productId, quantity = 1) {
        try {
            const response = await API.request('/api/cart/add', 'POST', {
                product_id: productId,
                quantity: quantity
            });

            if (response.success) {
                this.updateCartDisplay(response.itemCount);
                this.showNotification(response.message, 'success');
                return true;
            } else {
                this.showNotification(response.message, 'error');
                return false;
            }
        } catch (error) {
            this.showNotification('Ошибка: ' + error.message, 'error');
            return false;
        }
    },

    async removeFromCart(cartItemId) {
        try {
            const response = await API.request('/api/cart/remove', 'POST', {
                cart_item_id: cartItemId
            });

            if (response.success) {
                this.updateCartDisplay(response.itemCount);
                this.showNotification(response.message, 'success');
                return true;
            }
            return false;
        } catch (error) {
            this.showNotification('Ошибка: ' + error.message, 'error');
            return false;
        }
    },

    async updateQuantity(cartItemId, quantity) {
        try {
            const response = await API.request('/api/cart/update', 'POST', {
                cart_item_id: cartItemId,
                quantity: quantity
            });

            if (response.success) {
                this.updateCartDisplay(response.itemCount);
                return true;
            }
            return false;
        } catch (error) {
            console.error('Error updating quantity:', error);
            return false;
        }
    },

    updateCartDisplay(count) {
        const cartCountEl = document.getElementById('cart-count');
        if (cartCountEl) {
            cartCountEl.textContent = count;
        }
    },

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type}`;
        notification.textContent = message;
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        notification.style.maxWidth = '400px';
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
};

// Favorite Management
const FavoriteManager = {
    async toggle(productId) {
        try {
            const response = await API.request('/api/favorite/toggle', 'POST', {
                product_id: productId
            });

            if (response.success) {
                return response.isFavorite;
            }
            return null;
        } catch (error) {
            console.error('Error toggling favorite:', error);
            return null;
        }
    }
};

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Add to cart buttons
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', (e) => {
            const productId = e.target.dataset.productId;
            CartManager.addToCart(productId);
        });
    });

    // Favorite/Like buttons
    document.querySelectorAll('.product-like').forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();
            const productId = button.dataset.productId;
            const isFavorite = await FavoriteManager.toggle(productId);

            if (isFavorite !== null) {
                if (isFavorite) {
                    button.classList.add('liked');
                } else {
                    button.classList.remove('liked');
                }
            }
        });
    });

    // Remove from cart
    document.querySelectorAll('[data-remove-cart]').forEach(button => {
        button.addEventListener('click', (e) => {
            const cartItemId = button.dataset.removeCart;
            if (confirm('Удалить товар из корзины?')) {
                CartManager.removeFromCart(cartItemId);
            }
        });
    });

    // Update quantity
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', (e) => {
            const cartItemId = e.target.dataset.cartItemId;
            const quantity = parseInt(e.target.value);
            if (quantity > 0) {
                CartManager.updateQuantity(cartItemId, quantity);
            }
        });
    });

    // Initialize cart count
    updateCartCount();
});

async function updateCartCount() {
    try {
        const response = await API.request('/api/cart/get', 'GET');
        if (response.success && response.cart) {
            CartManager.updateCartDisplay(response.itemCount);
        }
    } catch (error) {
        console.error('Error fetching cart:', error);
    }
}
