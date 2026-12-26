(function () {
  'use strict';

  var BADGE_TEXTS = [
    'NEW',
    'BEST SELLER',
    'BESTSELLER',
    'NEW ARRIVAL',
    'FEATURED',
    'HOT',
    'TRENDING',
    'TOP RATED',
    'SALE',
    'POPULAR'
  ];

  function normText(el) {
    return (el.textContent || '').replace(/\s+/g, ' ').trim().toUpperCase();
  }

  function cleanProductBadges() {
    var nodes = document.querySelectorAll('span, a, div, p, small, li');
    var cardMap = new Map();

    for (var i = 0; i < nodes.length; i++) {
      var el = nodes[i];
      if (el.children.length > 1) continue;
      var txt = normText(el);
      if (BADGE_TEXTS.indexOf(txt) === -1) continue;
      if (el.closest('header, nav, footer, .breadcrumb, .menu, .navbar')) continue;

      var card =
        el.closest('.product-card, .single-product, .product-item, .product-box, .product-wrap, .card, article') ||
        el.parentElement;
      if (!card) continue;

      if (!cardMap.has(card)) cardMap.set(card, []);
      cardMap.get(card).push(el);
    }

    cardMap.forEach(function (badges) {
      if (!badges.length) return;

      // Keep only 1 clean badge per card (prefer BEST SELLER / SALE, else first)
      var chosen = badges[0];
      for (var j = 0; j < badges.length; j++) {
        var t = normText(badges[j]);
        if (t === 'BEST SELLER' || t === 'BESTSELLER' || t === 'SALE') {
          chosen = badges[j];
          break;
        }
      }

      for (var k = 0; k < badges.length; k++) {
        var b = badges[k];
        if (b === chosen) {
          b.classList.remove('ashrittoys-hide-badge');
          b.classList.add('ashrittoys-clean-badge');
        } else {
          b.classList.add('ashrittoys-hide-badge');
        }
      }
    });
  }

  function isTouchDevice() {
    return (
      (window.matchMedia && window.matchMedia('(hover: none), (pointer: coarse)').matches) ||
      'ontouchstart' in window ||
      navigator.maxTouchPoints > 0
    );
  }

  function disableMobileSingleTouchZoom() {
    if (!isTouchDevice()) return;

    // Enable native 2-finger pinch-to-zoom
    var vp = document.querySelector('meta[name="viewport"]');
    if (vp) {
      vp.setAttribute('content', 'width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes');
    }

    // Disable jQuery zoom plugins on touch devices
    var jq = window.jQuery || window.$;
    if (jq && jq.fn) {
      ['zoom', 'elevateZoom', 'ezPlus', 'imagezoomsl', 'xzoom', 'easyZoom'].forEach(function (fnName) {
        if (typeof jq.fn[fnName] === 'function') {
          try {
            jq('img, .zoom, [data-zoom-image], [class*="zoom"]').trigger('zoom.destroy');
          } catch (e) {}
          jq.fn[fnName] = function () { return this; };
        }
      });
    }

    // Remove injected zoom overlays
    var overlaySelector = '.zoomContainer, .zoomLens, .zoomWindowContainer, .zoomWindow, .zoomImg, .xzoom-lens, .xzoom-preview, .drift-zoom-pane, .img-zoom-lens, .img-zoom-result, .easyzoom-flyout';
    document.querySelectorAll(overlaySelector).forEach(function (n) {
      n.remove();
    });

    // Strip zoom attributes & reset inline scale transforms
    document.querySelectorAll('[data-zoom-image], [data-zoom], .zoom, [class*="zoom"], [class*="product"] img').forEach(function (el) {
      el.removeAttribute('data-zoom-image');
      el.removeAttribute('data-zoom');
      el.style.touchAction = 'pan-y pinch-zoom';
      if (el.style.transform && /scale/i.test(el.style.transform)) {
        el.style.transform = 'none';
      }
    });
  }

  function startObserver() {
    if (!isTouchDevice() || !document.body) return;
    var observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (m) {
        if (m.type === 'attributes' && m.attributeName === 'style') {
          var el = m.target;
          if (
            el &&
            el.style &&
            el.style.transform &&
            /scale\s*\(\s*(?!1(\.0+)?\s*\))/i.test(el.style.transform) &&
            el.closest('main, section, [class*="product"], [class*="gallery"], [class*="zoom"]')
          ) {
            el.style.transform = 'none';
          }
        } else if (m.type === 'childList') {
          m.addedNodes.forEach(function (node) {
            if (
              node.nodeType === 1 &&
              node.matches &&
              node.matches('.zoomContainer, .zoomLens, .zoomWindowContainer, .zoomImg, .xzoom-lens, .xzoom-preview, .drift-zoom-pane')
            ) {
              node.remove();
            }
          });
        }
      });
    });

    observer.observe(document.body, {
      attributes: true,
      attributeFilter: ['style'],
      childList: true,
      subtree: true
    });
  }

  function init() {
    cleanProductBadges();
    disableMobileSingleTouchZoom();
    startObserver();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  window.addEventListener('load', function () {
    cleanProductBadges();
    disableMobileSingleTouchZoom();
    setTimeout(disableMobileSingleTouchZoom, 350);
    setTimeout(cleanProductBadges, 350);
  });
})();
