<?php get_header(); ?>

<main class="l-main">

  <div class="p-thanks-heading">
    <?php
    get_template_part('template-parts/parts-page-heading', null, array(
      'title'           => 'お問い合わせ<br class="u-sp-only">ありがとうございます。',
      'label'           => 'Thank You for Contacting Us',
      'show_breadcrumb' => false,
    ));
    ?>
  </div>

  <section class="p-thanks">
    <div class="p-thanks__inner">

      <h2 class="u-visually-hidden">送信完了</h2>

      <p class="p-thanks__message fade-in-up">数日以内に担当の者からご入力いただいたメールアドレスに返信いたします。</p>

      <?php
      get_template_part('template-parts/parts-btn', null, array(
        'text'    => '<span class="uppercase">top</span>にもどる',
        'url'     => home_url('/'),
        'variant' => 'outline',
        'size'    => 'lg',
      ));
      ?>

    </div>
  </section>

</main>

<?php get_footer(); ?>
