<?php get_header(); ?>

<main class="l-main">

  <?php while (have_posts()) : the_post(); ?>

    <?php
    get_template_part('template-parts/parts-page-heading', null, array(
      'title'                  => 'お知らせ',
      'label'                  => 'Info',
      'use_dynamic_breadcrumb' => true,
    ));

    // 本文（Smart Custom Fields リピーター info_block）。未設定・SCF未有効時はfalseのまま＝本文エリア非表示。
    $p_info_single_blocks = class_exists('SCF') ? SCF::get('info_block') : false;
    ?>

    <section class="p-info-single">
      <div class="p-info-single__inner">
        <article class="p-info-single__card">

          <div class="p-info-single__content">

            <header class="p-info-single__head fade-in-up">
              <time class="p-info-single__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
              <h2 class="p-info-single__title"><?php the_title(); ?></h2>
            </header>

            <div class="p-info-single__thumb fade-in-up">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', array('loading' => 'lazy', 'class' => 'p-info-single__thumb-img')); ?>
              <?php else : ?>
                <img
                  src="<?php echo esc_url(get_theme_file_uri('src/img/common/no-image.webp')); ?>"
                  alt=""
                  width="640"
                  height="320"
                  loading="lazy"
                  class="p-info-single__thumb-img"
                >
              <?php endif; ?>
            </div>

            <?php if (!empty($p_info_single_blocks)) : ?>
              <div class="p-info-single__body">
                <?php foreach ($p_info_single_blocks as $p_info_single_block) : ?>
                  <div class="p-info-single__block fade-in-up">

                    <div class="p-info-single__heading">
                      <span class="p-info-single__heading-bar" aria-hidden="true"></span>
                      <h3 class="p-info-single__heading-text"><?php echo esc_html($p_info_single_block['info_heading']); ?></h3>
                    </div>

                    <p class="p-info-single__text"><?php echo nl2br(esc_html($p_info_single_block['info_text'])); ?></p>

                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

          </div>

          <div class="p-info-single__back fade-in-up">
            <a href="<?php echo esc_url(home_url('/info/')); ?>" class="c-btn c-btn--outline p-info-single__back-btn">
              <span class="c-btn__text">お知らせ一覧へ</span>
              <i class="fa-solid fa-chevron-right c-btn__icon" aria-hidden="true"></i>
            </a>
          </div>

        </article>
      </div>
    </section>

  <?php endwhile; ?>

</main>

<?php get_footer(); ?>
