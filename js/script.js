/**
 * CROCHET BLOOMS - MAIN JAVASCRIPT
 * Auth, profile dropdown, requireAuth helper, wishlist management
 */

const API_BASE = '/crochet-bloomsv2/api';

// ── AUTH STATE ────────────────────────────────────────────────────
let _authUser   = null;   // null = guest, object = logged-in user
let _authReady  = false;  // true once initial check is done
const _authQueue = [];    // callbacks waiting for auth check

async function apiCall(endpoint, options = {}) {
    try {
        const res = await fetch(endpoint, {
            headers: { 'Content-Type': 'application/json', ...options.headers },
            ...options
        });
        return await res.json();
    } catch (err) {
        console.error('API Error:', err);
        return { status: 'error', message: 'Network error' };
    }
}

document.addEventListener('DOMContentLoaded', () => {
    checkLoginStatus();
    updateWishlistBadge();
});

function checkLoginStatus() {
    apiCall(`${API_BASE}/auth.php?action=check`).then(data => {
        if (data.status === 'success' && data.data && data.data.customer_id) {
            _authUser = data.data;
            updateNavbarLoggedIn(_authUser);
        } else {
            _authUser = null;
            // Clear any stale cart/wishlist left from an expired session
            localStorage.removeItem('crochet_blooms_cart');
            localStorage.removeItem('cb_wishlist');
            if (typeof cart !== 'undefined') { cart.cart = []; cart.updateCartDisplay(); }
            updateWishlistBadge();
            updateNavbarLoggedOut();
        }
        _authReady = true;
        _authQueue.forEach(cb => cb(_authUser));
        _authQueue.length = 0;
    });
}

/**
 * Run callback once auth state is known.
 * If auth check already finished, runs immediately.
 */
function whenAuthReady(callback) {
    if (_authReady) callback(_authUser);
    else _authQueue.push(callback);
}

/**
 * Require user to be logged in before running callback.
 * Shows login modal if guest; callback runs after successful login.
 */
function requireAuth(callback) {
    whenAuthReady(user => {
        if (user) callback(user);
        else showLoginModal(callback);
    });
}

function isLoggedIn() { return _authUser !== null; }
function getAuthUser() { return _authUser; }

// ── NAVBAR ───────────────────────────────────────────────────────

function _initials(name) {
    if (!name) return '?';
    return name.trim().split(/\s+/).map(w => w[0]).join('').toUpperCase().slice(0, 2);
}

function updateNavbarLoggedIn(user) {
    const authLink = document.getElementById('authLink');
    if (!authLink) return;
    const li = authLink.closest('li');
    if (!li) return;

    const ini   = _initials(user.customer_name);
    const first = user.customer_name ? user.customer_name.split(' ')[0] : 'User';
    const avatarHTML = user.customer_avatar
        ? `<img src="${user.customer_avatar}" class="nav-avatar nav-avatar-img" alt="avatar">`
        : `<div class="nav-avatar">${ini}</div>`;
    const menuAvatarHTML = user.customer_avatar
        ? `<img src="${user.customer_avatar}" class="npm-avatar npm-avatar-img" alt="avatar">`
        : `<div class="npm-avatar">${ini}</div>`;

    li.innerHTML = `
        <div class="nav-profile-wrap">
            <button class="nav-profile-btn" onclick="toggleProfileMenu(event)">
                ${avatarHTML}
                <span class="nav-display-name">${first}</span>
                <i class="bi bi-chevron-down nav-chevron" id="navChevron"></i>
            </button>
            <div class="nav-profile-menu" id="navProfileMenu">
                <div class="npm-header">
                    ${menuAvatarHTML}
                    <div>
                        <div class="npm-name">${user.customer_name}</div>
                        <div class="npm-sub">${user.customer_email || 'Customer'}</div>
                    </div>
                </div>
                <hr class="npm-divider">
                <a href="/crochet-bloomsv2/profile"  class="npm-item"><i class="bi bi-person-circle"></i> My Profile</a>
                <a href="/crochet-bloomsv2/orders"   class="npm-item"><i class="bi bi-bag"></i> My Orders</a>
                <a href="/crochet-bloomsv2/wishlist"  class="npm-item"><i class="bi bi-heart"></i> My Wishlist</a>
                <hr class="npm-divider">
                <button class="npm-item npm-logout" onclick="logout()">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </div>
        </div>`;

    // Wishlist nav link → works normally when logged in
    const wlLink = document.getElementById('wishlistLink');
    if (wlLink) { wlLink.href = '/crochet-bloomsv2/wishlist'; wlLink.onclick = null; }

    // Home page greeting
    const gName = document.getElementById('greetingName');
    if (gName) gName.textContent = user.customer_name;

    localStorage.setItem('cb_username', user.customer_name);
}

