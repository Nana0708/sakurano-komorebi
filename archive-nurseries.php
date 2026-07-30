<?php
/**
 * 各園のご紹介 アーカイブテンプレート
 * ファイル名: archive-nurseries.php
 *
 * @package Kids_Land
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

/* ============================================================
 * ① タブ状態の取得（?tab=type|pref）
 * ============================================================ */
$p_nurseries_tab_query   = isset($_GET['tab']) ? sanitize_title(wp_unslash($_GET['tab'])) : '';
$p_nurseries_current_tab = in_array($p_nurseries_tab_query, array('type', 'pref'), true) ? $p_nurseries_tab_query : 'type';

/* ============================================================
 * ② タクソノミー動的取得
 * ============================================================ */
$p_nurseries_type_terms = get_terms(
    array(
        'taxonomy'   => 'nursery_type',
        'hide_empty' => false,
        'orderby'    => 'term_id',
        'order'      => 'ASC',
    )
);
if (is_wp_error($p_nurseries_type_terms)) {
    $p_nurseries_type_terms = array();
}

$p_nurseries_pref_terms = get_terms(
    array(
        'taxonomy'   => 'nursery_pref',
        'hide_empty' => false,
        'orderby'    => 'term_id',
        'order'      => 'ASC',
    )
);
if (is_wp_error($p_nurseries_pref_terms)) {
    $p_nurseries_pref_terms = array();
}

// 都道府県タブの初期選択（東京都があれば東京都、なければ先頭ターム）
$p_nurseries_default_pref_slug = '';
foreach ($p_nurseries_pref_terms as $p_nurseries_pref_term) {
    if ('tokyo' === $p_nurseries_pref_term->slug) {
        $p_nurseries_default_pref_slug = 'tokyo';
        break;
    }
}
if ('' === $p_nurseries_default_pref_slug && ! empty($p_nurseries_pref_terms)) {
    $p_nurseries_default_pref_slug = $p_nurseries_pref_terms[0]->slug;
}

$p_nurseries_default_type_slug = ! empty($p_nurseries_type_terms) ? $p_nurseries_type_terms[0]->slug : '';

/* ============================================================
 * ③ 投稿を全件取得（絞り込み・ページネーションはJS側で行う）
 * ============================================================ */
$p_nurseries_query = new WP_Query(
    array(
        'post_type'           => 'nurseries',
        'posts_per_page'      => -1,
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
        'orderby'             => 'menu_order title',
        'order'               => 'ASC',
    )
);

$p_nurseries_theme_uri = get_template_directory_uri();
?>

