<?php
function mytheme_scripts() {
    // メインスタイル
    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(), // 依存関係
        filemtime(get_template_directory() . '/assets/css/style.css') // キャッシュ対策
    );

    // 必要であれば JavaScript もここで読み込めます（例：main.js）
    wp_enqueue_script(
        'main-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'), // jQueryを使うなら依存関係に追加
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true // フッターで読み込む
    );
}
add_action('wp_enqueue_scripts', 'mytheme_scripts');
?>