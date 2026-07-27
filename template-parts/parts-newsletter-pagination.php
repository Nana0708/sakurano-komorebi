<?php
/**
 * こもれびだより一覧のページネーション
 *
 * @param array $args {
 *     @type int    $current     現在のページ番号
 *     @type int    $total       総ページ数
 *     @type array  $add_args    ページリンクに引き継ぐGETパラメータ
 *     @type string $aria_label  nav要素のaria-label
 *     @type string $archive_url ページネーションの起点URL（例: get_post_type_archive_link('newsletter')）
 * }
 */

if (! defined('ABSPATH')) {
    exit;
}

$defaults = array(
    'current'     => 1,
    'total'       => 1,
    'add_args'    => array(),
    'aria_label'  => 'Pagination',
    'archive_url' => '',
);
$args = wp_parse_args($args, $defaults);

$current = max(1, (int) $args['current']);
$total   = max(1, (int) $args['total']);

if ($total < 2) {
    return;
}

// get_pagenum_link()の/page/N/形式はカスタム投稿タイプのリライトルールが
// 反映されていないと404になるため、リライトルールに依存しない?paged=N形式に固定する
$pagination_base = $args['archive_url'] ? $args['archive_url'] : get_post_type_archive_link('newsletter');
$pagination_base = trailingslashit($pagination_base);

$page_links = paginate_links(
    array(
        'base'      => $pagination_base . '%_%',
        'format'    => '?paged=%#%',
        'current'   => $current,
        'total'     => $total,
        'add_args'  => $args['add_args'],
        'type'      => 'array',
        'prev_text' => '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>',
        'next_text' => '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>',
    )
);

if (empty($page_links)) {
    return;
}
?>
<nav class="p-newsletter-pagination" aria-label="<?php echo esc_attr($args['aria_label']); ?>">
    <ul class="p-newsletter-pagination__list">
        <?php foreach ($page_links as $page_link) : ?>
            <li class="p-newsletter-pagination__item"><?php echo $page_link; ?></li>
        <?php endforeach; ?>
    </ul>
</nav>
