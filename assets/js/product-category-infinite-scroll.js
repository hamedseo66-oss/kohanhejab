(() => {
  const settings = window.kohanCategoryInfiniteScroll;
  if (!settings?.ajaxUrl) return;

  const roots = document.querySelectorAll('[data-product-category-infinite-scroll]');
  if (!roots.length) return;

  roots.forEach((root) => {
    if (root.dataset.infiniteScrollInitialized === 'true') return;
    const productsArea = root.closest('.product-category-page__products');
    const products = productsArea?.querySelector('ul.products');
    const button = root.querySelector('[data-infinite-scroll-button]');
    const status = root.querySelector('[data-infinite-scroll-status]');
    const sentinel = root.querySelector('[data-infinite-scroll-sentinel]');
    const fallback = productsArea?.querySelector('.product-category-pagination-fallback');

    if (!products || !button || !status || !sentinel) return;

    root.dataset.infiniteScrollInitialized = 'true';
    const perPage = Number(root.dataset.perPage || 0) || products.children.length;
    const productId = (card) => card.className.match(/(?:^|\s)post-(\d+)(?:\s|$)/)?.[1];
    const seenProducts = new Set(Array.from(products.children, productId).filter(Boolean));
    const appendProducts = (markup) => {
      const template = document.createElement('template');
      template.innerHTML = markup;
      Array.from(template.content.children).forEach((card) => {
        const id = productId(card);
        if (id && seenProducts.has(id)) return;
        if (id) seenProducts.add(id);
        products.appendChild(card);
      });
    };

    let isLoading = false;
    let observer;
    const originalButtonText = button.textContent;
    const getNextPage = () => Number(root.dataset.nextPage || 0);
    const getMaxPages = () => Number(root.dataset.maxPages || 0);
    const setStatus = (message) => { status.textContent = message; };
    const finish = () => {
      root.dataset.complete = 'true';
      button.hidden = true;
      setStatus(settings.endText || 'همهٔ محصولات این دسته‌بندی نمایش داده شد.');
      observer?.disconnect();
    };
    const selectedOrderby = () => {
      const select = document.querySelector('.product-category-page .woocommerce-ordering select[name="orderby"]');
      return select?.value || new URLSearchParams(window.location.search).get('orderby') || 'menu_order';
    };

    const loadMore = async () => {
      const page = getNextPage();
      if (isLoading || root.dataset.complete === 'true') return;
      if (!page || page > getMaxPages()) {
        finish();
        return;
      }

      isLoading = true;
      root.setAttribute('aria-busy', 'true');
      button.disabled = true;
      button.textContent = settings.loadingText || 'در حال بارگذاری محصولات…';
      setStatus(settings.loadingText || 'در حال بارگذاری محصولات…');

      const request = new URLSearchParams({
        action: 'kohan_load_category_products',
        nonce: root.dataset.nonce || '',
        termId: root.dataset.termId || '',
        page: String(page),
        perPage: String(perPage),
        orderby: selectedOrderby(),
      });

      try {
        const response = await fetch(settings.ajaxUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: request.toString(),
        });
        const payload = await response.json();
        if (!response.ok || !payload?.success) throw new Error(payload?.data?.message || 'Request failed');

        const markup = String(payload.data?.html || '').trim();
        if (markup) appendProducts(markup);

        const maxPages = Number(payload.data?.maxPages || getMaxPages());
        const hasMore = Boolean(payload.data?.hasMore) && Boolean(markup);
        root.dataset.maxPages = String(maxPages);
        root.dataset.nextPage = String(page + 1);

        if (hasMore) {
          setStatus('محصولات جدید اضافه شدند؛ برای ادامه پایین بروید.');
          button.disabled = false;
          button.textContent = originalButtonText;
        } else {
          finish();
        }
      } catch (error) {
        setStatus(settings.errorText || 'بارگذاری انجام نشد؛ دوباره تلاش کنید.');
        button.disabled = false;
        button.textContent = originalButtonText;
        fallback?.removeAttribute('hidden');
      } finally {
        isLoading = false;
        root.removeAttribute('aria-busy');
      }
    };

    productsArea.classList.add('is-infinite-scroll');
    fallback?.setAttribute('hidden', 'hidden');
    button.addEventListener('click', loadMore);

    if ('IntersectionObserver' in window) {
      observer = new IntersectionObserver((entries) => {
        if (entries.some((entry) => entry.isIntersecting)) loadMore();
      }, { rootMargin: '320px 0px' });
      observer.observe(sentinel);
    }
  });
})();
