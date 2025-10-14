<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>AgriConnect — Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet" />
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
        min-height: 100vh;
      }

      /* Header */
      .navbar {
        background: rgba(15, 12, 41, 0.9);
        backdrop-filter: blur(20px);
        padding: 1.2rem 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
        border-bottom: 2px solid transparent;
        border-image: linear-gradient(90deg, #f093fb, #f5576c, #4facfe, #00f2fe) 1;
        animation: slideDown 0.5s ease-out;
      }

      @keyframes slideDown {
        from { transform: translateY(-100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
      }

      .brand {
        display: flex;
        align-items: center;
        gap: 12px;
      }

      .logo {
        font-size: 2.2rem;
        text-decoration: none;
        transition: transform 0.3s;
        filter: drop-shadow(0 0 10px rgba(245, 87, 108, 0.5));
      }

      .logo:hover {
        transform: rotate(20deg) scale(1.15);
      }

      .name {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #f093fb, #f5576c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-decoration: none;
      }

      .nav-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
      }

      .welcome {
        color: #f093fb;
        font-weight: 700;
        padding: 0 12px;
        font-size: 1.05rem;
      }

      /* Main Panel */
      .panel {
        padding: 40px 5%;
        animation: fadeIn 0.6s ease-out;
      }

      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .tab {
        display: none;
      }

      .tab.active {
        display: block;
        animation: tabFadeIn 0.4s ease-out;
      }

      @keyframes tabFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .panel-title {
        font-size: 2.8rem;
        font-weight: 900;
        background: linear-gradient(135deg, #f093fb, #f5576c, #4facfe);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 40px;
        text-align: center;
      }

      /* Buttons */
      .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
      }

      .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        transition: left 0.5s;
      }

      .btn:hover::before {
        left: 100%;
      }

      .btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
      }

      .btn.active {
        background: linear-gradient(135deg, #f093fb, #f5576c);
        box-shadow: 0 6px 25px rgba(240, 147, 251, 0.5);
      }

      .btn-accent {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        color: white;
        box-shadow: 0 6px 25px rgba(79, 172, 254, 0.5);
      }

      .btn-accent:hover {
        box-shadow: 0 8px 30px rgba(79, 172, 254, 0.7);
        transform: translateY(-3px);
      }

      .btn-ghost {
        background: transparent;
        border: 2px solid rgba(240, 147, 251, 0.5);
      }

      .btn-ghost:hover {
        background: rgba(240, 147, 251, 0.2);
        border-color: #f093fb;
        box-shadow: 0 0 20px rgba(240, 147, 251, 0.4);
      }

      .btn-delete {
        background: linear-gradient(135deg, #f5576c, #ff6b9d);
        color: white;
        padding: 8px 16px;
        font-size: 0.9rem;
      }

      .btn-delete:hover {
        box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
      }

      /* Grid Layout */
      .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 30px;
      }

      /* Cards */
      .card {
        background: rgba(15, 12, 41, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        transition: all 0.4s ease;
        animation: cardSlideIn 0.5s ease-out;
        border: 3px solid transparent;
        background-clip: padding-box;
        position: relative;
      }

      .card::before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        background: linear-gradient(135deg, #f093fb, #f5576c, #4facfe, #00f2fe);
        border-radius: 25px;
        z-index: -1;
        opacity: 0.6;
        animation: gradientRotate 4s linear infinite;
      }

      @keyframes gradientRotate {
        0% { filter: hue-rotate(0deg); }
        100% { filter: hue-rotate(360deg); }
      }

      @keyframes cardSlideIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(240, 147, 251, 0.4);
      }

      .card-title {
        background: linear-gradient(135deg, #f093fb, #f5576c);
        color: white;
        padding: 25px 30px;
        font-size: 1.5rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 12px;
      }

      .card-icon {
        font-size: 2rem;
        filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
      }

      .card-body {
        padding: 30px;
      }

      /* Form Styles */
      form label {
        display: block;
        margin-bottom: 20px;
      }

      form label span {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
        color: #f093fb;
        font-size: 1.05rem;
      }

      form input, form textarea {
        width: 100%;
        padding: 14px;
        border: 2px solid rgba(240, 147, 251, 0.3);
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
        background: rgba(255, 255, 255, 0.05);
        color: white;
      }

      form input::placeholder {
        color: rgba(255, 255, 255, 0.4);
      }

      form input:focus, form textarea:focus {
        outline: none;
        border-color: #f093fb;
        box-shadow: 0 0 20px rgba(240, 147, 251, 0.3);
        background: rgba(255, 255, 255, 0.1);
      }

      .form-note {
        margin-top: 15px;
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.6);
        text-align: center;
      }

      .row-gap {
        margin-top: 25px;
      }

      /* Products Grid */
      .products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
      }

      .product-card {
        background: rgba(15, 12, 41, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        transition: all 0.4s ease;
        animation: productFadeIn 0.5s ease-out;
        border: 2px solid transparent;
        background-clip: padding-box;
        position: relative;
      }

      .product-card::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(135deg, #f093fb, #f5576c, #4facfe, #00f2fe);
        border-radius: 20px;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.4s;
      }

      .product-card:hover::before {
        opacity: 1;
        animation: gradientRotate 3s linear infinite;
      }

      @keyframes productFadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
      }

      .product-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(240, 147, 251, 0.5);
      }

      /* Product Image Container */
      .product-image-container {
        width: 100%;
        height: 220px;
        background: linear-gradient(135deg, #f093fb, #f5576c);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .product-image-container:before {
        content: "No Image Available";
        color: white;
        font-weight: 600;
        font-size: 14px;
        text-align: center;
        z-index: 1;
      }

      .product-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 2;
      }

      .product-info {
        padding: 25px;
      }

      .product-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 10px;
      }

      .product-description {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 15px;
        line-height: 1.5;
      }

      .product-price {
        font-size: 1.8rem;
        font-weight: 900;
        background: linear-gradient(135deg, #f093fb, #f5576c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 12px;
      }

      .product-quantity {
        font-size: 1rem;
        color: #4facfe;
        font-weight: 600;
        margin-bottom: 15px;
      }

      .farmer-name {
        color: #4facfe;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 0.95rem;
      }

      .product-actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
      }

      .product-actions .btn {
        flex: 1;
        text-align: center;
        padding: 12px;
        font-size: 0.95rem;
      }

      /* Modal */
      .modal {
        border: none;
        border-radius: 25px;
        padding: 0;
        max-width: 480px;
        width: 90%;
        background: transparent;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.7);
      }

      .modal::backdrop {
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(10px);
      }

      .modal-content {
        background: linear-gradient(135deg, #0f0c29, #302b63);
        padding: 50px;
        border-radius: 25px;
        color: white;
        border: 3px solid transparent;
        background-clip: padding-box;
        position: relative;
      }

      .modal-content::before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        background: linear-gradient(135deg, #f093fb, #f5576c, #4facfe, #00f2fe);
        border-radius: 25px;
        z-index: -1;
        animation: gradientRotate 4s linear infinite;
      }

      .modal-content h3 {
        font-size: 2.2rem;
        margin-bottom: 35px;
        text-align: center;
        background: linear-gradient(135deg, #f093fb, #f5576c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
      }

      .modal-content label {
        display: block;
        margin-bottom: 20px;
      }

      .modal-content label span {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
      }

      .modal-content input {
        width: 100%;
        padding: 16px;
        border: 2px solid rgba(240, 147, 251, 0.3);
        border-radius: 12px;
        font-size: 1.05rem;
        background: rgba(255, 255, 255, 0.05);
        color: white;
        transition: all 0.3s;
      }

      .modal-content input::placeholder {
        color: rgba(255, 255, 255, 0.4);
      }

      .modal-content input:focus {
        outline: none;
        border-color: #f093fb;
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 20px rgba(240, 147, 251, 0.3);
      }

      .modal .row-gap {
        display: flex;
        gap: 15px;
        margin-top: 35px;
      }

      .modal .row-gap button {
        flex: 1;
      }

      .modal .form-note {
        text-align: center;
        margin-top: 25px;
        opacity: 0.9;
        color: white;
      }

      .modal .form-note a {
        color: #4facfe;
        font-weight: 700;
        text-decoration: none;
        border-bottom: 2px solid transparent;
        transition: border-color 0.3s;
      }

      .modal .form-note a:hover {
        border-bottom-color: #4facfe;
      }

      .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.1rem;
      }

      @media (max-width: 768px) {
        .nav-actions {
          gap: 6px;
        }
        .btn {
          padding: 10px 16px;
          font-size: 0.9rem;
        }
        .panel-title {
          font-size: 2.2rem;
        }
        .grid {
          grid-template-columns: 1fr;
        }
        .products {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>
  <body data-page="app">
    <header class="navbar">
      <div class="brand">
        <a href="index.php" class="logo" style="text-decoration:none">🌾</a>
        <a href="index.php" class="name" style="text-decoration:none;color:inherit">AgriConnect</a>
      </div>
      <nav class="nav-actions">
       
        <a class="btn active" data-tab="marketplace" href="#marketplace">Marketplace</a>
        <a class="btn" data-tab="farmerupload" href="#farmerupload">Upload</a>
        <a class="btn" data-tab="notifications" href="#notifications">Notifications</a>
        <?php if (isset($_SESSION['user'])): ?>
          <span class="welcome">Hi, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</span>
          <button id="logoutBtn" class="btn btn-ghost" title="Logout">Logout</button>
        <?php else: ?>
          <button id="openLogin" class="btn" title="Login">Login</button>
          <button id="openRegister" class="btn btn-accent" title="Register">Register</button>
        <?php endif; ?>
      </nav>
    </header>

    <main class="panel">
      <section id="marketplace" class="tab active">
        <h2 class="panel-title">🌾 Marketplace Listings</h2>
        <div id="marketGrid" class="products">
          <div class="empty-state">Loading products...</div>
        </div>
      </section>

      <section id="farmerupload" class="tab">
        <h2 class="panel-title">📤 Upload Your Products</h2>
        <div class="grid">
          <div class="card">
            <div class="card-title"><span class="card-icon">📤</span>Upload Crop</div>
            <div class="card-body">
              <form id="uploadForm" enctype="multipart/form-data">
                <label>
                  <span>Product Title</span>
                  <input name="title" required placeholder="e.g., Organic Tomatoes" />
                </label>
                <label>
                  <span>Description</span>
                  <input name="description" placeholder="Fresh and ripe" />
                </label>
                <label>
                  <span>Price</span>
                  <input name="price" type="number" step="0.01" min="0" required placeholder="10.00" />
                </label>
                <label>
                  <span>Currency</span>
                  <input name="currency" maxlength="3" value="USD" />
                </label>
                <label>
                  <span>Quantity Available</span>
                  <input name="quantity" type="number" min="1" value="1" required placeholder="Enter quantity" />
                </label>
                <label>
                  <span>WhatsApp Number (with country code)</span>
                  <input name="whatsapp" required placeholder="+11234567890" />
                </label>
                <label>
                  <span>Product Image</span>
                  <input name="image" type="file" accept="image/*" />
                </label>
                <div class="row-gap"><button class="btn btn-accent" type="submit">Upload Product</button></div>
                <p class="form-note">Only available when logged in.</p>
              </form>
            </div>
          </div>
          <div class="card">
            <div class="card-title"><span class="card-icon">🗂️</span>Your Products</div>
            <div class="card-body">
              <div id="myGrid" class="products">
                <div class="empty-state">Loading your products...</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="notifications" class="tab">
        <h2 class="panel-title">🔔 Notifications</h2>
        <div class="grid">
          <div class="card">
            <div class="card-title"><span class="card-icon">🔔</span>Recent Updates</div>
            <div class="card-body">
              <p style="color: rgba(255,255,255,0.7);">No notifications yet.</p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Login Modal -->
    <dialog id="loginModal" class="modal">
      <form id="loginForm" method="dialog" class="modal-content">
        <h3>🌾 Welcome Back</h3>
        <label>
          <span>Email</span>
          <input name="email" type="email" required placeholder="you@example.com" />
        </label>
        <label>
          <span>Password</span>
          <input name="password" type="password" required placeholder="••••••••" />
        </label>
        <div class="row-gap">
          <button type="submit" class="btn btn-accent">Login</button>
          <button type="button" class="btn btn-ghost" data-close>Cancel</button>
        </div>
        <p class="form-note">No account? <a href="#" data-switch="register">Create one</a>.</p>
      </form>
    </dialog>

    <!-- Register Modal -->
    <dialog id="registerModal" class="modal">
      <form id="registerForm" method="dialog" class="modal-content">
        <h3>🌱 Join AgriConnect</h3>
        <label>
          <span>Name</span>
          <input name="name" type="text" required placeholder="Jane Farmer" />
        </label>
        <label>
          <span>Email</span>
          <input name="email" type="email" required placeholder="you@example.com" />
        </label>
        <label>
          <span>Password</span>
          <input name="password" type="password" required minlength="8" placeholder="At least 8 characters" />
        </label>
        <div class="row-gap">
          <button type="submit" class="btn btn-accent">Register</button>
          <button type="button" class="btn btn-ghost" data-close>Cancel</button>
        </div>
        <p class="form-note">Have an account? <a href="#" data-switch="login">Sign in</a>.</p>
      </form>
    </dialog>

    <script>
      // Tab navigation
      const tabs = document.querySelectorAll('[data-tab]');
      const tabContents = document.querySelectorAll('.tab');

      tabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
          e.preventDefault();
          const targetTab = tab.dataset.tab;

          tabs.forEach(t => t.classList.remove('active'));
          tab.classList.add('active');

          tabContents.forEach(content => {
            content.classList.remove('active');
            if (content.id === targetTab) {
              content.classList.add('active');
            }
          });
        });
      });

      // Modal functionality
      const loginModal = document.getElementById('loginModal');
      const registerModal = document.getElementById('registerModal');
      const openLoginBtns = document.querySelectorAll('#openLogin');
      const openRegisterBtns = document.querySelectorAll('#openRegister');
      
      openLoginBtns.forEach(btn => {
        btn.addEventListener('click', () => loginModal.showModal());
      });
      
      openRegisterBtns.forEach(btn => {
        btn.addEventListener('click', () => registerModal.showModal());
      });

      // Close buttons
      document.querySelectorAll('[data-close]').forEach(btn => {
        btn.addEventListener('click', () => {
          loginModal.close();
          registerModal.close();
        });
      });

      // Switch between modals
      document.querySelectorAll('[data-switch]').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          const target = e.target.dataset.switch;
          if (target === 'register') {
            loginModal.close();
            registerModal.showModal();
          } else {
            registerModal.close();
            loginModal.showModal();
          }
        });
      });

      // Login form submission
      document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        try {
          const response = await fetch('api/login.php', {
            method: 'POST',
            body: formData
          });
          
          const data = await response.json();
          
          if (data.success) {
            alert('Login successful!');
            window.location.reload();
          } else {
            alert(data.message || 'Login failed. Please try again.');
          }
        } catch (error) {
          alert('An error occurred. Please try again.');
          console.error(error);
        }
      });

      // Register form submission
      document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        try {
          const response = await fetch('api/register.php', {
            method: 'POST',
            body: formData
          });
          
          const data = await response.json();
          
          if (data.success) {
            alert('Registration successful! Please login.');
            registerModal.close();
            loginModal.showModal();
            e.target.reset();
          } else {
            alert(data.message || 'Registration failed. Please try again.');
          }
        } catch (error) {
          alert('An error occurred. Please try again.');
          console.error(error);
        }
      });

      // Logout functionality
      const logoutBtn = document.getElementById('logoutBtn');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', async () => {
          try {
            const response = await fetch('api/logout.php', {
              method: 'POST'
            });
            
            const data = await response.json();
            
            if (data.success) {
              window.location.href = 'index.php';
            }
          } catch (error) {
            console.error(error);
            window.location.href = 'index.php';
          }
        });
      }

      // Load user's products (only current user's products)
      async function loadMyProducts() {
        try {
          const response = await fetch('api/get_my_products.php');
          const data = await response.json();
          
          const myGrid = document.getElementById('myGrid');
          
          if (data.success && data.products.length > 0) {
            myGrid.innerHTML = data.products.map(product => `
              <div class="product-card">
                <div class="product-image-container">
                  ${product.image ? `<img src="${product.image}" alt="${product.title}">` : ''}
                </div>
                <div class="product-info">
                  <h3 class="product-title">${product.title}</h3>
                  <p class="product-description">${product.description || 'No description'}</p>
                  <p class="product-quantity">📦 Available: ${product.quantity}</p>
                  <div class="product-price">${product.currency} ${product.price}</div>
                  <div class="product-actions">
                    <button class="btn btn-delete" onclick="deleteProduct(${product.id})">🗑️ Delete</button>
                  </div>
                </div>
              </div>
            `).join('');
          } else {
            myGrid.innerHTML = '<div class="empty-state">You haven\'t uploaded any products yet</div>';
          }
        } catch (error) {
          console.error('Error loading my products:', error);
          document.getElementById('myGrid').innerHTML = '<div class="empty-state">Please login to see your products</div>';
        }
      }

      // Load all products for marketplace (from all farmers)
      async function loadMarketplace() {
        try {
          const response = await fetch('api/get_products.php');
          const data = await response.json();
          
          const marketGrid = document.getElementById('marketGrid');
          
          if (data.success && data.products.length > 0) {
            marketGrid.innerHTML = data.products.map(product => `
              <div class="product-card">
                <div class="product-image-container">
                  ${product.image ? `<img src="${product.image}" alt="${product.title}">` : ''}
                </div>
                <div class="product-info">
                  <h3 class="product-title">${product.title}</h3>
                  <p class="product-description">${product.description || 'No description'}</p>
                  <p class="product-quantity">📦 Available: ${product.quantity}</p>
                  <div class="product-price">${product.currency} ${product.price}</div>
                  ${product.farmer_name ? `<p class="farmer-name">👨‍🌾 Farmer: ${product.farmer_name}</p>` : ''}
                  <div class="product-actions">
                    <a href="https://wa.me/${product.whatsapp}" target="_blank" class="btn btn-accent">💬 Contact Farmer</a>
                  </div>
                </div>
              </div>
            `).join('');
          } else {
            marketGrid.innerHTML = '<div class="empty-state">No products available yet. Be the first to list!</div>';
          }
        } catch (error) {
          console.error('Error loading marketplace:', error);
          document.getElementById('marketGrid').innerHTML = '<div class="empty-state">Error loading products</div>';
        }
      }

      // Delete product
      async function deleteProduct(productId) {
        if (!confirm('Are you sure you want to delete this product?')) {
          return;
        }

        try {
          const response = await fetch('api/delete_product.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: productId })
          });
          
          const data = await response.json();
          
          if (data.success) {
            alert('Product deleted successfully!');
            loadMyProducts();
            loadMarketplace();
          } else {
            alert(data.message || 'Failed to delete product');
          }
        } catch (error) {
          alert('An error occurred. Please try again.');
          console.error(error);
        }
      }

      // Upload form submission
      document.getElementById('uploadForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        
        try {
          const response = await fetch('api/upload_product.php', {
            method: 'POST',
            body: formData
          });
          
          const data = await response.json();
          
          if (data.success) {
            alert('Product uploaded successfully!');
            e.target.reset();
            loadMyProducts();
            loadMarketplace();
          } else {
            alert(data.message || 'Upload failed. Please try again.');
          }
        } catch (error) {
          alert('An error occurred. Please try again.');
          console.error(error);
        }
      });

      // Load products on page load
      loadMarketplace();
      loadMyProducts();
    </script>
  </body>
</html>