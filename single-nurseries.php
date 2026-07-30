<?php
/**
 * 保育園詳細ページ
 * ファイル名: single-nurseries.php
 *
 * @package Kids_Land
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$p_nurseries_single_theme_uri   = get_template_directory_uri();
$p_nurseries_single_archive_url = get_post_type_archive_link('nurseries');
$p_nurseries_single_archive_url = $p_nurseries_single_archive_url ? $p_nurseries_single_archive_url : home_url('/nurseries/');
$p_nurseries_single_id          = get_the_ID();
$p_nurseries_single_has_scf     = class_exists('SCF');

// ページ見出し：タイトルはサイト名固定、ラベルは「園の種類　園名」
$p_nurseries_single_type_terms = get_the_terms($p_nurseries_single_id, 'nursery_type');
$p_nurseries_single_type_name  = '';
if ($p_nurseries_single_type_terms && ! is_wp_error($p_nurseries_single_type_terms) && ! empty($p_nurseries_single_type_terms)) {
    $p_nurseries_single_type_name = $p_nurseries_single_type_terms[0]->name;
}
$p_nurseries_single_heading_label = trim($p_nurseries_single_type_name . '　' . get_the_title());

/* ============================================================
 * ② 立地紹介（Hero）
 * ============================================================ */
$p_nurseries_single_thumb_id     = get_post_thumbnail_id($p_nurseries_single_id);
$p_nurseries_single_hero_img_url = has_post_thumbnail($p_nurseries_single_id)
    ? get_the_post_thumbnail_url($p_nurseries_single_id, 'full')
    : $p_nurseries_single_theme_uri . '/src/img/common/no-image.webp';
$p_nurseries_single_hero_img_alt = $p_nurseries_single_thumb_id ? get_post_meta($p_nurseries_single_thumb_id, '_wp_attachment_image_alt', true) : '';

$p_nurseries_single_intro_catch = $p_nurseries_single_has_scf ? SCF::get('intro_catch', $p_nurseries_single_id) : '';
$p_nurseries_single_intro_text  = $p_nurseries_single_has_scf ? SCF::get('intro_text', $p_nurseries_single_id) : '';

/* ============================================================
 * ③ 園の様子（Inside）
 * ============================================================ */
// 「gallery」は繰り返しフィールドのグループ名のため、行の配列を取得するには
// SCF::gets()（投稿の全メタデータ取得用でpost_idしか受け取れない）ではなくSCF::get()を使う
$p_nurseries_single_gallery_rows = $p_nurseries_single_has_scf ? SCF::get('gallery', $p_nurseries_single_id) : array();
if (! is_array($p_nurseries_single_gallery_rows)) {
    $p_nurseries_single_gallery_rows = array();
}

// Swiperのloopは実スライド数が少なすぎると無効化されてしまう（PC等の全幅表示で顕著）ため、
// スライダー表示用に実データを必要枚数まで複製しておく。
// セクション自体の表示/非表示判定は複製前の$p_nurseries_single_gallery_rowsのまま行う。
$p_nurseries_single_gallery_slides = $p_nurseries_single_gallery_rows;
if (! empty($p_nurseries_single_gallery_slides)) {
    $p_nurseries_single_gallery_min_slides = 16;
    while (count($p_nurseries_single_gallery_slides) < $p_nurseries_single_gallery_min_slides) {
        $p_nurseries_single_gallery_slides = array_merge($p_nurseries_single_gallery_slides, $p_nurseries_single_gallery_rows);
    }
}

/* ============================================================
 * ④ 園長からのメッセージ（Message）
 * ============================================================ */
