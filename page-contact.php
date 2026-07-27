<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title' => 'お問い合わせ',
    'label' => 'Contact',
  ));
  ?>

  <section class="p-contact">
    <div class="p-contact__inner">

      <h2 class="u-visually-hidden">お問い合わせフォーム</h2>

      <div class="p-contact__lead">
        <p class="p-contact__lead-text">
          下記フォームにご記入の上、送信してください。折り返し、 弊社担当よりご連絡させて頂きます。<br>
          また、ご入力頂きました個人に関する情報につきましては、弊社で責任をもって管理し、お問い合わせへのご回答及び弊社のサービス向上のために利用させて頂き、第三者への開示や他の目的で利用は致しません。詳しくは個人情報保護方針をご覧ください。
        </p>
        <a href="<?php echo esc_url(home_url('/privacy/')); ?>" class="p-contact__lead-link">弊社への登録に際して、お預かりする個人情報の<br class="u-sp-only">扱いについて</a>
      </div>

      <div class="p-contact__form">
        <div class="c-form__card">
          <?php
          // 入力画面用フォーム。フィールドの中身（ラベル・バッジ・input等）は
          // CF7管理画面「お問い合わせ（入力）」フォームの「フォーム」タブ側で保持している。
          echo do_shortcode('[contact-form-7 id="e6c7d8f" title="お問い合わせ"]');
          ?>
        </div>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>
