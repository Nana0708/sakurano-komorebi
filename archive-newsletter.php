<?php
/**
 * Newsletter archive template.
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

// 現在のページ番号を取得（pagedとpageの両方を確認）
$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

/* ============================================================
 * ① GETパラメータの取得・サニタイズ
 * URLの ?newsletter_prefecture=tokyo のような値を安全に受け取る
 * （メインクエリ側のpre_get_postsフックと条件を一致させるため、
 *   functions.php の共通関数を利用する）
 * ============================================================ */
$newsletter_filters   = sakurano_komorebi_get_newsletter_filters();
$selected_prefecture  = $newsletter_filters['prefecture'];
$selected_nursery     = $newsletter_filters['nursery'];
$selected_year        = $newsletter_filters['year'];
$selected_month       = $newsletter_filters['month'];

/* ============================================================
 * ② タクソノミー取得 & tax_query 組み立て
 * セレクトボックスの選択肢と、記事の絞り込み条件を作る
 * ============================================================ */

// 都道府県一覧（親ターム）を取得
$prefecture_terms = get_terms(
    array(
        'taxonomy'   => 'newsletter_area',
        'hide_empty' => false,
        'parent'     => 0,          // 親タームのみ（都道府県）
        'orderby'    => 'name',
    )
);

// エラーの場合は空配列に置き換え
if (is_wp_error($prefecture_terms)) {
    $prefecture_terms = array();
}

// 選択中の都道府県タームとIDを取得（tax_query組み立てに使う）
$selected_prefecture_term = $selected_prefecture
    ? get_term_by('slug', $selected_prefecture, 'newsletter_area')
    : null;
$selected_prefecture_id = $selected_prefecture_term && ! is_wp_error($selected_prefecture_term)
    ? (int) $selected_prefecture_term->term_id : 0;

// 園一覧（子ターム）を取得
$nursery_terms = get_terms(
    array(
        'taxonomy'   => 'newsletter_area',
        'hide_empty' => false,
        'orderby'    => 'name',
    )
);

if (is_wp_error($nursery_terms)) {
    $nursery_terms = array();
}

// 子タームのみ（parentが設定されているもの）を抽出
$nursery_terms = array_values(
    array_filter(
        $nursery_terms,
        static function ($term) {
            return ! empty($term->parent);
        }
    )
);

// JS連携用：[term_id => slug] のマッピングを作成
// （園のoption要素に data-prefecture="tokyo" のような属性を付けるため）
$prefecture_slug_by_id = array();
foreach ($prefecture_terms as $term) {
    $prefecture_slug_by_id[(int) $term->term_id] = $term->slug;
}

/* ============================================================
 * ③ メインクエリを使用
 * 絞り込み条件・posts_per_page(9件)は functions.php の
 * pre_get_posts フック（sakurano_komorebi_newsletter_pre_get_posts）で
 * メインクエリ自体に適用済み。ここで別のWP_Queryを作ると
 * メインクエリとページ数がズレて2ページ目以降が404になるため、
 * 必ずグローバルの $wp_query をそのまま使う。
 * ============================================================ */
global $wp_query;
$newsletter_query = $wp_query;

/* ============================================================
 * ④ HTML出力
 * ここからPHPモードを終了してHTMLを出力する
 * （サイドバーのアーカイブ月データはtemplate-parts/parts-newsletter-archive.php側で取得する）
 * ============================================================ */
?>

