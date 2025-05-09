<?php get_header(); ?>

<main>
  <section class="category-archive">
    <h1 class="category-title">
      カテゴリー: <?php single_cat_title(); ?>
    </h1>

    <?php if (have_posts()) : ?>
      <div class="post-list">
        <?php while (have_posts()) : the_post(); ?>
          <article class="post-item">
            <a href="<?php the_permalink(); ?>">
              <?php if (has_post_thumbnail()) : ?>
                <div class="post-thumb">
                  <?php the_post_thumbnail('medium'); ?>
                </div>
              <?php endif; ?>
              <h2 class="post-title"><?php the_title(); ?></h2>
            </a>
            <div class="post-excerpt">
              <?php the_excerpt(); ?>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <div class="pagination">
        <?php the_posts_pagination(); ?>
      </div>
    <?php else : ?>
      <p>このカテゴリーには投稿がありません。</p>
    <?php endif; ?>
  </section>
</main>

<?php get_footer(); ?>
