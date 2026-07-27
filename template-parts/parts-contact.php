<?php
/**
 * c-contact お問い合わせセクション
 * 複数の下層ページで共通利用する。
 *
 * 使用例:
 * get_template_part('template-parts/parts-contact');
 */
?>

<section class="c-contact">

  <div class="c-contact__inner">
    <div class="c-contact__card">

      <?php
      get_template_part('template-parts/parts-section-heading', null, array(
        'icon'  => get_theme_file_uri('src/img/common/icon-mail.svg'),
        'label' => 'Contact',
        'title' => 'お問い合わせ',
        'tag'   => 'h2',
      ));
      ?>

      <p class="c-contact__lead fade-in-up">入園のお申込み、<br class="u-sp-only">見学のご相談はこちらから！</p>

      <div class="c-contact__btn fade-in-up">
        <?php
        get_template_part('template-parts/parts-btn', null, array(
          'text'    => 'お問い合わせ',
          'url'     => home_url('/contact/'),
          'variant' => 'outline',
        ));
        ?>
      </div>

    </div>
  </div>

</section>
