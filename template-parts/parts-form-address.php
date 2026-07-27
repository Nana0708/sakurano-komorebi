<?php
/**
 * c-form-address 住所入力ブロック（郵便番号/都道府県/市区町村/番地・建物名の4点セット）
 * お問い合わせ・採用フォームで共通利用する。
 * 必須/任意はページごとに異なるため引数で切り替える（お問い合わせ=任意／採用=必須）。
 *
 * 使用例:
 * get_template_part('template-parts/parts-form-address', null, array(
 *   'required' => true,
 * ));
 *
 * @param array $args {
 *   @type bool $required 必須かどうか（初期値 false）
 * }
 */

$defaults = array(
  'required' => false,
);
$args = wp_parse_args($args, $defaults);

$badge_modifier = $args['required'] ? 'c-form-badge--required' : 'c-form-badge--optional';
$badge_text     = $args['required'] ? '必須' : '任意';

$form_address_rows = array(
  array(
    'label'        => '郵便番号',
    'name'         => 'your-zip',
    'autocomplete' => 'postal-code',
  ),
  array(
    'label'        => '都道府県',
    'name'         => 'your-pref',
    'autocomplete' => 'address-level1',
  ),
  array(
    'label'        => '市区町村',
    'name'         => 'your-city',
    'autocomplete' => 'address-level2',
  ),
  array(
    'label'        => '番地、建物名',
    'name'         => 'your-address',
    'autocomplete' => 'address-line1',
  ),
);
?>

<div class="c-form-address">

  <div class="c-form-label">
    <span class="c-form-label__text">ご住所</span>
    <span class="c-form-badge <?php echo esc_attr($badge_modifier); ?>"><?php echo esc_html($badge_text); ?></span>
  </div>

  <div class="c-form-address__group">
    <?php foreach ($form_address_rows as $form_address_row) : ?>
      <div class="c-form-address__row">
        <label for="field-<?php echo esc_attr($form_address_row['name']); ?>" class="c-form-address__row-label">
          <?php echo esc_html($form_address_row['label']); ?>
        </label>
        <input
          type="text"
          id="field-<?php echo esc_attr($form_address_row['name']); ?>"
          name="<?php echo esc_attr($form_address_row['name']); ?>"
          class="c-form-address__input"
          autocomplete="<?php echo esc_attr($form_address_row['autocomplete']); ?>"
          <?php echo $args['required'] ? 'required' : ''; ?>
        >
      </div>
    <?php endforeach; ?>
  </div>

</div>
