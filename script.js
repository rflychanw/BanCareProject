/* =====================================
   JAVASCRIPT UNTUK INTERAKTIVITAS
   ===================================== */

// ===== Shopping Cart Management =====
let cart = JSON.parse(localStorage.getItem('banCareCart')) || [];

function updateCartCount() {
    const cartCount = cart.reduce((total, item) => total + item.quantity, 0);
    document.getElementById('cartCount').textContent = cartCount;
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

function addToCart() {
    const addButtons = document.querySelectorAll('.add-to-cart');
    
    addButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Check if user is logged in by looking for userDropdown element
            const isLoggedIn = document.getElementById('userDropdown') !== null;
            if (!isLoggedIn) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Login Diperlukan',
                    text: 'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang!',
                    confirmButtonColor: '#0052CC',
                    confirmButtonText: 'Login Sekarang'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'login.php';
                    }
                });
                return;
            }
            
            const productCard = this.closest('.product-card');
            const productId = productCard.dataset.id;
            const productName = productCard.dataset.name;
            const productPrice = parseInt(productCard.dataset.price);
            const quantity = parseInt(productCard.querySelector('.qty-input').value);
            
            // Check if product already in cart
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    quantity: quantity
                });
            }
            
            // Save to localStorage
            localStorage.setItem('banCareCart', JSON.stringify(cart));
            
            // Update UI
            updateCartCount();
            updateCartDisplay();
            
            // Show success message with SweetAlert2
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: `${productName} telah ditambahkan ke keranjang!`,
                timer: 2000,
                showConfirmButton: true,
                confirmButtonColor: '#0052CC',
                confirmButtonText: 'Lihat Keranjang'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Open cart offcanvas
                    const cartOffcanvas = new bootstrap.Offcanvas(document.getElementById('cartOffcanvas'));
                    cartOffcanvas.show();
                }
            });
            
            // Reset quantity input
            productCard.querySelector('.qty-input').value = 1;
        });
    });
}

function updateCartDisplay() {
    const cartItemsDiv = document.getElementById('cartItems');
    const checkoutBtn = document.getElementById('checkoutBtn');
    
    if (cart.length === 0) {
        cartItemsDiv.innerHTML = `
            <div class="empty-cart-message text-center p-4">
                <i class="fas fa-shopping-cart" style="font-size: 48px; color: #ccc;"></i>
                <p class="text-muted mt-3">Keranjang Anda kosong</p>
            </div>
        `;
        checkoutBtn.disabled = true;
        document.getElementById('cartTotal').textContent = 'Rp 0';
        return;
    }
    
    checkoutBtn.disabled = false;
    let cartHTML = '<div class="list-group list-group-flush">';
    let total = 0;
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        cartHTML += `
            <div class="list-group-item border-bottom p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-0">${item.name}</h6>
                    <button class="btn btn-sm btn-danger" onclick="removeFromCart('${item.id}')">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
                <p class="mb-2 text-muted">${formatCurrency(item.price)} x ${item.quantity}</p>
                <div class="d-flex gap-2 align-items-center">
                    <button class="btn btn-sm btn-outline-secondary" onclick="decreaseQuantity('${item.id}')">-</button>
                    <span class="qty-display">${item.quantity}</span>
                    <button class="btn btn-sm btn-outline-secondary" onclick="increaseQuantity('${item.id}')">+</button>
                    <strong class="ms-auto">${formatCurrency(itemTotal)}</strong>
                </div>
            </div>
        `;
    });
    
    cartHTML += '</div>';
    cartItemsDiv.innerHTML = cartHTML;
    document.getElementById('cartTotal').textContent = formatCurrency(total);
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('banCareCart', JSON.stringify(cart));
    updateCartCount();
    updateCartDisplay();
}

function increaseQuantity(productId) {
    const item = cart.find(item => item.id === productId);
    if (item) {
        item.quantity++;
        localStorage.setItem('banCareCart', JSON.stringify(cart));
        updateCartCount();
        updateCartDisplay();
    }
}

function decreaseQuantity(productId) {
    const item = cart.find(item => item.id === productId);
    if (item && item.quantity > 1) {
        item.quantity--;
        localStorage.setItem('banCareCart', JSON.stringify(cart));
        updateCartCount();
        updateCartDisplay();
    }
}

function checkout() {
    if (cart.length === 0) {
        alert('Keranjang Anda kosong!');
        return;
    }
    
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let cartSummary = 'Pesanan Anda:\n\n';
    
    cart.forEach(item => {
        cartSummary += `${item.name} (${item.quantity}x) - ${formatCurrency(item.price * item.quantity)}\n`;
    });
    
    cartSummary += `\nTotal: ${formatCurrency(total)}\n\nTerima kasih atas pembelian Anda!\nHubungi kami untuk proses pembayaran.`;
    
    alert(cartSummary);
    
    // Clear cart after checkout
    cart = [];
    localStorage.setItem('banCareCart', JSON.stringify(cart));
    updateCartCount();
    updateCartDisplay();
}

// ===== Filter Produk =====
function filterProducts(category) {
    const products = document.querySelectorAll('.product-card');
    const buttons = document.querySelectorAll('.filter-btn');

    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    // Filter products
    products.forEach(product => {
        if (category === 'semua') {
            product.style.display = 'block';
        } else {
            if (product.getAttribute('data-category') === category) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        }
    });
}

// ===== Bootstrap Navbar Collapse on Link Click =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart
    updateCartCount();
    updateCartDisplay();
    
    // Add to cart buttons
    addToCart();
    
    // Checkout button
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', checkout);
    }
    
    const navLinks = document.querySelectorAll('.navbar-collapse .nav-link');
    const dropdownItems = document.querySelectorAll('.dropdown-menu .dropdown-item');
    const navbarToggle = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    // Close navbar on nav link click (for mobile)
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                navbarToggle.click();
            }
        });
    });

    // Close navbar on dropdown item click (for mobile)
    dropdownItems.forEach(item => {
        item.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                // Check if it's not the cart link (cart should keep sidebar open)
                if (!this.hasAttribute('data-bs-toggle') || this.getAttribute('data-bs-toggle') !== 'offcanvas') {
                    navbarToggle.click();
                }
            }
        });
    });
});

// ===== Form Booking =====
document.addEventListener('DOMContentLoaded', function() {
    const bookingForm = document.querySelector('.booking-form');

    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const service = document.getElementById('service').value;
            const vehicle = document.getElementById('vehicle').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;

            if (name && phone && service && vehicle && date && time) {
                alert(`Terima kasih ${name}! Pemesanan Anda telah diterima.\n\nLayanan: ${service}\nTanggal: ${date}\nWaktu: ${time}\n\nKami akan menghubungi Anda di ${phone} untuk konfirmasi.`);
                bookingForm.reset();
            } else {
                alert('Mohon lengkapi semua field!');
            }
        });
    }
});

// ===== Smooth Scrolling untuk Links =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

console.log('Website BanCare dengan Bootstrap dan Shopping Cart siap!');
