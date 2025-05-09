<?php get_header(); ?>

<main class="l-main">
  <div class="p-article">
    <div class="p-article__inner l-inner">
      
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      
        <!-- アイキャッチ画像 -->
        <div class="p-article__thumbnail">
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('full'); ?>
          <?php else : ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/no-image.png" alt="No image">
          <?php endif; ?>
        </div>

        <!-- 日付・カテゴリ -->
        <p class="p-article__meta">
          <?php the_category(', '); ?> | <?php the_time('Y.m.d'); ?>
        </p>

        <!-- タイトル -->
        <h1 class="p-article__title"><?php the_title(); ?></h1>

        <!-- 本文 -->
        <div class="p-article__content">
          <?php the_content(); ?>
        </div>

        <!-- 目次 -->
        <section class="p-article__toc">
          <h2>目次</h2>
          <ul>
            <li><a href="#section1">目次項目①</a></li>
            <li><a href="#section2">目次項目②</a></li>
          </ul>
        </section>

        <!-- 外部リンク -->
        <section class="p-article__links">
          <h2>掲載情報</h2>
          <p><a href="#" target="_blank">外部リンク</a> <a href="#" target="_blank">外部リンク</a></p>
        </section>

        <!-- SNSシェアボタン -->
        <div class="p-article__sns">
          <a class="c-btn c-btn--facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank">Facebookシェア</a>
          <a class="c-btn c-btn--twitter" href="https://twitter.com/share?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>" target="_blank">Twitterシェア</a>
        </div>

      <?php endwhile; endif; ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>