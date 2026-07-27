<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title' => 'サイトマップ',
    'label' => 'Sitemap',
  ));
  ?>

  <?php get_template_part('template-parts/parts-sitemap'); ?>

</main>

<?php get_footer(); ?>