$p_nurseries_single_principal_image_id = $p_nurseries_single_has_scf ? SCF::get('principal_image', $p_nurseries_single_id) : '';
$p_nurseries_single_principal_img      = $p_nurseries_single_principal_image_id ? wp_get_attachment_image_src($p_nurseries_single_principal_image_id, 'full') : false;
$p_nurseries_single_principal_img_alt  = $p_nurseries_single_principal_image_id ? get_post_meta($p_nurseries_single_principal_image_id, '_wp_attachment_image_alt', true) : '';
$p_nurseries_single_principal_message  = $p_nurseries_single_has_scf ? SCF::get('principal_message', $p_nurseries_single_id) : '';

/* ============================================================
 * ⑤ 園の概要（About Nursery）
 * ============================================================ */
$p_nurseries_single_address       = $p_nurseries_single_has_scf ? SCF::get('address', $p_nurseries_single_id) : '';
$p_nurseries_single_tel           = $p_nurseries_single_has_scf ? SCF::get('tel', $p_nurseries_single_id) : '';
$p_nurseries_single_fax           = $p_nurseries_single_has_scf ? SCF::get('fax', $p_nurseries_single_id) : '';
$p_nurseries_single_target_age    = $p_nurseries_single_has_scf ? SCF::get('target_age', $p_nurseries_single_id) : '';
$p_nurseries_single_admission_day = $p_nurseries_single_has_scf ? SCF::get('admission_day', $p_nurseries_single_id) : '';

// TEL / FAX（どちらか片方だけ入力されている場合も考慮して結合する）
$p_nurseries_single_tel_fax_parts = array_filter(array($p_nurseries_single_tel, $p_nurseries_single_fax));
$p_nurseries_single_tel_fax       = implode(' / ', $p_nurseries_single_tel_fax_parts);

// 開園日（チェックボックス→○/－に変換）
$p_nurseries_single_open_days = array(
    'open_mon' => '月',
    'open_tue' => '火',
    'open_wed' => '水',
    'open_thu' => '木',
    'open_fri' => '金',
    'open_sat' => '土',
    'open_sun' => '日',
);

// 開園日の自動文章生成（チェックが入っている曜日から「月〜土曜日」「月・水・金曜日」等を組み立てる）
$p_nurseries_single_day_keys   = array('open_mon', 'open_tue', 'open_wed', 'open_thu', 'open_fri', 'open_sat', 'open_sun');
$p_nurseries_single_day_labels = array('月', '火', '水', '木', '金', '土', '日');

$p_nurseries_single_checked_indexes = array();
foreach ($p_nurseries_single_day_keys as $p_nurseries_single_day_i => $p_nurseries_single_day_key) {
    if ($p_nurseries_single_has_scf && SCF::get($p_nurseries_single_day_key, $p_nurseries_single_id)) {
        $p_nurseries_single_checked_indexes[] = $p_nurseries_single_day_i;
    }
}

$p_nurseries_single_open_days_result = '';
if (! empty($p_nurseries_single_checked_indexes)) {
    // 連続チェック（最初から最後まで飛びがない）かどうか判定
    $p_nurseries_single_is_consecutive = true;
    for ($p_nurseries_single_day_i = 1; $p_nurseries_single_day_i < count($p_nurseries_single_checked_indexes); $p_nurseries_single_day_i++) {
        if ($p_nurseries_single_checked_indexes[$p_nurseries_single_day_i] !== $p_nurseries_single_checked_indexes[$p_nurseries_single_day_i - 1] + 1) {
            $p_nurseries_single_is_consecutive = false;
            break;
        }
    }

    if ($p_nurseries_single_is_consecutive && count($p_nurseries_single_checked_indexes) > 1) {
        // 連続の場合：「月〜土曜日」形式
        $p_nurseries_single_first_day = $p_nurseries_single_day_labels[$p_nurseries_single_checked_indexes[0]];
        $p_nurseries_single_last_day  = $p_nurseries_single_day_labels[end($p_nurseries_single_checked_indexes)];
        $p_nurseries_single_open_days_result = $p_nurseries_single_first_day . '曜日〜' . $p_nurseries_single_last_day . '曜日';
    } else {
        // 飛びがある場合：「月・水・金曜日」形式
        $p_nurseries_single_checked_labels = array_map(
            function ($p_nurseries_single_day_i) use ($p_nurseries_single_day_labels) {
                return $p_nurseries_single_day_labels[$p_nurseries_single_day_i];
            },
            $p_nurseries_single_checked_indexes
        );
        $p_nurseries_single_open_days_result = implode('・', $p_nurseries_single_checked_labels) . '曜日';
    }
}

