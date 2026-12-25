(() => {
  'use strict';

  const settings = window.kohanShopInfiniteScroll;
  const controller = document.querySelector('[data-shop-infinite-scroll]');
  const productList = document.querySelector('.shop-products ul.products');

  if (!settings || !controller || !productList) return;

  const status = controller.querySelector('[data-infinite-scroll-status]');
  const button = controller.querySelector('[data-infinite-scroll-button]');
  const sentinel = controller.querySelector('[data-infinite-scroll-sentinel]');
  const fallbackPagination = document.querySelector('.shop-pagination-fallback');
  let nextPage = Number.parseInt(controller.dataset.nextPage || '2', 10);
  const maxPages = Number.parseInt(controller.dataset.maxPages || '1', 10);
  const perPage = Number.parseInt(controller.dataset.perPage || '12', 10);
  const orderby = controller.dataset.orderby || '';
  const nonce = controller.dataset.nonce || '';
  let loading = false;
  let finished = nextPage > maxPages;
  let observer;

  const setStatus = (message, state = '') => {
    if (!status) return;
    status.textContent = message;
    status.dataset.state = state;
  };

  const finish = () => {
    finished = true;
    controller.classList.add('is-complete');
    setStatus(settings.endText, 'complete');
    if (button) button.hidden = true;
    if (observer) observer.disconnect();
  };

  const loadNextPage = async () => {
    if (loading || finished) return;

    loading = true;
    controller.classList.add('is-loading');
    if (button) button.disabled = true;
    setStatus(settings.loadingText, 'loading');

    const body = new URLSearchParams({
      action: 'kohan_load_shop_products',
      nonce,
      page: String(nextPage),
      perPage: String(perPage),
      orderby,
    });

    try {
      const response = await fetch(settings.ajaxUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: body.toString(),
      });
      const result = await response.json();

      if (!response.ok || !result.success || !result.data) {
        throw new Error('Unable to load shop products.');
      }

      if (result.data.html) {
        productList.insertAdjacentHTML('beforeend', result.data.html);
      }

      nextPage = Number.parseInt(result.data.page || nextPage, 10) + 1;
      controller.dataset.nextPage = String(nextPage);

      if (!result.data.hasMore || nextPage > Number.parseInt(result.data.maxPages || maxPages, 10)) {
        finish();
      } else {
        setStatus('برای دیدن محصولات بیشتر، پایین بروید.');
        if (button) button.disabled = false;
      }
    } catch (error) {
      setStatus(settings.errorText, 'error');
      if (button) button.disabled = false;
    } finally {
      loading = false;
      controller.classList.remove('is-loading');
    }
  };

  if (fallbackPagination) fallbackPagination.hidden = true;

  if (button) {
    button.addEventListener('click', loadNextPage);
  }

  if ('IntersectionObserver' in window && sentinel) {
    observer = new IntersectionObserver(
      (entries) => {
        if (entries.some((entry) => entry.isIntersecting)) loadNextPage();
      },
      { rootMargin: '450px 0px' }
    );
    observer.observe(sentinel);
  }
})();
