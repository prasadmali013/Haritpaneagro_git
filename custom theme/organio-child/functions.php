<?php

/**
 * Add child styles.
 * 
 * @author CaseThemes
 */
function haritpane_enqueue_styles()
{
    $parent_style = 'organio-style';
    
    wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', array(
        $parent_style
    ));
}
add_action('wp_enqueue_scripts', 'haritpane_enqueue_styles');

function load_font_awesome() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'load_font_awesome');


// Contact Form 7 validation

// Full Name validation (minimum 3 characters)
add_filter('wpcf7_validate_text', 'validate_custom_fullname', 10, 2);
function validate_custom_fullname($result, $tag) {
    if ($tag->name === 'full-name') {
        $name = trim($_POST['full-name']);
        if (strlen($name) < 3) {
            $result->invalidate($tag, "Full Name must be at least 3 characters long.");
        }
    }
    return $result;
}

// Phone number validation (10 digits only)
add_filter('wpcf7_validate_tel', 'validate_custom_phone', 10, 2);
function validate_custom_phone($result, $tag) {
    if ($tag->name === 'your-phone') {
        $phone = trim($_POST['your-phone']);
        if (!preg_match('/^\d{10}$/', $phone)) {
            $result->invalidate($tag, "Enter a valid 10-digit phone number.");
        }
    }
    return $result;
}

// Message validation (minimum 10 characters)
add_filter('wpcf7_validate_textarea', 'validate_custom_message', 10, 2);
function validate_custom_message($result, $tag) {
    if ($tag->name === 'your-message') {
        $message = trim($_POST['your-message']);
        if (strlen($message) < 10) {
            $result->invalidate($tag, "Message must be at least 10 characters long.");
        }
    }
    return $result;
}

// Acceptance Checkbox Validation
add_filter('wpcf7_validate_acceptance', 'validate_custom_terms', 10, 2);
function validate_custom_terms($result, $tag) {
    if ($tag->name === 'terms' && empty($_POST['terms'])) {
        $result->invalidate($tag, "You must accept the Terms and Conditions.");
    }
    return $result;
}

// Email Validation
function custom_email_validation($result, $tag) {
    $tag = new WPCF7_FormTag($tag);
    
    if ($tag->name === 'your-email') {
        $email = isset($_POST['your-email']) ? sanitize_email($_POST['your-email']) : '';
        
        // Strict email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $result->invalidate($tag, "Please enter a valid email address.");
        }
        
        // Check for common misspellings
        $invalid_domains = ['gnail.com', 'ggmail.com', 'gmal.com', 'yaho.com', 'hotnail.com'];
        foreach ($invalid_domains as $domain) {
            if (strpos($email, $domain) !== false) {
                $result->invalidate($tag, "Did you mean 'gmail.com'?");
            }
        }
    }
    
    return $result;
}
add_filter('wpcf7_validate_email', 'custom_email_validation', 10, 2);
add_filter('wpcf7_validate_email*', 'custom_email_validation', 10, 2);


// new validation process 

// Custom Email Validation (Strict Check)
function strict_email_validation($result, $tag) {
    $tag = new WPCF7_FormTag($tag);
    
    if ($tag->name === 'your-email') {
        $email = isset($_POST['your-email']) ? sanitize_email($_POST['your-email']) : '';
        
        // Validate Email Format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $result->invalidate($tag, "Please enter a valid email address.");
        }
        
        // Check for common typos
        $invalid_domains = ['gnail.com', 'gmal.com', 'yaho.com', 'outlok.com'];
        foreach ($invalid_domains as $domain) {
            if (strpos($email, $domain) !== false) {
                $result->invalidate($tag, "Did you mean 'gmail.com'?");
            }
        }
    }
    
    return $result;
}
add_filter('wpcf7_validate_email', 'strict_email_validation', 10, 2);
add_filter('wpcf7_validate_email*', 'strict_email_validation', 10, 2);

// Custom Phone Number Validation (10 Digits Only)
function phone_number_validation($result, $tag) {
    $tag = new WPCF7_FormTag($tag);
    
    if ($tag->name === 'your-phone') {
        $phone = isset($_POST['your-phone']) ? sanitize_text_field($_POST['your-phone']) : '';
        
        // Check if it contains only numbers and is exactly 10 digits
        if (!preg_match('/^\d{10}$/', $phone)) {
            $result->invalidate($tag, "Please enter a valid 10-digit phone number.");
        }
    }
    
    return $result;
}
add_filter('wpcf7_validate_text', 'phone_number_validation', 10, 2);
add_filter('wpcf7_validate_text*', 'phone_number_validation', 10, 2);

// footer issue 

function clear_elementor_cache_daily() {
    if (function_exists('Elementor\Plugin')) {
        \Elementor\Plugin::$instance->files_manager->clear_cache();
    }
}
add_action('wp', 'clear_elementor_cache_daily');


















