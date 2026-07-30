document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  var root = document.querySelector('.p-nurseries');
  if (!root) return;

  var PER_PAGE = 9;

  var tabButtons     = Array.prototype.slice.call(root.querySelectorAll('[data-nurseries-tab]'));
  var filterGroups   = Array.prototype.slice.call(root.querySelectorAll('[data-nurseries-filter-group]'));
  var grid           = root.querySelector('[data-nurseries-grid]');
  var items          = grid ? Array.prototype.slice.call(grid.querySelectorAll('[data-type]')) : [];
  var paginationNav  = root.querySelector('[data-nurseries-pagination]');
  var breadcrumbItem = document.querySelector('.c-page-heading__breadcrumb-item[aria-current="page"]');
  var emptyMessage   = root.querySelector('[data-nurseries-empty]');

  var breadcrumbLabels = {
    type: '園の種類から探す',
    pref: '都道府県から探す'
  };

  var currentPage    = 1;
  var matchedItems   = items;

  /**
   * 現在アクティブなタブ名（type | pref）を取得
   */
  function getActiveTab() {
    var activeTabButton = tabButtons.filter(function (btn) {
      return btn.classList.contains('is-active');
    })[0];
    return activeTabButton ? activeTabButton.getAttribute('data-nurseries-tab') : 'type';
  }

  /**
   * 指定タブのフィルターグループ内でアクティブな絞り込み値を取得
   */
  function getActiveFilterValue(tabName) {
    var group = filterGroups.filter(function (g) {
      return g.getAttribute('data-nurseries-filter-group') === tabName;
    })[0];
    if (!group) return '';
    var activeButton = group.querySelector('.is-active');
    return activeButton ? activeButton.getAttribute('data-value') : '';
  }

  /**
   * タブ・絞り込み値からカードを再抽出し、1ページ目から表示し直す
   */
  function applyFilter() {
    var tabName = getActiveTab();
    var value   = getActiveFilterValue(tabName);
    var attr    = tabName === 'pref' ? 'pref' : 'type';

    matchedItems = items.filter(function (item) {
      var values = (item.getAttribute('data-' + attr) || '').split(' ');
      return value === '' || values.indexOf(value) !== -1;
    });

    currentPage = 1;
    render();
  }

  /**
   * 現在のページに応じてカードの表示・非表示とページネーションを更新
   */
  function render() {
    var totalPages = Math.max(1, Math.ceil(matchedItems.length / PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;

    var start = (currentPage - 1) * PER_PAGE;
    var end   = start + PER_PAGE;

    items.forEach(function (item) {
      item.hidden = true;
    });
    matchedItems.slice(start, end).forEach(function (item) {
      item.hidden = false;
    });

    if (emptyMessage) {
      emptyMessage.hidden = matchedItems.length !== 0;
    }

    renderPagination(totalPages);
  }

  /**
   * ページネーションのマークアップを生成
   */
  function renderPagination(totalPages) {
    if (!paginationNav) return;

    paginationNav.innerHTML = '';

    if (totalPages < 2) return;

    var list = document.createElement('ul');
    list.className = 'p-nurseries__pagination-list';

    for (var page = 1; page <= totalPages; page++) {
      var item = document.createElement('li');
      item.className = 'p-nurseries__pagination-item';

      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'p-nurseries__pagination-btn' + (page === currentPage ? ' is-active' : '');
      button.setAttribute('data-page', String(page));
      if (page === currentPage) button.setAttribute('aria-current', 'page');
      button.textContent = String(page);

      item.appendChild(button);
      list.appendChild(item);
    }

    var nextItem = document.createElement('li');
    nextItem.className = 'p-nurseries__pagination-item p-nurseries__pagination-item--next';

    var nextButton = document.createElement('button');
    nextButton.type = 'button';
    nextButton.className = 'p-nurseries__pagination-btn p-nurseries__pagination-btn--next';
    nextButton.setAttribute('data-page-next', 'true');
    nextButton.setAttribute('aria-label', '次のページ');
    if (currentPage >= totalPages) nextButton.disabled = true;
    nextButton.innerHTML = '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';

    nextItem.appendChild(nextButton);
    list.appendChild(nextItem);

    paginationNav.appendChild(list);
  }

  /**
   * タブ切り替え（表示グループの切り替え・URL・パンくずの更新）
   */
  function switchTab(tabName) {
    tabButtons.forEach(function (btn) {
      var isActive = btn.getAttribute('data-nurseries-tab') === tabName;
      btn.classList.toggle('is-active', isActive);
      btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    filterGroups.forEach(function (group) {
      group.hidden = group.getAttribute('data-nurseries-filter-group') !== tabName;
    });

    root.setAttribute('data-active-tab', tabName);

    if (breadcrumbItem && breadcrumbLabels[tabName]) {
      breadcrumbItem.textContent = breadcrumbLabels[tabName];
    }

    var url = new URL(window.location.href);
    url.searchParams.set('tab', tabName);
    window.history.replaceState(null, '', url.toString());

    applyFilter();
  }

  // タブクリック
  tabButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      switchTab(btn.getAttribute('data-nurseries-tab'));
    });
  });

  // フィルターボタンクリック
  filterGroups.forEach(function (group) {
    group.addEventListener('click', function (e) {
      var button = e.target.closest('[data-nurseries-filter]');
      if (!button) return;

      group.querySelectorAll('[data-nurseries-filter]').forEach(function (btn) {
        btn.classList.remove('is-active');
      });
      button.classList.add('is-active');

      applyFilter();
    });
  });

  // ページネーションクリック
  if (paginationNav) {
    paginationNav.addEventListener('click', function (e) {
      var button = e.target.closest('button');
      if (!button || button.disabled) return;

      if (button.hasAttribute('data-page-next')) {
        currentPage += 1;
      } else if (button.hasAttribute('data-page')) {
        currentPage = parseInt(button.getAttribute('data-page'), 10);
      } else {
        return;
      }

      render();
      // ページ送り時は通常のページ送りと同じく、画面上部（一覧の先頭）へスクロールする。
      // クリック位置（ページネーションはグリッド下部にある）のまま止まってしまうのを防ぐため。
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /**
   * 初期表示時、URLの term パラメータに応じて絞り込みボタンの選択状態を補正する
   * （tab パラメータはPHP側で既に反映済みのため、ここでは term のみ扱う）
   */
  function applyTermParam() {
    var params    = new URLSearchParams(window.location.search);
    var tabParam  = params.get('tab');
    var termParam = params.get('term');

    if (!termParam) return;

    var tabName = (tabParam === 'type' || tabParam === 'pref') ? tabParam : getActiveTab();
    var group = filterGroups.filter(function (g) {
      return g.getAttribute('data-nurseries-filter-group') === tabName;
    })[0];
    if (!group) return;

    var buttons = Array.prototype.slice.call(group.querySelectorAll('[data-nurseries-filter]'));
    var targetButton = buttons.filter(function (btn) {
      return btn.getAttribute('data-value') === termParam;
    })[0];
    if (!targetButton) return;

    buttons.forEach(function (btn) {
      btn.classList.remove('is-active');
    });
    targetButton.classList.add('is-active');
  }

  // 初期表示（URLパラメータに応じてPHP側で復元されたタブ状態をそのまま使用）
  applyTermParam();
  applyFilter();
});
