document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.l-header__toggle');
  var toggleText = toggle ? toggle.querySelector('.l-header__toggle-text') : null;
  var nav = document.getElementById('l-header-nav');

  if (!toggle || !nav) return;

  // 開閉フェードのtransitionはCSS側に常設せず、トグルする瞬間だけ付与する。
  // 常設するとPC⇔SPのブレークポイントをまたいだ瞬間（display:contents→gridの
  // 切り替わりでopacityが未指定(=1)から0へ変わる瞬間）にも効いてしまい、
  // リサイズ時にドロワーが一瞬見えてしまう。
  function setNavActive(isActive) {
    nav.style.transition = 'opacity 0.3s ease, visibility 0.3s ease';
    nav.classList.toggle('is-active', isActive);
    toggle.classList.toggle('is-active', isActive);
    toggle.setAttribute('aria-expanded', isActive ? 'true' : 'false');
    document.documentElement.classList.toggle('is-menu-open', isActive);
    document.body.classList.toggle('is-menu-open', isActive);
    if (toggleText) toggleText.textContent = isActive ? 'closed' : 'menu';
  }

  // アニメーション終了後はstyle.transitionを剥がし、次にブレークポイントを
  // またいだときにチラつきが再発しないようにする。
  nav.addEventListener('transitionend', function (e) {
    if (e.target === nav && (e.propertyName === 'opacity' || e.propertyName === 'visibility')) {
      nav.style.transition = '';
    }
  });

  function closeNav() {
    setNavActive(false);
  }

  toggle.addEventListener('click', function () {
    setNavActive(!nav.classList.contains('is-active'));
  });

  nav.querySelectorAll('.l-header__link').forEach(function (link) {
    link.addEventListener('click', closeNav);
  });
});

document.addEventListener('DOMContentLoaded', function () {
  var pageTop = document.getElementById('js-page-top');

  if (!pageTop) return;

  pageTop.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // 各ページのFV（<main>直下の最初のセクション。フロントページの.fvや
  // 下層ページのc-page-heading等）が画面外に出たらページトップボタンを表示する。
  var mainEl = document.querySelector('main');
  var fvEl = mainEl ? mainEl.firstElementChild : null;

  if (!fvEl || typeof IntersectionObserver === 'undefined') {
    function togglePageTop() {
      pageTop.classList.toggle('is-visible', window.scrollY > window.innerHeight);
    }
    togglePageTop();
    window.addEventListener('scroll', togglePageTop, { passive: true });
    return;
  }

  var fvObserver = new IntersectionObserver(function (entries) {
    pageTop.classList.toggle('is-visible', !entries[0].isIntersecting);
  });
  fvObserver.observe(fvEl);
});

const Faq = (() => {
  const ITEM_CLASS    = '.faq__item';
  const TRIGGER_CLASS = '.faq__question';
  const ANSWER_CLASS  = '.faq__answer';
  const OPEN_CLASS    = 'is-open';

  const closeItem = (item) => {
    item.classList.remove(OPEN_CLASS);
    const btn    = item.querySelector(TRIGGER_CLASS);
    const answer = item.querySelector(ANSWER_CLASS);
    if (btn)    btn.setAttribute('aria-expanded', 'false');
    if (answer) answer.style.height = '0';
  };

  const openItem = (item) => {
    item.classList.add(OPEN_CLASS);
    const btn    = item.querySelector(TRIGGER_CLASS);
    const answer = item.querySelector(ANSWER_CLASS);
    if (btn)    btn.setAttribute('aria-expanded', 'true');
    if (answer) answer.style.height = answer.scrollHeight + 'px';
  };

  const handleClick = (clickedItem, allItems) => {
    const isAlreadyOpen = clickedItem.classList.contains(OPEN_CLASS);
    allItems.forEach((item) => closeItem(item));
    if (!isAlreadyOpen) {
      openItem(clickedItem);
    }
  };

  const init = () => {
    const items = document.querySelectorAll(ITEM_CLASS);
    if (!items.length) return;

    items.forEach((item, index) => {
      if (index === 0) {
        openItem(item);
      } else {
        closeItem(item);
      }
    });

    items.forEach((item) => {
      const btn = item.querySelector(TRIGGER_CLASS);
      if (!btn) return;
      btn.addEventListener('click', () => {
        handleClick(item, items);
      });
    });
  };

  return { init };
})();

document.addEventListener('DOMContentLoaded', () => {
  Faq.init();
});

document.addEventListener('DOMContentLoaded', function () {
  var fv = document.querySelector('.fv');
  var fvInfo = document.querySelector('.fv__info');

  if (!fv || !fvInfo) return;

  // FVはスクロールせず最初から画面内に表示されるため、スクロール連動の
  // .fade-in-upではなく、ページ読み込み時に一度だけ下から順番にふわっと
  // 表示するロードインアニメーション（.fv-fade-in）をここで発火する。
  var fvFadeTargets = Array.prototype.slice.call(fv.querySelectorAll('.fv-fade-in'));
  var fvPrefersReducedMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

  fvFadeTargets.forEach(function (el, index) {
    el.style.setProperty('--fv-fade-delay', (index * 0.15) + 's');
  });

  if (fvPrefersReducedMotion) {
    // is-hidden（スクロールでFVが画面外に出た際の非表示）と特異度が競合しない
    // よう、is-visibleを付けるのではなくfv-fade-in自体を外して通常表示に戻す
    fvFadeTargets.forEach(function (el) {
      el.classList.remove('fv-fade-in');
    });
  } else {
    // classList付与直後だとtransitionが発火しないため、1フレーム待ってから当てる
    requestAnimationFrame(function () {
      requestAnimationFrame(function () {
        fvFadeTargets.forEach(function (el) {
          el.classList.add('is-visible');
        });
      });
    });
  }

  // fvInfoは通常時absolute配置（fvの右下）で表示される。その見た目上の位置を
  // 一旦計測し、同じ画面位置にtop/leftのpx値で固定（fixed化）することで、
  // スクロールしてもfvの右下にいた位置のまま画面に追従させる。
  function pinToFv() {
    fvInfo.classList.remove('is-fixed');
    fvInfo.style.top = '';
    fvInfo.style.left = '';

    var rect = fvInfo.getBoundingClientRect();
    var scrollY = window.scrollY;

    fvInfo.style.top = (rect.top + scrollY) + 'px';
    fvInfo.style.left = rect.left + 'px';
    fvInfo.classList.add('is-fixed');
  }

  // fvInfoはロードインアニメーション中（opacity/margin-topが未確定）は見た目の
  // 位置がずれているため、その間にpinToFvで固定すると、ずれた位置のまま固定
  // されてしまう。アニメーション完了（transitionend）を待ってから固定する。
  if (fvInfo.classList.contains('fv-fade-in') && !fvPrefersReducedMotion) {
    var fvInfoPinned = false;
    var pinFvInfoOnce = function () {
      if (fvInfoPinned) return;
      fvInfoPinned = true;
      fvInfo.classList.remove('fv-fade-in', 'is-visible');
      pinToFv();
    };
    fvInfo.addEventListener('transitionend', function (e) {
      if (e.target === fvInfo) pinFvInfoOnce();
    });
    // transitionendが発火しない環境向けのフォールバック
    setTimeout(pinFvInfoOnce, 1200);
  } else {
    pinToFv();
  }

  window.addEventListener('resize', pinToFv);

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      fvInfo.classList.toggle('is-hidden', !entry.isIntersecting);
    });
  });

  observer.observe(fv);
});
