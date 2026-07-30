<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title' => '採用情報',
    'label' => 'Recruit',
  ));
  ?>

  <section class="p-recruit-welcome">
    <div class="p-recruit-welcome__inner">

      <?php
      get_template_part('template-parts/parts-section-heading', null, array(
        'icon'      => get_theme_file_uri('src/img/common/icon-sakura.svg'),
        'icon_mode' => 'image',
        'label'     => 'Motto',
        'title'     => 'たいせつにしていること',
        'tag'       => 'h2',
      ));
      ?>

      <ul class="p-recruit-welcome__list">

        <li class="p-recruit-welcome__item fade-in-up">
          <div class="p-recruit-welcome__thumb">
            <img
              src="<?php echo esc_url(get_theme_file_uri('src/img/sub/child_ohana.webp')); ?>"
              alt="お花を渡す子供"
              width="480"
              height="320"
              loading="lazy"
              class="p-recruit-welcome__thumb-img"
            >
          </div>
          <div class="p-recruit-welcome__body">
            <h3 class="p-recruit-welcome__heading">
              <span class="p-recruit-welcome__heading-icon">
                <img
                  src="<?php echo esc_url(get_theme_file_uri('src/img/common/icon-sakura-pink.svg')); ?>"
                  alt="桜"
                  width="24"
                  height="24"
                  loading="lazy"
                  class="p-recruit-welcome__heading-icon-img"
                >
              </span>
              <span class="p-recruit-welcome__heading-text">子ども主体の保育</span>
            </h3>
            <p class="p-recruit-welcome__text">
              変化に富んだ現代において、子どもたち一人ひとりの“個性”と“未来を切り拓く力”を育むため、子ども主体の豊かな保育を実践しています。<br>
              子どもは一人ひとりが可能性にあふれた有能な学び手。<br>
              保育者はさまざまなアイデアを出し合い、子どもたちのやりたいこと、興味があることを最大限に引き出します。<br>
              単に知識を教えるのではなく、自ら取り組む楽しさから学びへの意欲を呼び起こす、非認知能力に主眼を置いた取り組みを進めています。
            </p>
          </div>
        </li>

        <li class="p-recruit-welcome__item p-recruit-welcome__item--reverse fade-in-up">
          <div class="p-recruit-welcome__thumb">
            <img
              src="<?php echo esc_url(get_theme_file_uri('src/img/sub/nursery5_img.webp')); ?>"
              alt="保育園内の様子"
              width="480"
              height="320"
              loading="lazy"
              class="p-recruit-welcome__thumb-img"
            >
          </div>
          <div class="p-recruit-welcome__body">
            <h3 class="p-recruit-welcome__heading">
              <span class="p-recruit-welcome__heading-icon">
                <img
                  src="<?php echo esc_url(get_theme_file_uri('src/img/common/icon-sakura-pink.svg')); ?>"
                  alt="桜"
                  width="24"
                  height="24"
                  loading="lazy"
                  class="p-recruit-welcome__heading-icon-img"
                >
              </span>
              <span class="p-recruit-welcome__heading-text">自由な風土</span>
            </h3>
            <p class="p-recruit-welcome__text p-recruit-welcome__text--tracking-lg">
              保育者が思い思いの先進的な保育を実践できる、自由度の高さが桜のこもれびの特長。古い慣習にとらわれることなく誰もが意見を発信できる、風通しの良い園づくりを行っています。<br>
              園を創るのは保育者一人ひとりの個性。<br>
              楽しく仲間と助け合いながらアイデアを実現できる風土を大事にしています。<br>
              一方で、本部部門には専門家との共創や優れた保育の実践例を体系化する仕組みがあり、本部と連携することでさらに豊かな保育を実践することができます。
            </p>
          </div>
        </li>

        <li class="p-recruit-welcome__item fade-in-up">
          <div class="p-recruit-welcome__thumb">
            <img
              src="<?php echo esc_url(get_theme_file_uri('src/img/sub/entyou.webp')); ?>"
              alt="保育士と子供が対話している様子"
              width="480"
              height="320"
              loading="lazy"
              class="p-recruit-welcome__thumb-img"
            >
          </div>
          <div class="p-recruit-welcome__body">
            <h3 class="p-recruit-welcome__heading p-recruit-welcome__heading--alt">
              <span class="p-recruit-welcome__heading-icon">
                <img
                  src="<?php echo esc_url(get_theme_file_uri('src/img/common/icon-sakura-pink.svg')); ?>"
                  alt="桜"
                  width="24"
                  height="24"
                  loading="lazy"
                  class="p-recruit-welcome__heading-icon-img"
                >
              </span>
              <span class="p-recruit-welcome__heading-text">ワークライフバランス</span>
            </h3>
            <p class="p-recruit-welcome__text">
              大事にしているのは「安心して働き続けていける会社」であること。<br>
              桜のこもれびでは、働き方の多様化や学びの支援など、<br>
              ワークライフバランスを大切にした環境づくりに努めています。<br>
              働く人を大事にすることが、質の高い保育につながると考えています。
            </p>
          </div>
        </li>

      </ul>

    </div>
  </section>

  <section class="p-recruit-detail" id="recruit-detail">
    <div class="p-recruit-detail__inner">

      <?php
      get_template_part('template-parts/parts-section-heading', null, array(
        'icon'      => get_theme_file_uri('src/img/common/icon-denkyu.svg'),
        'icon_mode' => 'image',
        'label'     => 'Requirements',
        'title'     => '募集要項',
        'tag'       => 'h2',
      ));
      ?>

      <dl class="p-recruit-detail__table">

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">勤務地</span>
          </dt>
          <dd class="p-recruit-detail__value">
            <p class="p-recruit-detail__text p-recruit-detail__text--sp-sm">
              桜のこもれびキッズランドの各園のいずれか<br>
              <span class="p-recruit-detail__text--note">※ご希望の勤務地やお住まいの住所から近い園を優先的にご案内します。</span>
            </p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">勤務時間</span>
          </dt>
          <dd class="p-recruit-detail__value p-recruit-detail__value--narrow">
            <p class="p-recruit-detail__text">
              7:00～18:30のシフト制（延長時間あり）<br>
              9h拘束、実働8時間<br>
              出勤する時間と曜日で基本給が変わります
            </p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">応募資格</span>
          </dt>
          <dd class="p-recruit-detail__value">
            <p class="p-recruit-detail__text p-recruit-detail__text--sp-sm">
              資格をお持ちの方。<br>
              ※資格取得見込みの方はご相談ください。
            </p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">処遇</span>
          </dt>
          <dd class="p-recruit-detail__value">
            <p class="p-recruit-detail__text p-recruit-detail__text--sp-sm">
              月給　20万～25万（各種手当含む）<br>
              時給制　1120円～1450円　（勤務時間・勤務曜日は相談可）<br>
              勤務シフトは常勤・非常勤併せて100パターン以上あります。あなたの希望に合う勤務時間を選んで働けます。
            </p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">賞与</span>
          </dt>
          <dd class="p-recruit-detail__value">
            <p class="p-recruit-detail__text p-recruit-detail__text--sm">
              年2回※月給制の方に限ります。<br>
              期末賞与：対象年度の業績に応じて支給
            </p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">休日</span>
          </dt>
          <dd class="p-recruit-detail__value p-recruit-detail__value--pb-32">
            <p class="p-recruit-detail__text p-recruit-detail__text--sm">
              土日祝日<br>
              または<br>
              月間10日を選べます。
            </p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">保険</span>
          </dt>
          <dd class="p-recruit-detail__value p-recruit-detail__value--single">
            <p class="p-recruit-detail__text p-recruit-detail__text--single">厚生年金・健康保険・雇用保険・労災保険　完備</p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">手当</span>
          </dt>
          <dd class="p-recruit-detail__value p-recruit-detail__value--single">
            <p class="p-recruit-detail__text p-recruit-detail__text--single">延長保育手当・皆勤手当・担当手当など</p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">昇給</span>
          </dt>
          <dd class="p-recruit-detail__value p-recruit-detail__value--single">
            <p class="p-recruit-detail__text p-recruit-detail__text--single p-recruit-detail__text--sp-sm">年一回（業績評価による）</p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">休暇</span>
          </dt>
          <dd class="p-recruit-detail__value p-recruit-detail__value--single p-recruit-detail__value--pb-23">
            <p class="p-recruit-detail__text p-recruit-detail__text--single">年末年始・産前産後休暇・<br class="u-sp-only">育児休暇・看護休暇制度あり</p>
          </dd>
        </div>

        <div class="p-recruit-detail__row fade-in-up">
          <dt class="p-recruit-detail__label">
            <span class="p-recruit-detail__badge">その他</span>
          </dt>
          <dd class="p-recruit-detail__value p-recruit-detail__value--single p-recruit-detail__value--pb-11">
            <p class="p-recruit-detail__text p-recruit-detail__text--single">交通費全額支給。<br class="u-sp-only">予防接種補助など福利厚生充実。</p>
          </dd>
        </div>

      </dl>

    </div>
  </section>

  <section class="p-recruit-faq">
    <div class="p-recruit-faq__inner">

      <?php
      get_template_part('template-parts/parts-section-heading', null, array(
        'icon'      => get_theme_file_uri('src/img/common/icon-question.svg'),
        'icon_mode' => 'image',
        'label'     => 'FAQ',
        'title'     => 'よくある質問',
        'tag'       => 'h2',
      ));
      ?>

      <ul class="faq p-recruit-faq__list">

        <li class="faq__item fade-in-up">
          <button type="button" class="faq__question" aria-expanded="false">
            <span class="faq__question-mark">Q</span>
            <span class="faq__question-text">スタッフの資格や経験について教えてください。</span>
            <span class="faq__question-icon" aria-hidden="true"></span>
          </button>
          <div class="faq__answer">
            <div class="faq__answer-inner">
              <span class="faq__answer-mark">A</span>
              <p class="faq__answer-text">当園のスタッフは、保育士や幼稚園教諭など、保育に関する専門的な資格を持つ人材です。<br class="u-sp-only">また、多彩な経験を持ち、子どもたちとの信頼関係を築きながら、安心して成長できる環境を提供しています。<br class="u-sp-only">定期的な研修やワークショップを通じて、スキルや知識の向上に努めています。</p>
            </div>
          </div>
        </li>

        <li class="faq__item fade-in-up">
          <button type="button" class="faq__question" aria-expanded="false">
            <span class="faq__question-mark">Q</span>
            <span class="faq__question-text">子どもたちに提供される食事や健康管理について教えてください。</span>
            <span class="faq__question-icon" aria-hidden="true"></span>
          </button>
          <div class="faq__answer">
            <div class="faq__answer-inner">
              <span class="faq__answer-mark">A</span>
              <p class="faq__answer-text">当園では、バランスの取れた食事や健康管理に特に配慮しています。<br class="u-sp-only">栄養士の監修のもと、子どもたちの成長に必要な栄養を考慮した食事を提供しています。<br class="u-sp-only">また、日々の健康管理や安全管理にも十分な配慮をし、保護者の皆様に安心してお子さまをお預けいただける環境を整えています。</p>
            </div>
          </div>
        </li>

        <li class="faq__item fade-in-up">
          <button type="button" class="faq__question" aria-expanded="false">
            <span class="faq__question-mark">Q</span>
            <span class="faq__question-text">保護者とのコミュニケーションはどのように行われていますか？</span>
            <span class="faq__question-icon" aria-hidden="true"></span>
          </button>
          <div class="faq__answer">
            <div class="faq__answer-inner">
              <span class="faq__answer-mark">A</span>
              <p class="faq__answer-text">当園では、保護者との密なコミュニケーションを大切にしています。<br class="u-sp-only">定期的な面談や保護者会、またはLINEやメールなどのSNSを通じて、子どもたちの様子や日々の過ごし方についての情報共有を行っています。<br class="u-sp-only">保護者の皆様との信頼関係を築きながら、お子さまの成長を共にサポートしています。</p>
            </div>
          </div>
        </li>

      </ul>

    </div>
  </section>

  <section class="p-recruit">
    <div class="p-recruit__inner">

      <h2 class="u-visually-hidden">採用情報エントリーフォーム</h2>

      <div class="p-recruit__form" id="entry">
        <div class="c-form__card">
          <?php
          // 入力画面用フォーム。フィールドの中身（ラベル・バッジ・input等）は
          // CF7管理画面「採用情報（入力）」フォームの「フォーム」タブ側で保持している。
          echo do_shortcode('[contact-form-7 id="c25c635" title="採用"]');
          ?>
        </div>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>
