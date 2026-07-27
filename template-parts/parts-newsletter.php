<?php
/**
 * こもれびだよりセクション（トップページ）
 */

$t_news_letter_query = new WP_Query(array(
  'post_type'      => 'newsletter',
  'posts_per_page' => 6,
));
?>

<section class="t-news-letter">
    <div class="t-news-letter__inner">

      <?php
      get_template_part('template-parts/parts-section-heading', null, array(
        'icon'  => get_theme_file_uri('src/img/common/icon-sinbun.svg'),
        'label' => 'Letter',
        'title' => 'こもれびだより',
      ));
      ?>

      <?php if ($t_news_letter_query->have_posts()) : ?>
        <ul class="t-news-letter__list">
          <?php while ($t_news_letter_query->have_posts()) : $t_news_letter_query->the_post(); ?>
            <li class="t-news-letter__item fade-in-up">
              <?php
              get_template_part('template-parts/parts-letter-card', null, array(
                'post_id' => get_the_ID(),
              ));
              ?>
            </li>
          <?php endwhile; wp_reset_postdata(); ?>
        </ul>
      <?php endif; ?>

      <div class="t-news-letter__btn fade-in-up">
        <?php
        get_template_part('template-parts/parts-btn', null, array(
          'text'    => 'もっと見る',
          'url'     => get_post_type_archive_link('newsletter'),
          'variant' => 'outline',
        ));
        ?>
      </div>

    </div>
</section>
