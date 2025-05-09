<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <meta name="expires" content="604800">
  <meta name="format-detection" content="email=no,telephone=no,address=no">
  <meta name="description" content="<?php bloginfo('description'); ?>">
  <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/common/favicon.ico' ); ?>">
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <div class="site">
    <header>
      <div class="l-header">
        <div class="l-header__title">
          <img class="l-header__img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>" alt="ヘッダーの画像">
          <h2 class="l-header__heading">カリキュラム</h2>
        </div>
        <div class="l-header__list">
          <nav>
            <ul class="l-header__group">
              <li class="l-header__item"><a class="l-header__link" href="#">message</a></li>
              <li class="l-header__item"><a class="l-header__link" href="#">p-service</a></li>
              <li class="l-header__item"><a class="l-header__link" href="#">member</a></li>
              <li class="l-header__item"><a class="l-header__link" href="#">benefit</a></li>
              <li class="l-header__item"><a class="l-header__link" href="#">contact</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </header>