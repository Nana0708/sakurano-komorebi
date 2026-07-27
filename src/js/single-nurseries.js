document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  var gallerySliderEl = document.querySelector('.p-nurseries-single__slider');
  if (!gallerySliderEl || typeof Swiper === 'undefined') return;

  new Swiper(gallerySliderEl, {
    slidesPerView: 'auto',
    spaceBetween: 12,
    loop: true,
    // PCなど1画面に見える枚数が多い場合でも「スライド数が足りない」警告でループが
    // 無効化されないよう、複製するスライド数を明示的に増やしておく
    loopAdditionalSlides: 10,
    navigation: false,
    pagination: false,
    speed: 4000,
    autoplay: {
      delay: 1,
      disableOnInteraction: false,
    },
  });
});
