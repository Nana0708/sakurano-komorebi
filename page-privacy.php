<?php get_header(); ?>

<main class="l-main">

  <?php
  get_template_part('template-parts/parts-page-heading', null, array(
    'title' => 'プライバシーポリシー',
    'label' => 'Privacy Policy',
  ));
  ?>

  <?php
  /**
   * 項目文頭の番号（「５．」「１０．」等）を検出し、リスト項目のマークアップを組み立てる。
   * - class: 文字数に応じたぶら下げインデント用モディファイア（--indent2 / --indent3）。
   *   PCはこのクラスのtext-indent/padding-leftで2行目以降を番号の右に揃える。
   * - html: 番号と本文をspanで分割したもの。SPのみこのspan構造をflexboxで揃えるため
   *   （letter-spacingがある状態でtext-indentのem指定だと数px単位でズレるため、SP限定でflexに切替）。
   *   番号が検出できない場合はそのまま本文を返す。
   */
  function p_privacy_render_list_item($p_privacy_text)
  {
    if (!preg_match('/^([0-9０-９]+．)(.*)$/us', $p_privacy_text, $p_privacy_matches)) {
      return array('class' => '', 'html' => nl2br(esc_html($p_privacy_text)));
    }
    $p_privacy_class = ' p-privacy__list-item--indent' . mb_strlen($p_privacy_matches[1]);
    $p_privacy_html  = '<span class="p-privacy__list-item-num">' . esc_html($p_privacy_matches[1]) . '</span>'
      . '<span class="p-privacy__list-item-text">' . nl2br(esc_html($p_privacy_matches[2])) . '</span>';
    return array('class' => $p_privacy_class, 'html' => $p_privacy_html);
  }

  /**
   * プライバシーポリシー本文
   */
  $p_privacy_sections = array(
    array(
      'heading' => '基本理念',
      'body'    => array(
        '株式会社桜のこもれび、（以下、当社）は、育児支援コンサルティング及び家庭総合支援事業コンサルティング事業等を通して、お客様の個人情報を取り扱うにあたり、以下の事項を事業活動の基本とすると共に、社会的責務であると考えます。',
        '「個人に関する情報（以下、「個人情報」という）の価値を尊重し、常に適切な管理と保護の徹底を図ることにより個人情報を保護すること」',
        '当社はこれを確実に実践していく為に以下、基本方針に基づき、役員及び社員が一体となり、個人情報の適切な取り扱いに努めております。',
      ),
    ),
    array(
      'heading' => '基本方針',
      'blocks'  => array(
        array(
          'title' => '（１）個人情報の収集、利用及び提供について',
          'list'  => array(
            array('text' => '１．当社は、育児支援コンサルティング及び家庭総合支援事業コンサルティングにおける個人情報の取得にあたり、利用目的を明らかにし、 同意を得た必要な範囲内で適切な取得、利用目的の範囲内で利用を致します。'),
            array('text' => '２．当社は、同意を得た利用目的の範囲及び法令・規範に基づく例外の範囲を超えた利用、第三者への開示、提供は行いません。'),
            array('text' => '３．当社は、利用目的の範囲内で個人情報を含む業務委託を行う場合は、契約書を締結し、当社と同等の適切な管理を求め、委託先を監督致します。'),
          ),
        ),
        array(
          'title' => '（２）安全対策の実施',
          'text'  => '当社は、お預かりする個人情報を正確かつ安全に保つとともに、不正アクセス・紛失・破壊・改竄・漏洩等に対する予防並びに是正の為、社内規程を整備し、必要かつ適切な措置を講じます。',
        ),
        array(
          'title' => '（３）法令・規範の遵守',
          'text'  => '当社は、「個人情報保護に関するコンプライアンス・プログラムの要求事項（JISQ 15001：2006）」、「その他の個人情報に関する法令」「その他の規範」を遵守し、個人情報保護に努めます。',
        ),
        array(
          'title' => '（４）個人情報保護マネジメントシステムの継続的改善',
          'text'  => '当社は、お預かりする個人情報を適切に管理する為、法令・規範等の変化を把握し、個人情報保護マネジメントシステムを継続的に維持・改訂・改善致します。',
        ),
        array(
          'title' => '（５）組織活動',
          'text'  => '当社は、個人情報に関する個人の権利を尊重し、お客様ご本人の個人情報の開示、訂正、削除等をご希望される場合、当社窓口までご連絡を頂いた上、合理的な期間と妥当な範囲内で速やかに対応致します。',
        ),
      ),
      'note'    => "制定日 2023年4月1日\n株式会社桜のこもれび\n代表取締役 津田健次郎",
    ),
    array(
      'heading' => '個人情報の利用について',
      'body'    => array(
        '当社は、お預かりする個人情報を正確かつ安全に保つとともに、不正アクセス・紛失・破壊・改竄・漏洩等に対する予防並びに是正の為、社内規程を整備し、必要かつ適切な措置を講じます。',
      ),
    ),
    array(
      'heading' => '株式会社桜のこもれび',
      'blocks'  => array(
        array(
          'title' => '（１）利用目的',
          'list'  => array(
            array('text' => '１．お客様に対する育児支援コンサルティング（認可保育所事業、小規模保育所事業、認証保育所事業、自治体保育室事業等）提供のため'),
            '２．当社サービス等のお問合せを頂いたお客様への回答を行うため',
            '３．当社の社員、スタッフ採用活動における応募受付、案内、連絡、就業支援を行うため',
            '４．資格証の写しについては、就業先、公的機関への提示および産休代替職員勤務に伴う公的機関への資格証明',
            '５．託児所、保育所での運営管理業務のため',
            '６．キャリアカウンセリング、教育研修支援のため',
            '７．適正な雇用管理（法令の定めによる官公署への報告等を含む）を行うため',
            "８．氏名、役職等の基本情報および写真・動画を当社および当社グループ会社等のホームページ、パンフレット等掲載の\nため",
            '９．災害発生時の安否確認のため',
            '１０．秘密情報保護の安全管理を行うため',
          ),
        ),
        array(
          'title'  => '（２）取扱い',
          'groups' => array(
            array(
              'label' => '＜個人・法人のお客様個人情報＞',
              'list'  => array(
                '１．法人のお客様の基本情報等（氏名、会社名、住所、所属、連絡先等）',
                '２．個人のお客様の基本情報等（保護者様氏名、ご勤務先、住所、連絡先等）',
                '３．お子様の基本情報等（氏名・住所・生年月日・連絡先等）',
                '４．保育サービス、運営に係る請求業務に必要な情報',
                '５．当社および当社グループ会社等のホームページ、パンフレット等掲載のための画像',
              ),
            ),
            array(
              'label' => '＜スタッフの個人情報＞',
              'list'  => array(
                '１．法人のお客様の基本情報等（氏名、会社名、住所、所属、連絡先等）',
                '２．個人のお客様の基本情報等（保護者様氏名、ご勤務先、住所、連絡先等）',
                '３．適正な雇用管理に必要な情報（法令の定めによる官公署への報告等を含む）',
                '４．資格証の写しについては、就業先、公的機関への提示および産休代替職員勤務に伴う公的機関への資格証明',
                '５．当社および当社グループ会社等のホームページ、パンフレット等掲載のための画像',
              ),
            ),
          ),
        ),
      ),
    ),
    array(
      'heading' => '個人情報の収集項目における任意性について',
      'tight'   => true,
      'body'    => array(
        '当社が取得致します個人情報の項目は、あくまでも任意のものですが、必要な項目を頂けない場合は当社をご提供できない、又は、スタッフ登録ができない場合があります。',
      ),
    ),
    array(
      'heading' => '個人情報の開示、訂正、削除等について',
      'tight'   => true,
      'body'    => array(
        '当社は、個人情報に関する個人の権利を尊重し、ご本人の個人情報の開示、訂正、削除等をご希望される場合は、速やかに対応致します。また、開示の結果当該情報に誤りがあった場合は、その内容に関する訂正等についても同様に対応致します。',
      ),
    ),
    array(
      'heading' => '本人確認',
      'body'    => array(
        'お問合せの際は、ご本人確認を目的として、お名前及びご本人様に関する情報等にて確認の上、対応させて頂きます。また必要に応じ、免許書等身分証明のコピーを頂く場合がございます。',
      ),
    ),
    array(
      'heading' => '個人情報の第三者への開示、提供について',
      'tight'   => true,
      'body'    => array(
        'お預かりした個人情報については、次の場合を除き第三者に提供することはありません。',
      ),
      'list'    => array(
        '１．あらかじめご本人の同意がある場合',
        '２．国の機関若しくは地方公共団体等が法令により、開示または提供を求められた場合',
        '３．特定した利用目的の達成に必要な範囲内において、守秘義務契約を締結した上で業務委託・業務提携を行う場合',
        '４．事業上の理由から企業の再編を行うような場合、再編前の利用目的の範囲内で当該個人情報を取扱う 場合',
        "５．以下のいずれかであって、本人の同意を得ることが困難である場合\n人の生命、身体又は財産の保護のために必要がある場合\n公衆衛生の向上又は児童の健全な育成の推進のために特に必要がある場合",
        "６．本人の同意をとることによって下記の当該事務の遂行に支障を及ぼすおそれがある場合\n国の機関若しくは地方公共団体又はその委託を受けた者が法令の定める事務を遂行することに対して協力する必要がある場合",
      ),
    ),
    array(
      'heading' => '個人情報に関する業務委託について',
      'tight'   => true,
      'body'    => array(
        '当社は事業運営上、サービス提供、内部管理の為に、必要な範囲内において、個人情報を取扱う業務を、当社グループ会社、システム会社等へ委託致します。業務委託先については、当社で定める選定基準を基に選定し、機密保持契約を締結した上で、適切な管理、監督を行います。',
      ),
    ),
    array(
      'heading' => 'お問い合わせについて',
      'tight'   => true,
      'contact' => array(
        'company' => '株式会社桜のこもれび',
        'label'   => '個人情報相談窓口',
        'tel'     => '0120-107-929',
        'note'    => '（平日　月～金　9：00～17：00）',
      ),
    ),
  );
  ?>

  <section class="p-privacy">
    <div class="p-privacy__inner">
      <div class="p-privacy__card">

        <?php foreach ($p_privacy_sections as $p_privacy_section) : ?>
          <div class="p-privacy__section fade-in-up">

            <h2 class="p-privacy__heading<?php echo !empty($p_privacy_section['contact']) ? ' p-privacy__heading--lg' : ''; ?><?php echo !empty($p_privacy_section['tight']) ? ' p-privacy__heading--tight' : ''; ?>">
              <span class="p-privacy__heading-bar" aria-hidden="true"></span>
              <?php echo esc_html($p_privacy_section['heading']); ?>
            </h2>

            <?php if (!empty($p_privacy_section['body']) || !empty($p_privacy_section['list'])) : ?>
              <div class="p-privacy__section-content">

                <?php if (!empty($p_privacy_section['body'])) : ?>
                  <div class="p-privacy__body">
                    <?php foreach ($p_privacy_section['body'] as $p_privacy_paragraph) : ?>
                      <p class="p-privacy__text p-privacy__text--section"><?php echo nl2br(esc_html($p_privacy_paragraph)); ?></p>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>

                <?php if (!empty($p_privacy_section['list'])) : ?>
                  <ul class="p-privacy__list p-privacy__list--section">
                    <?php foreach ($p_privacy_section['list'] as $p_privacy_item) : ?>
                      <?php $p_privacy_item_markup = p_privacy_render_list_item($p_privacy_item); ?>
                      <li class="p-privacy__list-item<?php echo $p_privacy_item_markup['class']; ?>"><?php echo $p_privacy_item_markup['html']; ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>

              </div>
            <?php endif; ?>

            <?php if (!empty($p_privacy_section['contact'])) : ?>
              <?php $p_privacy_contact = $p_privacy_section['contact']; ?>
              <div class="p-privacy__section-content">
                <p class="p-privacy__text p-privacy__text--section p-privacy__text--contact">
                  <?php echo esc_html($p_privacy_contact['company']); ?><br>
                  <?php echo esc_html($p_privacy_contact['label']); ?><span class="u-pc-only">　　</span><span class="p-privacy__tel-line">TEL：<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9]/', '', $p_privacy_contact['tel'])); ?>" class="p-privacy__tel"><?php echo esc_html($p_privacy_contact['tel']); ?></a></span><span class="p-privacy__tel-note"><?php echo esc_html($p_privacy_contact['note']); ?></span>
                </p>
              </div>
            <?php endif; ?>

            <?php if (!empty($p_privacy_section['blocks'])) : ?>
              <div class="p-privacy__blocks">
                <?php foreach ($p_privacy_section['blocks'] as $p_privacy_block) : ?>
                  <div class="p-privacy__block">

                    <h3 class="p-privacy__block-heading">
                      <span class="p-privacy__block-bar" aria-hidden="true"></span>
                      <?php echo esc_html($p_privacy_block['title']); ?>
                    </h3>

                    <?php if (!empty($p_privacy_block['text'])) : ?>
                      <p class="p-privacy__text p-privacy__text--indent"><?php echo nl2br(esc_html($p_privacy_block['text'])); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($p_privacy_block['list'])) : ?>
                      <ul class="p-privacy__list">
                        <?php foreach ($p_privacy_block['list'] as $p_privacy_item) : ?>
                          <?php
                          $p_privacy_item_no_indent = is_array($p_privacy_item);
                          $p_privacy_item_text      = $p_privacy_item_no_indent ? $p_privacy_item['text'] : $p_privacy_item;
                          $p_privacy_item_markup    = $p_privacy_item_no_indent
                            ? array('class' => '', 'html' => nl2br(esc_html($p_privacy_item_text)))
                            : p_privacy_render_list_item($p_privacy_item_text);
                          ?>
                          <li class="p-privacy__list-item<?php echo $p_privacy_item_markup['class']; ?>"><?php echo $p_privacy_item_markup['html']; ?></li>
                        <?php endforeach; ?>
                      </ul>
                    <?php endif; ?>

                    <?php if (!empty($p_privacy_block['groups'])) : ?>
                      <div class="p-privacy__groups">
                        <?php foreach ($p_privacy_block['groups'] as $p_privacy_group) : ?>
                          <div class="p-privacy__group">
                            <h4 class="p-privacy__group-label"><?php echo esc_html($p_privacy_group['label']); ?></h4>
                            <ul class="p-privacy__list p-privacy__list--tight">
                              <?php foreach ($p_privacy_group['list'] as $p_privacy_item) : ?>
                                <?php $p_privacy_item_markup = p_privacy_render_list_item($p_privacy_item); ?>
                                <li class="p-privacy__list-item<?php echo $p_privacy_item_markup['class']; ?>"><?php echo $p_privacy_item_markup['html']; ?></li>
                              <?php endforeach; ?>
                            </ul>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>

                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if (!empty($p_privacy_section['note'])) : ?>
              <p class="p-privacy__note"><?php echo nl2br(esc_html($p_privacy_section['note'])); ?></p>
            <?php endif; ?>

          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
