(function () {
  'use strict';

  if (typeof window.gtag !== 'function') {
    return;
  }

  var language = (window.jsxnAnalytics && window.jsxnAnalytics.language) || '';

  function track(event, params) {
    var data = params || {};
    if (language) {
      data.language = language;
    }
    window.gtag('event', event, data);
  }

  document.addEventListener('click', function (event) {
    var link = event.target.closest ? event.target.closest('a') : null;
    if (!link) {
      return;
    }

    if (link.classList.contains('home-hero__chip')) {
      track('category_click', { category: link.textContent.trim() });
      return;
    }

    if (link.closest('.home-hero__actions')) {
      track('hero_cta_click', { label: link.textContent.trim() });
      return;
    }

    if (link.classList.contains('home-product-card')) {
      track('product_card_click', { label: link.textContent.trim() });
      return;
    }

    if (link.classList.contains('product-sticky-cta') || link.closest('.mobile-cta-bar')) {
      track('quote_button_click', { location: link.closest('.mobile-cta-bar') ? 'mobile_bar' : 'product_sticky' });
      return;
    }

    if (link.href && link.href.indexOf('wa.me/') !== -1) {
      track('whatsapp_click', { location: link.closest('.mobile-cta-bar') ? 'mobile_bar' : 'link' });
    }
  });

  var form = document.querySelector('.contact-form-card form');
  if (form) {
    form.addEventListener('focusin', function onFocus() {
      track('form_start');
      form.removeEventListener('focusin', onFocus);
    });

    form.addEventListener('submit', function () {
      track('form_submit');
    });
  }
})();
