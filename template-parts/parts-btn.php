<?php
/**
 * c-btn ボタン
 *
 * 使用例:
 * get_template_part('template-parts/parts-btn', null, array(
 *   'text'    => '一覧ページへ',
 *   'url'     => home_url('/nurseries/'),
 *   'variant' => 'outline', // 'outline'(初期値) | 'fill'
 * ));
 *
 * @param array $args {
 *   @type string $text    ボタンのラベル文字列
 *   @type string $url     リンク先URL
 *   @type string $variant 'outline'(初期値・白地) | 'fill'(塗りつぶし)
 *   @type bool   $icon    右矢印アイコンの表示有無(初期値 true)
 *   @type string $size    'default'(初期値・幅240px) | 'lg'(幅300px。送信完了ページ等)
 * }
 */

$defaults = array(
  'text'    => '',
  'url'     => '#',
  'variant' => 'outline',
  'icon'    => true,
  'size'    => 'default',
);
$args = wp_parse_args($args, $defaults);

$modifier = $args['variant'] === 'fill' ? 'c-btn--fill' : 'c-btn--outline';
$size_modifier = $args['size'] === 'lg' ? ' c-btn--lg' : '';
?>

<a href="<?php echo esc_url($args['url']); ?>" class="c-btn <?php echo esc_attr($modifier . $size_modifier); ?>">
  <span class="c-btn__text"><?php echo wp_kses_post($args['text']); ?></span>
  <?php if ($args['icon']) : ?>
    <span class="c-btn__icon" aria-hidden="true">
      <i class="fa-solid fa-chevron-right"></i>
    </span>
  <?php endif; ?>
</a>
