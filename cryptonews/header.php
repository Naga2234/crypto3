<!DOCTYPE html>
<html <?php language_attributes();?>>
<head>
<meta charset="<?php bloginfo('charset');?>">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="theme-color" content="#2563EB">
<?php wp_head();?>
<script>
    var ajaxurl = '<?php echo admin_url('admin-ajax.php');?>';
    var currentLang = '<?php echo cryptonews_get_current_language();?>';
</script>
</head>
<body <?php body_class();?>>
<?php wp_body_open();?>
<a class="skip-link" href="#main-content">Skip to content</a>
<div class="theme-switcher" id="theme-switcher" aria-label="Toggle theme" role="button" tabindex="0"><span class="theme-icon">🌙</span></div>
<header class="site-header" id="site-header">
    <div class="header-top">
        <div class="container">
            <div class="crypto-ticker" aria-live="polite">
                <div class="ticker-item"><span class="ticker-name">BTC</span><span class="ticker-price" id="btc-price">$0.00</span><span class="ticker-change" id="btc-change">0.00%</span></div>
                <div class="ticker-item"><span class="ticker-name">ETH</span><span class="ticker-price" id="eth-price">$0.00</span><span class="ticker-change" id="eth-change">0.00%</span></div>
                <div class="ticker-item"><span class="ticker-name">USDT</span><span class="ticker-price" id="usdt-price">$1.00</span><span class="ticker-change" id="usdt-change">0.00%</span></div>
            </div>
        </div>
    </div>
    <div class="header-main">
        <div class="container">
            <div class="header-content">
                <a href="<?php echo home_url();?>" class="site-logo" aria-label="<?php bloginfo('name');?> home"><?php bloginfo('name');?></a>
                <nav class="main-navigation" aria-label="Primary">
                    <ul>
                        <li><a href="<?php echo home_url();?>" class="<?php echo is_front_page()?'active':'';?>"><span class="nav-icon">🏠</span><?php echo cryptonews_t('home');?></a></li>
                        <li><a href="<?php echo home_url('/category/news/');?>"><span class="nav-icon">📰</span><?php echo cryptonews_t('news');?></a></li>
                        <li><a href="<?php echo home_url('/popular/');?>"><span class="nav-icon">🔥</span><?php echo cryptonews_t('popular');?></a></li>
                        <li><a href="<?php echo home_url('/categories/');?>"><span class="nav-icon">📁</span><?php echo cryptonews_t('categories');?></a></li>
                    </ul>
                </nav>
                <div class="search-container">
                    <form class="search-form" id="search-form" role="search" method="get" action="<?php echo home_url('/');?>">
                        <span class="search-icon">🔍</span>
                        <input type="text" class="search-input" id="search-input" name="s" placeholder="<?php echo cryptonews_t('search_placeholder');?>" autocomplete="off" aria-label="<?php echo cryptonews_t('search');?>" />
                        <button type="submit" class="search-submit"><?php echo cryptonews_t('search');?></button>
                    </form>
                    <div class="search-results-dropdown" id="search-results" role="listbox"></div>
                </div>
                <div class="language-switcher" aria-label="Language selector">
                    <?php $langs=cryptonews_get_languages();$cl=cryptonews_get_current_language();$cur=$langs[$cl];?>
                    <div class="language-current" role="button" tabindex="0"><span class="language-flag"><?php echo $cur['flag'];?></span><span><?php echo $cur['name'];?></span><span>▼</span></div>
                    <div class="language-dropdown" role="menu">
                        <?php foreach($langs as $code=>$lang):?>
                            <a href="javascript:void(0);" class="language-option <?php echo($code==$cl)?'active':'';?>" data-lang="<?php echo $code;?>" role="menuitem">
                                <span class="language-flag"><?php echo $lang['flag'];?></span><span><?php echo $lang['name'];?></span>
                            </a>
                        <?php endforeach;?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="quick-nav">
        <div class="container">
            <div class="quick-nav-container">
                <a href="<?php echo home_url();?>" class="quick-nav-item"><?php echo cryptonews_t('latest_news');?></a>
                <a href="<?php echo home_url('/trending/');?>" class="quick-nav-item"><?php echo cryptonews_t('trending');?></a>
                <a href="<?php echo home_url('/bitcoin/');?>" class="quick-nav-item">₿ Bitcoin</a>
                <a href="<?php echo home_url('/ethereum/');?>" class="quick-nav-item">Ξ Ethereum</a>
                <a href="<?php echo home_url('/altcoins/');?>" class="quick-nav-item">🪙 Altcoins</a>
            </div>
        </div>
    </div>
</header>
<?php if(!is_front_page())cryptonews_breadcrumbs();?>
