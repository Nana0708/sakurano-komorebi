<?php
/**
 * こもれびだよりアーカイブサイドバー（年度別月リンク）
 * archive-newsletter.php / single-newsletter.php で共通利用する。
 *
 * @param array $args {
 *     @type string $archive_url    月リンクのベースURL（例: get_post_type_archive_link('newsletter')）
 *     @type int    $selected_year  現在選択中の年（カレンダー年）。0で未選択
 *     @type int    $selected_month 現在選択中の月。0で未選択
 * }
 */

if (! defined('ABSPATH')) {
    exit;
}

$defaults = array(
    'archive_url'    => '',
    'selected_year'  => 0,
    'selected_month' => 0,
);
$args = wp_parse_args($args, $defaults);

$archive_url    = $args['archive_url'];
$selected_year  = (int) $args['selected_year'];
$selected_month = (int) $args['selected_month'];

// サイドバー月リンク用の月名配列
$month_names = array(
    '1がつ', '2がつ', '3がつ', '4がつ', '5がつ', '6がつ',
    '7がつ', '8がつ', '9がつ', '10がつ', '11がつ', '12がつ',
);

/* ============================================================
 * アーカイブ月の取得
 * 全投稿の年・月を集計し、暦年（1〜12月）でグループ化する
 * ============================================================ */
$archive_posts = get_posts(
    array(
        'post_type'      => 'newsletter',
        'post_status'    => 'publish',
        'posts_per_page' => -1,         // 全件取得
        'fields'         => 'ids',      // IDのみ取得（高速化）
        'orderby'        => 'date',
        'order'          => 'DESC',
        'no_found_rows'  => true,       // ページ数計算を省略（高速化）
    )
);

$archive_months = array();

foreach ($archive_posts as $archive_post_id) {
    $year  = (int) get_the_date('Y', $archive_post_id);
    $month = (int) get_the_date('n', $archive_post_id);

    if (! isset($archive_months[$year])) {
        $archive_months[$year] = array();
    }

    $archive_months[$year][$month] = true;
}

// 年を昇順に並び替え
ksort($archive_months);
?>

<aside class="p-newsletter-archive" aria-labelledby="newsletter-archive-title">
    <h2 class="p-newsletter-archive__title fade-in-up" id="newsletter-archive-title">アーカイブ</h2>

    <?php if (! empty($archive_months)) : ?>

        <?php foreach ($archive_months as $year => $months) : ?>
            <?php
            // 1月始まりの順番に月を並び替え
            $ordered_months = array_values(
                array_filter(
                    range(1, 12),
                    static function ($month) use ($months) {
                        return isset($months[$month]);
                    }
                )
            );
            ?>
            <section class="p-newsletter-archive__year fade-in-up">
                <h3 class="p-newsletter-archive__year-title">
                    <?php echo esc_html($year); ?>ねん
                </h3>
                <ul class="p-newsletter-archive__months">
                    <?php foreach ($ordered_months as $month) : ?>
                        <?php
                        // 月リンクURL（検索条件として年・月を付加）
                        $month_url = add_query_arg(
                            array(
                                'newsletter_year'  => (int) $year,
                                'newsletter_month' => $month,
                            ),
                            $archive_url
                        );

                        // 現在選択中の月かどうか
                        $is_current_month = $selected_year === (int) $year
                            && $selected_month === (int) $month;
                        ?>
                        <li class="p-newsletter-archive__month">
                            <a class="p-newsletter-archive__month-link<?php echo $is_current_month ? ' is-current' : ''; ?>"
                               href="<?php echo esc_url($month_url); ?>"
                               <?php echo $is_current_month ? 'aria-current="page"' : ''; ?>>
                                <?php echo esc_html($month_names[$month - 1]); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>

    <?php else : ?>
        <p class="p-newsletter-archive__empty">アーカイブはありません。</p>
    <?php endif; ?>

</aside><!-- /.p-newsletter-archive -->
