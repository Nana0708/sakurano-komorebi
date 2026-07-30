document.addEventListener('DOMContentLoaded', function () {
  var STAGGER_STEP = 0.12; // 同一グループ内、1つ後ろの要素ごとに遅らせる秒数
  var STAGGER_MAX  = 0.6;  // 遅延の上限（要素数が多いセクションでも待たせすぎない）

  var allFadeEls = Array.prototype.slice.call(document.querySelectorAll('.fade-in-up'));
  if (!allFadeEls.length) return;

  // data-fade-after を持つ要素は、自身のスクロール交差ではなく
  // 「指定した要素(id)が表示された何秒後」に表示する連動方式にするため、
  // 通常のスクロール監視対象(targets)からは除外する。
  // （画面最下部の要素はページ末尾まで来ても交差率が閾値に届かず、
  // 　is-visibleが永久に付かないケースがあるための対応）
  var followEls = allFadeEls.filter(function (el) {
    return el.hasAttribute('data-fade-after');
  });
  var followMap = {};
  followEls.forEach(function (el) {
    var triggerId = el.getAttribute('data-fade-after');
    if (!followMap[triggerId]) followMap[triggerId] = [];
    followMap[triggerId].push(el);
  });

  var targets = allFadeEls.filter(function (el) {
    return !el.hasAttribute('data-fade-after');
  });

  function revealFollowers(triggerEl) {
    var followers = followMap[triggerEl.id];
    if (!followers) return;
    followers.forEach(function (el) {
      var delay = parseFloat(el.getAttribute('data-fade-after-delay')) || 0;
      setTimeout(function () {
        el.classList.add('is-visible');
      }, delay * 1000);
    });
  }

  if (!targets.length) return;

  // 同じ親要素を共有する.fade-in-up同士を1つのstaggerグループとみなし、
  // 出現順に応じた遅延（--fade-in-delay）をCSS側の transition-delay に渡す。
  var groups = [];
  targets.forEach(function (el) {
    var group = groups.filter(function (g) {
      return g.parent === el.parentElement;
    })[0];
    if (!group) {
      group = { parent: el.parentElement, items: [] };
      groups.push(group);
    }
    group.items.push(el);
  });

  groups.forEach(function (group) {
    group.items.forEach(function (el, index) {
      var delay = Math.min(index * STAGGER_STEP, STAGGER_MAX);
      el.style.setProperty('--fade-in-delay', delay + 's');
    });
  });

  if (typeof IntersectionObserver === 'undefined') {
    targets.forEach(function (el) {
      el.classList.add('is-visible');
    });
    followEls.forEach(function (el) {
      el.classList.add('is-visible');
    });
    return;
  }

  var observer = new IntersectionObserver(function (entries, obs) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      revealFollowers(entry.target);
      obs.unobserve(entry.target);
    });
  }, {
    threshold: 0.15,
    rootMargin: '0px 0px -10% 0px'
  });

  targets.forEach(function (el) {
    observer.observe(el);
  });
});

document.addEventListener('DOMContentLoaded', function () {
  // .load-fade-in はパンくずリスト等、常に画面内に表示されていてスクロールで
  // 入ってくることがない要素向け。IntersectionObserverを使わず、
  // ページ読み込み時に一度だけ下から順番にふわっと表示する。
  var LOAD_STAGGER_STEP = 0.12;
  var LOAD_STAGGER_MAX  = 0.6;

  var loadTargets = Array.prototype.slice.call(document.querySelectorAll('.load-fade-in'));
  if (!loadTargets.length) return;

  var loadGroups = [];
  loadTargets.forEach(function (el) {
    var group = loadGroups.filter(function (g) {
      return g.parent === el.parentElement;
    })[0];
    if (!group) {
      group = { parent: el.parentElement, items: [] };
      loadGroups.push(group);
    }
    group.items.push(el);
  });

  loadGroups.forEach(function (group) {
    group.items.forEach(function (el, index) {
      var delay = Math.min(index * LOAD_STAGGER_STEP, LOAD_STAGGER_MAX);
      el.style.setProperty('--load-fade-delay', delay + 's');
    });
  });

  var prefersReducedMotion = !!(
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
  );

  if (prefersReducedMotion) {
    loadTargets.forEach(function (el) {
      el.classList.remove('load-fade-in');
    });
    return;
  }

  // classList付与直後だとtransitionが発火しないため、1フレーム待ってから当てる
  requestAnimationFrame(function () {
    requestAnimationFrame(function () {
      loadTargets.forEach(function (el) {
        el.classList.add('is-visible');
      });
    });
  });
});
