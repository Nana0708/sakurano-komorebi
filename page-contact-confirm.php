<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title'           => 'お問い合わせ',
    'label'           => 'Contact',
    'show_breadcrumb' => false,
  ));
  ?>

  <section class="p-contact-confirm">
    <div class="p-contact-confirm__inner">

      <h2 class="u-visually-hidden">お問い合わせ内容確認</h2>

      <div class="p-contact-confirm__form">
        <div class="c-form__card">
          <?php
          // 確認画面用フォーム。中身（[multiform]タグ等）はCF7管理画面
          // 「お問い合わせ（確認）」フォームの「フォーム」タブ側で保持している。
          echo do_shortcode('[contact-form-7 id="17a57a6" title="お問い合わせ_確認"]');
          ?>
        </div>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>
