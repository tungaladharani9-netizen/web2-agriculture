<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>AgriConnect — Connecting Farmers to Markets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet" />
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #1a1c2e 0%, #2d1b4e 50%, #1a1c2e 100%);
        min-height: 100vh;
        overflow-x: hidden;
        position: relative;
      }

      /* Animated background with floating veggies and fruits */
      .floating-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 0;
        pointer-events: none;
      }

      .floating-item {
        position: absolute;
        font-size: 3rem;
        opacity: 0.15;
        animation: floatAround 20s infinite ease-in-out;
      }

      @keyframes floatAround {
        0%, 100% { 
          transform: translate(0, 0) rotate(0deg);
        }
        25% { 
          transform: translate(100px, -100px) rotate(90deg);
        }
        50% { 
          transform: translate(200px, 50px) rotate(180deg);
        }
        75% { 
          transform: translate(-50px, 100px) rotate(270deg);
        }
      }

      .floating-item:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
      .floating-item:nth-child(2) { top: 20%; left: 80%; animation-delay: 2s; font-size: 2.5rem; }
      .floating-item:nth-child(3) { top: 40%; left: 20%; animation-delay: 4s; font-size: 3.5rem; }
      .floating-item:nth-child(4) { top: 60%; left: 70%; animation-delay: 1s; font-size: 2rem; }
      .floating-item:nth-child(5) { top: 70%; left: 15%; animation-delay: 3s; font-size: 3rem; }
      .floating-item:nth-child(6) { top: 30%; left: 90%; animation-delay: 5s; font-size: 2.8rem; }
      .floating-item:nth-child(7) { top: 80%; left: 50%; animation-delay: 2.5s; font-size: 2.3rem; }
      .floating-item:nth-child(8) { top: 15%; left: 50%; animation-delay: 4.5s; font-size: 3.2rem; }
      .floating-item:nth-child(9) { top: 50%; left: 5%; animation-delay: 1.5s; font-size: 2.6rem; }
      .floating-item:nth-child(10) { top: 90%; left: 85%; animation-delay: 3.5s; font-size: 2.9rem; }

      /* Header */
      .navbar {
        background: rgba(26, 28, 46, 0.8);
        backdrop-filter: blur(20px);
        padding: 1.2rem 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
        border-bottom: 2px solid transparent;
        border-image: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96e6a1) 1;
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
        transition: transform 0.3s;
        filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.3));
      }

      .logo:hover {
        transform: rotate(20deg) scale(1.15);
      }

      .brand-name {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-decoration: none;
        letter-spacing: -0.5px;
      }

      .nav-actions {
        display: flex;
        gap: 12px;
        align-items: center;
      }

      .welcome {
        color: #4ecdc4;
        font-weight: 600;
        padding: 0 12px;
      }

      /* Hero Section */
      .hero {
        position: relative;
        padding: 120px 5% 100px;
        text-align: center;
        color: white;
        z-index: 1;
        animation: fadeIn 1s ease-out;
      }

      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .hero h1 {
        font-size: 4.5rem;
        font-weight: 900;
        margin-bottom: 25px;
        background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1, #96e6a1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: slideUp 0.8s ease-out 0.2s both;
        text-shadow: 0 0 30px rgba(78, 205, 196, 0.3);
      }

      @keyframes slideUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .hero p {
        font-size: 1.5rem;
        margin-bottom: 50px;
        opacity: 0.9;
        color: #b8b9c7;
        animation: slideUp 0.8s ease-out 0.4s both;
      }

      .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        animation: slideUp 0.8s ease-out 0.6s both;
      }

      /* Features Section */
      .features {
        position: relative;
        padding: 100px 5%;
        z-index: 1;
      }

      .section-title {
        text-align: center;
        font-size: 3.5rem;
        font-weight: 900;
        background: linear-gradient(135deg, #ff6b6b, #4ecdc4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 80px;
        animation: slideUp 0.8s ease-out;
      }

      .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 40px;
        max-width: 1400px;
        margin: 0 auto;
      }

      .feature-card {
        background: rgba(26, 28, 46, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 45px;
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        animation: cardFadeIn 0.6s ease-out both;
        border: 3px solid transparent;
        background-clip: padding-box;
      }

      .feature-card::before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1, #96e6a1);
        border-radius: 25px;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.5s;
      }

      .feature-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1, #96e6a1);
        opacity: 0;
        transition: opacity 0.5s;
        z-index: 0;
        border-radius: 25px;
      }

      .feature-card:hover::before {
        opacity: 1;
        animation: gradientRotate 3s linear infinite;
      }

      .feature-card:hover::after {
        opacity: 0.1;
      }

      @keyframes gradientRotate {
        0% { filter: hue-rotate(0deg); }
        100% { filter: hue-rotate(360deg); }
      }

      .feature-card:hover {
        transform: translateY(-15px) scale(1.03);
        box-shadow: 0 25px 60px rgba(78, 205, 196, 0.4);
      }

      .feature-card:hover .card-content {
        color: white;
      }

      .feature-card:nth-child(1) { animation-delay: 0.1s; }
      .feature-card:nth-child(2) { animation-delay: 0.2s; }
      .feature-card:nth-child(3) { animation-delay: 0.3s; }
      .feature-card:nth-child(4) { animation-delay: 0.4s; }
      .feature-card:nth-child(5) { animation-delay: 0.5s; }
      .feature-card:nth-child(6) { animation-delay: 0.6s; }

      @keyframes cardFadeIn {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .card-content {
        position: relative;
        z-index: 1;
        transition: color 0.5s;
      }

      .card-icon {
        font-size: 4rem;
        margin-bottom: 25px;
        display: block;
        animation: bounce 2s infinite;
        filter: drop-shadow(0 0 15px rgba(78, 205, 196, 0.5));
      }

      @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
      }

      .card-title {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 18px;
        color: #fff;
      }

      .card-description {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #b8b9c7;
      }

      .feature-card:hover .card-description {
        color: rgba(255, 255, 255, 0.95);
      }

      /* Button Styles */
      .btn {
        padding: 16px 36px;
        border: none;
        border-radius: 15px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.4s ease;
        text-decoration: none;
        display: inline-block;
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

      .btn-primary {
        background: linear-gradient(135deg, #4ecdc4, #45b7d1);
        color: white;
        box-shadow: 0 6px 25px rgba(78, 205, 196, 0.5);
      }

      .btn-primary:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 35px rgba(78, 205, 196, 0.7);
      }

      .btn-secondary {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 3px solid #4ecdc4;
        backdrop-filter: blur(10px);
      }

      .btn-secondary:hover {
        background: #4ecdc4;
        color: white;
        transform: translateY(-4px);
        box-shadow: 0 10px 35px rgba(78, 205, 196, 0.5);
      }

      .btn-ghost {
        background: transparent;
        color: white;
        border: 2px solid rgba(78, 205, 196, 0.5);
      }

      .btn-ghost:hover {
        background: rgba(78, 205, 196, 0.2);
        border-color: #4ecdc4;
        box-shadow: 0 0 20px rgba(78, 205, 196, 0.4);
      }

      /* Modal Styles */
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
        background: linear-gradient(135deg, #1a1c2e, #2d1b4e);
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
        background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1, #96e6a1);
        border-radius: 25px;
        z-index: -1;
        animation: gradientRotate 4s linear infinite;
      }

      .modal-content h3 {
        font-size: 2.2rem;
        margin-bottom: 35px;
        text-align: center;
        background: linear-gradient(135deg, #ff6b6b, #4ecdc4);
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
        border: 2px solid rgba(78, 205, 196, 0.3);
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
        border-color: #4ecdc4;
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 20px rgba(78, 205, 196, 0.3);
      }

      .row-gap {
        display: flex;
        gap: 15px;
        margin-top: 35px;
      }

      .row-gap button {
        flex: 1;
      }

      .form-note {
        text-align: center;
        margin-top: 25px;
        opacity: 0.9;
      }

      .form-note a {
        color: #4ecdc4;
        font-weight: 700;
        text-decoration: none;
        border-bottom: 2px solid transparent;
        transition: border-color 0.3s;
      }

      .form-note a:hover {
        border-bottom-color: #4ecdc4;
      }

      /* Footer */
      .footer {
        background: rgba(0, 0, 0, 0.4);
        padding: 50px 5%;
        text-align: center;
        color: white;
        margin-top: 100px;
        border-top: 2px solid transparent;
        border-image: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96e6a1) 1;
      }

      .footer p {
        opacity: 0.9;
        font-size: 1.1rem;
      }

      @media (max-width: 768px) {
        .hero h1 { font-size: 2.8rem; }
        .hero p { font-size: 1.2rem; }
        .section-title { font-size: 2.5rem; }
        .cta-buttons { flex-direction: column; width: 100%; }
        .cta-buttons .btn { width: 100%; }
        .cards-grid { grid-template-columns: 1fr; }
      }
    </style>
  </head>
  <body>
    <!-- Animated Background with Floating Veggies and Fruits -->
    <div class="floating-bg">
      <div class="floating-item">🍅</div>
      <div class="floating-item">🥕</div>
      <div class="floating-item">🌽</div>
      <div class="floating-item">🍓</div>
      <div class="floating-item">🥔</div>
      <div class="floating-item">🍎</div>
      <div class="floating-item">🥬</div>
      <div class="floating-item">🍊</div>
      <div class="floating-item">🥦</div>
      <div class="floating-item">🍇</div>
    </div>

    <!-- Header -->
    <header class="navbar">
      <div class="brand">
        <span class="logo">🌾</span>
        <a href="index.php" class="brand-name">AgriConnect</a>
      </div>
      <nav class="nav-actions">
        <?php if (isset($_SESSION['user'])): ?>
          <span class="welcome">Hi, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</span>
          <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
          <button id="logoutBtn" class="btn btn-ghost">Logout</button>
        <?php else: ?>
          <button id="openLogin" class="btn btn-ghost">Login</button>
          <button id="openRegister" class="btn btn-primary">Register</button>
        <?php endif; ?>
      </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
      <h1>🌱 Empowering Farmers, Connecting Markets</h1>
      <p>Join the blockchain-powered agricultural marketplace that brings farmers and buyers together</p>
      <div class="cta-buttons">
        <?php if (isset($_SESSION['user'])): ?>
          <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        <?php else: ?>
          <a href="dashboard.php" class="btn btn-primary">Explore Marketplace</a>
        <?php endif; ?>
        <button id="learnMore" class="btn btn-secondary">Learn More</button>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features">
      <h2 class="section-title">Why Choose AgriConnect?</h2>
      <div class="cards-grid">
        <div class="feature-card">
          <div class="card-content">
            <span class="card-icon">🔗</span>
            <h3 class="card-title">Connection </h3>
            <p class="card-description">connects farmers and customers with preventing theloss by middlemen.</p>
          </div>
        </div>

        <div class="feature-card">
          <div class="card-content">
            <span class="card-icon">🌍</span>
            <h3 class="card-title">Direct Market Access</h3>
            <p class="card-description">Connect directly with buyers worldwide, eliminating middlemen and maximizing your profits.</p>
          </div>
        </div>

        <div class="feature-card">
          <div class="card-content">
            <span class="card-icon">💰</span>
            <h3 class="card-title">Fair Pricing</h3>
            <p class="card-description">Get the best prices for your produce with our transparent pricing mechanism and real-time market data.</p>
          </div>
        </div>

        <div class="feature-card">
          <div class="card-content">
            <span class="card-icon">📱</span>
            <h3 class="card-title">Easy to Use</h3>
            <p class="card-description">User-friendly interface designed for farmers of all technical backgrounds. List products in minutes!</p>
          </div>
        </div>

        <div class="feature-card">
          <div class="card-content">
            <span class="card-icon">🛡️</span>
            <h3 class="card-title">Secure Products</h3>
            <p class="card-description">Safe and secure products processing with multiple options and instant contact details.</p>
          </div>
        </div>

        <div class="feature-card">
          <div class="card-content">
            <span class="card-icon">📊</span>
            <h3 class="card-title">Analytics Dashboard</h3>
            <p class="card-description">Track your sales, manage inventory, and gain insights with our comprehensive analytics tools.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
      <p>&copy; 2025 AgriConnect. Transforming Agriculture, One Connection at a Time.</p>
    </footer>
    <!-- Login Modal -->
<dialog id="loginModal" class="modal">
  <form id="loginForm" class="modal-content">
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
      <button type="submit" class="btn btn-primary">Login</button>
      <button type="button" class="btn btn-secondary" data-close>Cancel</button>
    </div>
    <p class="form-note">No account? <a href="#" data-switch="register">Create one</a></p>
  </form>
</dialog>

<!-- Register Modal -->
<dialog id="registerModal" class="modal">
  <form id="registerForm" class="modal-content">
    <h3>🌱 Join AgriConnect</h3>
    <label>
      <span>Full Name</span>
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
      <button type="submit" class="btn btn-primary">Register</button>
      <button type="button" class="btn btn-secondary" data-close>Cancel</button>
    </div>
    <p class="form-note">Have an account? <a href="#" data-switch="login">Sign in</a></p>
  </form>
</dialog>

    <script>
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
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    try {
        submitBtn.innerHTML = 'Loading...';
        submitBtn.disabled = true;
        
        const formData = new FormData(e.target);
        
        const response = await fetch('api/login.php', {
            method: 'POST',
            body: formData
        });
        
        const text = await response.text();
        let data;
        
        try {
            data = JSON.parse(text);
        } catch (parseError) {
            console.error('Failed to parse response:', text);
            throw new Error('Server returned invalid response');
        }
        
        if (data.success) {
            alert('Login successful! Redirecting to dashboard...');
            loginModal.close();
            window.location.href = 'dashboard.php';
        } else {
            alert(data.message || 'Login failed. Please try again.');
        }
    } catch (error) {
        console.error('Login error:', error);
        alert('An error occurred: ' + error.message);
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

// Register form submission
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    try {
        submitBtn.innerHTML = 'Loading...';
        submitBtn.disabled = true;
        
        const formData = new FormData(e.target);
        
        const response = await fetch('api/register.php', {
            method: 'POST',
            body: formData
        });
        
        const text = await response.text();
        let data;
        
        try {
            data = JSON.parse(text);
        } catch (parseError) {
            console.error('Failed to parse response:', text);
            throw new Error('Server returned invalid response');
        }
        
        if (data.success) {
            alert('Registration successful! Please login to continue.');
            registerModal.close();
            loginModal.showModal();
        } else {
            alert(data.message || 'Registration failed. Please try again.');
        }
    } catch (error) {
        console.error('Registration error:', error);
        alert('An error occurred: ' + error.message);
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

      
      // Logout functionality
      document.getElementById('logoutBtn')?.addEventListener('click', async () => {
        try {
          const response = await fetch('api/logout.php', {
            method: 'POST'
          });
          
          const data = await response.json();
          
          if (data.success) {
            alert('Logged out successfully!');
            window.location.href = 'index.php';
          } else {
            alert('Logout failed. Please try again.');
          }
        } catch (error) {
          alert('An error occurred during logout.');
          console.error(error);
        }
      });

      // Learn More button functionality
      document.getElementById('learnMore')?.addEventListener('click', () => {
        document.querySelector('.features').scrollIntoView({ 
          behavior: 'smooth' 
        });
      });

      // Close modal when clicking outside
      document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            modal.close();
          }
        });
      });

      // Add some interactive animations to feature cards
      document.querySelectorAll('.feature-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
          card.style.transform = 'translateY(-15px) scale(1.03)';
        });
        
        card.addEventListener('mouseleave', () => {
          card.style.transform = 'translateY(0) scale(1)';
        });
      });

      // Add parallax effect to floating background
      window.addEventListener('mousemove', (e) => {
        const floatingItems = document.querySelectorAll('.floating-item');
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        floatingItems.forEach((item, index) => {
          const speed = (index + 1) * 0.5;
          const x = (mouseX - 0.5) * speed * 50;
          const y = (mouseY - 0.5) * speed * 50;
          
          item.style.transform = `translate(${x}px, ${y}px) rotate(${x}deg)`;
        });
      });

      // Add scroll animations
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);

      // Observe feature cards for scroll animations
      document.querySelectorAll('.feature-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(50px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
      });

      // Add loading state to buttons
      document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', (e) => {
          const submitBtn = form.querySelector('button[type="submit"]');
          if (submitBtn) {
            submitBtn.innerHTML = 'Loading...';
            submitBtn.disabled = true;
            
            // Re-enable button if form submission fails
            setTimeout(() => {
              submitBtn.innerHTML = submitBtn.textContent.includes('Login') ? 'Login' : 'Register';
              submitBtn.disabled = false;
            }, 5000);
          }
        });
      });

      console.log('AgriConnect - Connecting Farmers to Markets 🌱');
    </script>
  </body>
</html>