/* Drivrr Group — Lightweight Vanilla JS (Navigation, Product Filter, GDPR Cookie Consent) */
(function () {
  'use strict';

  // Mobile menu toggle
  var menuBtn = document.querySelector('[data-menu-toggle]');
  var mobileNav = document.querySelector('[data-mobile-nav]');
  if (menuBtn && mobileNav) {
    menuBtn.addEventListener('click', function () {
      var open = mobileNav.classList.toggle('is-open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    mobileNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileNav.classList.remove('is-open');
        menuBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // Product sector filter
  var pills = document.querySelectorAll('[data-filter]');
  var cards = document.querySelectorAll('[data-sector]');
  if (pills.length && cards.length) {
    pills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        var target = pill.getAttribute('data-filter');
        pills.forEach(function (p) {
          p.classList.toggle('is-active', p === pill);
          p.setAttribute('aria-pressed', p === pill ? 'true' : 'false');
        });
        cards.forEach(function (card) {
          var sector = card.getAttribute('data-sector');
          card.hidden = target !== 'all' && sector !== target;
        });
      });
    });
  }

  // Copy email helper
  var copyBtn = document.querySelector('[data-copy-email]');
  if (copyBtn && navigator.clipboard) {
    copyBtn.addEventListener('click', function () {
      var email = copyBtn.getAttribute('data-copy-email');
      navigator.clipboard.writeText(email).then(function () {
        var original = copyBtn.textContent;
        copyBtn.textContent = 'Copied hello@drivrr.ie';
        setTimeout(function () {
          copyBtn.textContent = original;
        }, 2200);
      });
    });
  }

  // GDPR Cookie Consent (Irish DPC compliant — no tracking before consent)
  var STORAGE_KEY = 'dg_cookie_consent_v1';
  var banner = document.getElementById('dg-cookie-banner');
  var modal = document.getElementById('dg-cookie-modal');
  var analyticsToggle = document.getElementById('dg-consent-analytics');
  var marketingToggle = document.getElementById('dg-consent-marketing');

  function readConsent() {
    try {
      var raw = localStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  }

  function saveConsent(analytics, marketing) {
    var record = {
      version: 1,
      necessary: true,
      analytics: !!analytics,
      marketing: !!marketing,
      timestamp: new Date().toISOString()
    };
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(record));
    } catch (e) {
      // Storage blocked; keep in memory for this session
    }
    if (banner) banner.hidden = true;
    if (modal) modal.hidden = true;
    document.dispatchEvent(new CustomEvent('dg:consent-updated', { detail: record }));
  }

  function openPreferences() {
    var existing = readConsent();
    if (analyticsToggle) analyticsToggle.checked = existing ? !!existing.analytics : false;
    if (marketingToggle) marketingToggle.checked = existing ? !!existing.marketing : false;
    if (modal) modal.hidden = false;
  }

  var current = readConsent();
  if (!current && banner) {
    banner.hidden = false;
  }

  document.querySelectorAll('[data-consent-accept]').forEach(function (el) {
    el.addEventListener('click', function () { saveConsent(true, true); });
  });
  document.querySelectorAll('[data-consent-reject]').forEach(function (el) {
    el.addEventListener('click', function () { saveConsent(false, false); });
  });
  document.querySelectorAll('[data-consent-manage]').forEach(function (el) {
    el.addEventListener('click', openPreferences);
  });
  document.querySelectorAll('[data-consent-save]').forEach(function (el) {
    el.addEventListener('click', function () {
      saveConsent(
        analyticsToggle ? analyticsToggle.checked : false,
        marketingToggle ? marketingToggle.checked : false
      );
    });
  });

  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) modal.hidden = true;
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.hidden) modal.hidden = true;
    });
  }
})();

  // Footer total-visits counter (GDPR-friendly: POST, no cookies, no personal data stored)
  var visitPill = document.querySelector('[data-visit-counter]');
  if (visitPill && window.fetch) {
    fetch('/api/visit.php', {
      method: 'POST',
      credentials: 'omit',
      cache: 'no-store',
      headers: { 'Accept': 'application/json' }
    }).then(function (res) {
      return res.ok ? res.json() : null;
    }).then(function (data) {
      if (!data || !data.ok || typeof data.total !== 'number') return;
      var out = visitPill.querySelector('[data-visit-total]');
      if (!out) return;
      try { out.textContent = data.total.toLocaleString('en-IE'); } catch (e) { out.textContent = String(data.total); }
      visitPill.hidden = false;
    }).catch(function () { /* counter is optional; fail silently */ });
  }
