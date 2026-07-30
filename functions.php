<?php
// favicon
// WP管理画面（サイト基本情報 > サイトアイコン）で設定済みのため無効化。
// 存在しないimages/favicon.ico・apple-touch-icon.pngへのリンクが404の原因になっていたため。
// function add_favicon()
// {
//     $template_uri = get_template_directory_uri();
//     echo '<link rel="icon" type="image/x-icon" href="' . $template_uri . '/images/favicon.ico" />' . "\n";
//     echo '<link rel="apple-touch-icon" href="' . $template_uri . '/images/apple-touch-icon.png" />' . "\n";
// }
// add_action('wp_head', 'add_favicon');
// add_action('admin_head', 'add_favicon'); // WordPress管理画面用
function theme_setup()
{
    // アイキャッチ有効化
    add_theme_support('post-thumbnails');
    // RSSフィードリンクを自動生成する
    add_theme_support('automatic-feed-links');
    // titleタグを自動生成する
    add_theme_support('title-tag');
    // HTML5によるマークアップを行う
    add_theme_support(
        'html5',
        array(
            'search-form',
            'gallery',
            'caption',
        )
    );
}
add_action('after_setup_theme', 'theme_setup');

add_post_type_support('page', 'excerpt');

function script_init()
{
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
    // GoogleFonts
    wp_enqueue_style('googlefonts', 'https://fonts.googleapis.com/css2?family=Archivo+Narrow:ital,wght@0,400..700;1,400..700&family=Jost:wght@400;700;900&&family=Kosugi+Maru&family=Yusei+Magic&display=swap');
    // CSS
    wp_enqueue_style('my_style', get_theme_file_uri('css/style.css'), array(), filemtime(get_theme_file_path('css/style.css')), 'all');
    // JS
    wp_enqueue_script('my_script', get_theme_file_uri('js/main.js'), array('jquery'), filemtime(get_theme_file_path('js/main.js')), true);

    // JS（サイト全体共通：スクロールでのふわっと表示アニメーション）
    wp_enqueue_script(
        'animation',
        get_theme_file_uri('src/js/animation.js'),
        array(),
        filemtime(get_theme_file_path('src/js/animation.js')),
        true
    );

    // JS（各園のご紹介アーカイブ専用：タブ・フィルター・ページネーション）
    if (is_post_type_archive('nurseries')) {
        wp_enqueue_script(
            'archive-nurseries',
            get_theme_file_uri('src/js/archive-nurseries.js'),
            array(),
            filemtime(get_theme_file_path('src/js/archive-nurseries.js')),
            true
        );
    }

    // 保育園詳細ページ専用：園の様子スライダー（Swiper）
    if (is_singular('nurseries')) {
        wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11');
        wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11', true);
        wp_enqueue_script(
            'single-nurseries',
            get_theme_file_uri('src/js/single-nurseries.js'),
            array('swiper'),
            filemtime(get_theme_file_path('src/js/single-nurseries.js')),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'script_init');

/**
 * グローバルナビゲーション項目（header.php / footer.php で共通利用）
 */
function sakurano_komorebi_nav_items()
{
    return array(
        array(
            'url'  => home_url('/about/'),
            'icon' => get_theme_file_uri('src/img/common/icon-sakura-black.svg'),
            'ja'   => 'わたしたちのこと',
            'en'   => 'About',
        ),
        array(
            'url'  => get_post_type_archive_link('nurseries'),
            'icon' => get_theme_file_uri('src/img/common/icon-wood.svg'),
            'ja'   => '各園のご紹介',
            'en'   => 'Introduction',
        ),
        array(
            'url'  => get_post_type_archive_link('newsletter'),
            'icon' => get_theme_file_uri('src/img/common/icon-sinbun.svg'),
            'ja'   => 'こもれびだより',
            'en'   => 'Letter',
        ),
        array(
            'url'  => home_url('/info/'),
            'icon' => get_theme_file_uri('src/img/common/icon-bell-ribon.svg'),
            'ja'   => 'お知らせ',
            'en'   => 'Info',
        ),
        array(
            'url'  => home_url('/recruit/'),
            'icon' => get_theme_file_uri('src/img/common/icon-pen.svg'),
            'ja'   => '採用情報',
            'en'   => 'Recruit',
        ),
        array(
            'url'  => home_url('/contact/'),
            'icon' => get_theme_file_uri('src/img/common/icon-mail.svg'),
            'ja'   => 'お問い合わせ',
            'en'   => 'Contact',
        ),
    );
}

/**
 * グローバルナビゲーション項目1つ分のマークアップを出力（header.php から呼び出し）
 * 各アイコンは l-header の c-section-heading と同じ mask-image 方式で塗り替える
 */
function l_header_nav_item($item)
{
    ?>
    <li class="l-header__item">
        <a href="<?php echo esc_url($item['url']); ?>" class="l-header__link">
            <span
                class="l-header__icon"
                style="--l-header-icon: url('<?php echo esc_url($item['icon']); ?>');"
                aria-hidden="true"
            ></span>
            <span class="l-header__ja"><?php echo esc_html($item['ja']); ?></span>
            <span class="l-header__en capitalize"><?php echo esc_html($item['en']); ?></span>
        </a>
    </li>
    <?php
}

/**
 * 投稿スラッグを投稿IDに自動変換（固定ページを除く）
 */
function auto_post_slug_to_id($slug, $post_ID, $post_status, $post_type)
{
    // 固定ページとサービス投稿タイプは除外する
    if ($post_type === 'page' || $post_type === 'service') {
        return $slug;
    }

    // パブリックな投稿タイプのみ対象とする場合
    $post_type_object = get_post_type_object($post_type);
    if ($post_type_object && $post_type_object->public) {
        // スラッグを投稿IDに置き換える
        $slug = (string) $post_ID;
    }
    return $slug;
}
add_filter('wp_unique_post_slug', 'auto_post_slug_to_id', 10, 4);

// パンくずリスト
function breadcrumb()
{
    $home = '<li><a href="' . esc_url(get_bloginfo('url')) . '">Top</a></li>';

    echo '<ul>';
    if (is_front_page()) {
        // トップページの場合は表示させない
    }
    // カテゴリページ
    else if (is_category()) {
        $cat = get_queried_object();
        $cat_id = $cat->parent;
        $cat_list = array();
        while ($cat_id != 0) {
            $cat = get_category($cat_id);
            $cat_link = get_category_link($cat_id);
            array_unshift($cat_list, '<li><a href="' . $cat_link . '">' . $cat->name . '</a></li>');
            $cat_id = $cat->parent;
        }
        echo $home; //ホームのリンクを表示
        echo '<li><a href="' . home_url('/info/') . '">お知らせ</a></li>'; // お知らせ一覧のリンクを表示
        foreach ($cat_list as $value) {
            echo $value;
        }
        the_archive_title('<li>', '</li>');
    }
    // アーカイブ・タグページ
    else if (is_home()) {
        echo $home;
        echo '<li>お知らせ</li>';
    }
    // 投稿ページ
    else if (is_single()) {
        echo $home; //ホームのリンクを表示
        echo '<li><a href="' . home_url('/info/') . '">お知らせ</a></li>'; // お知らせ一覧のリンクを表示
        the_title('<li>', '</li>');
    }
    // 固定ページ
    else if (is_page()) {
        echo $home;
        the_title('<li>', '</li>');
    }
    // 404ページの場合
    else if (is_404()) {
        echo $home;
        echo '<li>ページが見つかりません</li>';
    }
    echo "</ul>";
}
// アーカイブのタイトルを削除
add_filter('get_the_archive_title', function ($title) {
    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $title = single_tag_title('', false);
    } elseif (is_month()) {
        $title = single_month_title('', false);
    }
    return $title;
});

// コンタクトフォーム７カスタム
function my_wpcf7_validation_error_message_kana($result, $tag)
{
    if ('your-email' == $tag->name) {
        if (empty($_POST[$tag->name])) {
            $result->invalidate($tag, '正しいメールアドレスを入力してください');
        }
    }
    return $result;
}
add_filter('wpcf7_validate_text', 'my_wpcf7_validation_error_message_kana', 10, 2);

// CF7の「フォーム」タブにカスタムHTML（c-form-*クラス）を直接記述しているため、
// wpcf7_autop()による<p>/<br>の自動挿入を無効化する（<div>構造が壊れるのを防ぐ）。
// メール本文（forがmailの場合）の自動整形には影響させない。
function sakurano_komorebi_disable_wpcf7_form_autop($autop, $options)
{
    if (isset($options['for']) && $options['for'] === 'form') {
        return false;
    }
    return $autop;
}
add_filter('wpcf7_autop_or_not', 'sakurano_komorebi_disable_wpcf7_form_autop', 10, 2);

/**
 * カスタム投稿タイプ登録
 */

/* ----------------------------------------
 * こもれびだより（newsletter）
 * ---------------------------------------- */
function register_newsletter_post_type()
{
    $labels = array(
        'name'               => 'こもれびだより',
        'singular_name'      => 'こもれびだより',
        'menu_name'          => 'こもれびだより',
        'add_new'            => '新規追加',
        'add_new_item'       => 'こもれびだよりを追加',
        'edit_item'          => 'こもれびだよりを編集',
        'new_item'           => '新しいこもれびだより',
        'view_item'          => 'こもれびだよりを見る',
        'all_items'          => 'こもれびだより一覧',
        'search_items'       => 'こもれびだよりを検索',
        'not_found'          => 'こもれびだよりが見つかりません。',
        'not_found_in_trash' => 'ゴミ箱にありません。',
        'archives'           => 'こもれびだより一覧',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'newsletter',
        ),
        'menu_position'      => 5,
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'custom-fields',
        ),
        'show_in_rest'       => true,
    );

    register_post_type('newsletter', $args);

    // 都道府県 → 園
    register_taxonomy(
        'newsletter_area',
        'newsletter',
        array(
            'label'        => '園',
            'hierarchical' => true,
            'rewrite'      => array(
                'slug' => 'newsletter-area',
            ),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'register_newsletter_post_type');


/* ----------------------------------------
 * 保育園一覧（nurseries）
 * ---------------------------------------- */
function register_nurseries_post_type()
{
    $labels = array(
        'name'               => '保育園一覧',
        'singular_name'      => '保育園',
        'menu_name'          => '保育園一覧',
        'add_new'            => '新規追加',
        'add_new_item'       => '保育園を追加',
        'edit_item'          => '保育園を編集',
        'new_item'           => '新しい保育園',
        'view_item'          => '保育園を見る',
        'all_items'          => '保育園一覧',
        'search_items'       => '保育園を検索',
        'not_found'          => '保育園が見つかりません。',
        'not_found_in_trash' => 'ゴミ箱にありません。',
        'archives'           => '保育園一覧',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'nurseries',
        ),
        'menu_position'      => 6,
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'custom-fields',
        ),
        'show_in_rest'       => true,
    );

    register_post_type('nurseries', $args);
}
add_action('init', 'register_nurseries_post_type');

