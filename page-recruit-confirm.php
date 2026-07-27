<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title'           => '採用情報',
    'label'           => 'Recruit',
    'show_breadcrumb' => false,
  ));
  ?>

  <section class="p-recruit-confirm">
    <div class="p-recruit-confirm__inner">

      <h2 class="u-visually-hidden">採用情報エントリー内容確認</h2>

      <div class="p-recruit-confirm__form">
        <div class="c-form__card">
          <?php
          // 確認画面用フォーム。中身（[multiform]タグ等）はCF7管理画面
          // 「採用_確認」フォームの「フォーム」タブ側で保持している。
          echo do_shortcode('[contact-form-7 id="7f68939" title="採用_確認"]');
          ?>
        </div>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>
