/* =========================================================
   BuildMax Contractors: store logic
   Cart (auto-updating), mini cart, shop, cart page,
   checkout, thank-you page.
   ========================================================= */
(function () {
  "use strict";

  var CFG = window.BM_CONFIG;
  var CATS = window.BM_CATEGORIES;
  var PRODUCTS = window.BM_PRODUCTS;
  var icon = window.bmIcon;

  /* ---------- Storage (localStorage with safe in-memory fallback) ---------- */
  var mem = {};
  var store = {
    get: function (k, d) {
      try { var v = window.localStorage.getItem(k); if (v !== null) return JSON.parse(v); }
      catch (e) { /* storage unavailable */ }
      return Object.prototype.hasOwnProperty.call(mem, k) ? mem[k] : d;
    },
    set: function (k, v) {
      mem[k] = v;
      try { window.localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* ignore */ }
    },
    remove: function (k) {
      delete mem[k];
      try { window.localStorage.removeItem(k); } catch (e) { /* ignore */ }
    }
  };

  var KEY_CART = "bm_cart", KEY_LAST = "bm_last_order", KEY_ORDERS = "bm_orders";

  /* ---------- Helpers ---------- */
  function money(n) { return CFG.currency + " " + Math.round(n).toLocaleString("en-US"); }
  function imgOf(p) { return p.image || (bmAsset("img/products/") + p.id + ".jpg"); }
  function byId(id) { return PRODUCTS.find(function (p) { return p.id === id; }); }
  /* Out-of-stock products can still be ordered, so every product counts as available.
     hasStock() only picks the "In stock" or "Out of stock" badge. */
  function inStock(p) { return true; }
  function hasStock(p) { return !p || p.inStock !== false; }
  function absUrl(u) { try { return new URL(u, location.href).href; } catch (e) { return u; } }
  /* WhatsApp chat link to the number in Contact Information (window.BM_CONFIG.whatsapp). */
  function waHref(text) { return CFG.whatsapp ? "https://wa.me/" + CFG.whatsapp + "?text=" + encodeURIComponent(text) : "#"; }
  function waProductText(p, qty) {
    qty = Math.max(1, parseInt(qty, 10) || 1);
    return "Hello " + (CFG.company || "BuildMax") + ", I would like to order:\n" +
      "- " + qty + " x " + p.name + " (" + p.unit + ") @ " + money(p.price) + " = " + money(p.price * qty) + "\n" +
      (inStock(p) ? "" : "(Shown as out of stock: please let me know when it is available.)\n") +
      "Link: " + absUrl(bmUrl("product") + "#" + p.id);
  }
  function catOf(slug) { return CATS.find(function (c) { return c.slug === slug; }); }
  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }
  function $(sel, root) { return (root || document).querySelector(sel); }
  function $all(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }
  function hydrateIcons(root) {
    $all("[data-i]", root).forEach(function (el) {
      if (!el.dataset.done) { el.innerHTML = icon(el.dataset.i); el.dataset.done = "1"; }
    });
  }

  /* ---------- Cart ---------- */
  var Cart = {
    items: function () {
      var raw = store.get(KEY_CART, []);
      return raw.filter(function (i) { return byId(i.id) && i.qty > 0; });
    },
    save: function (items) { store.set(KEY_CART, items); document.dispatchEvent(new CustomEvent("cart:change")); },
    add: function (id, qty) {
      qty = Math.max(1, parseInt(qty, 10) || 1);
      var items = Cart.items(), found = items.find(function (i) { return i.id === id; });
      if (found) found.qty = Math.min(9999, found.qty + qty); else items.push({ id: id, qty: qty });
      Cart.save(items);
    },
    setQty: function (id, qty) {
      qty = parseInt(qty, 10);
      if (isNaN(qty)) return;
      var items = Cart.items();
      if (qty <= 0) items = items.filter(function (i) { return i.id !== id; });
      else items.forEach(function (i) { if (i.id === id) i.qty = Math.min(9999, qty); });
      Cart.save(items);
    },
    remove: function (id) { Cart.save(Cart.items().filter(function (i) { return i.id !== id; })); },
    clear: function () { Cart.save([]); },
    count: function () { return Cart.items().reduce(function (s, i) { return s + i.qty; }, 0); },
    lines: function () {
      return Cart.items().map(function (i) {
        var p = byId(i.id);
        return { id: p.id, name: p.name, unit: p.unit, price: p.price, icon: p.icon, image: imgOf(p), cat: p.cat, qty: i.qty, total: p.price * i.qty };
      });
    },
    totals: function (method) {
      var subtotal = Cart.lines().reduce(function (s, l) { return s + l.total; }, 0);
      // Delivery is just an option (site delivery or pickup): it adds nothing to the total.
      return { subtotal: subtotal, delivery: 0, total: subtotal };
    }
  };
  window.BMCart = Cart;

  /* ---------- Toasts ---------- */
  function toast(html) {
    var wrap = $("#bmToasts");
    if (!wrap) {
      wrap = document.createElement("div");
      wrap.id = "bmToasts";
      wrap.className = "toast-container position-fixed bottom-0 end-0 p-3";
      document.body.appendChild(wrap);
    }
    var el = document.createElement("div");
    el.className = "toast bm-toast align-items-center border-0";
    el.setAttribute("role", "status");
    el.innerHTML = '<div class="d-flex"><div class="toast-body d-flex align-items-center gap-2">' + html +
      '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>';
    wrap.appendChild(el);
    if (window.bootstrap) {
      var t = new bootstrap.Toast(el, { delay: 2600 });
      el.addEventListener("hidden.bs.toast", function () { el.remove(); });
      t.show();
    } else { setTimeout(function () { el.remove(); }, 2600); }
  }

  /* ---------- Header badge + mini cart ---------- */
  function updateBadges(bump) {
    var n = Cart.count();
    $all("[data-cart-count]").forEach(function (b) {
      b.textContent = n > 99 ? "99+" : n;
      b.classList.toggle("is-empty", n === 0);
      if (bump) { b.classList.remove("bump"); void b.offsetWidth; b.classList.add("bump"); }
    });
  }

  function qtyControl(id, qty, size) {
    return '<div class="qty-control ' + (size || "") + '" data-id="' + id + '">' +
      '<button type="button" class="qty-btn" data-qty-dec aria-label="Decrease quantity">' + icon("minus") + '</button>' +
      '<input type="number" class="qty-input" min="1" max="9999" value="' + qty + '" aria-label="Quantity" data-qty-input>' +
      '<button type="button" class="qty-btn" data-qty-inc aria-label="Increase quantity">' + icon("plus") + '</button></div>';
  }

  function thumb(p, size) {
    var src = p.image || imgOf(p);
    return '<div class="thumb thumb-' + (size || "sm") + '"><img src="' + esc(src) + '" alt="" loading="lazy" onerror="this.parentNode.classList.add(\'no-img\');this.remove()"></div>';
  }

  function renderMiniCart() {
    var body = $("#miniCartBody"), foot = $("#miniCartFoot");
    if (!body) return;
    var lines = Cart.lines();
    if (!lines.length) {
      body.innerHTML = '<div class="empty-state py-5"><div class="empty-icon">' + icon("cart") + '</div>' +
        '<h6 class="mt-3 mb-1">Your cart is empty</h6><p class="text-muted small mb-3">Browse our building materials and start your order.</p>' +
        '<a href="' + bmUrl('shop') + '" class="btn btn-bm btn-sm">Shop Products</a></div>';
      foot.classList.add("d-none");
      return;
    }
    foot.classList.remove("d-none");
    body.innerHTML = lines.map(function (l) {
      return '<div class="mini-line">' + thumb(l) +
        '<div class="flex-grow-1 min-w-0"><a class="mini-name d-block" href="' + bmUrl('product') + '#' + l.id + '">' + esc(l.name) + '</a>' +
        '<div class="small text-muted">' + money(l.price) + ' · ' + esc(l.unit) + '</div>' +
        '<div class="d-flex align-items-center justify-content-between mt-2">' + qtyControl(l.id, l.qty, "qty-sm") +
        '<strong class="line-total">' + money(l.total) + '</strong></div></div>' +
        '<button class="btn-icon-remove" data-remove="' + l.id + '" aria-label="Remove ' + esc(l.name) + '">' + icon("x") + '</button></div>';
    }).join("");
    var t = Cart.totals();
    $("#miniSubtotal").textContent = money(t.subtotal);
  }

  /* ---------- Product cards ---------- */
  function prodUrl(p) { return bmUrl('product') + "#" + p.id; }
  function pctOff(p) { return p.oldPrice ? Math.round((1 - p.price / p.oldPrice) * 100) : 0; }
  function badgeHtml(p) {
    var off = pctOff(p);
    var b = off ? '<span class="product-badge deal">-' + off + '%</span>' : (p.badge ? '<span class="product-badge">' + esc(p.badge) + '</span>' : '');
    return b;
  }
  function stockHtml(p) {
    return hasStock(p) ? '<span class="stock-pill in"><i></i>In stock</span>' : '<span class="stock-pill out"><i></i>Out of stock</span>';
  }
  function waOrderBtn(p, cls) {
    return '<a class="btn btn-wa-order ' + (cls || "") + '" href="' + esc(waHref(waProductText(p, 1))) + '" target="_blank" rel="noopener" data-wa-product="' + p.id + '" aria-label="Order ' + esc(p.name) + ' on WhatsApp">' +
      socialIcon("whatsapp") + '<span>Order</span></a>';
  }
  function miniCard(p) {
    return '<div class="mini-prod"><a class="mini-prod-img" href="' + prodUrl(p) + '" aria-label="View ' + esc(p.name) + '"><img src="' + esc(imgOf(p)) + '" alt="" loading="lazy"></a>' +
      '<div class="mini-prod-body"><a class="mini-prod-name" href="' + prodUrl(p) + '">' + esc(p.name) + '</a>' +
      '<div class="d-flex align-items-center justify-content-between gap-2 mt-1"><strong class="mini-prod-price">' + money(p.price) + '</strong>' +
      (inStock(p) ? '<button class="btn btn-sm btn-bm px-2 py-1" data-add="' + p.id + '" aria-label="Add ' + esc(p.name) + ' to cart">' + icon("plus") + '<span class="visually-hidden">Add</span></button>'
        : '<span class="stock-pill out"><i></i>Out</span>') + '</div></div></div>';
  }
  /* Related / complementary products for one or more products */
  function relatedFor(ids, limit) {
    var seen = {}, out = [];
    ids.forEach(function (id) { seen[id] = true; });
    function push(id) { var p = byId(id); if (p && !seen[id]) { seen[id] = true; out.push(p); } }
    ids.forEach(function (id) { var p = byId(id); if (p && p.related) p.related.forEach(push); });
    ids.forEach(function (id) {
      var p = byId(id); if (!p) return;
      PRODUCTS.forEach(function (q) { if (q.cat === p.cat) push(q.id); });
    });
    return out.slice(0, limit || 4);
  }
  function productCard(p) {
    var c = catOf(p.cat);
    return '<div class="col-6 col-md-4 col-xl-3 product-col">' +
      '<article class="product-card h-100">' +
      '<div class="product-media cat-' + p.cat + '">' +
      badgeHtml(p) + '<span class="product-stock-tag">' + stockHtml(p) + '</span>' +
      '<a href="' + prodUrl(p) + '" class="product-img-link" aria-label="' + esc(p.name) + '"><img class="product-img" src="' + esc(imgOf(p)) + '" alt="' + esc(p.name) + '" loading="lazy"></a></div>' +
      '<div class="product-body">' +
      '<a class="product-cat" href="' + bmUrl('shop') + '#' + p.cat + '">' + esc(c.name) + '</a>' +
      '<h3 class="product-name"><a href="' + prodUrl(p) + '">' + esc(p.name) + '</a></h3>' +
      '<div class="product-foot"><div class="product-price">' + money(p.price) +
      (p.oldPrice ? '<s>' + money(p.oldPrice) + '</s>' : '') + '</div>' +
      '<div class="product-actions">' + waOrderBtn(p) +
      (inStock(p)
        ? '<button class="btn btn-bm btn-add" data-add="' + p.id + '" aria-label="Add ' + esc(p.name) + ' to cart">' + icon("cart") + '<span>Add</span></button>'
        : '<button class="btn btn-bm btn-add" disabled aria-disabled="true" aria-label="Out of stock">' + icon("x") + '<span>Out</span></button>') +
      '</div></div>' +
      '</div></article></div>';
  }

  function flashAdded(btn) {
    if (!btn) return;
    var span = btn.querySelector("span:not(.ic)"), old = span ? span.textContent : "";
    btn.classList.add("is-added");
    if (span) span.textContent = "Added!";
    setTimeout(function () { btn.classList.remove("is-added"); if (span) span.textContent = old; }, 1300);
  }

  function addToCart(id, qty, btn) {
    var p = byId(id); if (!p) return;
    if (!inStock(p)) { toast(icon("x") + '<span><strong>' + esc(p.name) + '</strong> is out of stock. <a href="' + esc(waHref(waProductText(p, qty))) + '" target="_blank" rel="noopener" class="toast-link">Ask on WhatsApp</a></span>'); return; }
    Cart.add(id, qty || 1);
    updateBadges(true);
    flashAdded(btn);
    toast(icon("checkCircle") + '<span><strong>' + esc(p.name) + '</strong> added to cart. <a href="' + bmUrl('cart') + '" class="toast-link">View cart</a></span>');
  }

  /* ---------- Global delegated events ---------- */
  document.addEventListener("click", function (e) {
    var t;
    if ((t = e.target.closest("[data-add]"))) { e.preventDefault(); addToCart(t.dataset.add, 1, t); return; }
    if ((t = e.target.closest("[data-remove]"))) {
      e.preventDefault();
      var p = byId(t.dataset.remove);
      var row = t.closest(".cart-row, .mini-line");
      var go = function () { Cart.remove(t.dataset.remove); if (p) toast(icon("trash") + "<span>" + esc(p.name) + " removed</span>"); };
      if (row) { row.classList.add("removing"); setTimeout(go, 220); } else go();
      return;
    }
    if ((t = e.target.closest("[data-qty-inc], [data-qty-dec]"))) {
      var ctl = t.closest(".qty-control"), input = $("input", ctl);
      var v = (parseInt(input.value, 10) || 1) + (t.hasAttribute("data-qty-inc") ? 1 : -1);
      if (ctl.hasAttribute("data-standalone")) { input.value = Math.max(1, Math.min(9999, v)); return; }
      if (v < 1) { var row2 = t.closest(".cart-row, .mini-line"); if (row2) row2.classList.add("removing"); setTimeout(function () { Cart.setQty(ctl.dataset.id, 0); }, 200); return; }
      Cart.setQty(ctl.dataset.id, v);
      return;
    }
    if ((t = e.target.closest("[data-clear-cart]"))) {
      e.preventDefault();
      var box = $("#clearConfirm");
      if (box) box.classList.toggle("d-none");
      return;
    }
    if ((t = e.target.closest("[data-clear-yes]"))) { Cart.clear(); toast(icon("trash") + "<span>Cart cleared</span>"); return; }
    if ((t = e.target.closest("[data-clear-no]"))) { $("#clearConfirm").classList.add("d-none"); return; }
  });

  // typing a quantity directly updates the cart (debounced)
  var qtyTimer;
  document.addEventListener("input", function (e) {
    var input = e.target.closest("[data-qty-input]");
    if (!input) return;
    var ctl = input.closest(".qty-control");
    clearTimeout(qtyTimer);
    qtyTimer = setTimeout(function () {
      var v = parseInt(input.value, 10);
      if (!isNaN(v) && v >= 1) Cart.setQty(ctl.dataset.id, v);
    }, 450);
  });
  document.addEventListener("change", function (e) {
    var input = e.target.closest("[data-qty-input]");
    if (!input) return;
    var v = parseInt(input.value, 10);
    if (isNaN(v) || v < 1) { input.value = 1; v = 1; }
    Cart.setQty(input.closest(".qty-control").dataset.id, v);
  });

  // keep focus on a qty input while the cart re-renders around it
  function preserveFocus(fn) {
    var a = document.activeElement, id = null, sel = null, scope = null;
    if (a && a.matches && a.matches("[data-qty-input]")) {
      var ctl = a.closest(".qty-control"); id = ctl && ctl.dataset.id;
      scope = a.closest("#miniCartBody") ? "#miniCartBody" : "#cartItems";
      try { sel = a.selectionStart; } catch (e) { sel = null; }
    }
    fn();
    if (id) {
      var again = $(scope + ' .qty-control[data-id="' + id + '"] input');
      if (again) { again.focus(); try { if (sel != null) again.setSelectionRange(sel, sel); } catch (e) {} }
    }
  }

  document.addEventListener("cart:change", function () {
    preserveFocus(function () {
      updateBadges(false);
      renderMiniCart();
      renderCartPage();
      renderCheckoutSummary();
    });
  });
  window.addEventListener("storage", function (e) { if (e.key === KEY_CART) document.dispatchEvent(new CustomEvent("cart:change")); });


  /* Background illustrations for category cards (line art, 240×160) */
  var CAT_ART = {
    cement: '<g fill="none" stroke="currentColor" stroke-width="2"><rect x="96" y="104" width="54" height="26" rx="9"/><rect x="152" y="104" width="54" height="26" rx="9"/><rect x="208" y="104" width="54" height="26" rx="9"/><rect x="124" y="78" width="54" height="26" rx="9"/><rect x="180" y="78" width="54" height="26" rx="9"/><rect x="152" y="52" width="54" height="26" rx="9"/><path d="M110 117h26M166 117h26M222 117h26M138 91h26M194 91h26M166 65h26"/><path d="M20 150V112h70v38M20 131h70M43 112v19M67 112v19M31 131v19M55 131v19M79 131v19"/></g>',
    steel: '<g fill="none" stroke="currentColor" stroke-width="2.4"><path d="M30 150 230 60M40 154 240 64M50 158 250 68M24 140 224 50M60 160 250 76"/></g><g fill="none" stroke="currentColor" stroke-width="1.2" opacity=".7"><path d="M120 0v160M150 0v160M180 0v160M210 0v160M240 0v160M110 20h140M110 50h140M110 80h140"/></g><g fill="none" stroke="currentColor" stroke-width="3"><path d="M98 118l10 -22M168 87l10 -22"/></g>',
    roofing: '<g fill="none" stroke="currentColor" stroke-width="2"><path d="M40 160 Q50 140 60 160 T80 160 T100 160 T120 160 T140 160 T160 160 T180 160 T200 160 T220 160 T240 160"/><path d="M60 120 Q70 100 80 120 T100 120 T120 120 T140 120 T160 120 T180 120 T200 120 T220 120 T240 120"/><path d="M80 80 Q90 60 100 80 T120 80 T140 80 T160 80 T180 80 T200 80 T220 80 T240 80"/><path d="M100 40 Q110 20 120 40 T140 40 T160 40 T180 40 T200 40 T220 40 T240 40"/><path d="M40 160 100 40M240 40v120"/></g>',
    plumbing: '<g fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" opacity=".9"><path d="M80 160V110a20 20 0 0 1 20-20h70a20 20 0 0 0 20-20V20"/><path d="M130 160v-30a12 12 0 0 1 12-12h98"/></g><g fill="none" stroke="currentColor" stroke-width="2"><rect x="70" y="128" width="20" height="10" rx="2"/><rect x="181" y="42" width="20" height="10" rx="2"/><rect x="180" y="111" width="10" height="14" rx="2"/><circle cx="191" cy="18" r="10"/><path d="M191 8v-6M185 2h12"/></g>',
    electrical: '<g fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="190" cy="104" rx="44" ry="44"/><ellipse cx="190" cy="104" rx="34" ry="34"/><ellipse cx="190" cy="104" rx="24" ry="24"/><ellipse cx="190" cy="104" rx="12" ry="12"/><path d="M146 104C110 104 120 40 80 40S40 90 10 90"/><path d="M80 34l-10-16M86 34l10-16"/><rect x="70" y="34" width="20" height="14" rx="3"/><path d="M118 150l14-26h-10l10-22"/></g>',
    paints: '<g fill="none" stroke="currentColor" stroke-width="2"><path d="M150 70h60l-5 80h-50z"/><ellipse cx="180" cy="70" rx="30" ry="8"/><path d="M155 90h50"/><path d="M196 60c18-20 34-6 30 10"/><path d="M90 100h50l-4 56h-42z"/><ellipse cx="115" cy="100" rx="25" ry="7"/></g><g fill="none" stroke="currentColor" stroke-width="12" stroke-linecap="round" opacity=".55"><path d="M20 30c40 10 80-8 130 4s70 4 90-6"/></g>',
    tools: '<g fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"><path d="M96 150l84-84"/><path d="M164 50l26-10 22 22-10 26-14-14-10 10-12-12 10-10z"/><path d="M110 46a24 24 0 0 0 32 32l58 58a10 10 0 0 1-14 14l-58-58a24 24 0 0 1-32-32l16 16 14-4 4-14z"/></g>',
    tiles: '<g fill="none" stroke="currentColor" stroke-width="1.8"><path d="M40 160 120 60h120v100z"/><path d="M80 160 140 60M120 160 160 60M160 160 180 60M200 160 200 60M60 135h180M80 110h160M100 85h140"/></g>'
  };

  /* ---------- Home page ---------- */
  function initHome() {
    initHeroShow();
    var grid = $("#catGrid");
    if (grid) {
      grid.innerHTML = CATS.map(function (c) {
        var n = PRODUCTS.filter(function (p) { return p.cat === c.slug; }).length;
        // Background photo per category: assets/img/categories/<slug>.jpg (replace with your own photos)
        return '<div class="col-6 col-lg-3"><a href="' + bmUrl('shop') + '#' + c.slug + '" class="cat-simple cat-photo" aria-label="Shop ' + esc(c.name) + ' (' + n + ' products)">' +
          '<span class="cat-photo-bg" aria-hidden="true" style="background-image:url(\'' + (c.image || bmAsset('img/categories/' + c.slug + '.jpg')) + '\')"></span>' +
          '<h3 class="cat-simple-name">' + esc(c.name) + '</h3>' +
          '<div class="cat-simple-foot"><span class="cat-simple-count">' + n + (n === 1 ? ' Product' : ' Products') + '</span>' +
          '<span class="cat-simple-go" aria-hidden="true">' + icon("arrowRight") + '</span></div></a></div>';
      }).join("");
    }
    var groupCard = function (key, g) {
      var n = groupCount(key);
      return '<a href="' + bmUrl('shop') + '#' + key + '" class="cat-simple group-card" aria-label="Shop ' + esc(g.name) + ' (' + n + ' products)">' +
        '<svg class="cat-simple-art" viewBox="0 0 240 160" preserveAspectRatio="xMaxYMax meet" aria-hidden="true">' + CAT_ART.tiles + '</svg>' +
        '<span class="group-icon">' + icon(g.icon) + '</span><h3 class="cat-simple-name">' + esc(g.name) + '</h3>' +
        '<div class="cat-simple-foot"><span class="cat-simple-count">' + n + ' Products</span><span class="cat-simple-go" aria-hidden="true">' + icon("arrowRight") + '</span></div></a>';
    };
    var tg = $("#tradeGrid");
    if (tg) tg.innerHTML = TRADES.map(function (t) { return '<div class="slide">' + groupCard("trade-" + t.slug, t) + '</div>'; }).join("") +
      '<div class="slide"><a href="' + bmUrl('quote') + '" class="cat-simple group-card group-cta"><span class="group-icon">' + icon("file") + '</span><h3 class="cat-simple-name">Contractor? Get a Quote</h3>' +
      '<div class="cat-simple-foot"><span class="cat-simple-count">Bulk &amp; project pricing</span><span class="cat-simple-go" aria-hidden="true">' + icon("arrowRight") + '</span></div></a></div>';
    var pg = $("#projectGrid");
    if (pg) pg.innerHTML = PROJECTS.map(function (p) { return '<div class="slide">' + groupCard("project-" + p.slug, p) + '</div>'; }).join("");
    if (tg) initSlider($("#tradeSlider"), $("#tradePrev"), $("#tradeNext"), $("#tradeDots"));
    if (pg) initSlider($("#projectSlider"), $("#projectPrev"), $("#projectNext"), $("#projectDots"));
    var pop = $("#popularGrid");
    if (pop) pop.innerHTML = (window.BM_POPULAR || []).map(byId).filter(Boolean).map(productCard).join("");
    var feat = $("#featuredGrid");
    if (feat) {
      feat.innerHTML = PRODUCTS.filter(function (p) { return p.featured; }).map(productCard).join("");
      initSlider($("#bestSlider"), $("#bestPrev"), $("#bestNext"), $("#bestDots"));
    }

  }

  /* ---------- Services page ---------- */
  /* ---------- Home hero: rotating words + project stage showcase ---------- */
  function initHeroShow() {
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var words = $all(".hero-rotator .rw");
    var line1 = $(".hero-line1"), lead = $(".hero-v2 p.lead");
    function split(el) {
      var t = el.textContent; el.textContent = "";
      t.split("").forEach(function (c, i) {
        var sp = document.createElement("span"); sp.className = "ch";
        sp.style.setProperty("--ci", i); sp.textContent = c === " " ? "\u00a0" : c; el.appendChild(sp);
      });
    }
    if (line1) split(line1);
    words.forEach(split);
    if (words.length > 1 && !reduce) {
      var wi = 0;
      words[0].classList.add("glint");
      setInterval(function () {
        var cur = words[wi]; wi = (wi + 1) % words.length;
        cur.classList.remove("is-on", "glint"); cur.classList.add("is-out");
        setTimeout(function () { cur.classList.remove("is-out"); }, 800);
        var nx = words[wi];
        setTimeout(function () { nx.classList.add("is-on", "glint"); }, 180);
      }, 3200);
    }
    var root = $("#heroShow");
    if (!root) return;
    var slides = $all(".hs-slide", root), steps = $all(".hs-step", root);
    var cap = $("#hsCap"), sub = $("#hsSub"), capBox = $(".hs-caption", root);
    var DUR = 5500, idx = 0, timer = null, started = 0, remaining = DUR, paused = false;
    root.style.setProperty("--hs-dur", DUR + "ms");
    function show(n) {
      idx = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle("is-on", i === idx); });
      steps.forEach(function (b, i) {
        b.classList.toggle("done", i < idx);
        b.classList.remove("is-on");
        b.setAttribute("aria-selected", i === idx ? "true" : "false");
      });
      void steps[idx].offsetWidth; // restart the progress bar animation
      steps[idx].classList.add("is-on");
      cap.textContent = steps[idx].getAttribute("data-cap");
      sub.textContent = steps[idx].getAttribute("data-sub") || "";
      capBox.classList.remove("swap"); void capBox.offsetWidth; capBox.classList.add("swap");
      schedule(DUR);
    }
    function schedule(ms) {
      clearTimeout(timer); remaining = ms; started = Date.now();
      if (!reduce && !paused) timer = setTimeout(function () { show(idx + 1); }, ms);
    }
    steps.forEach(function (b, i) { b.addEventListener("click", function () { show(i); }); });
    root.addEventListener("mouseenter", function () {
      paused = true; root.classList.add("paused"); clearTimeout(timer);
      remaining = Math.max(400, remaining - (Date.now() - started));
    });
    root.addEventListener("mouseleave", function () {
      paused = false; root.classList.remove("paused"); schedule(remaining);
    });
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) clearTimeout(timer); else if (!paused) schedule(remaining);
    });
    if (reduce) steps.forEach(function (b) { b.style.setProperty("--hs-dur", "0s"); });
    schedule(DUR);
  }

  function initServices() {
    var list = $("#servicesList");
    if (!list) return;
    var phone = String(window.BM_CONFIG.phone || "").split("/")[0].replace(/\s/g, "");
    list.innerHTML = (window.BM_SERVICES || []).map(function (s) {
      // Title and description only (light card, no bullet list).
      return '<div class="col-md-6 col-lg-3"><div class="service-card light svc-full h-100">' +
        (s.iconSvg ? '<div class="service-icon">' + s.iconSvg + '</div>' : '') + '<h3>' + esc(s.title) + '</h3><p>' + esc(s.text) + '</p>' +
        '<div class="svc-actions"><a href="' + bmUrl('quote') + '#' + slugify(s.title) + '" class="link-arrow">Request a quote ' + icon("arrowRight") + '</a></div>' +
        '</div></div>';
    }).join("") +
      '<div class="col-md-6 col-lg-3"><div class="svc-help h-100">' +
        '<div class="service-icon">' + icon("phone") + '</div><h3>Not Sure Which Service?</h3>' +
        '<p>Tell us about your project and our engineers will recommend the right approach, free of charge.</p>' +
        '<a href="' + bmUrl('quote') + '" class="btn btn-white w-100 mb-2">' + icon("file") + ' Request a Quote</a>' +
        (phone ? '<a href="tel:' + esc(phone) + '" class="btn btn-bm-ghost-light w-100">' + icon("phone") + ' Call Us Now</a>' : '') +
      '</div></div>';
  }

  /* ---------- Shop page ---------- */
  /* ---------- Shop groups: product categories, trades, projects ----------
     Hash keys: "<category>", "trade-<slug>", "project-<slug>" */
  var TRADES = window.BM_TRADES || [], PROJECTS = window.BM_PROJECTS || [];
  function groupOf(key) {
    if (!key || key === "all") return null;
    var c = catOf(key);
    if (c) return { key: key, kind: "Product category", name: c.name, icon: c.icon, blurb: c.blurb, has: function (p) { return p.cat === c.slug; } };
    var m = /^(trade|project)-(.+)$/.exec(key); if (!m) return null;
    var src = m[1] === "trade" ? TRADES : PROJECTS, g = src.find(function (x) { return x.slug === m[2]; });
    if (!g) return null;
    return { key: key, kind: m[1] === "trade" ? "Shop by Trade" : "Shop by Project", name: g.name, icon: g.icon, blurb: g.blurb, ids: g.products,
      has: function (p) { return g.products.indexOf(p.id) !== -1; } };
  }
  function groupCount(key) { var g = groupOf(key); return g ? PRODUCTS.filter(g.has).length : PRODUCTS.length; }

  function initShop() {
    var grid = $("#shopGrid");
    if (!grid) return;
    var state = { key: "all", q: "", sort: "featured" };

    function readHash() {
      var h = (location.hash || "").replace("#", "");
      state.key = groupOf(h) ? h : "all";
    }
    function btn(key, name, ic) {
      return '<button type="button" class="cat-filter-btn' + (state.key === key ? " active" : "") + '" data-cat="' + key + '">' +
        '<span class="d-flex align-items-center gap-2">' + icon(ic) + esc(name) + '</span><span class="badge">' + groupCount(key) + '</span></button>';
    }
    function renderFilters() {
      $("#catFilter").innerHTML = btn("all", "All Products", "grid") +
        CATS.map(function (c) { return btn(c.slug, c.name, c.icon); }).join("");
      if ($("#tradeFilter")) $("#tradeFilter").innerHTML = TRADES.map(function (t) { return btn("trade-" + t.slug, t.name, t.icon); }).join("");
      if ($("#projectFilter")) $("#projectFilter").innerHTML = PROJECTS.map(function (p) { return btn("project-" + p.slug, p.name, p.icon); }).join("");
      var pill = function (key, name) { return '<button type="button" class="cat-pill' + (state.key === key ? " active" : "") + '" data-cat="' + key + '">' + esc(name) + '</button>'; };
      $("#catPills").innerHTML = pill("all", "All Products") + CATS.map(function (c) { return pill(c.slug, c.name); }).join("");
      if ($("#tradePills")) $("#tradePills").innerHTML = TRADES.map(function (t) { return pill("trade-" + t.slug, t.name); }).join("");
      if ($("#projectPills")) $("#projectPills").innerHTML = PROJECTS.map(function (p) { return pill("project-" + p.slug, p.name); }).join("");
    }

    function render() {
      var g = groupOf(state.key);
      var list = PRODUCTS.filter(function (p) {
        if (g && !g.has(p)) return false;
        if (state.q) {
          var hay = (p.name + " " + p.desc + " " + catOf(p.cat).name).toLowerCase();
          return hay.indexOf(state.q.toLowerCase()) !== -1;
        }
        return true;
      });
      if (state.sort === "price-asc") list.sort(function (a, b) { return a.price - b.price; });
      if (state.sort === "price-desc") list.sort(function (a, b) { return b.price - a.price; });
      if (state.sort === "name") list.sort(function (a, b) { return a.name.localeCompare(b.name); });
      if (state.sort === "featured") {
        if (g && g.ids) list.sort(function (a, b) { return g.ids.indexOf(a.id) - g.ids.indexOf(b.id); });
        else list.sort(function (a, b) { return (b.featured ? 1 : 0) - (a.featured ? 1 : 0); });
      }
      $("#shopKind").textContent = g ? g.kind : "Shop";
      $("#shopTitle").textContent = g ? g.name : "All Products";
      $("#shopBlurb").textContent = g ? g.blurb : "Browse our full range of hardware and building materials.";
      $("#resultCount").textContent = list.length + (list.length === 1 ? " product" : " products");
      grid.innerHTML = list.length ? list.map(productCard).join("") :
        '<div class="col-12"><div class="empty-state py-5"><div class="empty-icon">' + icon("search") + '</div>' +
        '<h5 class="mt-3">No products found</h5><p class="text-muted">Try a different search or category.</p>' +
        '<button class="btn btn-bm-outline" data-cat="all">Show all products</button></div></div>';
      renderFilters();
    }

    document.addEventListener("click", function (e) {
      var b = e.target.closest("[data-cat]");
      if (!b) return;
      state.key = b.dataset.cat;
      if (state.key === "all") { state.q = ""; $("#shopSearch").value = ""; }
      try { history.replaceState(null, "", state.key === "all" ? location.pathname : "#" + state.key); } catch (err) { location.hash = state.key === "all" ? "" : state.key; }
      render();
      if (window.innerWidth < 992) { var t = $("#shopTitle"); if (t) t.scrollIntoView({ behavior: "smooth", block: "start" }); }
    });
    $("#shopSearch").addEventListener("input", function () { state.q = this.value.trim(); render(); });
    $("#shopSort").addEventListener("change", function () { state.sort = this.value; render(); });
    window.addEventListener("hashchange", function () { readHash(); render(); });
    readHash();
    render();
  }

  /* ---------- Cart page ---------- */
  function renderCartPage() {
    var wrap = $("#cartItems");
    if (!wrap) return;
    var lines = Cart.lines();
    var layout = $("#cartLayout"), empty = $("#cartEmpty");
    if (!lines.length) { layout.classList.add("d-none"); empty.classList.remove("d-none"); return; }
    layout.classList.remove("d-none"); empty.classList.add("d-none");

    wrap.innerHTML = lines.map(function (l) {
      return '<div class="cart-row">' +
        '<div class="cart-prod">' + thumb(l, "sm") + '<div class="min-w-0">' +
        '<a class="cart-name d-block" href="' + bmUrl('product') + '#' + l.id + '">' + esc(l.name) + '</a><div class="cart-meta">' + esc(l.unit) +
        '<span class="d-md-none"> · ' + money(l.price) + ' each</span>' + (inStock(byId(l.id)) ? '' : ' · <span class="text-danger fw-semibold">Out of stock</span>') + '</div></div></div>' +
        '<div class="cart-price">' + money(l.price) + '</div>' +
        '<div class="cart-qty">' + qtyControl(l.id, l.qty, "qty-sm") + '</div>' +
        '<div class="cart-total"><strong>' + money(l.total) + '</strong></div>' +
        '<button class="btn-icon-remove" data-remove="' + l.id + '" aria-label="Remove ' + esc(l.name) + '">' + icon("trash") + '</button></div>';
    }).join("");

    var t = Cart.totals();
    $("#cartCount").textContent = Cart.count() + (Cart.count() === 1 ? " item" : " items");
    $("#sumSubtotal").textContent = money(t.subtotal);
    $("#sumTotal").textContent = money(t.total);
    var cc = $("#clearConfirm"); if (cc) cc.classList.add("d-none");
    var relBox = $("#cartRelated");
    if (relBox) {
      var rel = relatedFor(lines.map(function (l) { return l.id; }), 4);
      relBox.innerHTML = rel.length ? '<h3 class="h4 text-capitalize mb-3">You may also need</h3><div class="row g-3">' +
        rel.map(function (r) { return '<div class="col-6 col-lg-3">' + miniCard(r) + '</div>'; }).join("") + '</div>' : "";
    }
  }

  /* Whole cart as a WhatsApp order inquiry. On the checkout page the chosen delivery and any details typed so far are added. */
  function waCartText() {
    var lines = Cart.lines(), onCheckout = !!$("#checkoutForm");
    var method = onCheckout ? deliveryMethod() : undefined, t = Cart.totals(method);
    var val = function (sel) { var el = $(sel); return el && el.value ? el.value.trim() : ""; };
    var name = (val("#firstName") + " " + val("#lastName")).trim();
    return "Hello " + (CFG.company || "BuildMax") + ", I would like to order these items:\n" +
      lines.map(function (l, i) { return (i + 1) + ". " + l.qty + " x " + l.name + " (" + l.unit + ") = " + money(l.total); }).join("\n") +
      "\n\nSubtotal: " + money(t.subtotal) +
      (onCheckout ? "\nDelivery: " + (method === "pickup" ? "Pickup at your yard" : "Site delivery") : "") +
      "\nTotal: " + money(t.total) +
      (name ? "\n\nName: " + name : "") + (val("#phone") ? "\nPhone: " + val("#phone") : "") +
      (onCheckout && method !== "pickup" && val("#address") ? "\nDeliver to: " + val("#address") + (val("#city") ? ", " + val("#city") : "") : "");
  }

  // WhatsApp links are built when clicked, so they carry the latest quantities.
  document.addEventListener("click", function (e) {
    var cartBtn = e.target.closest("[data-wa-cart]");
    if (cartBtn) {
      if (!Cart.lines().length) { e.preventDefault(); return; }
      cartBtn.href = waHref(waCartText());
      return;
    }
    var pBtn = e.target.closest("[data-wa-product]");
    if (pBtn) {
      var p = byId(pBtn.dataset.waProduct), q = pBtn.dataset.qtyFrom ? $(pBtn.dataset.qtyFrom) : null;
      if (p) pBtn.href = waHref(waProductText(p, q ? q.value : 1));
    }
  });

  /* ---------- Checkout ---------- */
  function deliveryMethod() {
    var r = $('input[name="delivery"]:checked');
    return r ? r.value : "delivery";
  }

  function renderCheckoutSummary() {
    var box = $("#checkoutItems");
    if (!box) return;
    var lines = Cart.lines();
    var form = $("#checkoutForm"), empty = $("#checkoutEmpty");
    if (!lines.length && !window.__bmPlacing) { form.classList.add("d-none"); empty.classList.remove("d-none"); return; }
    box.innerHTML = lines.map(function (l) {
      return '<div class="sum-line">' + thumb(l) + '<div class="flex-grow-1 min-w-0"><div class="sum-name">' + esc(l.name) + '</div>' +
        '<div class="small text-muted">' + l.qty + ' × ' + money(l.price) + '</div></div><strong class="small">' + money(l.total) + '</strong></div>';
    }).join("");
    var t = Cart.totals(deliveryMethod());
    $("#coSubtotal").textContent = money(t.subtotal);
    $("#coDelivery").textContent = deliveryMethod() === "pickup" ? "Pickup at our yard" : "Site delivery";
    $("#coTotal").textContent = money(t.total);
    $("#coCount").textContent = Cart.count();
  }

  /* Bank accounts from General Settings > Bank Information (window.BM_CONFIG.bankAccounts). */
  function bankAccountsHtml(withCopy) {
    var accounts = CFG.bankAccounts || [];
    if (!accounts.length) return '<p class="small mb-0">Our team will share the bank account details when they call to confirm your order.</p>';
    return accounts.map(function (b) {
      return '<dl class="bank-dl' + (accounts.length > 1 ? ' mb-3' : ' mb-0') + '">' +
        (b.bank_name ? '<dt>Bank</dt><dd>' + esc(b.bank_name) + '</dd>' : '') +
        (b.account_name ? '<dt>Account name</dt><dd>' + esc(b.account_name) + '</dd>' : '') +
        (b.account_number ? '<dt>Account number</dt><dd><span class="mono">' + esc(b.account_number) + '</span>' +
          (withCopy ? ' <button type="button" class="btn-copy" data-copy="' + esc(b.account_number) + '">' + icon("copy") + ' Copy</button>' : '') + '</dd>' : '') +
        (b.branch ? '<dt>Branch</dt><dd>' + esc(b.branch) + '</dd>' : '') +
        (b.swift_code ? '<dt>SWIFT</dt><dd class="mono">' + esc(b.swift_code) + '</dd>' : '') + '</dl>';
    }).join("");
  }

  function initCheckout() {
    var form = $("#checkoutForm");
    if (!form) return;

    // bank accounts (General Settings > Bank Information)
    $("#bankDetails").innerHTML = bankAccountsHtml(true);

    function syncPayment() {
      var pm = $('input[name="payment"]:checked');
      $all(".pay-option").forEach(function (o) { o.classList.toggle("selected", $("input", o).checked); });
      $("#bankPanel").classList.toggle("show-panel", !!pm && pm.value === "bank");
      $("#cashPanel").classList.toggle("show-panel", !!pm && pm.value === "cash");
      // Online providers (Pesapal, ...): the customer pays on the provider's page after placing the order.
      var online = !!pm && !!pm.dataset.online;
      if ($("#onlinePanel")) $("#onlinePanel").classList.toggle("show-panel", online);
      if (online && $("#onlineName")) $("#onlineName").textContent = pm.dataset.online;
      if (pm) $("#payError").classList.remove("d-block");
    }
    function syncDelivery() {
      var pickup = deliveryMethod() === "pickup";
      $all(".deliv-option").forEach(function (o) { o.classList.toggle("selected", $("input", o).checked); });
      $("#addressBlock").classList.toggle("d-none", pickup);
      $("#pickupBlock").classList.toggle("d-none", !pickup);
      ["#address", "#city"].forEach(function (s) { $(s).required = !pickup; });
      if ($("#cashLabel")) $("#cashLabel").textContent = pickup ? "Cash on Pickup" : "Cash on Delivery";
      renderCheckoutSummary();
    }
    $all('input[name="payment"]').forEach(function (r) { r.addEventListener("change", syncPayment); });
    $all('input[name="delivery"]').forEach(function (r) { r.addEventListener("change", syncDelivery); });
    syncPayment(); syncDelivery();

    document.addEventListener("click", function (e) {
      var c = e.target.closest("[data-copy]");
      if (!c) return;
      var done = function () { c.innerHTML = icon("check") + " Copied"; setTimeout(function () { c.innerHTML = icon("copy") + " Copy"; }, 1500); };
      try { navigator.clipboard.writeText(c.dataset.copy).then(done, function () {}); } catch (err) { /* ignore */ }
    });

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      e.stopPropagation();
      form.classList.add("was-validated");
      var payOk = !!$('input[name="payment"]:checked');
      $("#payError").classList.toggle("d-block", !payOk);
      if (!form.checkValidity() || !payOk) {
        var bad = form.querySelector(":invalid") || $("#payError");
        if (bad) { bad.scrollIntoView({ behavior: "smooth", block: "center" }); if (bad.focus) setTimeout(function () { bad.focus({ preventScroll: true }); }, 300); }
        return;
      }
      if (!Cart.count()) return;

      var btn = $("#placeOrderBtn");
      var btnHtml = btn.innerHTML;
      var oldError = form.querySelector(".bm-form-error");
      if (oldError) oldError.remove();
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Placing your order…';

      var method = deliveryMethod();
      var now = new Date();
      var num = "BMX-" + now.getFullYear().toString().slice(2) + String(now.getMonth() + 1).padStart(2, "0") +
        String(now.getDate()).padStart(2, "0") + "-" + Math.floor(1000 + Math.random() * 9000);
      var pay = $('input[name="payment"]:checked').value;
      var order = {
        number: num,
        date: now.toISOString(),
        customer: {
          firstName: $("#firstName").value.trim(),
          lastName: $("#lastName").value.trim(),
          phone: $("#phone").value.trim(),
          email: $("#email").value.trim(),
          company: $("#company").value.trim(),
          address: method === "pickup" ? "" : $("#address").value.trim(),
          city: method === "pickup" ? "" : $("#city").value.trim(),
          notes: $("#notes").value.trim()
        },
        delivery: method,
        payment: pay,
        paymentLabel: pay === "cash" ? (method === "pickup" ? "Cash on Pickup" : "Cash on Delivery") : (($('input[name="payment"]:checked').closest(".pay-option").querySelector(".choice-title") || {}).textContent || pay),
        items: Cart.lines(),
        totals: Cart.totals(method)
      };

      window.__bmPlacing = true;
      submitOrder(order).then(function (res) {
        // The server's copy: its order number, prices and totals.
        var saved = res.order;
        store.set(KEY_LAST, saved);
        var all = store.get(KEY_ORDERS, []); all.push(saved); store.set(KEY_ORDERS, all);
        Cart.clear();
        // Online payment: continue on the provider's payment page; it sends the customer back to the thank-you page.
        if (res.redirect) { btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Taking you to payment…'; window.location.href = res.redirect; return; }
        window.location.href = bmUrl('thank-you');
      }).catch(function (err) {
        window.__bmPlacing = false;
        btn.disabled = false;
        btn.innerHTML = btnHtml;
        if (err && err.unavailable) { err.unavailable.forEach(function (id) { Cart.remove(id); }); }
        // Shown under the Place Order button, where the customer is looking.
        showFormError(form, err && err.message ? err.message : "We could not place your order. Please try again or call us.", btn);
      });
    });
  }

  /* -----------------------------------------------------------
     Orders and quotation requests go to the Laravel backend
     (routes shop.orders.store / shop.quotations.store). Only ids,
     quantities and the customer's details are sent: the server
     prices every line from the database and returns what it saved.
     ----------------------------------------------------------- */
  function postJson(url, body) {
    var token = document.querySelector('meta[name="csrf-token"]');
    return fetch(url, {
      method: "POST",
      headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": token ? token.content : "" },
      credentials: "same-origin",
      body: JSON.stringify(body)
    }).then(function (res) {
      return res.json().catch(function () { return {}; }).then(function (data) {
        if (res.ok) return data;
        var first = data && data.errors ? Object.keys(data.errors).map(function (k) { return data.errors[k][0]; })[0] : null;
        if (res.status === 419) first = "Your session expired. Please refresh the page and try again.";
        if (res.status === 429) first = "Too many attempts. Please wait a minute and try again.";
        throw { message: first || (data && data.message) || "Something went wrong. Please try again.", unavailable: data && data.unavailable };
      });
    }, function () { throw { message: "We could not reach the server. Check your connection and try again." }; });
  }

  function submitOrder(order) {
    return postJson(window.BM_ENDPOINTS.order, {
      customer: order.customer,
      delivery: order.delivery,
      payment: order.payment,
      items: order.items.map(function (l) { return { id: l.id, qty: l.qty }; })
    }).then(function (data) { return { order: data.order, redirect: data.redirect || null }; });
  }

  /* Shows a form-wide error: after `after` (e.g. the submit button) when given, else at the top of the form. */
  function showFormError(form, message, after) {
    var box = form.querySelector(".bm-form-error");
    if (!box) {
      box = document.createElement("div");
      box.className = "alert alert-danger alert-dismissible fade show bm-form-error" + (after ? " mt-3 mb-0 small" : "");
      box.setAttribute("role", "alert");
      box.innerHTML = '<span class="bm-form-error-text"></span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
      // Works without Bootstrap's JS too.
      box.querySelector(".btn-close").addEventListener("click", function () { box.remove(); });
      if (after) after.insertAdjacentElement("afterend", box);
      else form.insertBefore(box, form.firstChild);
    }
    box.querySelector(".bm-form-error-text").textContent = message;
    box.scrollIntoView({ behavior: "smooth", block: "center" });
  }

  /* ---------- Thank-you page ---------- */
  function initThankYou() {
    var box = $("#thankYou");
    if (!box) return;
    var o = store.get(KEY_LAST, null);
    if (!o) { $("#tyNoOrder").classList.remove("d-none"); box.classList.add("d-none"); return; }

    var c = o.customer;
    $("#tyName").textContent = c.firstName;
    $("#tyNumber").textContent = o.number;
    $("#tyDate").textContent = new Date(o.date).toLocaleString("en-GB", { dateStyle: "medium", timeStyle: "short" });
    $("#tyPayment").textContent = o.paymentLabel;
    $("#tyTotal").textContent = money(o.totals.total);

    $("#tyItems").innerHTML = o.items.map(function (l) {
      return '<div class="sum-line">' + thumb(l) + '<div class="flex-grow-1 min-w-0"><div class="sum-name">' + esc(l.name) + '</div>' +
        '<div class="small text-muted">' + l.qty + ' × ' + money(l.price) + '</div></div><strong class="small">' + money(l.total) + '</strong></div>';
    }).join("");
    $("#tySubtotal").textContent = money(o.totals.subtotal);
    $("#tyDelivery").textContent = o.delivery === "pickup" ? "Pickup at our yard" : "Site delivery";
    $("#tyGrand").textContent = money(o.totals.total);

    $("#tyCustomer").innerHTML =
      '<div class="fw-semibold">' + esc(c.firstName + " " + c.lastName) + '</div>' +
      (c.company ? '<div>' + esc(c.company) + '</div>' : '') +
      '<div>' + esc(c.phone) + '</div>' + (c.email ? '<div>' + esc(c.email) + '</div>' : '') +
      '<hr class="my-2">' +
      (o.delivery === "pickup"
        ? '<div><strong>Pickup</strong> at our yard:<br>' + esc(CFG.address) + '</div>'
        : '<div><strong>Deliver to:</strong><br>' + esc(c.address) + ', ' + esc(c.city) + '</div>') +
      (c.notes ? '<div class="mt-2 small text-muted">Note: ' + esc(c.notes) + '</div>' : '');

    // Online payments: the provider sends the customer back with ?payment=paid|failed|pending.
    var qs = new URLSearchParams(window.location.search);
    if (o.online && (!qs.get("order") || qs.get("order") === o.number) && qs.get("payment")) {
      o.paymentStatus = qs.get("payment");
      store.set(KEY_LAST, o);
    }
    var payState = o.paymentStatus;

    $("#tyPayInfo").innerHTML = o.online
      ? (payState === "paid"
        ? '<div class="pay-info bank"><div class="pay-info-head">' + icon("checkCircle") + '<div><strong>Payment received</strong><div class="small">We have received <strong>' +
          money(o.totals.total) + '</strong> via ' + esc(o.paymentLabel) + '. Thank you! We will now prepare your order.</div></div></div></div>'
        : payState === "failed"
        ? '<div class="pay-info cash"><div class="pay-info-head">' + icon("card") + '<div><strong>Payment not completed</strong><div class="small">Your payment of <strong>' +
          money(o.totals.total) + '</strong> did not go through. Your order is saved, so you can try again.</div></div></div>' +
          (o.retryUrl ? '<a class="btn btn-bm mt-3" href="' + esc(o.retryUrl) + '">' + icon("card") + ' Try payment again</a>' : '') + '</div>'
        : '<div class="pay-info cash"><div class="pay-info-head">' + icon("clock") + '<div><strong>Confirming your payment</strong><div class="small">We are waiting for ' + esc(o.paymentLabel) +
          ' to confirm your payment of <strong>' + money(o.totals.total) + '</strong>. This can take a few minutes; we will call you once it is confirmed.</div></div></div>' +
          (o.retryUrl ? '<a class="btn btn-bm-outline mt-3" href="' + esc(o.retryUrl) + '">' + icon("card") + ' Pay now</a>' : '') + '</div>')
      : o.payment === "bank"
      ? '<div class="pay-info bank"><div class="pay-info-head">' + icon("bank") + '<div><strong>Complete your Bank Transfer</strong><div class="small">Transfer <strong>' + money(o.totals.total) +
        '</strong> and use <strong class="mono">' + esc(o.number) + '</strong> as the payment reference.</div></div></div>' +
        '<div class="mt-3">' + bankAccountsHtml(false) + '</div>' +
        '<p class="small mt-3 mb-0">Your order is dispatched once payment is confirmed. Share your deposit slip with us on WhatsApp to speed things up.</p></div>'
      : o.payment === "cash"
      ? '<div class="pay-info cash"><div class="pay-info-head">' + icon("cash") + '<div><strong>' + esc(o.paymentLabel) + '</strong><div class="small">Please have <strong>' +
        money(o.totals.total) + '</strong> ready ' + (o.delivery === "pickup" ? 'when you collect your order.' : 'when our driver arrives.') + '</div></div></div></div>'
      : '<div class="pay-info cash"><div class="pay-info-head">' + icon("cash") + '<div><strong>' + esc(o.paymentLabel) + '</strong><div class="small">Our team will call you to arrange payment of <strong>' +
        money(o.totals.total) + '</strong>.</div></div></div></div>';

    var lines = o.items.map(function (l) { return "- " + l.qty + " x " + l.name + " (" + money(l.total) + ")"; }).join("\n");
    var msg = "Hello BuildMax, I just placed order " + o.number + ".\n" + lines + "\nTotal: " + money(o.totals.total) +
      "\nPayment: " + o.paymentLabel + "\nName: " + c.firstName + " " + c.lastName + "\nPhone: " + c.phone;
    $("#tyWhatsapp").href = "https://wa.me/" + CFG.whatsapp + "?text=" + encodeURIComponent(msg);

    // timeline label tweaks
    $("#tyStep3").textContent = o.delivery === "pickup" ? "Ready for pickup" : "Out for delivery";
  }

  /* =========================================================
     Social media icons
     ========================================================= */
  var SOCIAL_SVG = {
    linkedin: '<path d="M4.98 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1-.02-5zM3 9.75h4V21H3zM9.5 9.75h3.83v1.54h.06c.53-1 1.84-2.06 3.79-2.06 4.05 0 4.8 2.67 4.8 6.13V21h-4v-5.07c0-1.21-.02-2.77-1.69-2.77-1.69 0-1.95 1.32-1.95 2.68V21h-4z"/>',
    facebook: '<path d="M13.5 21v-7.5h2.53l.38-2.94H13.5V8.69c0-.85.24-1.43 1.46-1.43h1.56V4.63A20.9 20.9 0 0 0 14.25 4.5c-2.25 0-3.79 1.37-3.79 3.89v2.17H7.92v2.94h2.54V21z"/>',
    instagram: '<path d="M12 7.2A4.8 4.8 0 1 0 12 16.8 4.8 4.8 0 0 0 12 7.2zm0 7.9A3.1 3.1 0 1 1 12 8.9a3.1 3.1 0 0 1 0 6.2zm6.1-8.1a1.12 1.12 0 1 1-2.24 0 1.12 1.12 0 0 1 2.24 0zM21.9 8.2c-.07-1.5-.41-2.83-1.51-3.92S17.97 2.84 16.47 2.77C14.92 2.68 9.08 2.68 7.53 2.77 6.04 2.84 4.71 3.18 3.61 4.27S2.17 6.7 2.1 8.2c-.09 1.55-.09 6.2 0 7.75.07 1.5.41 2.83 1.51 3.92s2.42 1.43 3.92 1.51c1.55.09 7.39.09 8.94 0 1.5-.07 2.83-.41 3.92-1.51s1.43-2.42 1.51-3.92c.09-1.55.09-6.19 0-7.74zm-2.07 9.4a3.15 3.15 0 0 1-1.78 1.78c-1.23.49-4.15.38-5.5.38s-4.29.11-5.52-.38a3.15 3.15 0 0 1-1.78-1.78c-.49-1.23-.38-4.15-.38-5.5s-.11-4.29.38-5.52a3.15 3.15 0 0 1 1.78-1.78C6.26 4.31 9.18 4.42 10.55 4.42s4.29-.11 5.52.38a3.15 3.15 0 0 1 1.78 1.78c.49 1.23.38 4.15.38 5.52s.11 4.27-.38 5.5z"/>',
    x: '<path d="M17.75 3h3.07l-6.71 7.67L22 21h-6.18l-4.84-6.33L5.44 21H2.37l7.18-8.2L2 3h6.34l4.37 5.78zm-1.08 16.18h1.7L7.4 4.73H5.58z"/>',
    tiktok: '<path d="M12.53.02C13.84 0 15.14.01 16.44 0c.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>',
    whatsapp: '<path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35zM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88zm8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.48-8.41z"/>',
    youtube: '<path d="M21.58 7.19a2.5 2.5 0 0 0-1.76-1.77C18.25 5 12 5 12 5s-6.25 0-7.82.42A2.5 2.5 0 0 0 2.42 7.19 26.2 26.2 0 0 0 2 12a26.2 26.2 0 0 0 .42 4.81 2.5 2.5 0 0 0 1.76 1.77C5.75 19 12 19 12 19s6.25 0 7.82-.42a2.5 2.5 0 0 0 1.76-1.77A26.2 26.2 0 0 0 22 12a26.2 26.2 0 0 0-.42-4.81zM10 15V9l5.2 3z"/>'
  };
  function socialIcon(key) { return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' + (SOCIAL_SVG[key] || "") + '</svg>'; }
  /* Share buttons for the current page (product pages and blog posts). */
  function renderShare(root) {
    $all("[data-share]", root).forEach(function (box) {
      var url = box.dataset.shareUrl || location.href, title = box.dataset.shareTitle || document.title;
      var u = encodeURIComponent(url), t = encodeURIComponent(title);
      var nets = [
        ["whatsapp", "WhatsApp", "https://wa.me/?text=" + encodeURIComponent(title + " " + url)],
        ["facebook", "Facebook", "https://www.facebook.com/sharer/sharer.php?u=" + u],
        ["x", "X", "https://twitter.com/intent/tweet?url=" + u + "&text=" + t],
        ["linkedin", "LinkedIn", "https://www.linkedin.com/sharing/share-offsite/?url=" + u]
      ];
      box.innerHTML = nets.map(function (n) {
        return '<a class="share-link share-' + n[0] + '" href="' + esc(n[2]) + '" target="_blank" rel="noopener" aria-label="Share on ' + n[1] + '" title="Share on ' + n[1] + '">' + socialIcon(n[0]) + '</a>';
      }).join("") + '<button type="button" class="share-link share-copy" data-copy-link="' + esc(url) + '" aria-label="Copy link" title="Copy link">' + icon("copy") + '</button>';
    });
  }
  document.addEventListener("click", function (e) {
    var b = e.target.closest("[data-copy-link]");
    if (!b) return;
    var done = function () { toast(icon("check") + "<span>Link copied</span>"); };
    try { navigator.clipboard.writeText(b.dataset.copyLink).then(done, function () {}); } catch (err) { /* ignore */ }
  });

  function renderSocial() {
    $all("[data-social]").forEach(function (box) {
      box.innerHTML = (CFG.social || []).map(function (s) {
        return '<a class="social-link" href="' + esc(s.url) + '"' + (s.url === "#" ? '' : ' target="_blank" rel="noopener"') + ' aria-label="BuildMax on ' + esc(s.name) + '" title="' + esc(s.name) + '">' + (SOCIAL_SVG[s.icon] ? socialIcon(s.icon) : (s.iconSvg || s.name)) + '</a>';
      }).join("");
    });
  }

  /* =========================================================
     Estimator: quantity = ceil(value × per + base)
     ========================================================= */
  function estimate(items, value) {
    return items.map(function (it) {
      var p = byId(it.id); if (!p) return null;
      var q = Math.ceil((value || 0) * (it.per || 0) + (it.base || 0) - 1e-9);
      return q > 0 ? { p: p, qty: q } : null;
    }).filter(Boolean);
  }
  function estimateTable(lines, prefix) {
    var total = 0;
    var rows = lines.map(function (l, i) {
      var line = l.p.price * l.qty; total += line;
      return '<div class="est-row" data-row="' + i + '">' +
        '<div class="est-prod"><img src="' + esc(imgOf(l.p)) + '" alt="" loading="lazy"><div class="min-w-0"><div class="est-name">' + esc(l.p.name) + '</div>' +
        '<div class="small text-muted">' + esc(l.p.unit) + ' · ' + money(l.p.price) + '</div></div></div>' +
        '<div class="est-qty"><div class="qty-control qty-sm" data-standalone data-est="' + prefix + '"><button type="button" class="qty-btn" data-qty-dec aria-label="Decrease">' + icon("minus") + '</button>' +
        '<input type="number" class="qty-input" min="0" max="9999" value="' + l.qty + '" data-est-qty="' + l.p.id + '" aria-label="Quantity of ' + esc(l.p.name) + '">' +
        '<button type="button" class="qty-btn" data-qty-inc aria-label="Increase">' + icon("plus") + '</button></div></div>' +
        '<div class="est-line"><strong data-est-line="' + l.p.id + '">' + money(line) + '</strong></div></div>';
    }).join("");
    return '<div class="est-table">' + rows + '</div>' +
      '<div class="est-total"><span>Estimated materials total</span><strong data-est-total="' + prefix + '">' + money(total) + '</strong></div>';
  }
  function readEstimate(root) {
    return $all("[data-est-qty]", root).map(function (inp) {
      return { id: inp.dataset.estQty, qty: Math.max(0, parseInt(inp.value, 10) || 0) };
    }).filter(function (x) { return x.qty > 0; });
  }
  function refreshEstimateTotals(root) {
    var total = 0;
    $all("[data-est-qty]", root).forEach(function (inp) {
      var p = byId(inp.dataset.estQty), q = Math.max(0, parseInt(inp.value, 10) || 0);
      var line = p.price * q; total += line;
      var cell = $('[data-est-line="' + p.id + '"]', root); if (cell) cell.textContent = money(line);
    });
    var t = $("[data-est-total]", root); if (t) t.textContent = money(total);
  }
  function addLinesToCart(lines) {
    if (!lines.length) return;
    var items = Cart.items();
    lines.forEach(function (l) {
      var f = items.find(function (i) { return i.id === l.id; });
      if (f) f.qty = Math.min(9999, f.qty + l.qty); else items.push({ id: l.id, qty: Math.min(9999, l.qty) });
    });
    Cart.save(items);
    updateBadges(true);
    toast(icon("checkCircle") + '<span><strong>' + lines.length + ' products</strong> added to your cart. <a href="' + bmUrl('cart') + '" class="toast-link">View cart</a></span>');
  }

  /* =========================================================
     Request a Quote (details form → printable quotation request)
     ========================================================= */
  var KEY_QLAST = "bm_last_quote", KEY_QUOTES = "bm_quotes";

  function slugify(t) { return String(t).toLowerCase().replace(/&/g, "and").replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, ""); }

  function initQuote() {
    var root = $("#quotePage"); if (!root) return;
    if ((location.hash || "") === "#view") { var last = store.get(KEY_QLAST, null); if (last) { showQuoteDoc(last); return; } }
    // Coming from a service card (quote.html#residential-construction): pre-select that service
    var typeSel = $("#qType");
    function preselect() {
      var want = (location.hash || "").slice(1);
      if (want && typeSel) $all("option", typeSel).forEach(function (o) { if (o.value && slugify(o.value) === want) typeSel.value = o.value; });
    }
    preselect(); window.addEventListener("hashchange", preselect);
    var dateInput = $("#qDate");
    if (dateInput) { try { dateInput.min = new Date().toISOString().slice(0, 10); } catch (e) { /* ignore */ } }

    $("#quoteForm").addEventListener("submit", function (e) {
      e.preventDefault();
      var form = e.target; form.classList.add("was-validated");
      if (!form.checkValidity()) { var bad = form.querySelector(":invalid"); if (bad) bad.focus(); return; }
      var now = new Date(), valid = new Date(now.getTime() + CFG.quoteValidityDays * 86400000);
      var q = {
        number: "BMQ-" + now.getFullYear().toString().slice(2) + String(now.getMonth() + 1).padStart(2, "0") + String(now.getDate()).padStart(2, "0") + "-" + Math.floor(1000 + Math.random() * 9000),
        date: now.toISOString(), validUntil: valid.toISOString(),
        customer: {
          name: $("#qName").value.trim(), company: $("#qCompany").value.trim(), phone: $("#qPhone").value.trim(), email: $("#qEmail").value.trim(),
          type: $("#qType").value, location: $("#qLocation").value.trim(), budget: $("#qBudget").value.trim(), start: $("#qDate").value, notes: $("#qNotes").value.trim()
        }
      };
      var qBtn = form.querySelector('[type="submit"]'), qBtnHtml = qBtn ? qBtn.innerHTML : "";
      if (qBtn) { qBtn.disabled = true; qBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Sending…'; }
      submitQuote(q).then(function (saved) {
        // The server's copy: its quotation number and validity date.
        store.set(KEY_QLAST, saved);
        var all = store.get(KEY_QUOTES, []); all.push(saved); store.set(KEY_QUOTES, all);
        try { history.replaceState(null, "", "#view"); } catch (err) { /* ignore */ }
        showQuoteDoc(saved);
        window.scrollTo(0, 0);
      }).catch(function (err) {
        if (qBtn) { qBtn.disabled = false; qBtn.innerHTML = qBtnHtml; }
        showFormError(form, err && err.message ? err.message : "We could not send your request. Please try again or call us.");
      });
    });
  }

  /* submitQuote(quote): hook for your backend, like submitOrder() */
  function submitQuote(q) {
    return postJson(window.BM_ENDPOINTS.quote, { customer: q.customer }).then(function (data) { return data.quote; });
  }

  function showQuoteDoc(q) {
    $("#quoteBuilder").classList.add("d-none"); $("#quoteDoc").classList.remove("d-none");
    var c = q.customer, d = function (iso) { return new Date(iso).toLocaleDateString("en-GB", { day: "numeric", month: "short", year: "numeric" }); };
    var row = function (k, v) { return v ? '<tr><th>' + k + '</th><td>' + esc(v) + '</td></tr>' : ''; };
    $("#qdBody").innerHTML =
      '<div class="qd-head"><div><img src="' + bmAsset('img/brand/logo-mark.png') + '" alt="" class="qd-logo"><img src="' + bmAsset('img/brand/wordmark.png') + '" alt="BuildMax Contractors (U) Ltd" class="qd-word"></div>' +
      '<div class="text-end"><div class="qd-title">QUOTATION REQUEST</div><div class="mono fw-bold">' + esc(q.number) + '</div></div></div>' +
      '<div class="row g-3 qd-meta"><div class="col-sm-6"><div class="k">To</div><strong>' + esc(CFG.legalName) + '</strong><br>' + esc(CFG.address) + '<br>' + esc(CFG.phone) + '<br>' + esc(CFG.email) + '</div>' +
      '<div class="col-sm-6"><div class="k">From</div><strong>' + esc(c.name) + '</strong>' + (c.company ? '<br>' + esc(c.company) : '') + '<br>' + esc(c.phone) + (c.email ? '<br>' + esc(c.email) : '') + '</div>' +
      '<div class="col-6 col-sm-3"><div class="k">Date</div>' + d(q.date) + '</div><div class="col-6 col-sm-3"><div class="k">Valid until</div>' + d(q.validUntil) + '</div></div>' +
      '<table class="table pd-specs qd-details"><tbody>' + row("Request type", c.type) + row("Site location", c.location) + row("Estimated budget", c.budget) +
      row("Preferred start / delivery", c.start ? d(c.start) : "") + '</tbody></table>' +
      '<div class="qd-notes"><div class="k">Project / materials required</div>' + esc(c.notes).replace(/\n/g, "<br>") + '</div>' +
      '<p class="small text-muted mb-0 mt-3">BuildMax Contractors will review this request and send a priced quotation, valid for ' + CFG.quoteValidityDays + ' days, after confirming quantities, availability and delivery.</p>';
    var msg = "Hello BuildMax, I'd like a quotation (ref " + q.number + ").\nType: " + c.type + (c.location ? "\nLocation: " + c.location : "") +
      (c.budget ? "\nBudget: " + c.budget : "") + (c.start ? "\nStart/delivery: " + d(c.start) : "") + "\nDetails: " + c.notes +
      "\nName: " + c.name + (c.company ? " (" + c.company + ")" : "") + "\nPhone: " + c.phone + (c.email ? "\nEmail: " + c.email : "");
    $("#qdWhatsapp").href = "https://wa.me/" + CFG.whatsapp + "?text=" + encodeURIComponent(msg);
    $("#qdEmail").href = "mailto:" + CFG.email + "?subject=" + encodeURIComponent("Quotation request " + q.number) + "&body=" + encodeURIComponent(msg);
    $("#qdPrint").onclick = function () { try { window.print(); } catch (err) { /* ignore */ } };
  }

  /* qty buttons inside estimator / quote tables fire an event so totals refresh */
  document.addEventListener("click", function (e) {
    var b = e.target.closest("[data-est] [data-qty-inc], [data-est] [data-qty-dec]");
    if (!b) return;
    e.stopPropagation();
    var inp = b.closest(".qty-control").querySelector("input");
    var v = Math.max(0, (parseInt(inp.value, 10) || 0) + (b.hasAttribute("data-qty-inc") ? 1 : -1));
    inp.value = v;
    var host = b.closest("[data-est-root]") || $("#quotePage");
    if (host) { refreshEstimateTotals(host); host.dispatchEvent(new CustomEvent("est:change")); }
  }, true);

  /* =========================================================
     Deals & Offers
     ========================================================= */
  function dealBanner(d) {
    var ends = d.ends ? new Date(d.ends + "T23:59:59") : null;
    return '<div class="col-md-4"><a href="' + esc(d.link) + '" class="deal-banner"><span class="deal-tag">' + esc(d.tag) + '</span><h3>' + esc(d.title) + '</h3><p>' + esc(d.text) + '</p>' +
      '<span class="deal-foot">' + (ends ? icon("clock") + ' Ends ' + ends.toLocaleDateString("en-GB", { day: "numeric", month: "short", year: "numeric" }) : icon("file") + ' Ongoing offer') + '<span class="deal-go">' + icon("arrowRight") + '</span></span></a></div>';
  }
  function initDeals() {
    var b = $("#dealBanners"); if (b) b.innerHTML = (window.BM_DEALS || []).map(dealBanner).join("");
    var g = $("#dealGrid");
    if (g) {
      var list = PRODUCTS.filter(function (p) { return p.oldPrice; }).sort(function (a, c) { return pctOff(c) - pctOff(a); });
      g.innerHTML = list.map(productCard).join("");
      var n = $("#dealCount"); if (n) n.textContent = list.length + " products on offer";
    }
  }

  /* =========================================================
     Gallery (photos from the company profile)
     ========================================================= */
  var GALLERY_CATS = window.BM_GALLERY_CATS || {}; // category key → name, from the admin (Photo Gallery)
  function galleryItem(g, i) {
    return '<figure class="gal-item" data-gcat="' + esc(g.cat) + '"><button type="button" data-gal="' + i + '" aria-label="Open photo: ' + esc(g.caption) + '">' +
      '<img src="' + esc(g.thumb) + '" alt="' + esc(g.caption) + '" loading="lazy"><span class="gal-zoom">' + icon("search") + '</span></button>' +
      '<figcaption>' + esc(g.caption) + '<span>' + esc(GALLERY_CATS[g.cat] || "") + '</span></figcaption></figure>';
  }
  function initGallery() {
    var G = window.BM_GALLERY || [];
    var grid = $("#galleryGrid");
    if (grid) {
      var counts = {}; G.forEach(function (g) { counts[g.cat] = (counts[g.cat] || 0) + 1; });
      $("#galleryFilters").innerHTML = '<button class="cat-pill active" data-gfilter="all">All <b>' + G.length + '</b></button>' +
        Object.keys(GALLERY_CATS).filter(function (k) { return counts[k]; }).map(function (k) { return '<button class="cat-pill" data-gfilter="' + esc(k) + '">' + esc(GALLERY_CATS[k]) + ' <b>' + counts[k] + '</b></button>'; }).join("");
      grid.innerHTML = G.map(galleryItem).join("");
      $("#galleryFilters").addEventListener("click", function (e) {
        var b = e.target.closest("[data-gfilter]"); if (!b) return;
        $all("[data-gfilter]").forEach(function (x) { x.classList.toggle("active", x === b); });
        $all(".gal-item", grid).forEach(function (it) { it.classList.toggle("d-none", b.dataset.gfilter !== "all" && it.dataset.gcat !== b.dataset.gfilter); });
      });
    }
    var teaser = $("#galleryTeaser");
    if (teaser) teaser.innerHTML = G.filter(function (g) { return g.cat !== "designs"; }).slice(0, 6).map(function (g) { return galleryItem(g, G.indexOf(g)); }).join("");

    // lightbox
    var m = $("#lightbox"); if (!m || !window.bootstrap) return;
    var idx = 0;
    function visible() { return $all(".gal-item:not(.d-none) [data-gal]").map(function (b) { return parseInt(b.dataset.gal, 10); }); }
    function show(i) {
      idx = i; var g = G[i];
      $("#lbImg").src = g.src; $("#lbImg").alt = g.caption; $("#lbCap").textContent = g.caption;
      var v = visible(); $("#lbCount").textContent = (v.indexOf(i) + 1) + " / " + v.length;
    }
    function step(d) { var v = visible(); var k = v.indexOf(idx); show(v[(k + d + v.length) % v.length]); }
    document.addEventListener("click", function (e) {
      var b = e.target.closest("[data-gal]"); if (!b) return;
      show(parseInt(b.dataset.gal, 10)); bootstrap.Modal.getOrCreateInstance(m).show();
    });
    $("#lbPrev").onclick = function () { step(-1); };
    $("#lbNext").onclick = function () { step(1); };
    m.addEventListener("keydown", function (e) { if (e.key === "ArrowLeft") step(-1); if (e.key === "ArrowRight") step(1); });
  }

  /* =========================================================
     Projects: category filter on the cards, and the photo gallery on a project's page
     (main viewer, slideshow, thumbnails with "Load more", swipe, keys, full screen)
     ========================================================= */
  function initProjectFilters() {
    var bar = $("#projectFilters"), grid = $("#projectGrid");
    if (!bar || !grid) return;
    bar.addEventListener("click", function (e) {
      var b = e.target.closest("[data-pfilter]"); if (!b) return;
      $all("[data-pfilter]", bar).forEach(function (x) { x.classList.toggle("active", x === b); });
      $all("[data-pcat]", grid).forEach(function (card) {
        card.classList.toggle("d-none", b.dataset.pfilter !== "all" && card.dataset.pcat !== b.dataset.pfilter);
      });
    });
  }

  function initProjectGallery() {
    var root = $("#projectGallery"), P = window.BM_PROJECT_PHOTOS || [];
    if (!root || !P.length) return;
    var main = $("#pgMain"), count = $("#pgCount"), playBtn = $("#pgPlay"), bar = $("#pgProgress");
    var thumbs = $all("[data-pg-go]", root), more = $("#pgMore");
    var idx = 0, timer = null, DELAY = 4000;
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // Preload neighbours so the slideshow does not flash.
    function preload(i) { var im = new Image(); im.src = P[(i + P.length) % P.length].src; }

    function revealThumb(i) {
      var t = thumbs[i]; if (!t) return;
      if (t.classList.contains("d-none")) { // show every hidden thumb up to this one
        for (var k = 0; k <= i; k++) thumbs[k].classList.remove("d-none");
        updateMore();
      }
      var box = $("#pgThumbs");
      if (box && box.scrollWidth > box.clientWidth) box.scrollTo({ left: t.offsetLeft - box.clientWidth / 2 + t.clientWidth / 2, behavior: reduce ? "auto" : "smooth" });
    }
    function show(i) {
      idx = (i + P.length) % P.length;
      main.classList.add("is-fading");
      setTimeout(function () {
        main.src = P[idx].src; main.alt = P[idx].caption;
        main.classList.remove("is-fading");
      }, reduce ? 0 : 140);
      if (count) count.textContent = (idx + 1) + " / " + P.length;
      thumbs.forEach(function (t, k) { t.classList.toggle("active", k === idx); t.setAttribute("aria-current", k === idx ? "true" : "false"); });
      revealThumb(idx);
      preload(idx + 1); preload(idx - 1);
      if (timer) restartBar();
    }
    function restartBar() {
      if (!bar) return;
      bar.style.transition = "none"; bar.style.width = "0";
      void bar.offsetWidth; // restart the CSS transition
      bar.style.transition = "width " + DELAY + "ms linear"; bar.style.width = "100%";
    }
    function play() {
      if (timer || P.length < 2) return;
      timer = setInterval(function () { show(idx + 1); }, DELAY);
      root.classList.add("is-playing");
      if (playBtn) { playBtn.setAttribute("aria-pressed", "true"); playBtn.innerHTML = icon("pause") + '<span class="pg-play-label">Pause</span>'; }
      restartBar();
    }
    function stop() {
      if (!timer) return;
      clearInterval(timer); timer = null;
      root.classList.remove("is-playing");
      if (playBtn) { playBtn.setAttribute("aria-pressed", "false"); playBtn.innerHTML = icon("play") + '<span class="pg-play-label">Slideshow</span>'; }
      if (bar) { bar.style.transition = "none"; bar.style.width = "0"; }
    }
    function updateMore() {
      if (!more) return;
      var hidden = thumbs.filter(function (t) { return t.classList.contains("d-none"); }).length;
      if (!hidden) { more.parentNode.classList.add("d-none"); return; }
      more.innerHTML = 'Load more photos <span class="text-muted">(' + hidden + ' more)</span>';
    }

    root.addEventListener("click", function (e) {
      var s = e.target.closest("[data-pg-step]");
      if (s) { stop(); show(idx + parseInt(s.dataset.pgStep, 10)); return; }
      var g = e.target.closest("[data-pg-go]");
      if (g) { stop(); show(parseInt(g.dataset.pgGo, 10)); return; }
      if (e.target.closest("#pgPlay")) { timer ? stop() : play(); return; }
      if (e.target.closest("#pgMore")) {
        var n = parseInt(more.dataset.step, 10) || 8;
        thumbs.filter(function (t) { return t.classList.contains("d-none"); }).slice(0, n).forEach(function (t) { t.classList.remove("d-none"); });
        updateMore(); return;
      }
      if (e.target.closest("[data-pg-open]")) openLightbox();
    });

    // Arrow keys when the gallery has focus; swipe on touch screens.
    root.addEventListener("keydown", function (e) {
      if (e.key === "ArrowLeft") { stop(); show(idx - 1); }
      if (e.key === "ArrowRight") { stop(); show(idx + 1); }
    });
    var stage = $(".pg-stage", root), x0 = null;
    stage.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    stage.addEventListener("touchend", function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0; x0 = null;
      if (Math.abs(dx) > 40) { stop(); show(idx + (dx < 0 ? 1 : -1)); }
    });
    // Pause while the tab is hidden.
    document.addEventListener("visibilitychange", function () { if (document.hidden) stop(); });

    // Full screen: the site's shared lightbox, kept in step with the main viewer.
    var lb = $("#lightbox");
    function lbShow() {
      $("#lbImg").src = P[idx].src; $("#lbImg").alt = P[idx].caption;
      $("#lbCap").textContent = P[idx].caption; $("#lbCount").textContent = (idx + 1) + " / " + P.length;
    }
    function openLightbox() {
      if (!lb || !window.bootstrap) { window.open(P[idx].src, "_blank"); return; }
      lbShow(); bootstrap.Modal.getOrCreateInstance(lb).show();
    }
    if (lb) {
      var single = P.length < 2;
      $("#lbPrev").classList.toggle("invisible", single); $("#lbNext").classList.toggle("invisible", single);
      $("#lbPrev").onclick = function () { stop(); show(idx - 1); lbShow(); };
      $("#lbNext").onclick = function () { stop(); show(idx + 1); lbShow(); };
      lb.addEventListener("keydown", function (e) {
        if (e.key === "ArrowLeft") $("#lbPrev").onclick();
        if (e.key === "ArrowRight") $("#lbNext").onclick();
      });
    }

    updateMore();
    preload(1);
  }

  /* =========================================================
     Product slider (scroll-snap track with arrows, dots, autoplay)
     ========================================================= */
  function initSlider(root, prev, next, dotsBox) {
    if (!root) return;
    var track = $(".slider-track", root), timer = null, paused = false;
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    function slides() { return Array.prototype.slice.call(track.children); }
    function step() { var s = slides()[0]; if (!s) return 0; var gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap) || 0; return s.getBoundingClientRect().width + gap; }
    function perView() { return Math.max(1, Math.round(track.clientWidth / step())); }
    function pages() { return Math.max(1, slides().length - perView() + 1); }
    function index() { return Math.round(track.scrollLeft / step()); }
    function go(i) {
      var n = pages(); if (i < 0) i = n - 1; if (i >= n) i = 0;
      track.scrollTo({ left: i * step(), behavior: reduce ? "auto" : "smooth" });
    }
    // Slim progress line under the slider (replaces one dot per slide)
    var thumb = null;
    if (dotsBox) {
      dotsBox.innerHTML = '<span class="slider-progress"><i></i></span>';
      dotsBox.removeAttribute("role"); dotsBox.setAttribute("aria-hidden", "true");
      thumb = $("i", dotsBox);
    }
    function renderDots() {
      if (!thumb) return;
      var max = track.scrollWidth - track.clientWidth;
      var frac = track.clientWidth / Math.max(1, track.scrollWidth);
      var pos = max > 0 ? track.scrollLeft / max : 0;
      thumb.style.width = (frac * 100) + "%";
      thumb.style.left = (pos * (1 - frac) * 100) + "%";
    }
    if (prev) prev.addEventListener("click", function () { go(index() - 1); restart(); });
    if (next) next.addEventListener("click", function () { go(index() + 1); restart(); });
    var raf = 0; track.addEventListener("scroll", function () { if (!raf) raf = requestAnimationFrame(function () { raf = 0; renderDots(); }); }, { passive: true });
    track.addEventListener("keydown", function (e) { if (e.key === "ArrowRight") { go(index() + 1); e.preventDefault(); } if (e.key === "ArrowLeft") { go(index() - 1); e.preventDefault(); } });
    // drag to scroll with a mouse
    var drag = null;
    track.addEventListener("pointerdown", function (e) { if (e.pointerType !== "mouse") return; drag = { x: e.clientX, left: track.scrollLeft, moved: false }; });
    window.addEventListener("pointermove", function (e) { if (!drag) return; var dx = e.clientX - drag.x; if (Math.abs(dx) > 5) { drag.moved = true; track.classList.add("dragging"); } track.scrollLeft = drag.left - dx; });
    window.addEventListener("pointerup", function () { if (!drag) return; var moved = drag.moved; drag = null; track.classList.remove("dragging"); if (moved) { go(index()); track.addEventListener("click", function stop(ev) { ev.preventDefault(); ev.stopPropagation(); track.removeEventListener("click", stop, true); }, true); } });
    // autoplay
    function restart() { clearInterval(timer); if (!reduce) timer = setInterval(function () { if (!paused && !document.hidden) go(index() + 1); }, 4500); }
    ["mouseenter", "focusin", "touchstart"].forEach(function (ev) { root.addEventListener(ev, function () { paused = true; }, { passive: true }); });
    ["mouseleave", "focusout"].forEach(function (ev) { root.addEventListener(ev, function () { paused = false; }); });
    window.addEventListener("resize", renderDots);
    renderDots(); restart();
  }

  /* =========================================================
     Home extras
     ========================================================= */
  function initHomeExtras() {
    var d = $("#homeDeals");
    if (d) {
      d.innerHTML = PRODUCTS.filter(function (p) { return p.oldPrice; }).sort(function (a, c) { return pctOff(c) - pctOff(a); }).map(productCard).join("");
      initSlider($("#dealsSlider"), $("#dealsPrev"), $("#dealsNext"), $("#dealsDots"));
    }
    var cl = $("#clientList");
    if (cl) cl.innerHTML = (window.BM_CLIENTS || []).map(function (c) { return '<div class="client-chip">' + icon("building") + '<span>' + esc(c) + '</span></div>'; }).join("");
  }

  function initProcess() {
    var box = $("#processList"); if (!box) return;
    box.innerHTML = (window.BM_PROCESS || []).map(function (s, i) {
      // Icon, title and a short summary for each stage (no stage numbers or bullet lists).
      var ic = s.iconSvg ? '<span class="ic">' + s.iconSvg + '</span>' : (s.icon ? icon(s.icon) : '');
      return '<div class="col-md-6 col-lg-3"><div class="process-card h-100">' +
        (s.image ? '<img class="process-photo" src="' + esc(s.image) + '" alt="" loading="lazy">' : '') +
        (ic ? '<div class="mb-3"><span class="process-icon">' + ic + '</span></div>' : '') +
        '<h3>' + esc(s.title) + '</h3><p class="process-summary mb-0">' + esc(s.summary || "") + '</p></div></div>';
    }).join("") + '<div class="col-md-6 col-lg-3"><a href="' + bmUrl('quote') + '" class="process-cta h-100"><span class="process-icon">' + icon("arrowRight") + '</span>' +
      '<h3>Start your project</h3><p>Talk to us about your plans or request a quotation for materials.</p><span class="fw-bold">Get in touch ' + icon("arrowRight") + '</span></a></div>';
  }

  /* =========================================================
     Product details page (product.html#<product-id>)
     ========================================================= */
  function initProduct() {
    var root = $("#productPage"); if (!root) return;
    function render() {
      var id = (location.hash || "").replace("#", ""), p = byId(id);
      $("#pdNotFound").classList.toggle("d-none", !!p);
      $("#pdMain").classList.toggle("d-none", !p);
      if (!p) { document.title = "Product not found | BuildMax Contractors"; return; }
      var c = catOf(p.cat), off = pctOff(p);
      document.title = p.name + " | BuildMax Contractors";
      if ($("#pdCrumb")) $("#pdCrumb").innerHTML = '<li class="breadcrumb-item"><a href="' + bmUrl('index') + '">Home</a></li><li class="breadcrumb-item"><a href="' + bmUrl('shop') + '">Shop</a></li>' +
        '<li class="breadcrumb-item"><a href="' + bmUrl('shop') + '#' + c.slug + '">' + esc(c.name) + '</a></li><li class="breadcrumb-item active" aria-current="page">' + esc(p.name) + '</li>';
      $("#pdMedia").innerHTML = badgeHtml(p) + '<img src="' + esc(imgOf(p)) + '" alt="' + esc(p.name) + '">';
      $("#pdCat").textContent = c.name; $("#pdCat").href = bmUrl('shop') + "#" + c.slug;
      $("#pdName").textContent = p.name;
      $("#pdUnit").textContent = p.unit;
      if ($("#pdStock")) $("#pdStock").innerHTML = stockHtml(p);
      var add = $("#pdAdd");
      add.disabled = !inStock(p);
      add.querySelector("span:not(.ic)").textContent = inStock(p) ? "Add to Cart" : "Out of Stock";
      if ($("#pdWa")) { $("#pdWa").dataset.waProduct = p.id; $("#pdWa").href = waHref(waProductText(p, 1)); }
      if ($("#pdShare")) { $("#pdShare").dataset.shareTitle = p.name + " | " + (CFG.company || "BuildMax"); renderShare($("#pdShare").parentNode); }
      $("#pdPrice").innerHTML = money(p.price) + (p.oldPrice ? '<s>' + money(p.oldPrice) + '</s><span class="pd-save">Save ' + money(p.oldPrice - p.price) + ' (' + off + '%)</span>' : '');
      $("#pdDesc").textContent = p.desc;
      $("#pdQty").value = 1;
      $("#pdSpecs").innerHTML =
        '<tr><th>Category</th><td><a href="' + bmUrl('shop') + '#' + c.slug + '">' + esc(c.name) + '</a></td></tr>' +
        '<tr><th>Unit</th><td>' + esc(p.unit) + '</td></tr>' +
        '<tr><th>Product code</th><td class="mono">' + esc(p.id.toUpperCase()) + '</td></tr>' +
        '<tr><th>Payment</th><td>Cash on Delivery / Pickup or Bank Transfer</td></tr>' +
        '<tr><th>Delivery</th><td>Site delivery or pickup at our yard</td></tr>';
      var rel = relatedFor([p.id], 4);
      $("#pdRelatedWrap").classList.toggle("d-none", !rel.length);
      $("#pdRelated").innerHTML = rel.map(productCard).join("");
      var relIds = rel.map(function (r) { return r.id; });
      var more = PRODUCTS.filter(function (q) { return q.cat === p.cat && q.id !== p.id && relIds.indexOf(q.id) === -1; }).slice(0, 4);
      $("#pdMoreWrap").classList.toggle("d-none", !more.length);
      $("#pdMoreTitle").innerHTML = 'More in <span>' + esc(c.name) + '</span>';
      $("#pdMore").innerHTML = more.map(productCard).join("");
      $("#pdMoreLink").href = bmUrl('shop') + "#" + c.slug;
    }
    $("#pdAdd").addEventListener("click", function () { var id = (location.hash || "").replace("#", ""); addToCart(id, $("#pdQty").value, this); });
    window.addEventListener("hashchange", function () { render(); window.scrollTo(0, 0); });
    render();
  }

  /* ---------- Shared bits ---------- */
  function initShared() {
    hydrateIcons(document);
    $all("[data-year]").forEach(function (el) { el.textContent = new Date().getFullYear(); });
    $all("[data-cfg]").forEach(function (el) { el.textContent = CFG[el.dataset.cfg]; });
    $all("[data-cfg-money]").forEach(function (el) { el.textContent = money(CFG[el.dataset.cfgMoney]); });
    $all("[data-wa]").forEach(function (el) { el.href = waHref(el.dataset.wa); });

    // shop dropdown in nav: three ways to shop
    var dd = $("#navCatMenu");
    if (dd) dd.innerHTML =
      '<li class="dd-cols"><div class="dd-col"><div class="dd-head">Product categories</div>' + CATS.map(function (c) {
        return '<a class="dropdown-item" href="' + bmUrl('shop') + '#' + c.slug + '">' + icon(c.icon) + esc(c.name) + '</a>';
      }).join("") + '</div><div class="dd-col"><div class="dd-head">Shop by trade</div>' + TRADES.map(function (t) {
        return '<a class="dropdown-item" href="' + bmUrl('shop') + '#trade-' + t.slug + '">' + icon(t.icon) + esc(t.name) + '</a>';
      }).join("") + '</div><div class="dd-col"><div class="dd-head">Shop by project</div>' + PROJECTS.map(function (p) {
        return '<a class="dropdown-item" href="' + bmUrl('shop') + '#project-' + p.slug + '">' + icon(p.icon) + esc(p.name) + '</a>';
      }).join("") + '</div></li>' +
      '<li><hr class="dropdown-divider"></li>' +
      '<li><a class="dropdown-item fw-semibold" href="' + bmUrl('shop') + '">' + icon("grid") + 'All Products</a></li>';

    // footer categories
    var fc = $("#footerCats");
    if (fc) fc.innerHTML = CATS.map(function (c) { return '<li><a href="' + bmUrl('shop') + '#' + c.slug + '">' + esc(c.name) + '</a></li>'; }).join("");

    // navbar shadow on scroll
    var nav = $(".bm-navbar");
    var onScroll = function () { if (nav) nav.classList.toggle("scrolled", window.scrollY > 10); };
    window.addEventListener("scroll", onScroll, { passive: true }); onScroll();

    // reveal on scroll
    if ("IntersectionObserver" in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); } });
      }, { threshold: 0.12 });
      $all(".reveal").forEach(function (el) { io.observe(el); });
    } else { $all(".reveal").forEach(function (el) { el.classList.add("in"); }); }

    // animated counters
    $all("[data-count-to]").forEach(function (el) {
      var target = parseInt(el.dataset.countTo, 10), started = false;
      var run = function () {
        if (started) return; started = true;
        var t0 = performance.now(), dur = 1400;
        (function step(t) {
          var k = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - k, 3);
          el.textContent = Math.round(target * e).toLocaleString("en-US");
          if (k < 1) requestAnimationFrame(step);
        })(t0);
      };
      if ("IntersectionObserver" in window) {
        var o2 = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { run(); o2.disconnect(); } }, { threshold: 0.4 });
        o2.observe(el);
      } else run();
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initShared();
    updateBadges(false);
    renderMiniCart();
    renderSocial();
    renderShare(document);
    var page = document.body.dataset.page;
    if (page === "home") { initHome(); initHomeExtras(); initGallery(); }
    if (page === "deals") initDeals();
    if (page === "projects") initProjectFilters();
    if (page === "gallery") initGallery();
    if (page === "project") initProjectGallery();
    if (page === "quote") initQuote();
    if (page === "product") initProduct();
    if (page === "about") { initProcess(); initHomeExtras(); }
    if (page === "services") { initServices(); initProcess(); }
    if (page === "shop") initShop();
    if (page === "cart") renderCartPage();
    if (page === "checkout") { initCheckout(); renderCheckoutSummary(); }
    if (page === "thankyou") initThankYou();
    hydrateIcons(document);
  });
})();
