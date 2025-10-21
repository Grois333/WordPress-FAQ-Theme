<?php
/**
 * Template Name: FAQ Template
 * 
 * This template displays an accordion-style FAQ section using
 * ACF repeater fields and Bootstrap accordion component.
 */

get_header(); 
?>

<!-- FAQ Page Header -->
<div class="faq-page-header">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>מצא תשובות לשאלות הנפוצות ביותר</p>
    </div>
</div>

<!-- FAQ Content Section -->
<div class="container my-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            
            <?php
            // Check if ACF repeater field has rows
            if (have_rows('faq_items')) :
                
                // Get current page ID for unique accordion IDs
                $page_id = get_the_ID();
                ?>
                
                <!-- Bootstrap Accordion Container -->
                <div class="accordion" id="faqAccordion-<?php echo esc_attr($page_id); ?>">
                    
                    <?php
                    // Counter for accordion items
                    $item_count = 0;
                    
                    // Loop through repeater rows
                    while (have_rows('faq_items')) : the_row();
                        
                        // Get sub field values
                        $question = get_sub_field('question');
                        $answer = get_sub_field('answer');
                        
                        // Skip if question or answer is empty
                        if (empty($question) || empty($answer)) {
                            continue;
                        }
                        
                        // Increment counter
                        $item_count++;
                        
                        // Create unique IDs for accessibility
                        $collapse_id = 'collapse-' . $page_id . '-' . $item_count;
                        $heading_id = 'heading-' . $page_id . '-' . $item_count;
                        
                        // Determine if this is the first item (will be open by default)
                        $is_first = ($item_count === 1);
                        $show_class = $is_first ? 'show' : '';
                        $collapsed_class = $is_first ? '' : 'collapsed';
                        $expanded_attr = $is_first ? 'true' : 'false';
                        ?>
                        
                        <!-- Single FAQ Item -->
                        <div class="accordion-item">
                            
                            <!-- Question Header -->
                            <h2 class="accordion-header" id="<?php echo esc_attr($heading_id); ?>">
                                <button class="accordion-button <?php echo esc_attr($collapsed_class); ?>" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#<?php echo esc_attr($collapse_id); ?>" 
                                        aria-expanded="<?php echo esc_attr($expanded_attr); ?>" 
                                        aria-controls="<?php echo esc_attr($collapse_id); ?>">
                                    <?php echo esc_html($question); ?>
                                </button>
                            </h2>
                            
                            <!-- Answer Body -->
                            <div id="<?php echo esc_attr($collapse_id); ?>" 
                                 class="accordion-collapse collapse <?php echo esc_attr($show_class); ?>" 
                                 aria-labelledby="<?php echo esc_attr($heading_id); ?>" 
                                 data-bs-parent="#faqAccordion-<?php echo esc_attr($page_id); ?>">
                                <div class="accordion-body">
                                    <?php 
                                    // Output answer with proper HTML formatting
                                    echo wp_kses_post($answer); 
                                    ?>
                                </div>
                            </div>
                            
                        </div>
                        
                    <?php endwhile; ?>
                    
                </div>
                
                <?php
            else :
                // No FAQ items found - show message to admin/editor
                if (current_user_can('edit_pages')) :
                    ?>
                    
                    <!-- Admin Message - No FAQ Items -->
                    <div class="no-faq-message">
                        <h3>אין פריטי FAQ להצגה</h3>
                        <p>עדיין לא הוספת שאלות ותשובות לדף זה.</p>
                        <p>
                            <a href="<?php echo esc_url(admin_url('post.php?post=' . get_the_ID() . '&action=edit')); ?>" 
                               class="btn btn-primary">
                                עבור לעריכת הדף
                            </a>
                        </p>
                    </div>
                    
                <?php else : ?>
                    
                    <!-- Public Message - No FAQ Items -->
                    <div class="no-faq-message">
                        <h3>תוכן בבנייה</h3>
                        <p>התוכן של דף זה יתעדכן בקרוב.</p>
                    </div>
                    
                <?php
                endif;
            endif;
            ?>
            
        </div>
    </div>
</div>

<?php get_footer(); ?>