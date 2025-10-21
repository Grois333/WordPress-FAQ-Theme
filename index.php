<?php
/**
 * Main Index Template
 * This is the fallback template that displays when no specific template is found
 */

get_header(); 
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            
            <?php if (have_posts()) : ?>
                
                <!-- Page Header -->
                <div class="page-header mb-5">
                    <h1 class="display-4"><?php bloginfo('name'); ?></h1>
                    <p class="lead text-muted"><?php bloginfo('description'); ?></p>
                </div>
                
                <!-- Posts Loop -->
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('mb-5 pb-4 border-bottom'); ?>>
                        
                        <!-- Post Title -->
                        <h2 class="mb-3">
                            <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        
                        <!-- Post Meta -->
                        <div class="post-meta text-muted mb-3">
                            <span class="me-3">
                                <i class="bi bi-calendar"></i>
                                <?php echo get_the_date(); ?>
                            </span>
                            <span class="me-3">
                                <i class="bi bi-person"></i>
                                <?php the_author(); ?>
                            </span>
                            <?php if (has_category()) : ?>
                                <span>
                                    <i class="bi bi-folder"></i>
                                    <?php the_category(', '); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Featured Image -->
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail mb-3">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('large', array('class' => 'img-fluid rounded')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Post Excerpt -->
                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <!-- Read More Button -->
                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                            קרא עוד
                        </a>
                        
                    </article>
                    
                <?php endwhile; ?>
                
                <!-- Pagination -->
                <div class="pagination-wrapper mt-5">
                    <?php
                    // WordPress pagination
                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => '← קודם',
                        'next_text' => 'הבא →',
                        'class' => 'pagination justify-content-center'
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                
                <!-- No Posts Found -->
                <div class="no-posts-found text-center py-5">
                    <h2>לא נמצאו פוסטים</h2>
                    <p class="lead">מצטערים, אין תוכן להצגה כרגע.</p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        חזרה לדף הבית
                    </a>
                </div>
                
            <?php endif; ?>
            
        </div>
    </div>
</div>

<?php get_footer(); ?>