/**
 * 保育園（nurseries）投稿タイプのタイトルプレースホルダーを変更
 */
function change_nurseries_title_placeholder($title)
{
    $screen = get_current_screen();

    if ($screen && 'nurseries' === $screen->post_type) {
        $title = '園名を入力（例：しぶや園）';
    }

    return $title;
}
add_filter('enter_title_here', 'change_nurseries_title_placeholder');

/* ----------------------------------------
 * 保育園タクソノミー登録（nurseries用）
 * ---------------------------------------- */
function register_nurseries_taxonomies()
{
    // 園の種類
    register_taxonomy(
        'nursery_type',
        'nurseries',
        array(
            'label'        => '園の種類',
            'hierarchical' => true,
            'rewrite'      => array('slug' => 'nursery-type'),
            'show_in_rest' => true,
        )
    );

    // 都道府県
    register_taxonomy(
        'nursery_pref',
        'nurseries',
        array(
            'label'        => '都道府県',
            'hierarchical' => true,
            'rewrite'      => array('slug' => 'nursery-pref'),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'register_nurseries_taxonomies');

/**
 * 園の種類（nursery_type）カードバッジ表示用ラベルの取得
 * タブ／絞り込みボタンはタクソノミーの term name をそのまま使用するため対象外。
 * カードバッジのみ表記を変えたい場合はここにマッピングを追加する。
 */
function get_nursery_type_card_badge_label($term)
{
    if (! $term || is_wp_error($term)) {
        return '';
    }

    $labels = array(
        'nintei' => '認可保育所',
    );

    return isset($labels[$term->slug]) ? $labels[$term->slug] : $term->name;
}

// 「投稿」メニューの名前を変更
function change_post_menu_label()
{
    global $menu;
    global $submenu;
    $menu[5][0] = 'お知らせ';
    $submenu['edit.php'][5][0] = 'お知らせ一覧';
    $submenu['edit.php'][10][0] = 'お知らせを追加';
}
add_action('admin_menu', 'change_post_menu_label');


// 管理画面内の「投稿」表記も変更
function change_post_object_label()
{
    global $wp_post_types;
    $labels = &$wp_post_types['post']->labels;
    $labels->name = 'お知らせ';
    $labels->singular_name = 'お知らせ';
    $labels->add_new = '新規追加';
    $labels->add_new_item = '新規お知らせ追加';
    $labels->edit_item = 'お知らせを編集';
    $labels->all_items = 'お知らせ一覧';
}
add_action('init', 'change_post_object_label');