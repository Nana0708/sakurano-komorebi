<?php
/**
 * Newsletter single template.
 * ファイル名: single-newsletter.php
 * 設置場所: wp-content/themes/テーマ名/single-newsletter.php
 *
 * @package Kids_Land
 */

// WordPressを経由しない直接アクセスを防ぐ
if (! defined('ABSPATH')) {
    exit;
}

get_header();

// ページ全体で使う変数を準備
$theme_uri   = get_template_directory_uri();
$archive_url = get_post_type_archive_link('newsletter');
$archive_url = $archive_url ? $archive_url : home_url('/newsletter/');

/* ============================================================
 * ① 園名（newsletter_areaタクソノミー）の取得
 * ============================================================ */
$area_terms = get_the_terms(get_the_ID(), 'newsletter_area');
$area_name  = '';
if ($area_terms && ! is_wp_error($area_terms) && ! empty($area_terms)) {
    $area_name = $area_terms[0]->name;
}
$area_heading = $area_name ? $area_name . 'からのおたより' : 'こもれびだより';

/* ============================================================
 * ② 本文（Smart Custom Fields リピーター content_block）
 * フィールド名：heading（見出し）、text（本文）
 * ============================================================ */
$content_blocks = class_exists('SCF') ? SCF::get('content_block') : false;
?>

<main class="p-newsletter-single" id="main">

    <!-- ページタイトル -->
    <header class="c-page-title p-newsletter-page-title">
        <div class="c-page-title__inner">
            <div class="c-page-title__body fade-in-up">
                <h1 class="c-page-title__title">こもれびだより</h1>
                <p class="c-page-title__sub">Letter</p>
            </div>
        </div>
    </header>

    <!-- パンくずリスト -->
    <?php
    /*
     * ご自身のテーマのパンくずテンプレートに合わせて変更してください。
     * 下記はget_template_part()を使う場合の例です。
     * template-parts/global/breadcrumb.php が存在しない場合はコメントアウトしてください。
     */
    if (locate_template('template-parts/global/breadcrumb.php')) :
        get_template_part(
            'template-parts/global/breadcrumb',
            null,
            array(
                'class' => 'p-newsletter-breadcrumb',
                'items' => array(
                    array(
                        'label' => 'TOP',
                        'url'   => home_url('/'),
                    ),
                    array(
                        'label' => 'こもれびだより',
                        'url'   => $archive_url,
                    ),
                    array(
                        'label'   => $area_heading . '『' . get_the_title() . '』',
                        'current' => true,
                    ),
                ),
            )
        );
    else :
        // フォールバック：シンプルなパンくずリスト
        ?>
        <nav class="p-newsletter-breadcrumb" aria-label="パンくずリスト">
            <ol>
                <li><a href="<?php echo esc_url(home_url('/')); ?>">TOP</a></li>
                <li><a href="<?php echo esc_url($archive_url); ?>">こもれびだより</a></li>
                <li aria-current="page"><?php echo esc_html($area_heading . '『' . get_the_title() . '』'); ?></li>
            </ol>
        </nav>
        <?php
    endif;
    ?>

    <div class="p-newsletter__inner">

        <!-- 記事本体 -->
        <article class="p-newsletter-single__card">

            <div class="p-newsletter-single__body">

                <div class="p-newsletter-single__header fade-in-up">
                    <div class="p-newsletter-single__meta">
                        <p class="p-newsletter-single__area">
                            <i class="fa-solid fa-pencil" aria-hidden="true"></i>
                            <?php echo esc_html($area_heading); ?>
                        </p>
                        <time class="p-newsletter-single__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                            <?php echo esc_html(get_the_date('Yねんnがつjにち')); ?>
                        </time>
                    </div>
                    <h2 class="p-newsletter-single__title"><?php the_title(); ?></h2>
                </div>

                <!-- サムネイル -->
                <div class="p-newsletter-single__thumbnail fade-in-up">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php
                        the_post_thumbnail(
                            'large',
                            array(
                                'class'   => 'p-newsletter-single__thumbnail-img',
                                'loading' => 'lazy',
                                'alt'     => get_the_title(),
                            )
                        );
                        ?>
                    <?php else : ?>
                        <img class="p-newsletter-single__thumbnail-img"
                             src="<?php echo esc_url($theme_uri . '/src/img/common/no-image.jpg'); ?>"
                             alt=""
                             loading="lazy"
                             width="640"
                             height="320">
                    <?php endif; ?>
                </div>

                <!-- 本文（SCFリピーター content_block） -->
                <?php if (! empty($content_blocks)) : ?>
                    <div class="p-newsletter-single__content">
                        <?php foreach ($content_blocks as $content_block) : ?>
                            <div class="p-newsletter-single__block fade-in-up">

                                <?php if (! empty($content_block['heading'])) : ?>
                                    <div class="p-newsletter-single__heading">
                                        <span class="p-newsletter-single__heading-bar" aria-hidden="true"></span>
                                        <h3 class="p-newsletter-single__heading-text"><?php echo esc_html($content_block['heading']); ?></h3>
                                    </div>
                                <?php endif; ?>

                                <?php if (! empty($content_block['text'])) : ?>
                                    <p class="p-newsletter-single__text">
                                        <?php
                                        $p_newsletter_single_lines = preg_split('/\r\n|\r|\n/', $content_block['text']);
                                        foreach ($p_newsletter_single_lines as $p_newsletter_single_line) :
                                        ?>
                                            <span class="p-newsletter-single__line"><?php echo esc_html($p_newsletter_single_line); ?></span>
                                        <?php endforeach; ?>
                                    </p>
                                <?php endif; ?>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div><!-- /.p-newsletter-single__body -->

            <!-- こもれびだより一覧へ -->
            <div class="p-newsletter-single__button-wrap fade-in-up">
                <a href="<?php echo esc_url($archive_url); ?>" class="c-btn c-btn--outline">
                    <span class="c-btn__text">こもれびだより一覧へ</span>
                    <i class="fa-solid fa-chevron-right c-btn__icon" aria-hidden="true"></i>
                </a>
            </div>

        </article>

        <!-- サイドバー（年度別アーカイブ） -->
        <?php
        get_template_part(
            'template-parts/parts-newsletter-archive',
            null,
            array(
                'archive_url'    => $archive_url,
                'selected_year'  => 0,
                'selected_month' => 0,
            )
        );
        ?>

    </div><!-- /.p-newsletter__inner -->

</main>

<?php get_footer(); ?>
