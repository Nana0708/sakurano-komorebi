<?php
/**
 * c-section-heading セクション見出し
 *
 * 使用例:
 * get_template_part('template-parts/parts-section-heading', null, array(
 *   'icon'  => get_theme_file_uri('src/img/common/icon-wood.svg'),
 *   'label' => 'Welcome',
 *   'title' => '桜のこもれびキッズランドへ ようこそ',
 * ));
 *
 * @param array $args {
 *   @type string $icon      アイコン画像のパス
 *   @type string $label     英字ラベル(例: Welcome)
 *   @type string $title     日本語見出し
 *   @type string $tag       見出しタグ名(初期値 'h2')
 * }
 */

$defaults = array(
  'icon'  => '',
  'label' => '',
  'title' => '',
  'tag'   => 'h2',
);
$args = wp_parse_args($args, $defaults);

$allowed_tags = array('h1', 'h2', 'h3', 'h4', 'h5', 'h6');
$tag = in_array($args['tag'], $allowed_tags, true) ? $args['tag'] : 'h2';
?>

<div class="c-section-heading fade-in-up">
  <span class="c-section-heading__icon c-section-heading__icon--image">
    <img src="<?php echo esc_url($args['icon']); ?>" alt="" width="72" height="72" loading="lazy">
  </span>
  <<?php echo esc_html($tag); ?> class="c-section-heading__body">
    <span class="c-section-heading__title"><?php echo wp_kses_post($args['title']); ?></span>
    <span class="c-section-heading__label capitalize"><?php echo esc_html($args['label']); ?></span>
  </<?php echo esc_html($tag); ?>>
</div>