function updateNavbarLoggedOut() {
    const authLink = document.getElementById('authLink');
    if (authLink) {
        authLink.textContent = 'Login';
        authLink.href = '#';
        authLink.onclick = e => { e.preventDefault(); showLoginModal(); };
    }

    // Wishlist link for guests → prompt login
    const wlLink = document.getElementById('wishlistLink');
    if (wlLink) {
        wlLink.href = '#';
        wlLink.onclick = e => { e.preventDefault(); showLoginModal(); };
    }

    const gName = document.getElementById('greetingName');
    if (gName) gName.textContent = 'Guest';

    localStorage.removeItem('cb_username');
}

function toggleProfileMenu(e) {
    e.stopPropagation();
    const menu    = document.getElementById('navProfileMenu');
    const chevron = document.getElementById('navChevron');
    if (!menu) return;

    const open = menu.classList.toggle('open');
    if (chevron) chevron.style.transform = open ? 'rotate(180deg)' : '';

    if (open) {
        const close = ev => {
            const wrap = document.querySelector('.nav-profile-wrap');
            if (!wrap || !wrap.contains(ev.target)) {
                menu.classList.remove('open');
                if (chevron) chevron.style.transform = '';
                document.removeEventListener('click', close);
            }
        };
        document.addEventListener('click', close);
    }
}

// ── LOGIN MODAL ───────────────────────────────────────────────────

function showLoginModal(afterLoginCallback) {
    const old = document.getElementById('authModal');
    if (old) old.remove();

    document.body.insertAdjacentHTML('beforeend', `
    <div class="modal fade" id="authModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <div class="modal-content auth-modal-content">

          <div class="auth-modal-header">
            <div class="auth-brand">
              <i class="bi bi-flower1"></i><span>Crochet Blooms</span>
            </div>
            <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <div class="auth-tab-row">
            <button class="auth-tab-btn active" id="tabBtnLogin"    onclick="switchAuthTab('login')">Sign In</button>
            <button class="auth-tab-btn"         id="tabBtnRegister" onclick="switchAuthTab('register')">Create Account</button>
          </div>

          <div class="auth-body">
            <!-- Sign In -->
            <div id="paneLogin" class="auth-pane active">
              <p class="auth-desc">Welcome back! Sign in to continue shopping.</p>
              <form id="loginForm" autocomplete="on">
                <div class="auth-field">
                  <label>Email Address</label>
                  <div class="auth-input-row">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="you@email.com" required autocomplete="email">
                  </div>
                </div>
                <div class="auth-field">
                  <label>Password</label>
                  <div class="auth-input-row">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                  </div>
                </div>
                <div class="auth-error-msg" id="loginErr"></div>
                <button type="submit" class="auth-btn">Sign In <i class="bi bi-arrow-right-circle-fill"></i></button>
              </form>
              <p class="auth-switch">Don't have an account? <a onclick="switchAuthTab('register')">Create one</a></p>
            </div>

            <!-- Create Account -->
            <div id="paneRegister" class="auth-pane">
              <p class="auth-desc">Join us and start shopping handmade blooms!</p>
              <form id="registerForm" autocomplete="on">
                <div class="auth-field">
                  <label>Full Name</label>
                  <div class="auth-input-row">
                    <i class="bi bi-person"></i>
                    <input type="text" name="name" placeholder="Your full name" required>
                  </div>
                </div>
                <div class="auth-field">
                  <label>Email Address</label>
                  <div class="auth-input-row">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="you@email.com" required autocomplete="email">
                  </div>
                </div>
                <div class="auth-field">
                  <label>Phone Number</label>
                  <div class="auth-input-row">
                    <i class="bi bi-telephone"></i>
                    <input type="tel" name="phone" placeholder="+63 9XX XXX XXXX" required>
                  </div>
                </div>
                <div class="auth-field">
                  <label>Delivery Address</label>
                  <div class="auth-input-row auth-textarea-row">
                    <i class="bi bi-geo-alt"></i>
                    <textarea name="address" placeholder="Street, Barangay, City" rows="2" required></textarea>
                  </div>
                </div>
                <div class="auth-field">
                  <label>Password</label>
                  <div class="auth-input-row">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="Create a password" required autocomplete="new-password">
                  </div>
                </div>
                <div class="auth-error-msg" id="registerErr"></div>
                <button type="submit" class="auth-btn">Create Account <i class="bi bi-arrow-right-circle-fill"></i></button>
              </form>
              <p class="auth-switch">Already have an account? <a onclick="switchAuthTab('login')">Sign in</a></p>
            </div>
          </div>

        </div>
      </div>
    </div>`);

    const el      = document.getElementById('authModal');
    const bsModal = new bootstrap.Modal(el);
    bsModal.show();
    el.addEventListener('hidden.bs.modal', () => el.remove());

    document.getElementById('loginForm').onsubmit    = e => _doLogin(e, bsModal, afterLoginCallback);
    document.getElementById('registerForm').onsubmit = e => _doRegister(e, bsModal, afterLoginCallback);
}

function switchAuthTab(tab) {
    ['Login', 'Register'].forEach(t => {
        const pane = document.getElementById('pane' + t);
        const btn  = document.getElementById('tabBtn' + t);
        const on   = (t.toLowerCase() === tab);
        if (pane) pane.classList.toggle('active', on);
        if (btn)  btn.classList.toggle('active', on);
    });
}

