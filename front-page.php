<?php get_header(); ?>

<main class="l-main">
<?php
/**
 * FVセクション（トップページ 1st View）
 */

$fv_latest = new WP_Query(array(
  'post_type'      => 'post',
  'posts_per_page' => 1,
));
?>

<section class="fv">
  <div class="fv__inner">

    <div class="fv__photo">
      <picture>
        <source
          media="(max-width: 768px)"
          srcset="<?php echo esc_url(get_theme_file_uri('src/img/top/top-fv-sp.webp')); ?>"
        >
        <img
          src="<?php echo esc_url(get_theme_file_uri('src/img/top/top-fv.webp')); ?>"
          alt="桜のこもれびキッズランドの子どもたち"
          class="fv__photo-img"
          width="1280"
          height="540"
        >
      </picture>
      <span class="fv__deco" aria-hidden="true"></span>
      <p class="fv__catch fv-fade-in">一人ひとり<span class="fv__catch-small">の</span>輝き<span class="fv__catch-small">が、</span><br>未来<span class="fv__catch-small">を</span>彩る</p>
    </div>

    <?php if ($fv_latest->have_posts()) : ?>
      <div class="fv__info fv-fade-in">
      <a href="<?php the_permalink(); ?>" class="fv__info-link">
        <p class="fv__info-label">お知らせ</p>
        <?php while ($fv_latest->have_posts()) : $fv_latest->the_post(); ?>
            <p class="fv__info-title"><?php echo esc_html(get_the_title()); ?></p>
            <time class="fv__info-date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
              <?php echo esc_html(get_the_date('Y') . 'ねん' . get_the_date('n') . 'がつ' . get_the_date('j') . 'にち'); ?>
            </time>
          </a>
        <?php endwhile; ?>
      </div>
    <?php endif; wp_reset_postdata(); ?>
</section>

<section class="t-about">
  <div class="t-about__inner">

    <?php
    get_template_part('template-parts/parts-section-heading', null, array(
      'icon'      => get_theme_file_uri('src/img/common/logo-mark.svg'),
      'icon_mode' => 'image',
      'label'     => 'Welcome',
      'title'     => '桜のこもれびキッズランドへ<br>ようこそ',
    ));
    ?>

    <p class="t-about__lead fade-in-up">
      「こもれび」とは<br>
      風に揺れる木の葉によって生み出される光と影の揺らめきを表すことばです。<br>
      それはその瞬間に一度だけ存在します。
    </p>

    <p class="t-about__text fade-in-up">
      桜のこもれびキッズランドは、<br>
      子どもたち一人ひとりが<br class="u-sp-only">独自の輝きを放つように、<br>大切な個性を伸ばす場所です。<br>
      温かく包み込むような雰囲気の中で、<br class="u-sp-only">安心して成長できる環境を提供し、<br>
      笑顔あふれる毎日をお約束します。
    </p>

  </div>
</section>
<?php
/**
 * 各園のご紹介セクション（トップページ）
 * 都道府県タクソノミー（nursery_pref）から、指定した6県のみを指定順で出力
 */

$t_introduction_pref_slugs = array('tokyo', 'kanagawa', 'saitama', 'chiba', 'osaka', 'kyoto');

$t_introduction_prefs_raw = get_terms(array(
  'taxonomy'   => 'nursery_pref',
  'hide_empty' => false,
  'slug'       => $t_introduction_pref_slugs,
));

// get_termsはslug指定順を保持しないため、$t_introduction_pref_slugsの順に並び替える
$t_introduction_prefs = array();
if (!is_wp_error($t_introduction_prefs_raw)) {
  foreach ($t_introduction_pref_slugs as $slug) {
    foreach ($t_introduction_prefs_raw as $term) {
      if ($term->slug === $slug) {
        $t_introduction_prefs[] = $term;
        break;
      }
    }
  }
}
?>

<section class="t-introduction">
  <div class="t-introduction__inner">

    <?php
    get_template_part('template-parts/parts-section-heading', null, array(
      'icon'  => get_theme_file_uri('src/img/common/icon-wood.svg'),
      'label' => 'Introduction',
      'title' => '各園のご紹介',
    ));
    ?>

    <?php if (!empty($t_introduction_prefs) && !is_wp_error($t_introduction_prefs)) : ?>
      <ul class="t-introduction__list">
        <?php foreach ($t_introduction_prefs as $pref) : ?>
          <li class="t-introduction__item fade-in-up">
            <a href="<?php echo esc_url(add_query_arg(array('tab' => 'pref', 'term' => $pref->slug), get_post_type_archive_link('nurseries'))); ?>" class="t-introduction__link">
              <?php echo esc_html($pref->name); ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="t-introduction__btn fade-in-up">
      <?php
      get_template_part('template-parts/parts-btn', null, array(
        'text'    => '一覧ページへ',
        'url'     => get_post_type_archive_link('nurseries'),
        'variant' => 'outline',
      ));
      ?>
    </div>

  </div>
</section>

  <?php get_template_part('template-parts/parts-newsletter'); ?>
  <?php get_template_part('template-parts/parts-recuruit'); ?>
</main>

<?php get_footer(); ?>
