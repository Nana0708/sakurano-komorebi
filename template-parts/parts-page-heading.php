<?php
/**
 * c-page-heading ページ見出し（パンくず付き）
 * 下層ページ共通のパーツ。ページのh1はここで出力する。
 *
 * 使用例:
 * get_template_part('template-parts/parts-page-heading', null, array(
 *   'title' => 'わたしたちのこと',
 *   'label' => 'About',
 * ));
 *
 * @param array $args {
 *   @type string $title                  ページタイトル(h1・パンくず現在地に使用)
 *   @type string $label                  英字ラベル(例: About)
 *   @type string $breadcrumb             パンくず現在地の表示文言(初期値: $titleと同じ)
 *   @type array  $breadcrumb_trail       TOPと現在地の間に挟む中間階層
 *                                        例: [['label' => 'お知らせ', 'url' => home_url('/info/')]]
 *   @type bool   $use_dynamic_breadcrumb  trueの場合、静的な「TOP > 現在地」ではなく
 *                                         functions.phpのbreadcrumb()関数の出力を使う
 *                                         （$breadcrumb_trailは無視される）
 *   @type bool   $show_breadcrumb         パンくずリスト自体の表示有無(初期値 true)
 *                                         確認画面等、パンくずが不要なページでfalseを渡す
 * }
 */

$defaults = array(
  'title'                  => '',
  'label'                  => '',
  'breadcrumb'             => '',
  'breadcrumb_trail'       => array(),
  'use_dynamic_breadcrumb' => false,
  'show_breadcrumb'        => true,
);
$args = wp_parse_args($args, $defaults);

$breadcrumb_current = $args['breadcrumb'] !== '' ? $args['breadcrumb'] : wp_strip_all_tags($args['title']);
?>

<section class="c-page-heading">
  <div class="c-page-heading__inner">

    <div class="c-page-heading__visual fade-in-up">
      <h1 class="c-page-heading__title"><?php echo wp_kses_post($args['title']); ?></h1>
      <p class="c-page-heading__label"><?php echo esc_html($args['label']); ?></p>
    </div>

    <?php if ($args['show_breadcrumb']) : ?>
      <nav class="c-page-heading__breadcrumb" aria-label="パンくずリスト">
        <?php if ($args['use_dynamic_breadcrumb'] && function_exists('breadcrumb')) : ?>
          <div class="c-page-heading__breadcrumb-list c-page-heading__breadcrumb-list--dynamic load-fade-in">
            <?php breadcrumb(); ?>
          </div>
        <?php else : ?>
          <ol class="c-page-heading__breadcrumb-list">
            <li class="c-page-heading__breadcrumb-item load-fade-in">
              <a href="<?php echo esc_url(home_url('/')); ?>" class="c-page-heading__breadcrumb-link">TOP</a>
              <i class="fa-solid fa-chevron-right c-page-heading__breadcrumb-icon" aria-hidden="true"></i>
            </li>
            <?php foreach ($args['breadcrumb_trail'] as $p_heading_crumb) : ?>
              <li class="c-page-heading__breadcrumb-item load-fade-in">
                <a href="<?php echo esc_url($p_heading_crumb['url']); ?>" class="c-page-heading__breadcrumb-link"><?php echo esc_html($p_heading_crumb['label']); ?></a>
                <i class="fa-solid fa-chevron-right c-page-heading__breadcrumb-icon" aria-hidden="true"></i>
              </li>
            <?php endforeach; ?>
            <li class="c-page-heading__breadcrumb-item load-fade-in" aria-current="page">
              <?php echo esc_html($breadcrumb_current); ?>
            </li>
          </ol>
        <?php endif; ?>
      </nav>
    <?php endif; ?>

  </div>
</section>
