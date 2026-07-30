<?php
/**
 * グローバルフッター
 */
$l_footer_nav_items = sakurano_komorebi_nav_items();

// フッターのみ「お知らせ」「採用情報」の順番を入れ替える（headerの並び順には影響させない）
$l_footer_info_index    = 3; // お知らせ
$l_footer_recruit_index = 4; // 採用情報
$l_footer_tmp = $l_footer_nav_items[$l_footer_info_index];
$l_footer_nav_items[$l_footer_info_index]    = $l_footer_nav_items[$l_footer_recruit_index];
$l_footer_nav_items[$l_footer_recruit_index] = $l_footer_tmp;
?>

<footer class="l-footer">
  <div class="l-footer__inner">

    <a href="<?php echo esc_url(home_url('/')); ?>" class="l-footer__logo-link fade-in-up">
      <div class="l-footer__logo">
        <img src="<?php echo esc_url(get_theme_file_uri('src/img/common/logo.svg')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="240" height="71" loading="lazy">
      </div>
    </a>

    <nav class="l-footer__nav fade-in-up" id="js-footer-nav" aria-label="フッターナビゲーション">
      <ul class="l-footer__list">
        <?php foreach ($l_footer_nav_items as $i => $item) : ?>
          <li class="l-footer__item">
            <a href="<?php echo esc_url($item['url']); ?>" class="l-footer__link">
              <?php
              // フッターの先頭項目のみ表記を変える（ヘッダーは「わたしたちのこと」のまま）
              echo $i === 0 ? '私たちのこと' : esc_html($item['ja']);
              ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>

      <ul class="l-footer__list l-footer__list--sub">
        <li class="l-footer__item">
          <a href="<?php echo esc_url(home_url('/sitemap/')); ?>" class="l-footer__link">サイトマップ</a>
        </li>
        <li class="l-footer__item">
          <a href="<?php echo esc_url(home_url('/privacy/')); ?>" class="l-footer__link">プライバシーポリシー</a>
        </li>
      </ul>
    </nav>

    <p class="l-footer__copyright fade-in-up" data-fade-after="js-footer-nav" data-fade-after-delay="0.3"><span class="l-footer__copyright-big">&copy;</span>桜のこもれびキッズランド All Rights Reserved.</p>

  </div>
</footer>

<button type="button" id="js-page-top" class="c-page-top" aria-label="ページトップへ戻る">
  <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
