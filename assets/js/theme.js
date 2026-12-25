(() => {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-quantity-plus], [data-quantity-minus]');
    if (!button) return;
    const control = button.closest('[data-quantity-control]');
    const input = control?.querySelector('input[name="quantity"], input[type="number"]');
    if (!input) return;
    event.preventDefault();
    const min = Number(input.min) || 1;
    const max = input.max ? Number(input.max) : Infinity;
    const current = Number(input.value) || min;
    input.value = button.hasAttribute('data-quantity-plus')
      ? Math.min(max, current + 1)
      : Math.max(min, current - 1);
    input.dispatchEvent(new Event('change', { bubbles: true }));
    const cartForm = input.closest('form.cart-page__form');
    const updateButton = cartForm?.querySelector('button[name="update_cart"]');
    if (updateButton) updateButton.disabled = false;
  });

  document.addEventListener('input', (event) => {
    const input = event.target.closest?.('form.cart-page__form input.qty');
    if (!input) return;
    const updateButton = input.form?.querySelector('button[name="update_cart"]');
    if (updateButton) updateButton.disabled = false;
  });

  document.addEventListener('change', (event) => {
    const input = event.target.closest?.('form.cart-page__form input.qty');
    if (!input) return;
    const updateButton = input.form?.querySelector('button[name="update_cart"]');
    if (updateButton) updateButton.disabled = false;
  });

  const latinDigits = (value) => String(value || '')
    .replace(/[۰-۹]/g, (digit) => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
    .replace(/[٠-٩]/g, (digit) => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit));

  const updateCartCount = (quantity) => {
    document.querySelectorAll('.cart-count').forEach((counter) => {
      const current = Number(latinDigits(counter.textContent).replace(/\D/g, '')) || 0;
      counter.textContent = String(current + quantity);
    });
  };

  document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-kohan-ajax-cart]');
    if (!form) return;

    event.preventDefault();
    const submit = form.querySelector('button[type="submit"]');
    if (!submit || submit.disabled) return;

    const formData = new FormData(form);
    const productId = formData.get('product_id') || submit.value;
    const quantity = Math.max(1, Number(formData.get('quantity')) || 1);
    if (!productId) return;

    formData.set('product_id', productId);
    formData.set('quantity', String(quantity));
    formData.delete('add-to-cart');
    const originalLabel = submit.textContent;
    submit.disabled = true;
    form.classList.add('is-adding');
    submit.textContent = 'در حال افزودن…';

    try {
      const endpoint = window.kohanTheme?.ajaxAddToCartUrl || `${window.location.origin}/?wc-ajax=add_to_cart`;
      const response = await fetch(endpoint, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const result = await response.json();
      if (!response.ok || result.error) throw new Error('Unable to add product');

      Object.entries(result.fragments || {}).forEach(([selector, markup]) => {
        document.querySelectorAll(selector).forEach((element) => { element.outerHTML = markup; });
      });
      if (window.jQuery) window.jQuery(document.body).trigger('added_to_cart', [result.fragments, result.cart_hash, window.jQuery(submit)]);
      updateCartCount(quantity);
      form.classList.add('is-added');
      submit.textContent = 'به سبد اضافه شد ✓';
      window.setTimeout(() => {
        form.classList.remove('is-added');
        submit.disabled = false;
        submit.textContent = originalLabel;
      }, 1800);
    } catch (error) {
      submit.textContent = 'خطا؛ دوباره تلاش کنید';
      window.setTimeout(() => {
        submit.disabled = false;
        submit.textContent = originalLabel;
      }, 2200);
    } finally {
      form.classList.remove('is-adding');
    }
  });

  document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form.cart-page__form');
    const submitter = event.submitter;
    if (!form || !submitter || submitter.name !== 'update_cart') return;

    event.preventDefault();
    if (submitter.disabled) return;
    const originalLabel = submitter.textContent;
    const scrollTop = window.scrollY;
    submitter.disabled = true;
    submitter.textContent = 'در حال بروزرسانی…';
    form.setAttribute('aria-busy', 'true');

    try {
      const formData = new FormData(form);
      formData.set('update_cart', submitter.value || 'update_cart');
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const html = await response.text();
      const parsed = new DOMParser().parseFromString(html, 'text/html');
      const updatedCart = parsed.querySelector('.cart-page');
      const currentCart = document.querySelector('.cart-page');
      if (!response.ok || !updatedCart || !currentCart) throw new Error('Cart update failed');
      currentCart.replaceWith(updatedCart);
      window.scrollTo({ top: scrollTop, behavior: 'auto' });
    } catch (error) {
      // Preserve WooCommerce's normal fallback when the Ajax response is unavailable.
      window.location.href = form.action;
    } finally {
      submitter.disabled = false;
      submitter.textContent = originalLabel;
      form.removeAttribute('aria-busy');
    }
  });

  const copyDiscountCode = async (element) => {
    const code = element.dataset.copyCode || element.textContent.trim();
    if (!code) return;
    try {
      if (navigator.clipboard?.writeText) {
        await navigator.clipboard.writeText(code);
      } else {
        const helper = document.createElement('textarea');
        helper.value = code;
        helper.setAttribute('readonly', '');
        helper.style.position = 'fixed';
        helper.style.opacity = '0';
        document.body.appendChild(helper);
        helper.select();
        document.execCommand('copy');
        helper.remove();
      }
      const original = element.textContent;
      element.textContent = 'کپی شد ✓';
      window.setTimeout(() => { element.textContent = original; }, 1400);
    } catch (error) {
      // Clipboard permissions can be denied; leave the code visible for manual copy.
    }
  };

  document.addEventListener('click', (event) => {
    const copyButton = event.target.closest('[data-copy-code]');
    if (copyButton) {
      event.preventDefault();
      copyDiscountCode(copyButton);
    }
  });
  document.addEventListener('keydown', (event) => {
    const copyButton = event.target.closest?.('[data-copy-code]');
    if (copyButton && (event.key === 'Enter' || event.key === ' ')) {
      event.preventDefault();
      copyDiscountCode(copyButton);
    }
  });

  const toggle = document.querySelector('[data-menu-toggle]');
  const drawer = document.querySelector('#mobile-menu');
  const backdrop = document.querySelector('.menu-backdrop');
  const closers = document.querySelectorAll('[data-menu-close]');
  const setMenu = (open) => {
    if (!drawer || !backdrop || !toggle) return;
    drawer.hidden = !open;
    backdrop.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
    document.body.classList.toggle('menu-is-open', open);
  };
  toggle?.addEventListener('click', () => setMenu(true));
  closers.forEach((element) => element.addEventListener('click', () => setMenu(false)));
  document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setMenu(false); });

  document.querySelectorAll('[data-product-thumb]').forEach((thumb) => thumb.addEventListener('click', () => {
    const gallery = thumb.closest('.single-product-page__gallery');
    const image = gallery?.querySelector('.single-product-page__main-image img');
    const lightboxTrigger = gallery?.querySelector('[data-product-lightbox]');
    if (image && thumb.dataset.productThumb) {
      image.removeAttribute('srcset');
      image.removeAttribute('sizes');
      image.src = thumb.dataset.productThumb;
    }
    if (lightboxTrigger) {
      lightboxTrigger.dataset.productLightbox = thumb.dataset.productFull || thumb.dataset.productThumb || '';
    }
    gallery?.querySelectorAll('[data-product-thumb]').forEach((item) => item.classList.toggle('is-active', item === thumb));
  }));

  const productLightbox = document.querySelector('[data-product-lightbox-modal]');
  const productLightboxImage = productLightbox?.querySelector('[data-product-lightbox-image]');
  const setProductLightbox = (open, source = '') => {
    if (!productLightbox || !productLightboxImage) return;
    if (open && source) productLightboxImage.src = source;
    productLightbox.hidden = !open;
    productLightbox.setAttribute('aria-hidden', String(!open));
    document.body.classList.toggle('product-lightbox-is-open', open);
    if (!open) productLightboxImage.removeAttribute('src');
  };

  document.querySelectorAll('[data-product-lightbox]').forEach((trigger) => trigger.addEventListener('click', () => {
    if (trigger.dataset.productLightbox) setProductLightbox(true, trigger.dataset.productLightbox);
  }));
  productLightbox?.querySelectorAll('[data-product-lightbox-close]').forEach((element) => element.addEventListener('click', () => setProductLightbox(false)));
  document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setProductLightbox(false); });

  const offer = document.querySelector('[data-offer-modal]');
  if (offer && offer.dataset.offerEnabled === 'true') {
    const offerStorageKey = 'kohan_offer_last_seen';
    const now = new Date();
    const today = [
      now.getFullYear(),
      String(now.getMonth() + 1).padStart(2, '0'),
      String(now.getDate()).padStart(2, '0'),
    ].join('-');
    const getLastSeen = () => {
      try {
        const stored = window.localStorage.getItem(offerStorageKey);
        if (stored) return stored;
      } catch (error) {
        // Privacy modes can disable localStorage; the cookie below is the fallback.
      }
      const cookie = document.cookie
        .split('; ')
        .find((item) => item.startsWith(`${offerStorageKey}=`));
      return cookie ? decodeURIComponent(cookie.split('=').slice(1).join('=')) : '';
    };
    const markAsSeen = () => {
      try {
        window.localStorage.setItem(offerStorageKey, today);
      } catch (error) {
        // Cookie fallback keeps the daily limit active.
      }
      document.cookie = `${offerStorageKey}=${encodeURIComponent(today)}; max-age=172800; path=/; SameSite=Lax`;
    };

    window.setTimeout(() => {
      if (getLastSeen() === today) return;
      markAsSeen();
      offer.hidden = false;
      offer.setAttribute('aria-hidden', 'false');
      document.body.classList.add('offer-is-open');
    }, 10000);
    offer.querySelectorAll('[data-offer-close]').forEach((element) => element.addEventListener('click', () => { offer.hidden = true; offer.setAttribute('aria-hidden', 'true'); document.body.classList.remove('offer-is-open'); }));
  }

  const searchTrigger = document.querySelector('[data-search-trigger]');
  const search = document.querySelector('#site-search');
  searchTrigger?.addEventListener('click', (event) => {
    event.preventDefault();
    const open = search.hidden;
    search.hidden = !open;
    searchTrigger.setAttribute('aria-expanded', String(open));
    if (open) search.querySelector('input[type="search"]')?.focus();
  });

  const zarinpal = document.querySelector('.footer-zarinpal');
  if (zarinpal) {
    const showTrustCode = () => {
      if (zarinpal.querySelector('#zarinpal img, #zarinpal iframe')) zarinpal.classList.add('has-trust-code');
    };
    new MutationObserver(showTrustCode).observe(zarinpal.querySelector('#zarinpal'), { childList: true, subtree: true });
    window.setTimeout(showTrustCode, 2500);
  }

  const normalizeIranPhone = (value) => {
    const digits = String(value || '')
      .replace(/[۰-۹]/g, (digit) => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
      .replace(/[٠-٩]/g, (digit) => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit))
      .replace(/\D/g, '');
    if (digits.startsWith('0098')) return `0${digits.slice(4)}`;
    if (digits.length === 12 && digits.startsWith('98')) return `0${digits.slice(2)}`;
    if (digits.length === 10 && digits.startsWith('9')) return `0${digits}`;
    return digits;
  };

  const normalizeCheckoutPhone = () => {
    const phone = document.querySelector('#billing_phone');
    if (phone) phone.value = normalizeIranPhone(phone.value);
  };

  document.addEventListener('input', (event) => {
    if (event.target && event.target.id === 'billing_phone') {
      const cursor = event.target.selectionStart;
      const normalized = normalizeIranPhone(event.target.value);
      if (event.target.value !== normalized) {
        event.target.value = normalized;
        event.target.setSelectionRange?.(cursor, cursor);
      }
    }
  });

  document.addEventListener('change', (event) => {
    if (event.target && event.target.id === 'billing_phone') normalizeCheckoutPhone();
  });

  if (window.jQuery) {
    window.jQuery(document.body).on('checkout_place_order', normalizeCheckoutPhone);
  }

  document.querySelectorAll('[data-latest-products]').forEach((section) => {
    const tabs = section.querySelectorAll('[data-product-tab]');
    const panels = section.querySelectorAll('[data-product-panel]');
    const scrollers = section.querySelectorAll('.latest-products__scroller');
    tabs.forEach((tab) => tab.addEventListener('click', () => {
      const target = tab.dataset.productTab;
      tabs.forEach((item) => item.setAttribute('aria-selected', String(item === tab)));
      panels.forEach((panel) => { panel.hidden = panel.dataset.productPanel !== target; });
    }));
    section.querySelectorAll('[data-products-scroll]').forEach((button) => button.addEventListener('click', () => {
      const visible = Array.from(scrollers).find((scroller) => !scroller.closest('[hidden]'));
      if (!visible) return;
      const direction = button.dataset.productsScroll === 'next' ? -1 : 1;
      visible.scrollBy({ left: direction * visible.clientWidth * .8, behavior: 'smooth' });
    }));
  });

  document.querySelectorAll('[data-product-row]').forEach((section) => {
    const scroller = section.querySelector('[data-row-scroller]');
    section.querySelectorAll('[data-row-scroll]').forEach((button) => button.addEventListener('click', () => {
      if (!scroller) return;
      const direction = button.dataset.rowScroll === 'next' ? -1 : 1;
      scroller.scrollBy({ left: direction * scroller.clientWidth * .8, behavior: 'smooth' });
    }));
  });
})();