// 保育時間
$p_nurseries_single_hours_std_standard   = $p_nurseries_single_has_scf ? SCF::get('hours_std_standard', $p_nurseries_single_id) : '';
$p_nurseries_single_hours_std_extended   = $p_nurseries_single_has_scf ? SCF::get('hours_std_extended', $p_nurseries_single_id) : '';
$p_nurseries_single_hours_short_standard = $p_nurseries_single_has_scf ? SCF::get('hours_short_standard', $p_nurseries_single_id) : '';
$p_nurseries_single_hours_short_extended = $p_nurseries_single_has_scf ? SCF::get('hours_short_extended', $p_nurseries_single_id) : '';
// 管理画面で改行して入力された場合も表示に反映されるよう、esc_html後の改行を<br>に変換する
$p_nurseries_single_hours_short_extended_html = nl2br(str_replace('/', '<br>', esc_html($p_nurseries_single_hours_short_extended)));
// 改行の有無でtdのline-heightを出し分けるためのクラス（改行あり:1.2 / 改行なし:1）
$p_nurseries_single_hours_short_extended_class = (strpos($p_nurseries_single_hours_short_extended_html, '<br') !== false) ? 'is-multiline' : '';

// 定員
$p_nurseries_single_capacity_total = $p_nurseries_single_has_scf ? SCF::get('capacity_total', $p_nurseries_single_id) : '';
$p_nurseries_single_capacity_ages  = array(
    '1歳児' => $p_nurseries_single_has_scf ? SCF::get('capacity_age1', $p_nurseries_single_id) : '',
    '2歳児' => $p_nurseries_single_has_scf ? SCF::get('capacity_age2', $p_nurseries_single_id) : '',
    '3歳児' => $p_nurseries_single_has_scf ? SCF::get('capacity_age3', $p_nurseries_single_id) : '',
    '4歳児' => $p_nurseries_single_has_scf ? SCF::get('capacity_age4', $p_nurseries_single_id) : '',
    '5歳児' => $p_nurseries_single_has_scf ? SCF::get('capacity_age5', $p_nurseries_single_id) : '',
);
$p_nurseries_single_capacity_note = $p_nurseries_single_has_scf ? SCF::get('capacity_note', $p_nurseries_single_id) : '';

// 職員
$p_nurseries_single_staff_total = $p_nurseries_single_has_scf ? SCF::get('staff_total', $p_nurseries_single_id) : '';
$p_nurseries_single_staff_roles = array(
    '園長'   => $p_nurseries_single_has_scf ? SCF::get('staff_director', $p_nurseries_single_id) : '',
    '保育士' => $p_nurseries_single_has_scf ? SCF::get('staff_nursery', $p_nurseries_single_id) : '',
    '調理師' => $p_nurseries_single_has_scf ? SCF::get('staff_cook', $p_nurseries_single_id) : '',
    '看護師' => $p_nurseries_single_has_scf ? SCF::get('staff_nurse', $p_nurseries_single_id) : '',
    '事務員' => $p_nurseries_single_has_scf ? SCF::get('staff_office', $p_nurseries_single_id) : '',
);
$p_nurseries_single_staff_note = $p_nurseries_single_has_scf ? SCF::get('staff_note', $p_nurseries_single_id) : '';

/* ============================================================
 * ⑥ こもれびだより（Letter）
 * ============================================================ */
