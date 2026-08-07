<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title' => 'お知らせ',
    'label' => 'Info',
  ));
  ?>

  <?php
  // タブ表示・絞り込みの対象カテゴリー（カテゴリータクソノミーのスラッグ => 表示ラベル）
  // ※「お知らせ」カテゴリーの実スラッグは news（DB実測）
  $p_info_categories = array(
    'news'     => 'お知らせ',
    'activity' => '活動紹介',
    'media'    => 'メディア情報',
  );

  // カテゴリー絞り込み（?cat=news 等）。未知のスラッグが来た場合は「すべて」扱いにする。
  $p_info_current_cat = isset($_GET['cat']) ? sanitize_title(wp_unslash($_GET['cat'])) : '';
  if (!array_key_exists($p_info_current_cat, $p_info_categories)) {
    $p_info_current_cat = '';
  }

  // ページネーション（?ppage=2 等）
  // ※クエリ名は "paged" にすると、WordPressのredirect_canonicalによって
  //   固定ページの子ページ形式（/info/page/2/）へ自動的に書き換えられ、
  //   実際にはページ分割されていない固定ページのため404になってしまう。
  //   そのため独自のクエリ名（ppage）を使用する。
  $p_info_paged = isset($_GET['ppage']) ? max(1, (int) $_GET['ppage']) : 1;

  $p_info_query_args = array(
    'post_type'      => 'post',
    'posts_per_page' => 10,
    'paged'          => $p_info_paged,
  );
  if ($p_info_current_cat !== '') {
    $p_info_query_args['category_name'] = $p_info_current_cat;
  }

  $p_info_query = new WP_Query($p_info_query_args);
  ?>

  <section class="p-info">
    <div class="p-info__inner">

      <ul class="p-info__tab-list" role="tablist" aria-label="お知らせカテゴリー">
        <li class="p-info__tab-item" role="presentation">
          <a
            href="<?php echo esc_url(remove_query_arg(array('cat', 'ppage'))); ?>"
            class="p-info__tab<?php echo $p_info_current_cat === '' ? ' is-active' : ''; ?>"
            role="tab"
            aria-selected="<?php echo $p_info_current_cat === '' ? 'true' : 'false'; ?>"
          >すべて</a>
        </li>
        <?php foreach ($p_info_categories as $p_info_cat_slug => $p_info_cat_label) : ?>
          <li class="p-info__tab-item" role="presentation">
            <a
              href="<?php echo esc_url(add_query_arg('cat', $p_info_cat_slug, remove_query_arg(array('cat', 'ppage')))); ?>"
              class="p-info__tab<?php echo $p_info_current_cat === $p_info_cat_slug ? ' is-active' : ''; ?>"
              role="tab"
              aria-selected="<?php echo $p_info_current_cat === $p_info_cat_slug ? 'true' : 'false'; ?>"
            ><?php echo esc_html($p_info_cat_label); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="p-info__content">

        <?php if ($p_info_query->have_posts()) : ?>

          <ul class="p-info__list">
            <?php while ($p_info_query->have_posts()) : $p_info_query->the_post(); ?>
              <?php get_template_part('template-parts/content-info-card'); ?>
            <?php endwhile; ?>
          </ul>

          <?php
          $p_info_pagination_links = paginate_links(array(
            'base'      => add_query_arg('ppage', '%#%'),
            'format'    => '',
            'total'     => max(1, (int) $p_info_query->max_num_pages),
            'current'   => $p_info_paged,
            'mid_size'  => 1,
            'prev_next' => true,
            'prev_text' => '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>',
            'next_text' => '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>',
            'type'      => 'array',
          ));
          ?>
          <?php if (!empty($p_info_pagination_links)) : ?>
            <nav class="p-info__pagination" aria-label="ページネーション">
              <ul class="p-info__pagination-list">
                <?php foreach ($p_info_pagination_links as $p_info_pagination_link) : ?>
                  <?php
                  $p_info_btn_class = 'p-info__pagination-btn';
                  if (strpos($p_info_pagination_link, 'current') !== false) {
                    $p_info_btn_class .= ' is-active';
                  }
                  if (strpos($p_info_pagination_link, 'prev') !== false) {
                    $p_info_btn_class .= ' p-info__pagination-btn--prev';
                  }
                  if (strpos($p_info_pagination_link, 'next') !== false) {
                    $p_info_btn_class .= ' p-info__pagination-btn--next';
                  }
                  $p_info_pagination_link = preg_replace('/class="[^"]*"/', 'class="' . esc_attr($p_info_btn_class) . '"', $p_info_pagination_link, 1);
                  ?>
                  <li><?php echo $p_info_pagination_link; ?></li>
                <?php endforeach; ?>
              </ul>
            </nav>
          <?php endif; ?>

        <?php else : ?>

          <p class="p-info__empty fade-in-up">該当するお知らせがありません。</p>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>