<main class="p-nurseries" id="main" data-active-tab="<?php echo esc_attr($p_nurseries_current_tab); ?>">

    <?php
    get_template_part(
        'template-parts/parts-page-heading',
        null,
        array(
            'title'            => '各園のご紹介',
            'label'            => 'Introduction',
            'breadcrumb_trail' => array(
                array(
                    'label' => '各園のご紹介',
                    'url'   => get_post_type_archive_link('nurseries'),
                ),
            ),
            'breadcrumb'       => 'pref' === $p_nurseries_current_tab ? '都道府県から探す' : '園の種類から探す',
        )
    );
    ?>

    <section class="p-nurseries__section">

        <div class="p-nurseries__icon" aria-hidden="true">
            <img
                src="<?php echo esc_url($p_nurseries_theme_uri . '/src/img/common/icon-wood.svg'); ?>"
                alt=""
                loading="lazy"
                width="40"
                height="40"
            >
        </div>

        <div class="p-nurseries__inner">

            <!-- タブ -->
            <div class="p-nurseries__tabs" role="tablist" aria-label="園の探し方">
                <button
                    type="button"
                    class="p-nurseries__tab<?php echo 'type' === $p_nurseries_current_tab ? ' is-active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo 'type' === $p_nurseries_current_tab ? 'true' : 'false'; ?>"
                    data-nurseries-tab="type"
                >
                    <span class="p-nurseries__tab-main">園の種類</span>
                    <span class="p-nurseries__tab-sub">から探す</span>
                </button>
                <button
                    type="button"
                    class="p-nurseries__tab<?php echo 'pref' === $p_nurseries_current_tab ? ' is-active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo 'pref' === $p_nurseries_current_tab ? 'true' : 'false'; ?>"
                    data-nurseries-tab="pref"
                >
                    <span class="p-nurseries__tab-main">都道府県</span>
                    <span class="p-nurseries__tab-sub">から探す</span>
                </button>
            </div>

            <div class="p-nurseries__panel">
                <!-- フィルター -->
                <div class="p-nurseries__filters">
                    <div
                        class="p-nurseries__filter-group"
                        data-nurseries-filter-group="type"
                        <?php echo 'type' === $p_nurseries_current_tab ? '' : 'hidden'; ?>
                    >
                        <?php foreach ($p_nurseries_type_terms as $p_nurseries_type_term) : ?>
                            <button
                                type="button"
                                class="p-nurseries__filter-btn<?php echo $p_nurseries_type_term->slug === $p_nurseries_default_type_slug ? ' is-active' : ''; ?>"
                                data-nurseries-filter="type"
                                data-value="<?php echo esc_attr($p_nurseries_type_term->slug); ?>"
                            ><?php echo esc_html($p_nurseries_type_term->name); ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div
                        class="p-nurseries__filter-group"
                        data-nurseries-filter-group="pref"
                        <?php echo 'pref' === $p_nurseries_current_tab ? '' : 'hidden'; ?>
                    >
                        <?php foreach ($p_nurseries_pref_terms as $p_nurseries_pref_term) : ?>
                            <button
                                type="button"
                                class="p-nurseries__filter-btn<?php echo $p_nurseries_pref_term->slug === $p_nurseries_default_pref_slug ? ' is-active' : ''; ?>"
                                data-nurseries-filter="pref"
                                data-value="<?php echo esc_attr($p_nurseries_pref_term->slug); ?>"
                            ><?php echo esc_html($p_nurseries_pref_term->name); ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if ($p_nurseries_query->have_posts()) : ?>
                    <!-- カードグリッド -->
                    <ul class="p-nurseries__grid" data-nurseries-grid>
                        <?php
                        while ($p_nurseries_query->have_posts()) :
                            $p_nurseries_query->the_post();
                            $p_nurseries_card_type_terms = get_the_terms(get_the_ID(), 'nursery_type');
                            $p_nurseries_card_pref_terms = get_the_terms(get_the_ID(), 'nursery_pref');
                            $p_nurseries_card_type_slugs = array();
                            $p_nurseries_card_pref_slugs = array();
                            $p_nurseries_card_type_label = '';
                            $p_nurseries_card_pref_label = '';
                            if ($p_nurseries_card_type_terms && ! is_wp_error($p_nurseries_card_type_terms)) {
                                foreach ($p_nurseries_card_type_terms as $p_nurseries_card_type_term) {
                                    $p_nurseries_card_type_slugs[] = $p_nurseries_card_type_term->slug;
                                }
                                $p_nurseries_card_type_label = get_nursery_type_card_badge_label($p_nurseries_card_type_terms[0]);
                            }
                            if ($p_nurseries_card_pref_terms && ! is_wp_error($p_nurseries_card_pref_terms)) {
                                foreach ($p_nurseries_card_pref_terms as $p_nurseries_card_pref_term) {
                                    $p_nurseries_card_pref_slugs[] = $p_nurseries_card_pref_term->slug;
                                }
                                $p_nurseries_card_pref_label = $p_nurseries_card_pref_terms[0]->name;
                            }
                            $p_nurseries_card_type_modifier = ! empty($p_nurseries_card_type_slugs)
                                ? ' p-nurseries__card--' . $p_nurseries_card_type_slugs[0]
                                : '';
                            ?>
                            <li
                                class="p-nurseries__item fade-in-up"
                                data-type="<?php echo esc_attr(implode(' ', $p_nurseries_card_type_slugs)); ?>"
                                data-pref="<?php echo esc_attr(implode(' ', $p_nurseries_card_pref_slugs)); ?>"
                            >
                                <a href="<?php the_permalink(); ?>" class="p-nurseries__card<?php echo esc_attr($p_nurseries_card_type_modifier); ?>">
                                    <div class="p-nurseries__card-thumb">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php
                                            the_post_thumbnail(
                                                'medium',
                                                array(
                                                    'class'   => 'p-nurseries__card-img',
                                                    'alt'     => get_the_title(),
                                                    'loading' => 'lazy',
                                                    'width'   => '296',
                                                    'height'  => '180',
                                                )
                                            );
                                            ?>
                                        <?php else : ?>
                                            <img
                                                class="p-nurseries__card-img"
                                                src="<?php echo esc_url($p_nurseries_theme_uri . '/src/img/common/no-image.webp'); ?>"
                                                alt=""
                                                loading="lazy"
                                                width="296"
                                                height="180"
                                            >
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-nurseries__card-badges">
                                        <?php if ('' !== $p_nurseries_card_type_label) : ?>
                                            <span class="p-nurseries__card-badge"><?php echo esc_html($p_nurseries_card_type_label); ?></span>
                                        <?php endif; ?>
                                        <?php if ('' !== $p_nurseries_card_pref_label) : ?>
                                            <span class="p-nurseries__card-badge"><?php echo esc_html($p_nurseries_card_pref_label); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h2 class="p-nurseries__card-title"><?php the_title(); ?></h2>
                                </a>
                            </li>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </ul>
                    <!-- ページネーション（JS生成） -->
                    <nav class="p-nurseries__pagination" data-nurseries-pagination aria-label="ページネーション"></nav>
                    <!-- 絞り込み結果0件時のメッセージ（JS側でhidden属性を切り替え） -->
                    <p class="p-nurseries__empty" data-nurseries-empty hidden>現在、掲載中の園はありません。</p>
                <?php else : ?>
                    <p class="p-nurseries__empty">現在、該当する園はありません。</p>
                <?php endif; ?>
            </div>

        </div><!-- /.p-nurseries__inner -->

    </section><!-- /.p-nurseries__section -->

</main>

<?php get_template_part('template-parts/parts-recuruit'); ?>

<?php get_footer(); ?>
