/**
 * Custom JavaScript for FAQ Accordion Behavior
 * 
 * This file handles the accordion functionality to ensure only one
 * FAQ answer is shown at a time. When a user clicks on a question,
 * all other open answers will automatically close.
 */

(function($) {
    'use strict';
    
    // Wait for the DOM to be fully loaded
    $(document).ready(function() {
        
        // Find all accordion elements on the page
        var accordions = $('.accordion');
        
        if (accordions.length > 0) {
            
            // Loop through each accordion
            accordions.each(function() {
                var accordion = $(this);
                var accordionButtons = accordion.find('.accordion-button');
                
                // Add click event to each accordion button
                accordionButtons.on('click', function() {
                    var clickedButton = $(this);
                    var clickedItem = clickedButton.closest('.accordion-item');
                    var targetCollapse = clickedButton.attr('data-bs-target');
                    
                    // Check if the clicked item is currently collapsed
                    var isCollapsed = clickedButton.hasClass('collapsed');
                    
                    if (isCollapsed) {
                        // If we're opening an item, close all others first
                        accordion.find('.accordion-collapse.show').each(function() {
                            var openCollapse = $(this);
                            
                            // Don't close the one we're trying to open
                            if ('#' + openCollapse.attr('id') !== targetCollapse) {
                                // Use Bootstrap's collapse method to close
                                var bsCollapse = bootstrap.Collapse.getInstance(openCollapse[0]);
                                if (bsCollapse) {
                                    bsCollapse.hide();
                                }
                            }
                        });
                    }
                });

                // Optional: Add keyboard navigation support
                accordionButtons.on('keydown', function(e) {
                    var currentButton = $(this);
                    var allButtons = accordion.find('.accordion-button');
                    var currentIndex = allButtons.index(currentButton);
                    
                    // Arrow Down key
                    if (e.keyCode === 40) {
                        e.preventDefault();
                        var nextIndex = (currentIndex + 1) % allButtons.length;
                        allButtons.eq(nextIndex).focus();
                    }
                    
                    // Arrow Up key
                    if (e.keyCode === 38) {
                        e.preventDefault();
                        var prevIndex = currentIndex === 0 ? allButtons.length - 1 : currentIndex - 1;
                        allButtons.eq(prevIndex).focus();
                    }
                    
                    // Home key - go to first item
                    if (e.keyCode === 36) {
                        e.preventDefault();
                        allButtons.eq(0).focus();
                    }
                    
                    // End key - go to last item
                    if (e.keyCode === 35) {
                        e.preventDefault();
                        allButtons.eq(allButtons.length - 1).focus();
                    }
                });
            });
            
            // Add smooth scroll behavior when accordion opens
            accordions.on('shown.bs.collapse', function(e) {
                var openedItem = $(e.target).closest('.accordion-item');
                
                // Scroll to the opened item with a small delay
                setTimeout(function() {
                    var scrollPosition = openedItem.offset().top - 100;
                    
                    $('html, body').animate({
                        scrollTop: scrollPosition
                    }, 400);
                }, 100);
            });
            
        }
        
        // Add a subtle fade-in animation for accordion items
        $('.accordion-item').each(function(index) {
            var item = $(this);
            
            // Add animation with slight delay based on index
            setTimeout(function() {
                item.css({
                    'opacity': '0',
                    'transform': 'translateY(20px)'
                }).animate({
                    'opacity': '1'
                }, 300);
                
                item.css({
                    'transform': 'translateY(0)',
                    'transition': 'transform 0.3s ease'
                });
            }, index * 50);
        });
        
        // Console log for debugging purposes
        console.log('FAQ Accordion initialized successfully');
    });
    
})(jQuery);