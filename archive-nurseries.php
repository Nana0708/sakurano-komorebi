<?php
/**
 * 各園のご紹介 アーカイブテンプレート
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

/* ============================================================
 * ① タブ・絞り込み状態の取得（?tab=type|pref&term=slug）
 * ============================================================ */
$p_nurseries_filters            = sakurano_komorebi_get_nurseries_filters();
$p_nurseries_current_tab        = $p_nurseries_filters['tab'];
$p_nurseries_current_term       = $p_nurseries_filters['term'];
$p_nurseries_type_terms         = $p_nurseries_filters['type_terms'];
$p_nurseries_pref_terms         = $p_nurseries_filters['pref_terms'];

$p_nurseries_archive_url = get_post_type_archive_link('nurseries');
$p_nurseries_archive_url = $p_nurseries_archive_url ? $p_nurseries_archive_url : home_url('/nurseries/');

/* ============================================================
 * ② 現在のページ番号を取得（pagedとpageの両方を確認）
 * ============================================================ */
$p_nurseries_paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

/* ============================================================
 * ③ メインクエリを使用
 * 絞り込み条件・posts_per_page(9件)は functions.php の
 * pre_get_posts フック（sakurano_komorebi_nurseries_pre_get_posts）で
 * メインクエリ自体に適用済み。ここで別のWP_Queryを作ると
 * メインクエリとページ数がズレて2ページ目以降が404になるため、
 * 必ずグローバルの $wp_query をそのまま使う。
 * ============================================================ */
global $wp_query;
$p_nurseries_query = $wp_query;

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
                <a
                    href="<?php echo esc_url(add_query_arg('tab', 'type', $p_nurseries_archive_url)); ?>"
                    class="p-nurseries__tab<?php echo 'type' === $p_nurseries_current_tab ? ' is-active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo 'type' === $p_nurseries_current_tab ? 'true' : 'false'; ?>"
                >
                    <span class="p-nurseries__tab-main">園の種類</span>
                    <span class="p-nurseries__tab-sub">から探す</span>
                </a>
                <a
                    href="<?php echo esc_url(add_query_arg('tab', 'pref', $p_nurseries_archive_url)); ?>"
                    class="p-nurseries__tab<?php echo 'pref' === $p_nurseries_current_tab ? ' is-active' : ''; ?>"
                    role="tab"
                    aria-selected="<?php echo 'pref' === $p_nurseries_current_tab ? 'true' : 'false'; ?>"
                >
                    <span class="p-nurseries__tab-main">都道府県</span>
                    <span class="p-nurseries__tab-sub">から探す</span>
                </a>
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
                            <a
                                href="<?php echo esc_url(add_query_arg(array('tab' => 'type', 'term' => $p_nurseries_type_term->slug), $p_nurseries_archive_url)); ?>"
                                class="p-nurseries__filter-btn<?php echo ('type' === $p_nurseries_current_tab && $p_nurseries_type_term->slug === $p_nurseries_current_term) ? ' is-active' : ''; ?>"
                            ><?php echo esc_html($p_nurseries_type_term->name); ?></a>
                        <?php endforeach; ?>
                    </div>
                    <div
                        class="p-nurseries__filter-group"
                        data-nurseries-filter-group="pref"
                        <?php echo 'pref' === $p_nurseries_current_tab ? '' : 'hidden'; ?>
                    >
                        <?php foreach ($p_nurseries_pref_terms as $p_nurseries_pref_term) : ?>
                            <a
                                href="<?php echo esc_url(add_query_arg(array('tab' => 'pref', 'term' => $p_nurseries_pref_term->slug), $p_nurseries_archive_url)); ?>"
                                class="p-nurseries__filter-btn<?php echo ('pref' === $p_nurseries_current_tab && $p_nurseries_pref_term->slug === $p_nurseries_current_term) ? ' is-active' : ''; ?>"
                            ><?php echo esc_html($p_nurseries_pref_term->name); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if ($p_nurseries_query->have_posts()) : ?>
                    <!-- カードグリッド -->
                    <ul class="p-nurseries__grid">
                        <?php
                        while ($p_nurseries_query->have_posts()) :
                            $p_nurseries_query->the_post();
                            $p_nurseries_card_type_terms = get_the_terms(get_the_ID(), 'nursery_type');
                            $p_nurseries_card_pref_terms = get_the_terms(get_the_ID(), 'nursery_pref');
                            $p_nurseries_card_type_label = '';
                            $p_nurseries_card_pref_label = '';
                            $p_nurseries_card_type_modifier = '';
                            if ($p_nurseries_card_type_terms && ! is_wp_error($p_nurseries_card_type_terms)) {
                                $p_nurseries_card_type_label    = get_nursery_type_card_badge_label($p_nurseries_card_type_terms[0]);
                                $p_nurseries_card_type_modifier = ' p-nurseries__card--' . $p_nurseries_card_type_terms[0]->slug;
                            }
                            if ($p_nurseries_card_pref_terms && ! is_wp_error($p_nurseries_card_pref_terms)) {
                                $p_nurseries_card_pref_label = $p_nurseries_card_pref_terms[0]->name;
                            }
                            ?>
                            <li class="p-nurseries__item fade-in-up">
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
                    <!-- ページネーション -->
                    <?php
                    get_template_part(
                        'template-parts/parts-nurseries-pagination',
                        null,
                        array(
                            'total'       => $p_nurseries_query->max_num_pages,
                            'current'     => $p_nurseries_paged,
                            'aria_label'  => 'ページネーション',
                            'archive_url' => $p_nurseries_archive_url,
                            'add_args'    => array(
                                'tab'  => $p_nurseries_current_tab,
                                'term' => $p_nurseries_current_term,
                            ),
                        )
                    );
                    ?>
                <?php else : ?>
                    <p class="p-nurseries__empty">現在、該当する園はありません。</p>
                <?php endif; ?>
            </div>

        </div><!-- /.p-nurseries__inner -->

    </section><!-- /.p-nurseries__section -->

</main>

<?php get_template_part('template-parts/parts-recuruit'); ?>

<?php get_footer(); ?>
