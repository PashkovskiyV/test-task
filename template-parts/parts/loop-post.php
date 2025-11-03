<article class="post-card">
    <?php if (has_post_thumbnail()) : ?>
        <div class="blog-card__thumb">
                <?php the_post_thumbnail('medium'); ?>
            <a href="<?php the_permalink(); ?>"> Read Now
            </a>
        </div>
    <?php endif; ?>

    <div class="blog-card__content">
        <div class="blog-card__category">
            <?php
            $categories = get_the_category();
            if (!empty($categories)) :?>
            <?php foreach ($categories as $category) :?>

                <div class="cat-item"><?php echo esc_html($category->name); ?></div>

            <?php endforeach; ?>
           <?php endif; ?>
        </div>

        <h3 class="blog-card__title">
                <?php the_title(); ?>
        </h3>
    </div>
</article>