function _doLogin(e, modal, callback) {
    e.preventDefault();
    const fd  = new FormData(e.target);
    const btn = e.target.querySelector('button[type="submit"]');
    const err = document.getElementById('loginErr');

    btn.disabled = true;
    btn.textContent = 'Signing in…';
    err.textContent = '';

    apiCall(`${API_BASE}/auth.php?action=login`, {
        method: 'POST',
        body: JSON.stringify({ email: fd.get('email'), password: fd.get('password') })
    }).then(data => {
        if (data.status === 'success') {
            _authUser = data.data;
            modal.hide();
            updateNavbarLoggedIn(_authUser);
            if (typeof callback === 'function') {
                callback(_authUser);
            } else {
                window.location.href = '/crochet-bloomsv2/';
            }
        } else {
            err.textContent = data.message || 'Invalid email or password.';
            btn.disabled = false;
            btn.innerHTML = 'Sign In <i class="bi bi-arrow-right-circle-fill"></i>';
        }
    });
}

function _doRegister(e, modal, callback) {
    e.preventDefault();
    const fd  = new FormData(e.target);
    const btn = e.target.querySelector('button[type="submit"]');
    const err = document.getElementById('registerErr');

    btn.disabled = true;
    btn.textContent = 'Creating account…';
    err.textContent = '';

    apiCall(`${API_BASE}/auth.php?action=register`, {
        method: 'POST',
        body: JSON.stringify({
            name: fd.get('name'), email: fd.get('email'),
            phone: fd.get('phone'), address: fd.get('address'),
            password: fd.get('password')
        })
    }).then(data => {
        if (data.status === 'success') {
            _authUser = data.data;
            modal.hide();
            updateNavbarLoggedIn(_authUser);
            if (typeof callback === 'function') {
                callback(_authUser);
            } else {
                window.location.href = '/crochet-bloomsv2/';
            }
        } else {
            err.textContent = data.message || 'Registration failed. Please try again.';
            btn.disabled = false;
            btn.innerHTML = 'Create Account <i class="bi bi-arrow-right-circle-fill"></i>';
        }
    });
}

function logout() {
    apiCall(`${API_BASE}/auth.php?action=logout`).then(() => {
        _authUser = null;
        // Clear cart and wishlist from localStorage
        localStorage.removeItem('crochet_blooms_cart');
        localStorage.removeItem('cb_wishlist');
        // Reset cart object and badges
        if (typeof cart !== 'undefined') { cart.cart = []; cart.updateCartDisplay(); }
        updateWishlistBadge();
        updateNavbarLoggedOut();
        // Always redirect home
        window.location.href = '/crochet-bloomsv2/';
    });
}

// ── WISHLIST ──────────────────────────────────────────────────────

const WISHLIST_KEY = 'cb_wishlist';

function getWishlist() {
    try { return JSON.parse(localStorage.getItem(WISHLIST_KEY) || '[]'); }
    catch { return []; }
}

function _saveWishlist(items) {
    localStorage.setItem(WISHLIST_KEY, JSON.stringify(items));
    updateWishlistBadge();
}

function updateWishlistBadge() {
    const count = getWishlist().length;
    document.querySelectorAll('[data-wishlist-count]').forEach(el => {
        el.textContent = count || '';
        el.classList.toggle('active', count > 0);
    });
}

function isInWishlist(productId) {
    return getWishlist().some(i => i.product_id == productId);
}

/**
 * Toggle wishlist for a product. Requires auth.
 * All .heart-btn[data-product-id] elements on the page are updated visually.
 */
function toggleWishlist(productId, productName, price, imageUrl) {
    requireAuth(() => {
        const wishlist = getWishlist();
        const idx      = wishlist.findIndex(i => i.product_id == productId);
        const adding   = idx === -1;

        if (adding) {
            wishlist.push({ product_id: productId, product_name: productName, price: parseFloat(price), image: imageUrl || '' });
        } else {
            wishlist.splice(idx, 1);
        }
        _saveWishlist(wishlist);

        // Update ALL heart buttons for this product on the page
        document.querySelectorAll(`.heart-btn[data-product-id="${productId}"]`).forEach(b => {
            b.classList.toggle('liked', adding);
            const icon = b.querySelector('i');
            if (icon) icon.className = adding ? 'bi bi-heart-fill' : 'bi bi-heart';
        });

        if (typeof cart !== 'undefined') {
            cart.showNotification(
                adding ? `${productName} added to wishlist!` : `${productName} removed from wishlist`,
                adding ? 'success' : 'info'
            );
        }
    });
}

/** Sync heart button visual states with localStorage on page load */
function initHeartButtons() {
    document.querySelectorAll('.heart-btn[data-product-id]').forEach(btn => {
        if (isInWishlist(btn.dataset.productId)) {
            btn.classList.add('liked');
            const icon = btn.querySelector('i');
            if (icon) icon.className = 'bi bi-heart-fill';
        }
    });
}

document.addEventListener('DOMContentLoaded', initHeartButtons);
