<?php get_header(); ?>

<main>
  <div class="l-main">
    <!-- fv -->
    <div class="p-fv">
      <div class="p-fv__title">
        <h2 class="p-fv__heading">入門カリキュラム<br>HTML・CSS</h2>
        <p class="p-fv__text">入門カリキュラムHTML・CSSの 最終課題LPです。これができれば入門カリキュラム<br class="p-fv__space">HTML・CSSは終了です。</p>
      </div>
      <img class="p-fv__img" src="<?php echo get_template_directory_uri(); ?>/assets/images/sample-2.jpeg" alt="Cat">
    </div>

    <!-- 投稿一覧（ループ処理） -->
    <div class="article-list">
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article class="article-item">
          <?php if ( has_post_thumbnail() ) : ?>
            <div class="article-thumbnail">
              <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('medium'); ?>
              </a>
            </div>
          <?php endif; ?>

          <div class="article-content">
            <h2 class="article-title">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
            <div class="article-date"><?php the_time('Y.m.d'); ?></div>
            <div class="article-excerpt"><?php the_excerpt(); ?></div>
          </div>
        </article>
      <?php endwhile; endif; ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>