<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title'      => 'お探しのページが<br class="u-sp-only">見あたりません。',
    'label'      => 'Page Not Found',
    'breadcrumb' => '404',
  ));
  ?>

  <section class="p-not-found">
    <div class="p-not-found__inner">
      <p class="p-not-found__text fade-in-up">
        申し訳ございません。<br>
        お探しのページは見つかりませんでした。<br>
        以下の可能性がございます。
      </p>
      <p class="p-not-found__text fade-in-up">
        ・URLが変更された<br>
        ・ページが存在しない
      </p>
      <p class="p-not-found__text fade-in-up">恐れ入りますが、以下のリンクからお探しのページにお入りください。</p>
    </div>
  </section>

  <?php get_template_part('template-parts/parts-sitemap'); ?>

</main>

<?php get_footer(); ?>