<main class="p-newsletter" id="main">

    <?php
    get_template_part(
        'template-parts/parts-page-heading',
        null,
        array(
            'title' => 'こもれびだより',
            'label' => 'Letter',
        )
    );
    ?>

    <div class="p-newsletter__inner">

        <!-- メインコンテンツ -->
        <div class="p-newsletter__main">

            <!-- 検索フォーム -->
            <section class="p-newsletter-search" aria-labelledby="newsletter-search-title">
                <h2 class="p-newsletter-search__title fade-in-up" id="newsletter-search-title">園をさがす</h2>

                <form class="p-newsletter-search__form fade-in-up"
                      action="<?php echo esc_url($archive_url); ?>"
                      method="get">

                    <!-- 都道府県セレクト -->
                    <label class="u-visually-hidden" for="newsletter-prefecture">都道府県をえらぶ</label>
                    <select class="p-newsletter-search__select p-newsletter-search__select--prefecture"
                            id="newsletter-prefecture"
                            name="newsletter_prefecture"
                            data-newsletter-prefecture-select>
                        <option value="">都道府県をえらぶ</option>
                        <?php foreach ($prefecture_terms as $term) : ?>
                            <option
                                value="<?php echo esc_attr($term->slug); ?>"
                                <?php selected($selected_prefecture, $term->slug); ?>
                            ><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <!-- 園セレクト -->
                    <label class="u-visually-hidden" for="newsletter-nursery">園をえらぶ</label>
                    <select class="p-newsletter-search__select p-newsletter-search__select--nursery"
                            id="newsletter-nursery"
                            name="newsletter_nursery"
                            data-newsletter-nursery-select>
                        <option value="">園をえらぶ</option>
                        <?php foreach ($nursery_terms as $term) : ?>
                            <?php $term_prefecture_slug = $prefecture_slug_by_id[(int) $term->parent] ?? ''; ?>
                            <option
                                value="<?php echo esc_attr($term->slug); ?>"
                                data-prefecture="<?php echo esc_attr($term_prefecture_slug); ?>"
                                <?php selected($selected_nursery, $term->slug); ?>
                            ><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <!-- 検索ボタン -->
                    <button class="p-newsletter-search__button"
                            type="submit"
                            aria-label="検索する">
                        <!-- Font Awesomeを使わない場合は下記のSVGに置き換えてください -->
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </button>

                </form>
            </section>

            <!-- 記事一覧 -->
            <?php if ($newsletter_query->have_posts()) : ?>

                <ul class="p-newsletter-list">
                    <?php while ($newsletter_query->have_posts()) : $newsletter_query->the_post(); ?>
                        <li class="p-newsletter-list__item fade-in-up">
                            <?php
                            if (locate_template('template-parts/global/post-card.php')) :
                                get_template_part(
                                    'template-parts/global/post-card',
                                    null,
                                    array('post_id' => get_the_ID(), 'modifier' => 'newsletter')
                                );
                            else :
                                // フォールバック：シンプルなカード表示

                                // 見出し（上段）：園名見出し。「〇〇園からのお知らせ」
                                $card_heading = '';
                                $card_area_terms = get_the_terms(get_the_ID(), 'newsletter_area');
                                if ($card_area_terms && ! is_wp_error($card_area_terms) && ! empty($card_area_terms)) {
                                    $card_heading = $card_area_terms[0]->name . 'からのお知らせ';
                                }

                                // 小見出し（下段）：投稿タイトル→抜粋→本文の順でフォールバックし、必ず何か表示させる
                                $card_subheading = get_the_title();
                                if ('' === trim(wp_strip_all_tags($card_subheading))) {
                                    $card_subheading = get_the_excerpt();
                                }
                                if ('' === trim(wp_strip_all_tags($card_subheading))) {
                                    $card_subheading = get_the_content();
                                }
                                ?>
                                <article class="p-newsletter-card">
                                    <a class="p-newsletter-card__link" href="<?php the_permalink(); ?>">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium', array('class' => 'p-newsletter-card__image')); ?>
                                        <?php else : ?>
                                            <img class="p-newsletter-card__image"
                                                 src="<?php echo esc_url($theme_uri . '/src/img/common/no-image.webp'); ?>"
                                                 alt=""
                                                 loading="lazy"
                                                 width="300"
                                                 height="135">
                                        <?php endif; ?>
                                        <div class="p-newsletter-card__body">
                                            <h3 class="p-newsletter-card__title">
                                                <?php echo esc_html($card_heading); ?>
                                            </h3>
                                            <p class="p-newsletter-card__excerpt">
                                                <?php echo esc_html(wp_trim_words($card_subheading, 30, '…')); ?>
                                            </p>
                                            <time class="p-newsletter-card__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                                                <?php echo esc_html(get_the_date('Yねんnがつjにち')); ?>
                                            </time>
                                        </div>
                                    </a>
                                </article>
                                <?php
                            endif;
                            ?>
                        </li>
                    <?php endwhile; ?>
                </ul>

                <!-- ページネーション -->
                <?php
                get_template_part(
                    'template-parts/parts-newsletter-pagination',
                    null,
                    array(
                        'total'       => $newsletter_query->max_num_pages,
                        'current'     => $paged,
                        'aria_label'  => 'Newsletter pagination',
                        'archive_url' => $archive_url,
                        'add_args'    => array(
                            'newsletter_prefecture' => $selected_prefecture,
                            'newsletter_nursery'    => $selected_nursery,
                            'newsletter_year'       => $selected_year,
                            'newsletter_month'      => $selected_month,
                        ),
                    )
                );
                ?>

            <?php else : ?>
                <p class="p-newsletter__empty">現在、該当するこもれびだよりはありません。</p>
            <?php endif; ?>

        </div><!-- /.p-newsletter__main -->

        <!-- サイドバー（年度別アーカイブ） -->
        <?php
        get_template_part(
            'template-parts/parts-newsletter-archive',
            null,
            array(
                'archive_url'    => $archive_url,
                'selected_year'  => $selected_year,
                'selected_month' => $selected_month,
            )
        );
        ?>

    </div><!-- /.p-newsletter__inner -->

</main>

<?php
/* ============================================================
 * 都道府県→園の連動セレクトボックス用JavaScript
 * 都道府県を選ぶと、その都道府県に属する園のみ表示する
 * ============================================================ */
?>
<script>
(function () {
    'use strict';

    var prefectureSelect = document.querySelector('[data-newsletter-prefecture-select]');
    var nurserySelect    = document.querySelector('[data-newsletter-nursery-select]');

    if (!prefectureSelect || !nurserySelect) {
        return; // セレクトボックスが存在しない場合は何もしない
    }

    // 全オプション（園）を最初に保存しておく
    var allNurseryOptions = Array.from(nurserySelect.querySelectorAll('option'));

    /**
     * 都道府県の選択に応じて園の選択肢を絞り込む
     */
    function filterNurseries() {
        var selectedPrefecture = prefectureSelect.value;

        // 既存のオプションを全て削除
        while (nurserySelect.firstChild) {
            nurserySelect.removeChild(nurserySelect.firstChild);
        }

        // 「園をえらぶ」のデフォルトオプションを追加
        var defaultOption    = document.createElement('option');
        defaultOption.value  = '';
        defaultOption.text   = '園をえらぶ';
        nurserySelect.appendChild(defaultOption);

        // 都道府県が選択されていない場合は全園を表示
        allNurseryOptions.forEach(function (option) {
            if (option.value === '') {
                return; // デフォルトオプションはスキップ
            }

            var optionPrefecture = option.getAttribute('data-prefecture');

            // 都道府県未選択 or この園の都道府県が一致する場合に追加
            if (!selectedPrefecture || optionPrefecture === selectedPrefecture) {
                nurserySelect.appendChild(option.cloneNode(true));
            }
        });
    }

    // 都道府県セレクト変更時に発火
    prefectureSelect.addEventListener('change', filterNurseries);

    // ページ読み込み時にも実行（検索後のURL復元対応）
    filterNurseries();
}());
</script>

<?php get_footer(); ?>