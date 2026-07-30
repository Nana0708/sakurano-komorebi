<?php
/**
 * c-letter-card お便りカード
 *
 * 使用例:
 * get_template_part('template-parts/parts-letter-card', null, array(
 *   'post_id' => get_the_ID(),
 * ));
 *
 * @param array $args {
 *   @type int $post_id 投稿ID（省略時は現在のループの投稿）
 * }
 */

$defaults = array(
  'post_id' => get_the_ID(),
);
$args = wp_parse_args($args, $defaults);
$post_id = $args['post_id'];

$areas = get_the_terms($post_id, 'newsletter_area');
$area  = (!empty($areas) && !is_wp_error($areas)) ? $areas[0]->name : '';
?>

<a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="c-letter-card">
  <div class="c-letter-card__thumb">
    <?php if (has_post_thumbnail($post_id)) : ?>
      <?php echo get_the_post_thumbnail($post_id, 'medium_large', array('class' => 'c-letter-card__img')); ?>
    <?php else : ?>
      <img src="<?php echo esc_url(get_theme_file_uri('src/img/common/no-image.webp')); ?>" alt="" class="c-letter-card__img c-letter-card__img--noimg" loading="lazy" width="300" height="135">
    <?php endif; ?>
  </div>
  <div class="c-letter-card__body">
    <?php if ($area) : ?>
      <p class="c-letter-card__area"><?php echo esc_html($area); ?>からのおたより</p>
    <?php endif; ?>
    <p class="c-letter-card__title"><?php echo esc_html(get_the_title($post_id)); ?></p>
    <time class="c-letter-card__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d', $post_id)); ?>">
      <?php echo esc_html(get_the_date('Y', $post_id) . 'ねん' . get_the_date('n', $post_id) . 'がつ' . get_the_date('j', $post_id) . 'にち'); ?>
    </time>
  </div>
</a>
