<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Site Header -->
<header class="site-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <!-- Site Branding / Logo -->
                <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
                    <?php bloginfo('name'); ?>
                </a>
                
                <!-- Mobile Menu Toggle Button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <?php
                    // Display WordPress menu if it exists
                    if (has_nav_menu('primary')) {
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'container' => false,
                            'menu_class' => 'navbar-nav me-auto mb-2 mb-lg-0',
                            'fallback_cb' => '__return_false',
                            'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                            'depth' => 2,
                            'walker' => new class extends Walker_Nav_Menu {
                                // Custom walker to add Bootstrap classes to menu items
                                function start_lvl(&$output, $depth = 0, $args = null) {
                                    $indent = str_repeat("\t", $depth);
                                    $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
                                }
                                
                                function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
                                    $indent = ($depth) ? str_repeat("\t", $depth) : '';
                                    $classes = empty($item->classes) ? array() : (array) $item->classes;
                                    $classes[] = 'nav-item';
                                    
                                    if ($args->walker->has_children) {
                                        $classes[] = 'dropdown';
                                    }
                                    
                                    $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
                                    $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
                                    
                                    $output .= $indent . '<li' . $class_names . '>';
                                    
                                    $atts = array();
                                    $atts['href'] = !empty($item->url) ? $item->url : '';
                                    $atts['class'] = 'nav-link';
                                    
                                    if ($args->walker->has_children && $depth === 0) {
                                        $atts['class'] .= ' dropdown-toggle';
                                        $atts['data-bs-toggle'] = 'dropdown';
                                        $atts['role'] = 'button';
                                        $atts['aria-expanded'] = 'false';
                                    }
                                    
                                    $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args);
                                    
                                    $attributes = '';
                                    foreach ($atts as $attr => $value) {
                                        if (!empty($value)) {
                                            $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                                            $attributes .= ' ' . $attr . '="' . $value . '"';
                                        }
                                    }
                                    
                                    $item_output = $args->before;
                                    $item_output .= '<a' . $attributes . '>';
                                    $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
                                    $item_output .= '</a>';
                                    $item_output .= $args->after;
                                    
                                    $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
                                }
                            }
                        ));
                    } else {
                        // Fallback menu if no menu is set
                        echo '<ul class="navbar-nav me-auto mb-2 mb-lg-0">';
                        echo '<li class="nav-item"><a class="nav-link" href="' . esc_url(home_url('/')) . '">דף הבית</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </div>
            </div>
        </nav>
    </div>
</header>

<!-- Main Content Area Starts Here -->
<main id="main-content" class="site-main">