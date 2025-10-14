(() => {
  const byId = (id) => document.getElementById(id);
  const select = (q) => document.querySelector(q);
  const selectAll = (q) => Array.from(document.querySelectorAll(q));

  // Count-up stats animation
  const counters = selectAll('.stat-num');
  const animateCounters = () => {
    counters.forEach((el) => {
      const to = Number(el.dataset.countTo || '0');
      const durationMs = 1200;
      const start = performance.now();
      const step = (now) => {
        const p = Math.min(1, (now - start) / durationMs);
        el.textContent = Math.round(to * (0.1 + 0.9 * p)).toString();
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  };
  window.addEventListener('load', animateCounters);

  // Dialog helpers
  const loginModal = byId('loginModal');
  const registerModal = byId('registerModal');
  const openLogin = () => loginModal.showModal();
  const openRegister = () => registerModal.showModal();
  const closeAll = () => { loginModal.close(); registerModal.close(); };

  const attachModal = () => {
    const openLoginBtn = byId('openLogin');
    const openRegisterBtn = byId('openRegister');
    const promptLogin = byId('promptLogin');
    const promptRegister = byId('promptRegister');
    [openLoginBtn, promptLogin].forEach((b) => b && b.addEventListener('click', openLogin));
    [openRegisterBtn, promptRegister].forEach((b) => b && b.addEventListener('click', openRegister));
    selectAll('[data-close]').forEach((b) => b.addEventListener('click', closeAll));
    selectAll('[data-switch="register"]').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); loginModal.close(); openRegister(); }));
    selectAll('[data-switch="login"]').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); registerModal.close(); openLogin(); }));
  };
  attachModal();

  // Simple tabs for app.php - will be initialized after functions are defined
  const page = document.body.getAttribute('data-page');

  // API helper
  const api = async (path, data) => {
    const res = await fetch(path, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data || {})
    });
    const json = await res.json().catch(() => ({ ok:false, error:'Invalid server response' }));
    return json;
  };

  // Forms
  const loginForm = byId('loginForm');
  const registerForm = byId('registerForm');
  const userInfo = byId('userInfo');
  const authPrompt = byId('authPrompt');
  const logoutBtn = byId('logoutBtn');
  const marketGrid = byId('marketGrid');
  const uploadForm = byId('uploadForm');
  const myGrid = byId('myGrid');

  const renderUser = (user) => {
    if (!user) {
      if (userInfo) userInfo.innerHTML = '';
      if (authPrompt) authPrompt.style.display = 'block';
      return;
    }
    if (authPrompt) authPrompt.style.display = 'none';
    if (userInfo) {
      userInfo.innerHTML = `
        <div>
          <div><strong>Name:</strong> ${user.name}</div>
          <div><strong>Email:</strong> ${user.email}</div>
        </div>
        <div class="row-gap">
          <button id="logoutBtn2" class="btn btn-ghost">Logout</button>
        </div>
      `;
      const logout2 = byId('logoutBtn2');
      if (logout2) logout2.addEventListener('click', doLogout);
    }
  };

  const refreshSession = async () => {
    const res = await fetch('php/auth/me.php', { credentials: 'same-origin' }).then(r => r.json()).catch(() => ({ ok:false }));
    if (res && res.ok) renderUser(res.user);
    else renderUser(null);
  };

  const doLogout = async () => {
    await fetch('php/auth/logout.php', { method:'POST' });
    closeAll();
    await refreshSession();
  };

  if (logoutBtn) logoutBtn.addEventListener('click', doLogout);

  if (loginForm) loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(loginForm).entries());
    const res = await api('php/auth/login.php', data);
    if (res.ok) { closeAll(); await refreshSession(); }
    else alert(res.error || 'Login failed');
  });

  if (registerForm) registerForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(registerForm).entries());
    const res = await api('php/auth/register.php', data);
    if (res.ok) { closeAll(); await refreshSession(); }
    else alert(res.error || 'Registration failed');
  });

  // CTA navigate
  const ctaStart = byId('ctaStart');
  if (ctaStart) ctaStart.addEventListener('click', () => {
    const dashboard = document.getElementById('dashboard');
    if (dashboard) dashboard.scrollIntoView({ behavior: 'smooth' });
  });

  // Boot
  refreshSession();
  // If a page has myGrid, load user products after session check
  setTimeout(() => {
    if (document.getElementById('myGrid')) {
      try { if (typeof loadMine === 'function') loadMine(); } catch (e) {}
    }
  }, 300);

  // Marketplace
  const fmtPrice = (cents, cur) => `${(cents/100).toFixed(2)} ${cur}`;
  const placeholderImg = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop stop-color="%230ea5e9" offset="0"/><stop stop-color="%234ade80" offset="1"/></linearGradient></defs><rect width="640" height="360" fill="%230b1016"/><rect x="16" y="16" width="608" height="328" rx="12" fill="none" stroke="url(%23g)" stroke-width="4"/><text x="50%" y="50%" fill="%238aa0b6" font-family="Inter,Segoe UI,Roboto" font-size="22" text-anchor="middle" dominant-baseline="middle">No Image</text></svg>';

  const renderProducts = (items) => {
    if (!marketGrid) return;
    if (!items || !items.length) {
      marketGrid.innerHTML = '<p>No products yet. Be the first to upload! 🌱</p>';
      return;
    }
    marketGrid.innerHTML = items.map((p, index) => {
      const colors = [
        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
        'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
        'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
        'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)',
        'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)'
      ];
      const cardColor = colors[index % colors.length];
      
      return `
        <div class="product" style="
          background: ${cardColor};
          border-radius: 20px;
          box-shadow: 0 10px 30px rgba(0,0,0,0.2);
          overflow: hidden;
          transition: transform 0.3s ease, box-shadow 0.3s ease;
          margin: 20px;
          max-width: 350px;
          min-width: 300px;
        " onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.3)'" 
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.2)'">
          <img class="product-img" src="${p.image_path ? p.image_path : placeholderImg}" alt="${p.title}" 
               style="width: 100%; height: 200px; object-fit: cover; border-radius: 20px 20px 0 0;" />
          <div style="padding: 20px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);">
            <div class="product-description" style="color: #333;">
              <div style="font-size: 18px; font-weight: bold; color: #2d3748; margin-bottom: 8px;">
                🌱 ${p.title.toUpperCase()}
              </div>
              <div style="display: flex; justify-content: space-between; margin: 8px 0;">
                <span style="background: #4ade80; color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold;">
                  💰 ${fmtPrice(p.price_cents, p.currency)}
                </span>
                <span style="background: #3b82f6; color: white; padding: 4px 12px; border-radius: 20px; font-weight: bold;">
                  📦 ${p.quantity}
                </span>
              </div>
              <div style="margin: 8px 0; color: #4a5568;">
                <strong>👨‍🌾 Seller:</strong> ${p.seller_name}
              </div>
              <div style="margin: 8px 0; color: #4a5568;">
                <strong>📞 Contact:</strong> ${p.whatsapp}
              </div>
              ${p.description ? `<div style="margin: 8px 0; color: #4a5568; font-style: italic;">
                <strong>📝 Description:</strong> ${p.description}
              </div>` : ''}
            </div>
            <div class="product-actions" style="margin-top: 15px; text-align: center;">
              <a class="btn" target="_blank" href="https://wa.me/${encodeURIComponent(p.whatsapp)}?text=${encodeURIComponent('Hi! Interested in '+p.title)}" 
                 style="background: #25d366; color: white; padding: 12px 24px; border-radius: 25px; text-decoration: none; font-weight: bold; display: inline-block; transition: all 0.3s ease;"
                 onmouseover="this.style.background='#128c7e'; this.style.transform='scale(1.05)'"
                 onmouseout="this.style.background='#25d366'; this.style.transform='scale(1)'">
                💬 WhatsApp Contact
              </a>
            </div>
          </div>
        </div>
      `;
    }).join('');
  };

  const loadProducts = async () => {
    const res = await fetch('php/market/list.php').then(r => r.json()).catch(() => ({ ok:false }));
    if (res.ok) renderProducts(res.products); else renderProducts([]);
  };

  const renderMine = (items) => {
    if (!myGrid) return;
    if (!items || !items.length) { myGrid.innerHTML = '<p>No products yet.</p>'; return; }
    myGrid.innerHTML = items.map(p => `
      <div class="product">
        <img class="product-img" src="${p.image_path ? p.image_path : placeholderImg}" alt="${p.title}" />
        <div style="padding:10px">
          <div class="product-description">
            <div><strong>Name:</strong> ${p.title.toUpperCase()}</div>
            <div><strong>Price:</strong> ${fmtPrice(p.price_cents, p.currency)}</div>
            <div><strong>Quantity:</strong> ${p.quantity}</div>
            <div><strong>Status:</strong> ${p.status}</div>
            <div><strong>Contact:</strong> ${p.whatsapp}</div>
            ${p.description ? `<div><strong>Description:</strong> ${p.description}</div>` : ''}
          </div>
        </div>
      </div>
    `).join('');
  };

  const loadMine = async () => {
    const res = await fetch('php/market/list_my.php', { credentials:'same-origin' }).then(r => r.json()).catch(() => ({ ok:false }));
    if (res.ok) renderMine(res.products); else renderMine([]);
  };

  if (uploadForm) uploadForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(uploadForm);
    
    // Debug: Log form data to console
    console.log('Form data being sent:');
    for (let [key, value] of formData.entries()) {
      console.log(key + ': ' + value);
    }
    
    const res = await fetch('php/market/upload.php', { method: 'POST', body: formData }).then(r => r.json()).catch(() => ({ ok:false }));
    if (res.ok) { 
      alert('Product uploaded successfully!');
      uploadForm.reset(); 
      loadProducts(); 
      if (typeof loadMine === 'function') { try { loadMine(); } catch (e) {} } 
    }
    else alert(res.error || 'Upload failed');
  });

  // Initialize tabs after all functions are defined
  if (page === 'app') {
    const tabs = selectAll('.tab');
    const setActive = (id) => {
      tabs.forEach(t => t.classList.remove('active'));
      const el = byId(id);
      if (el) el.classList.add('active');
      if (id === 'marketplace') { loadProducts(); }
      if (id === 'farmerupload') { loadMine(); }
    };
    selectAll('[data-tab]').forEach(a => a.addEventListener('click', (e) => {
      e.preventDefault();
      const id = e.currentTarget.getAttribute('data-tab');
      setActive(id);
      history.replaceState(null, '', '#' + id);
    }));
    const hash = (location.hash || '#marketplace').replace('#','');
    setActive(hash);
  }
})();


