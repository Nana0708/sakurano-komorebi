<?php
/**
 * p-info__item お知らせ一覧カード（1件分）
 * page-info.phpのループ内（$p_info_query->the_post()の後）でのみ使用する。
 */

// カテゴリー（タブと同じ3種のみ対応。複数付いている場合は先に見つかったものを採用）
// ※「お知らせ」カテゴリーの実スラッグは news（DB実測）
$p_info_card_known_cats = array(
  'news'     => 'お知らせ',
  'activity' => '活動紹介',
  'media'    => 'メディア情報',
);
$p_info_card_cat_slug  = '';
$p_info_card_cat_label = '';
foreach (get_the_category() as $p_info_card_cat) {
  if (isset($p_info_card_known_cats[$p_info_card_cat->slug])) {
    $p_info_card_cat_slug  = $p_info_card_cat->slug;
    $p_info_card_cat_label = $p_info_card_known_cats[$p_info_card_cat->slug];
    break;
  }
}

// アイキャッチ画像（今回は取得のみ。カード内には未使用。詳細ページ実装時などに利用予定）
$p_info_card_thumbnail_url = has_post_thumbnail()
  ? get_the_post_thumbnail_url(get_the_ID(), 'medium')
  : get_theme_file_uri('src/img/common/no-image.webp');

// 抜粋（Smart Custom Fields リピーター info_block の1件目 info_text を100文字程度に切り出し）
$p_info_card_excerpt = '';
if (class_exists('SCF')) {
  $p_info_card_sections = SCF::get('info_block');
  if (!empty($p_info_card_sections) && !empty($p_info_card_sections[0]['info_text'])) {
    $p_info_card_excerpt = wp_trim_words(wp_strip_all_tags($p_info_card_sections[0]['info_text']), 100, '...');
  }
}
?>

<li class="p-info__item fade-in-up" data-category="<?php echo esc_attr($p_info_card_cat_slug); ?>">
  <div class="p-info__item-inner">

    <div class="p-info__icon p-info__icon--<?php echo esc_attr($p_info_card_cat_slug); ?>">
      <span class="p-info__icon-glyph" aria-hidden="true"></span>
      <span class="p-info__icon-label"><?php echo esc_html($p_info_card_cat_label); ?></span>
    </div>

    <div class="p-info__body">
      <time class="p-info__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
      <h2 class="p-info__title"><a href="<?php the_permalink(); ?>" class="p-info__title-link"><?php the_title(); ?></a></h2>
      <?php if ($p_info_card_excerpt !== '') : ?>
        <p class="p-info__excerpt"><?php echo esc_html($p_info_card_excerpt); ?></p>
      <?php endif; ?>
    </div>

  </div>
</li>
