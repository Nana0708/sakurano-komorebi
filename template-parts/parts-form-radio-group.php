<?php
/**
 * c-form-radio-group ラジオボタン群
 * 採用フォーム等で使用する。必要に応じて下部に自由記述欄を追加できる。
 *
 * 使用例:
 * get_template_part('template-parts/parts-form-radio-group', null, array(
 *   'label'    => '希望雇用形態',
 *   'name'     => 'employment-type',
 *   'required' => true,
 *   'options'  => array('正社員', '常勤パート', '非常勤パート'),
 * ));
 *
 * 自由記述欄つき（例：お問い合わせ内容）:
 * get_template_part('template-parts/parts-form-radio-group', null, array(
 *   'label'         => 'お問い合わせ内容',
 *   'name'          => 'contact-type',
 *   'required'      => true,
 *   'options'       => array('園の見学をしたい', '採用試験に応募したい', 'その他'),
 *   'with_textarea' => true,
 *   'textarea_name' => 'your-message',
 * ));
 *
 * @param array $args {
 *   @type string $label         ラベル文言
 *   @type string $name          input[type=radio]のname属性（選択肢間で共通）
 *   @type bool   $required      必須かどうか（初期値 false）
 *   @type string $layout        'stack'（縦並び・初期値） | 'inline'（横並び）
 *   @type array  $options       選択肢の文言配列
 *   @type bool   $with_textarea 下部に自由記述欄を表示するか（初期値 false）
 *   @type string $textarea_name 自由記述欄のname属性
 * }
 */

$defaults = array(
  'label'         => '',
  'name'          => '',
  'required'      => false,
  'layout'        => 'stack',
  'options'       => array(),
  'with_textarea' => false,
  'textarea_name' => '',
);
$args = wp_parse_args($args, $defaults);

$badge_modifier  = $args['required'] ? 'c-form-badge--required' : 'c-form-badge--optional';
$badge_text      = $args['required'] ? '必須' : '任意';
$layout_modifier = $args['layout'] === 'inline' ? 'c-form-radio-group__options--inline' : 'c-form-radio-group__options--stack';
?>

<div class="c-form-radio-group">

  <div class="c-form-label">
    <span class="c-form-label__text"><?php echo esc_html($args['label']); ?></span>
    <span class="c-form-badge <?php echo esc_attr($badge_modifier); ?>"><?php echo esc_html($badge_text); ?></span>
  </div>

  <div class="c-form-radio-group__body">

    <div class="c-form-radio-group__options <?php echo esc_attr($layout_modifier); ?>">
      <?php foreach ($args['options'] as $form_radio_index => $form_radio_option) :
        $form_radio_option_id = 'field-' . $args['name'] . '-' . $form_radio_index;
      ?>
        <label for="<?php echo esc_attr($form_radio_option_id); ?>" class="c-form-radio-group__option">
          <input
            type="radio"
            id="<?php echo esc_attr($form_radio_option_id); ?>"
            name="<?php echo esc_attr($args['name']); ?>"
            value="<?php echo esc_attr($form_radio_option); ?>"
            class="c-form-radio-group__input"
            <?php echo $args['required'] ? 'required' : ''; ?>
          >
          <span class="c-form-radio-group__text"><?php echo esc_html($form_radio_option); ?></span>
        </label>
      <?php endforeach; ?>
    </div>

    <?php if ($args['with_textarea']) : ?>
      <textarea
        name="<?php echo esc_attr($args['textarea_name']); ?>"
        class="c-form-radio-group__textarea"
      ></textarea>
    <?php endif; ?>

  </div>

</div>
