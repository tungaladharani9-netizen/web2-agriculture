<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>AgriChain — App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/styles.css" />
  </head>
  <body data-page="app">
    <header class="navbar">
      <div class="brand">
        <a href="index.php" class="logo" style="text-decoration:none">🌾</a>
        <a href="index.php" class="name" style="text-decoration:none;color:inherit">AgriChain</a>
      </div>
      <nav class="nav-actions" style="gap:6px">
        <a class="btn btn-ghost" href="dashboard.php">Dashboard</a>
        <a class="btn" data-tab="marketplace" href="#marketplace">Marketplace</a>
        <a class="btn" data-tab="farmerupload" href="#farmerupload">FarmerUpload</a>
        <a class="btn" data-tab="notifications" href="#notifications">Notifications</a>
        <div id="userInfo" style="display: none;"></div>
        <div id="authPrompt" style="display: none;">
          <button id="openLogin" class="btn" title="Login">Login</button>
          <button id="openRegister" class="btn btn-accent" title="Register">Register</button>
        </div>
        <?php if (isset($_SESSION['user'])): ?>
          <span class="welcome">Hi, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
          <button id="logoutBtn" class="btn btn-ghost" title="Logout">Logout</button>
        <?php else: ?>
          <button id="openLogin" class="btn" title="Login">Login</button>
          <button id="openRegister" class="btn btn-accent" title="Register">Register</button>
        <?php endif; ?>
      </nav>
    </header>

    <main class="panel">
      <section id="marketplace" class="tab active">
        <h2 class="panel-title">Listings</h2>
        <div id="marketGrid" class="products"></div>
      </section>

      <section id="farmerupload" class="tab">
        <h2 class="panel-title">FarmerUpload</h2>
        <div class="grid">
          <div class="card">
            <div class="card-title"><span class="card-icon">📤</span>Upload Crop</div>
            <div class="card-body">
              <form id="uploadForm" enctype="multipart/form-data">
                <label>
                  <span>Title</span>
                  <input name="title" required placeholder="Organic Tomatoes" />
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
                <label style="background-color: #f0f8ff; padding: 10px; border: 2px solid #4ade80; border-radius: 8px; margin: 10px 0;">
                  <span style="font-weight: bold; color: #059669;">📦 Quantity Available</span>
                  <input name="quantity" type="number" min="1" value="1" required placeholder="Enter quantity available" style="width: 100%; padding: 12px; border: 2px solid #4ade80; border-radius: 6px; font-size: 16px; margin-top: 5px;" />
                </label>
                <label>
                  <span>WhatsApp Number (with country code)</span>
                  <input name="whatsapp" required placeholder="+11234567890" />
                </label>
                <label>
                  <span>Image</span>
                  <input name="image" type="file" accept="image/*" />
                </label>
                <div class="row-gap"><button class="btn btn-accent" type="submit">Upload</button></div>
                <p class="form-note">Only available when logged in.</p>
              </form>
            </div>
          </div>
          <div class="card">
            <div class="card-title"><span class="card-icon">🗂️</span>Your Products</div>
            <div class="card-body">
              <div id="myGrid" class="products"></div>
            </div>
          </div>
        </div>
      </section>

      <section id="notifications" class="tab">
        <h2 class="panel-title">Notifications</h2>
        <div class="grid">
          <div class="card">
            <div class="card-title"><span class="card-icon">🔔</span>Updates</div>
            <div class="card-body">
              <p>No notifications yet.</p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Login Modal -->
    <dialog id="loginModal" class="modal">
      <form id="loginForm" method="dialog" class="modal-content">
        <h3>Login</h3>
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
        <h3>Create account</h3>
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

    <script src="assets/app.js"></script>
  </body>
  </html>


