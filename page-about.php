<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title' => 'わたしたちのこと',
    'label' => 'About',
  ));
  ?>

  <section class="p-about-philosophy">
    <div class="p-about-philosophy__inner">

      <?php
      get_template_part('template-parts/parts-section-heading', null, array(
        'icon'      => get_theme_file_uri('src/img/common/icon-sakura.svg'),
        'icon_mode' => 'image',
        'label'     => 'Philosophy',
        'title'     => 'わたしたちの想い',
        'tag'       => 'h2',
      ));
      ?>

      <p class="p-about-philosophy__text u-pc-only fade-in-up">
        桜のこもれびキッズランドは、<br>
        子どもたち一人ひとりが独自の輝きを放つように、大切な個性を伸ばす場所です。<br>
        風に揺れる木々の葉が織りなす光と影の美しい揺らめきのように、<br>
        子どもたちのそれぞれの魅力を見つけ出し、大切に育てます。<br>
        自然とのふれあいを通じて、<br>
        子どもたちの好奇心や想像力を育み、<br>
        明るく豊かな未来への一歩を共に歩んでいきます。<br>
        温かく包み込むような雰囲気の中で、<br>
        安心して成長できる環境を提供し、<br>
        笑顔あふれる毎日をお約束します。
      </p>

      <p class="p-about-philosophy__text u-sp-only fade-in-up">
        桜のこもれびキッズランドは、<br>
        子どもたち一人ひとりが独自の輝きを<br>
        放つように、大切な個性を<br>
        伸ばす場所です。<br>
        風に揺れる木々の葉が織りなす光と影の<br>
        美しい揺らめきのように、<br>
        子どもたちのそれぞれの魅力を見つけ<br>
        出し、大切に育てます。<br>
        自然とのふれあいを通じて、<br>
        子どもたちの好奇心や想像力を育み、<br>
        明るく豊かな未来への一歩を<br>
        共に歩んでいきます。<br>
        温かく包み込むような雰囲気の中で、<br>
        安心して成長できる環境を提供し、<br>
        笑顔あふれる毎日をお約束します。
      </p>

    </div>
  </section>

  <?php
  /**
   * 年間行事予定セクション
   */
  $p_about_events = array(
    array('month' => '4がつ', 'name' => '進級・入園おめでとうの会', 'image' => 'src/img/sub/nursery11_img.webp'),
    array('month' => '5がつ', 'name' => '親子遠足', 'image' => 'src/img/sub/child_osanpo.webp'),
    array('month' => '6がつ', 'name' => '運動会', 'image' => 'src/img/sub/sports-day.webp'),
    array('month' => '7がつ', 'name' => 'たなばた会', 'image' => 'src/img/sub/tanabata_img.webp'),
    array('month' => '8がつ', 'name' => '夏のお楽しみ会', 'image' => 'src/img/sub/mizuasobi3_img.webp'),
    array('month' => '9がつ', 'name' => '親子レクリエーション', 'image' => 'src/img/sub/park4_img.webp'),
    array('month' => '10がつ', 'name' => 'ハロウィン', 'image' => 'src/img/sub/halloween_img.webp'),
    array('month' => '11がつ', 'name' => '秋の収穫体験遠足', 'image' => 'src/img/sub/child_osanpo2.webp'),
    array('month' => '12がつ', 'name' => 'クリスマス会', 'image' => 'src/img/sub/christmas_img.webp'),
    array('month' => '1がつ', 'name' => '新年お楽しみ会', 'image' => 'src/img/sub/otanosimi_img.webp'),
    array('month' => '2がつ', 'name' => 'おゆうぎ会', 'image' => 'src/img/sub/oyuugi_img.webp'),
    array('month' => '3がつ', 'name' => 'ひな祭り会・巣立ちの会', 'image' => 'src/img/sub/child_ohana.webp'),
  );
  ?>

  <section class="p-about-event">
    <div class="p-about-event__inner">

      <?php
      get_template_part('template-parts/parts-section-heading', null, array(
        'icon'      => get_theme_file_uri('src/img/common/icon-wood.svg'),
        'icon_mode' => 'image',
        'label'     => 'Yearly Program',
        'title'     => '年間行事予定',
        'tag'       => 'h2',
      ));
      ?>

      <div class="p-about-event__box">

        <ul class="p-about-event__list">
          <?php foreach ($p_about_events as $p_about_event) : ?>
            <li class="p-about-event__item fade-in-up">
              <div class="p-about-event__thumb">
                <img
                  src="<?php echo esc_url(get_theme_file_uri($p_about_event['image'])); ?>"
                  alt="<?php echo esc_attr($p_about_event['name']); ?>"
                  width="296"
                  height="180"
                  loading="lazy"
                  class="p-about-event__thumb-img"
                >
              </div>
              <p class="p-about-event__month"><?php echo esc_html($p_about_event['month']); ?></p>
              <p class="p-about-event__name"><?php echo esc_html($p_about_event['name']); ?></p>
            </li>
          <?php endforeach; ?>
        </ul>

        <p class="p-about-event__note fade-in-up">
          ※上記予定は一例です。園や状況により内容は異なりますので、詳しくは園にお問い合わせください。
        </p>

      </div>

    </div>
  </section>

  <?php get_template_part('template-parts/parts-contact'); ?>

</main>

<?php get_footer(); ?>
