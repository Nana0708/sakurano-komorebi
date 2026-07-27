<?php
/**
 * c-form-field フォーム入力欄（1行：ラベル＋必須/任意バッジ＋input/textarea）
 * お問い合わせ・採用フォームで共通利用する。
 *
 * 使用例:
 * get_template_part('template-parts/parts-form-field', null, array(
 *   'label'    => 'お名前',
 *   'name'     => 'your-name',
 *   'required' => true,
 * ));
 *
 * @param array $args {
 *   @type string $label        ラベル文言
 *   @type string $name         input/textareaのname属性
 *   @type string $type         'text' | 'tel' | 'email' | 'textarea'（初期値 'text'）
 *   @type bool   $required     必須かどうか（初期値 false）
 *   @type string $placeholder  placeholder文言（初期値 ''）
 *   @type string $autocomplete autocomplete属性値（初期値 ''）
 *   @type bool   $sp_gap_tight SP時のラベル-input間gapを8pxにするか（初期値 false・通常12px）
 *                              Figma実測で「お名前」欄のみ8pxだったための例外対応
 * }
 */

$defaults = array(
  'label'        => '',
  'name'         => '',
  'type'         => 'text',
  'required'     => false,
  'placeholder'  => '',
  'autocomplete' => '',
  'sp_gap_tight' => false,
);
$args = wp_parse_args($args, $defaults);

$field_id       = 'field-' . $args['name'];
$badge_modifier = $args['required'] ? 'c-form-badge--required' : 'c-form-badge--optional';
$badge_text     = $args['required'] ? '必須' : '任意';
$field_modifier = $args['sp_gap_tight'] ? ' c-form-field--tight' : '';
?>

<div class="c-form-field<?php echo esc_attr($field_modifier); ?>">

  <div class="c-form-label">
    <label for="<?php echo esc_attr($field_id); ?>" class="c-form-label__text"><?php echo esc_html($args['label']); ?></label>
    <span class="c-form-badge <?php echo esc_attr($badge_modifier); ?>"><?php echo esc_html($badge_text); ?></span>
  </div>

  <?php if ($args['type'] === 'textarea') : ?>
    <textarea
      id="<?php echo esc_attr($field_id); ?>"
      name="<?php echo esc_attr($args['name']); ?>"
      class="c-form-field__textarea"
      placeholder="<?php echo esc_attr($args['placeholder']); ?>"
      <?php echo $args['required'] ? 'required' : ''; ?>
    ></textarea>
  <?php else : ?>
    <input
      type="<?php echo esc_attr($args['type']); ?>"
      id="<?php echo esc_attr($field_id); ?>"
      name="<?php echo esc_attr($args['name']); ?>"
      class="c-form-field__input"
      placeholder="<?php echo esc_attr($args['placeholder']); ?>"
      autocomplete="<?php echo esc_attr($args['autocomplete']); ?>"
      <?php echo $args['required'] ? 'required' : ''; ?>
    >
  <?php endif; ?>

</div>
