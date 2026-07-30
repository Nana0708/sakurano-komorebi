<?php
/**
 * 採用情報セクション（トップページ）
 */
?>

<section class="t-recruit">
  <div class="t-recruit__card">

    <?php
    get_template_part('template-parts/parts-section-heading', null, array(
      'icon'  => get_theme_file_uri('src/img/common/icon-pen.svg'),
      'label' => 'Recruit',
      'title' => '採用情報',
    ));
    ?>

    <p class="t-recruit__text fade-in-up">桜のこもれびキッズランドで<br class="u-sp-only">働いてみませんか？</p>

    <div class="t-recruit__btns fade-in-up">
      <?php
      get_template_part('template-parts/parts-btn', null, array(
        'text'    => '採用情報',
        'url'     => home_url('/recruit/#recruit-detail'),
        'variant' => 'outline',
      ));
      get_template_part('template-parts/parts-btn', null, array(
        'text'    => 'エントリー',
        'url'     => home_url('/recruit/#entry'),
        'variant' => 'fill',
      ));
      ?>
    </div>

  </div>
</section>
