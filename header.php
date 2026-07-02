<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page">
<div class="gradient-bg"></div>
<div class="cursor-glow" id="cursorGlow"></div>

<header class="header" id="header">
  <div class="container header-inner">
    <a href="<?= home_url() ?>" class="logo">Reali Gomez</a>
    <nav class="nav">
      <a href="<?= home_url() ?>" data-i18n="nav-home">Home</a>
      <a href="<?= home_url('/portfolio/') ?>" data-i18n="nav-portfolio">Results</a>
      <a href="<?= home_url('/contact/') ?>" data-i18n="nav-contact">Contact</a>
      <a href="#" id="langSwitch" style="padding:10px 14px;font-size:11px;font-weight:600;letter-spacing:1px;color:var(--text3)">ES</a>
      <a href="<?= home_url('/#pricing') ?>" class="btn btn-primary" style="padding:10px 24px;font-size:11px" data-i18n="nav-join">Join Now</a>
    </nav>
    <button class="hamburger" id="hamburger" aria-label="Menu"><span></span><span></span><span></span></button>
  </div>
</header>

<nav class="mobile-nav" id="mobileNav">
  <button class="close-nav" id="closeNav">&times;</button>
  <a href="<?= home_url() ?>" data-i18n="nav-home">Home</a>
  <a href="<?= home_url('/portfolio/') ?>" data-i18n="nav-portfolio">Results</a>
  <a href="<?= home_url('/contact/') ?>" data-i18n="nav-contact">Contact</a>
  <a href="#" id="langSwitchMobile" style="color:var(--accent);margin-top:16px;font-size:20px">ES</a>
  <a href="<?= home_url('/#pricing') ?>" class="btn btn-primary" style="margin-top:20px;font-size:13px;padding:14px 36px" data-i18n="nav-join">Join Now</a>
</nav>
<div class="overlay" id="overlay"></div>