$p_nurseries_single_newsletter_query = new WP_Query(
    array(
        'post_type'      => 'newsletter',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC',
    )
);
?>

<?php
get_template_part(
    'template-parts/parts-page-heading',
    null,
    array(
        'title'            => get_bloginfo('name'),
        'label'            => $p_nurseries_single_heading_label,
        'breadcrumb'       => get_the_title(),
        'breadcrumb_trail' => array(
            array(
                'label' => '各園のご紹介',
                'url'   => $p_nurseries_single_archive_url,
            ),
        ),
    )
);
?>

<main class="p-nurseries-single" id="main">

  <!-- 立地紹介（Hero） -->
  <section class="p-nurseries-single__hero">
    <div class="p-nurseries-single__inner">
      <div class="p-nurseries-single__hero-inner">

        <div class="p-nurseries-single__hero-thumb fade-in-up">
          <img
            src="<?php echo esc_url($p_nurseries_single_hero_img_url); ?>"
            alt="<?php echo esc_attr($p_nurseries_single_hero_img_alt); ?>"
            width="800"
            height="450"
            class="p-nurseries-single__hero-img"
            loading="lazy"
          >
        </div>

        <?php if ($p_nurseries_single_intro_catch || $p_nurseries_single_intro_text) : ?>
          <div class="p-nurseries-single__hero-body fade-in-up">
            <?php if ($p_nurseries_single_intro_catch) : ?>
              <h2 class="p-nurseries-single__hero-title"><?php echo esc_html($p_nurseries_single_intro_catch); ?></h2>
            <?php endif; ?>
            <?php if ($p_nurseries_single_intro_text) : ?>
              <div class="p-nurseries-single__hero-text">
                <p><?php echo nl2br(esc_html($p_nurseries_single_intro_text)); ?></p>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </section>

  <?php if (! empty($p_nurseries_single_gallery_rows)) : ?>
    <!-- 園の様子（Inside） -->
    <section class="p-nurseries-single__gallery">

      <div class="p-nurseries-single__inner">
        <div class="c-section-heading fade-in-up">
          <span
            class="c-section-heading__icon"
            style="--c-section-heading-icon: url('<?php echo esc_url($p_nurseries_single_theme_uri . '/src/img/common/icon-camera.svg'); ?>');"
            aria-hidden="true"
          ></span>
          <h2 class="c-section-heading__body">
            <span class="c-section-heading__title">園の様子</span>
            <span class="c-section-heading__label capitalize">Inside</span>
          </h2>
        </div>
      </div>

      <!-- __innerの外＝画面幅いっぱいに表示するスライダー -->
      <div class="p-nurseries-single__slider swiper">
        <ul class="p-nurseries-single__slider-list swiper-wrapper">
          <?php foreach ($p_nurseries_single_gallery_slides as $p_nurseries_single_gallery_row) :
            $p_nurseries_single_gallery_image_id = isset($p_nurseries_single_gallery_row['galleryimage']) ? $p_nurseries_single_gallery_row['galleryimage'] : '';
            if (! $p_nurseries_single_gallery_image_id) {
                continue;
            }
            $p_nurseries_single_gallery_img = wp_get_attachment_image_src($p_nurseries_single_gallery_image_id, 'full');
            if (! $p_nurseries_single_gallery_img) {
                continue;
            }
            $p_nurseries_single_gallery_img_alt = get_post_meta($p_nurseries_single_gallery_image_id, '_wp_attachment_image_alt', true);
            ?>
            <li class="p-nurseries-single__slider-item swiper-slide">
              <div class="p-nurseries-single__slider-thumb">
                <img
                  src="<?php echo esc_url($p_nurseries_single_gallery_img[0]); ?>"
                  alt="<?php echo esc_attr($p_nurseries_single_gallery_img_alt); ?>"
                  loading="lazy"
                  width="240"
                  height="160"
                  class="p-nurseries-single__slider-img"
                >
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

    </section>
  <?php endif; ?>

  <?php if ($p_nurseries_single_principal_img && $p_nurseries_single_principal_message) : ?>
    <!-- 園長からのメッセージ（Message） -->
    <section class="p-nurseries-single__message">
      <div class="p-nurseries-single__message-inner">

        <div class="c-section-heading fade-in-up">
          <span
            class="c-section-heading__icon"
            style="--c-section-heading-icon: url('<?php echo esc_url($p_nurseries_single_theme_uri . '/src/img/common/icon-mail-open.svg'); ?>');"
            aria-hidden="true"
          ></span>
          <h2 class="c-section-heading__body">
            <span class="c-section-heading__title">園長からのメッセージ</span>
            <span class="c-section-heading__label capitalize">Message</span>
          </h2>
        </div>

        <div class="p-nurseries-single__message-content fade-in-up">

          <div class="p-nurseries-single__message-thumb">
            <img
              src="<?php echo esc_url($p_nurseries_single_principal_img[0]); ?>"
              alt="<?php echo esc_attr($p_nurseries_single_principal_img_alt); ?>"
              loading="lazy"
              width="300"
              height="400"
              class="p-nurseries-single__message-img"
            >
          </div>

          <div class="p-nurseries-single__message-text">
            <p><?php echo nl2br(esc_html($p_nurseries_single_principal_message)); ?></p>
          </div>

        </div>

      </div>
    </section>
  <?php endif; ?>

  <!-- 園の概要（About Nursery） -->
  <section class="p-nurseries-single__overview">
    <div class="p-nurseries-single__inner">

      <div class="c-section-heading fade-in-up">
        <span
          class="c-section-heading__icon"
          style="--c-section-heading-icon: url('<?php echo esc_url($p_nurseries_single_theme_uri . '/src/img/common/icon-bell.svg'); ?>');"
          aria-hidden="true"
        ></span>
        <h2 class="c-section-heading__body">
          <span class="c-section-heading__title">園の概要</span>
          <span class="c-section-heading__label capitalize">About Nursery</span>
        </h2>
      </div>

      <dl class="p-nurseries-single__overview-list">

        <?php if ($p_nurseries_single_address) : ?>
          <div class="p-nurseries-single__overview-row fade-in-up">
            <dt class="p-nurseries-single__overview-label">所在地</dt>
            <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--compact"><address class="p-nurseries-single__overview-address"><?php echo esc_html($p_nurseries_single_address); ?></address></dd>
          </div>
        <?php endif; ?>

        <?php if ($p_nurseries_single_tel_fax) : ?>
          <div class="p-nurseries-single__overview-row fade-in-up">
            <dt class="p-nurseries-single__overview-label">TEL / FAX</dt>
            <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--tel p-nurseries-single__overview-value--compact">
              <?php if ($p_nurseries_single_tel) : ?>
                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9]/', '', $p_nurseries_single_tel)); ?>" class="p-nurseries-single__overview-tel-link"><?php echo esc_html($p_nurseries_single_tel); ?></a>
              <?php endif; ?>
              <?php if ($p_nurseries_single_tel && $p_nurseries_single_fax) : ?> / <?php endif; ?>
              <?php echo esc_html($p_nurseries_single_fax); ?>
            </dd>
          </div>
        <?php endif; ?>

        <?php if ($p_nurseries_single_target_age) : ?>
          <div class="p-nurseries-single__overview-row fade-in-up">
            <dt class="p-nurseries-single__overview-label">対象</dt>
            <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--target-age"><?php echo esc_html($p_nurseries_single_target_age); ?></dd>
          </div>
        <?php endif; ?>

        <?php if ($p_nurseries_single_admission_day) : ?>
          <div class="p-nurseries-single__overview-row fade-in-up">
            <dt class="p-nurseries-single__overview-label">入園日</dt>
            <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--admission p-nurseries-single__overview-value--detail"><?php echo nl2br(esc_html($p_nurseries_single_admission_day)); ?></dd>
          </div>
        <?php endif; ?>

        <div class="p-nurseries-single__overview-row fade-in-up">
          <dt class="p-nurseries-single__overview-label">開園日</dt>
          <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--detail">
            <div class="p-nurseries-single__week">
              <?php foreach ($p_nurseries_single_open_days as $p_nurseries_single_open_day_key => $p_nurseries_single_open_day_label) :
                $p_nurseries_single_open_day_checked = $p_nurseries_single_has_scf ? SCF::get($p_nurseries_single_open_day_key, $p_nurseries_single_id) : false;
                ?>
                <div class="p-nurseries-single__week-item">
                  <p><?php echo esc_html($p_nurseries_single_open_day_label); ?></p>
                  <p><?php echo $p_nurseries_single_open_day_checked ? '〇' : 'ー'; ?></p>
                </div>
              <?php endforeach; ?>
            </div>
            <p class="p-nurseries-single__overview-note p-nurseries-single__overview-note--sm"><?php echo esc_html($p_nurseries_single_open_days_result); ?>〔日曜日、祝日・休日、年末年始（12/29〜1/3）はお休み〕</p>
          </dd>
        </div>

        <?php if ($p_nurseries_single_hours_std_standard || $p_nurseries_single_hours_std_extended || $p_nurseries_single_hours_short_standard || $p_nurseries_single_hours_short_extended) : ?>
          <div class="p-nurseries-single__overview-row fade-in-up">
            <dt class="p-nurseries-single__overview-label">保育時間</dt>
            <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--detail">
              <div class="p-nurseries-single__hours">

                <?php if ($p_nurseries_single_hours_std_standard || $p_nurseries_single_hours_std_extended) : ?>
                  <div class="p-nurseries-single__hours-group">
                    <p class="p-nurseries-single__hours-heading">保育標準時間認定の方</p>
                    <table class="p-nurseries-single__hours-table">
                      <tr>
                        <th>保育標準時間</th>
                        <td><?php echo esc_html($p_nurseries_single_hours_std_standard); ?></td>
                      </tr>
                      <tr>
                        <th>延長保育</th>
                        <td><?php echo esc_html($p_nurseries_single_hours_std_extended); ?></td>
                      </tr>
                    </table>
                  </div>
                <?php endif; ?>

                <?php if ($p_nurseries_single_hours_short_standard || $p_nurseries_single_hours_short_extended) : ?>
                  <div class="p-nurseries-single__hours-group">
                    <p class="p-nurseries-single__hours-heading">保育短時間認定の方</p>
                    <table class="p-nurseries-single__hours-table">
                      <tr>
                        <th>保育標準時間</th>
                        <td><?php echo esc_html($p_nurseries_single_hours_short_standard); ?></td>
                      </tr>
                      <tr>
                        <th>延長保育</th>
                        <td<?php echo $p_nurseries_single_hours_short_extended_class ? ' class="' . esc_attr($p_nurseries_single_hours_short_extended_class) . '"' : ''; ?>><?php echo $p_nurseries_single_hours_short_extended_html; ?></td>
                      </tr>
                    </table>
                  </div>
                <?php endif; ?>

              </div>
            </dd>
          </div>
        <?php endif; ?>

        <?php if ($p_nurseries_single_capacity_total) : ?>
          <div class="p-nurseries-single__overview-row fade-in-up">
            <dt class="p-nurseries-single__overview-label">定員</dt>
            <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--detail">
              <div class="p-nurseries-single__capacity">
                <div class="p-nurseries-single__capacity-badge"><p>定員</p><p><?php echo esc_html($p_nurseries_single_capacity_total); ?>名</p></div>
                <div class="p-nurseries-single__capacity-cols">
                  <?php foreach ($p_nurseries_single_capacity_ages as $p_nurseries_single_capacity_age_label => $p_nurseries_single_capacity_age_value) :
                    if (! $p_nurseries_single_capacity_age_value) {
                        continue;
                    }
                    ?>
                    <div class="p-nurseries-single__capacity-col">
                      <p><?php echo esc_html($p_nurseries_single_capacity_age_label); ?></p>
                      <p><?php echo esc_html($p_nurseries_single_capacity_age_value); ?>名</p>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <?php if ($p_nurseries_single_capacity_note) : ?>
                <p class="p-nurseries-single__overview-note p-nurseries-single__overview-note--capacity"><?php echo nl2br(esc_html($p_nurseries_single_capacity_note)); ?></p>
              <?php endif; ?>
            </dd>
          </div>
        <?php endif; ?>

        <?php if ($p_nurseries_single_staff_total) : ?>
          <div class="p-nurseries-single__overview-row fade-in-up">
            <dt class="p-nurseries-single__overview-label">職員</dt>
            <dd class="p-nurseries-single__overview-value p-nurseries-single__overview-value--detail">
              <div class="p-nurseries-single__capacity">
                <div class="p-nurseries-single__capacity-badge"><p>定員</p><p><?php echo esc_html($p_nurseries_single_staff_total); ?>名以上</p></div>
                <div class="p-nurseries-single__capacity-cols">
                  <?php foreach ($p_nurseries_single_staff_roles as $p_nurseries_single_staff_role_label => $p_nurseries_single_staff_role_value) :
                    if (! $p_nurseries_single_staff_role_value) {
                        continue;
                    }
                    ?>
                    <div class="p-nurseries-single__capacity-col">
                      <p><?php echo esc_html($p_nurseries_single_staff_role_label); ?></p>
                      <p><?php echo esc_html($p_nurseries_single_staff_role_value); ?>名</p>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <?php if ($p_nurseries_single_staff_note) : ?>
                <p class="p-nurseries-single__overview-note p-nurseries-single__overview-note--staff p-nurseries-single__overview-note--capacity"><?php echo nl2br(esc_html($p_nurseries_single_staff_note)); ?></p>
              <?php endif; ?>
            </dd>
          </div>
        <?php endif; ?>

      </dl>

    </div>
  </section>

  <?php if ($p_nurseries_single_newsletter_query->have_posts()) : ?>
    <!-- こもれびだより（Letter） -->
    <section class="p-nurseries-single__letter">
      <div class="p-nurseries-single__inner-letter">

        <div class="c-section-heading fade-in-up">
          <span
            class="c-section-heading__icon"
            style="--c-section-heading-icon: url('<?php echo esc_url($p_nurseries_single_theme_uri . '/src/img/common/icon-sinbun.svg'); ?>');"
            aria-hidden="true"
          ></span>
          <h2 class="c-section-heading__body">
            <span class="c-section-heading__title">こもれびだより</span>
            <span class="c-section-heading__label capitalize">Letter</span>
          </h2>
        </div>

        <ul class="p-nurseries-single__letter-list">
          <?php while ($p_nurseries_single_newsletter_query->have_posts()) : $p_nurseries_single_newsletter_query->the_post(); ?>
            <li class="p-nurseries-single__letter-item fade-in-up">
              <?php get_template_part('template-parts/parts-letter-card'); ?>
            </li>
          <?php endwhile; ?>
        </ul>
        <?php wp_reset_postdata(); ?>

        <div class="p-nurseries-single__letter-btn fade-in-up">
          <?php
          get_template_part(
              'template-parts/parts-btn',
              null,
              array(
                  'text'    => 'もっと見る',
                  'url'     => get_post_type_archive_link('newsletter'),
                  'variant' => 'outline',
              )
          );
          ?>
        </div>

      </div>
    </section>
  <?php endif; ?>

</main>

<?php get_template_part('template-parts/parts-contact'); ?>

<?php get_footer(); ?>
