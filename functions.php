<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('reali-elite', get_stylesheet_uri(), [], '2.0.0');
    wp_enqueue_script('reali-elite', get_template_directory_uri() . '/assets/js/main.js', [], '2.0.0', true);
    wp_localize_script('reali-elite', 'rgStrings', [
        'sending'     => __('Sending...', 'reali-elite'),
        'sent'        => __('Message sent!', 'reali-elite'),
        'error'       => __('Error', 'reali-elite'),
        'subscribed'  => __('Subscribed!', 'reali-elite'),
        'bookingSent' => __('Confirmed!', 'reali-elite'),
    ]);
    wp_localize_script('reali-elite', 'rgAjax', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('rg_nonce'),
    ]);
});

add_action('init', function () {
    register_setting('rg_strings', 'rg_strings');
    $pages = ['privacy' => 'Privacy Policy', 'terms' => 'Terms of Service'];
    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_title' => $title, 'post_name' => $slug, 'post_status' => 'publish', 'post_type' => 'page', 'post_content' => "<h1>$title</h1><p>Content pending.</p>"]);
        }
    }
});

add_action('after_switch_theme', function () {
    $home = get_page_by_path('home');
    $id = $home ? $home->ID : wp_insert_post(['post_title' => 'Home', 'post_name' => 'home', 'post_status' => 'publish', 'post_type' => 'page']);
    update_option('page_on_front', $id);
    update_option('show_on_front', 'page');
    flush_rewrite_rules();
});

// ─── AJAX ───
foreach (['rg_send_contact', 'rg_send_booking', 'rg_subscribe'] as $act) {
    add_action("wp_ajax_$act", 'rg_handle_' . str_replace('rg_', '', $act));
    add_action("wp_ajax_nopriv_$act", 'rg_handle_' . str_replace('rg_', '', $act));
}

function rg_handle_send_contact() {
    check_ajax_referer('rg_nonce', '_ajax_nonce');
    $n = sanitize_text_field($_POST['name'] ?? '');
    $e = sanitize_email($_POST['email'] ?? '');
    $m = sanitize_textarea_field($_POST['message'] ?? '');
    if (!$n || !$e || !$m) wp_send_json_error('Fill all fields.');
    wp_mail('coach@realigomezfitness.com', "New Contact from $n", "Name: $n\nEmail: $e\n\nMessage:\n$m", ['From: Reali Gomez <coach@realigomezfitness.com>', "Reply-To: $e"]);
    wp_send_json_success('Message sent!');
}

function rg_handle_send_booking() {
    check_ajax_referer('rg_nonce', '_ajax_nonce');
    $d = sanitize_text_field($_POST['date'] ?? '');
    $t = sanitize_text_field($_POST['time'] ?? '');
    $n = sanitize_text_field($_POST['name'] ?? '');
    $e = sanitize_email($_POST['email'] ?? '');
    if (!$d || !$n || !$e) wp_send_json_error('Fill all fields.');
    wp_mail('coach@realigomezfitness.com', "New Booking from $n", "Name: $n\nEmail: $e\nDate: $d\nTime: $t", ['From: Reali Gomez <coach@realigomezfitness.com>', "Reply-To: $e"]);
    wp_send_json_success('Booking confirmed!');
}

function rg_handle_subscribe() {
    check_ajax_referer('rg_nonce', '_ajax_nonce');
    $e = sanitize_email($_POST['email'] ?? '');
    if (!$e) wp_send_json_error('Enter email.');
    wp_mail('coach@realigomezfitness.com', 'New Subscriber', "Email: $e", ['From: Reali Gomez <coach@realigomezfitness.com>']);
    wp_send_json_success('Subscribed!');
}

add_action('phpmailer_init', function ($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host = 'smtp.hostinger.com';
    $phpmailer->Port = 465;
    $phpmailer->SMTPSecure = 'ssl';
    $phpmailer->SMTPAuth = true;
    $phpmailer->Username = 'coach@realigomezfitness.com';
    $phpmailer->Password = '@Dewin786@';
    $phpmailer->From = 'coach@realigomezfitness.com';
    $phpmailer->FromName = 'Reali Gomez';
});
