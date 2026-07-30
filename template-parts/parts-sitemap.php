<?php
/**
 * p-sitemap サイトマップ本文（パンくずより下のメイン部分）
 * page-sitemap.php 専用パーツ。
 */

/**
 * SPのみ「こもれびだより」と「お知らせ」の表示順が入れ替わる（Figma実測）ため、
 * DOM順はPCのまま維持し、対象項目にだけ modifier を付けて CSS の order で並び替える。
 */
$p_sitemap_links_left = array(
  array('label' => 'Top', 'url' => home_url('/')),
  array('label' => 'わたしたちのこと', 'url' => home_url('/about/')),
  array('label' => '各園のご紹介', 'url' => get_post_type_archive_link('nurseries')),
  array('label' => 'こもれびだより', 'url' => get_post_type_archive_link('newsletter'), 'modifier' => 'sp-order-last'),
  array('label' => 'お知らせ', 'url' => home_url('/info/')),
);

$p_sitemap_links_right = array(
  array('label' => '採用情報', 'url' => home_url('/recruit/')),
  array('label' => 'お問い合わせ', 'url' => home_url('/contact/')),
  array('label' => 'サイトマップ', 'url' => home_url('/sitemap/')),
  array('label' => 'プライバシーポリシー', 'url' => home_url('/privacy/')),
);
?>

<section class="p-sitemap">
  <div class="p-sitemap__inner">

    <span class="c-section-heading__icon p-sitemap__icon" aria-hidden="true"></span>

    <div class="p-sitemap__card fade-in-up">

      <ul class="p-sitemap__list">
        <?php foreach ($p_sitemap_links_left as $p_sitemap_link) : ?>
          <li class="p-sitemap__item<?php echo !empty($p_sitemap_link['modifier']) ? ' p-sitemap__item--' . esc_attr($p_sitemap_link['modifier']) : ''; ?>">
            <a href="<?php echo esc_url($p_sitemap_link['url']); ?>" class="p-sitemap__link">
              <span class="p-sitemap__link-text"><?php echo esc_html($p_sitemap_link['label']); ?></span>
              <i class="fa-solid fa-chevron-right p-sitemap__link-icon" aria-hidden="true"></i>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>

      <ul class="p-sitemap__list">
        <?php foreach ($p_sitemap_links_right as $p_sitemap_link) : ?>
          <li class="p-sitemap__item<?php echo !empty($p_sitemap_link['modifier']) ? ' p-sitemap__item--' . esc_attr($p_sitemap_link['modifier']) : ''; ?>">
            <a href="<?php echo esc_url($p_sitemap_link['url']); ?>" class="p-sitemap__link">
              <span class="p-sitemap__link-text"><?php echo esc_html($p_sitemap_link['label']); ?></span>
              <i class="fa-solid fa-chevron-right p-sitemap__link-icon" aria-hidden="true"></i>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>

    </div>

  </div>
</section>
