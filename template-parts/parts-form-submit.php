<?php
/**
 * c-form-submit フォーム送信ボタン
 * お問い合わせ・採用フォームで共通利用する。
 *
 * 使用例:
 * get_template_part('template-parts/parts-form-submit', null, array(
 *   'text' => '内容確認',
 * ));
 *
 * @param array $args {
 *   @type string $text ボタン文言（初期値 '内容確認'）
 * }
 */

$defaults = array(
  'text' => '内容確認',
);
$args = wp_parse_args($args, $defaults);
?>

<button type="submit" class="c-form-submit__btn">
  <span class="c-form-submit__text"><?php echo esc_html($args['text']); ?></span>
  <span class="c-form-submit__icon" aria-hidden="true">
    <i class="fa-solid fa-chevron-right"></i>
  </span>
</button>
