<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <?php
  /**
   * グローバルナビゲーション項目（functions.php の sakurano_komorebi_nav_items() を使用）
   * l_header_nav_item() は functions.php 側で定義
   */
  $l_header_nav_items = sakurano_komorebi_nav_items();
  $l_header_nav_left  = array_slice($l_header_nav_items, 0, 3);
  $l_header_nav_right = array_slice($l_header_nav_items, 3, 3);
  ?>

  <header class="l-header">

    <!-- 背景画像専用のレイヤー。.l-header__innerとは責務を分離し、幅を伸ばしても背景だけ画面いっぱいに広がるようにする -->
    <div class="l-header__bg" aria-hidden="true"></div>

    <!-- SP用メニュートグル。開閉対象は #l-header-nav（メニューのみ、ロゴは含まない） -->
    <button type="button" class="l-header__toggle" aria-expanded="false" aria-controls="l-header-nav">
      <span class="l-header__toggle-bar"></span>
      <span class="l-header__toggle-bar"></span>
      <span class="l-header__toggle-bar"></span>
      <span class="l-header__toggle-text">menu</span>
    </button>

    <div class="l-header__inner">

      <!--
      <nav>にはナビゲーションリンク（左右2つの<ul>）以外を含めない。
      見た目上「左メニュー→ロゴ→右メニュー」の並びは、.l-header__inner を
      flexコンテナ、navをdisplay:contentsにして、ロゴ・区切り線と合わせて
      CSSのorderで再現している（PC時のみ。SP時はnavがドロワーとして独立する）。
    -->
      <nav id="l-header-nav" class="l-header__nav" aria-label="グローバルナビゲーション">
        <ul class="l-header__menu l-header__menu--left">
          <?php foreach ($l_header_nav_left as $item) : ?>
            <?php l_header_nav_item($item); ?>
          <?php endforeach; ?>
        </ul>
        <ul class="l-header__menu l-header__menu--right">
          <?php foreach ($l_header_nav_right as $item) : ?>
            <?php l_header_nav_item($item); ?>
          <?php endforeach; ?>
        </ul>
      </nav>

      <span class="l-header__divider" aria-hidden="true"></span>

      <?php
      // フロントページのみ h1（サイトの主見出し）、それ以外のページは p として出力
      // ※ 各下層ページには別途そのページ固有の h1 があるため、重複を避ける
      $l_header_logo_tag = is_front_page() ? 'h1' : 'p';
      ?>
      <<?php echo $l_header_logo_tag; ?> class="l-header__logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <img src="<?php echo esc_url(get_theme_file_uri('src/img/common/logo.svg')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="280" height="89" loading="lazy">
        </a>
      </<?php echo $l_header_logo_tag; ?>>

      <span class="l-header__divider" aria-hidden="true"></span>

    </div>

  </header>