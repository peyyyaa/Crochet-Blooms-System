/**
 * CART MANAGEMENT MODULE
 * Handles all shopping cart operations with localStorage
 */

class ShoppingCart {
    constructor() {
        this.storageKey = 'crochet_blooms_cart';
        this.cart = this.loadCart();
        // Sync badge on every page load
        document.addEventListener('DOMContentLoaded', () => this.updateCartDisplay());
    }

    /**
     * Load cart from localStorage
     */
    loadCart() {
        const stored = localStorage.getItem(this.storageKey);
        return stored ? JSON.parse(stored) : [];
    }

    /**
     * Save cart to localStorage
     */
    saveCart() {
        localStorage.setItem(this.storageKey, JSON.stringify(this.cart));
        this.updateCartDisplay();
    }

    /**
     * Add item to cart
     */
    addItem(productId, productName, price, quantity = 1, imageUrl = '') {
        const existingItem = this.cart.find(item => item.product_id == productId);

        if (existingItem) {
            existingItem.quantity += quantity;
            if (imageUrl && !existingItem.image_url) existingItem.image_url = imageUrl;
        } else {
            this.cart.push({
                product_id: productId,
                product_name: productName,
                price: price,
                quantity: quantity,
                image_url: imageUrl,
                added_at: new Date().toISOString()
            });
        }

        this.saveCart();
        this.showNotification(`${productName} added to cart!`, 'success');
        return true;
    }

    /**
     * Remove item from cart
     */
    removeItem(productId) {
        const index = this.cart.findIndex(item => item.product_id == productId);
        if (index !== -1) {
            const itemName = this.cart[index].product_name;
            this.cart.splice(index, 1);
            this.saveCart();
            this.showNotification(`${itemName} removed from cart`, 'info');
            return true;
        }
        return false;
    }

    /**
     * Update item quantity
     */
    updateQuantity(productId, newQuantity) {
        if (newQuantity <= 0) {
            return this.removeItem(productId);
        }

        const item = this.cart.find(item => item.product_id == productId);
        if (item) {
            item.quantity = newQuantity;
            this.saveCart();
            return true;
        }
        return false;
    }

    /**
     * Get cart items
     */
    getItems() {
        return this.cart;
    }

    /**
     * Get total items count
     */
    getTotalItems() {
        return this.cart.reduce((sum, item) => sum + item.quantity, 0);
    }

    /**
     * Get subtotal
     */
    getSubtotal() {
        return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    }

    /**
     * Get total with tax and shipping
     */
    getTotal(shippingCost = 50, taxRate = 0.12) {
        const subtotal = this.getSubtotal();
        const tax = subtotal * taxRate;
        const total = subtotal + shippingCost + tax;
        
        return {
            subtotal: parseFloat(subtotal.toFixed(2)),
            tax: parseFloat(tax.toFixed(2)),
            shipping: shippingCost,
            total: parseFloat(total.toFixed(2))
        };
    }

    /**
     * Clear cart
     */
    clearCart() {
        this.cart = [];
        this.saveCart();
        this.showNotification('Cart cleared', 'info');
    }

    /**
     * Validate cart items (check stock)
     */
    validateCart() {
        return fetch('/crochet-bloomsv2/api/cart.php?action=validate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                items: this.cart
            })
        })
        .then(res => res.json());
    }

    /**
     * Update cart display elements
     */
    updateCartDisplay() {
        // Update cart count in navbar
        const cartCountElements = document.querySelectorAll('[data-cart-count]');
        const totalItems = this.getTotalItems();
        
        cartCountElements.forEach(el => {
            el.textContent = totalItems;
            if (totalItems > 0) {
                el.classList.add('active');
            } else {
                el.classList.remove('active');
            }
        });

        // Dispatch custom event for other components
        window.dispatchEvent(new CustomEvent('cartUpdated', {
            detail: {
                items: this.cart,
                totalItems: totalItems,
                subtotal: this.getSubtotal()
            }
        }));
    }

    /**
     * Show notification
     */
    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `cart-notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="bi bi-${this.getNotificationIcon(type)}"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    /**
     * Get notification icon
     */
    getNotificationIcon(type) {
        const icons = {
            'success': 'check-circle-fill',
            'error': 'exclamation-circle-fill',
            'info': 'info-circle-fill',
            'warning': 'exclamation-triangle-fill'
        };
        return icons[type] || 'info-circle-fill';
    }
}

// Initialize cart globally
const cart = new ShoppingCart();

// Add to cart from product page
function addToCart(productId, productName, price, quantity = 1) {
    cart.addItem(productId, productName, price, quantity);
}

// Remove from cart
function removeFromCart(productId) {
    cart.removeItem(productId);
}

// Update cart quantity
function updateCartQuantity(productId, newQuantity) {
    cart.updateQuantity(productId, newQuantity);
}

// Format price
function formatPrice(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
}
