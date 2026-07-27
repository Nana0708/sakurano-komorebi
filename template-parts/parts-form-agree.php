<?php
/**
 * c-form-agree 同意チェックボックス行（利用規約・個人情報の取り扱いへの同意）
 * お問い合わせ・採用フォームで共通利用する。
 *
 * 使用例:
 * get_template_part('template-parts/parts-form-agree');
 *
 * @param array $args {
 *   @type string $label ラベル文言。SP時のみ改行させたい箇所には<br class="u-sp-only">を含めてよい
 *                       （初期値 '利用規約と個人情報の<br class="u-sp-only">取り扱いについて同意する'）
 *   @type string $name  input[type=checkbox]のname属性（初期値 'agree'）
 * }
 */

$defaults = array(
  'label' => '利用規約と個人情報の<br class="u-sp-only">取り扱いについて同意する',
  'name'  => 'agree',
);
$args = wp_parse_args($args, $defaults);

$field_id = 'field-' . $args['name'];
?>

<div class="c-form-agree">
  <label for="<?php echo esc_attr($field_id); ?>" class="c-form-agree__label">
    <input
      type="checkbox"
      id="<?php echo esc_attr($field_id); ?>"
      name="<?php echo esc_attr($args['name']); ?>"
      class="c-form-agree__input"
      required
    >
    <span class="c-form-agree__content">
      <span class="c-form-badge c-form-badge--required c-form-agree__badge">必須</span>
      <span class="c-form-agree__text"><?php echo wp_kses($args['label'], array('br' => array('class' => array()))); ?></span>
    </span>
  </label>
</div>
