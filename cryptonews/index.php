<?php get_header();?>
<main class="site-main" id="main-content">
    <div class="container">
        <div class="content-wrapper">
            <aside class="sidebar-left" aria-label="Latest news">
                <h3><?php echo cryptonews_t('latest_news');?></h3>
                <?php $recent=wp_get_recent_posts(array('numberposts'=>10));$cl=cryptonews_get_current_language();foreach($recent as $r){$tr=cryptonews_get_translated_content($r['ID'],$cl);?>
                <a href="<?php echo get_permalink($r['ID']);?>" class="recent-news-item">
                    <?php if(has_post_thumbnail($r['ID'])):?><img src="<?php echo get_the_post_thumbnail_url($r['ID'],'news-small');?>" class="recent-news-thumb" alt="<?php echo esc_attr($tr['title']);?>"><?php endif;?>
                    <div class="recent-news-title"><?php echo esc_html($tr['title']);?></div>
                    <div class="recent-news-date"><?php echo get_the_date('d.m.Y',$r['ID']);?></div>
                </a>
                <?php }?>
            </aside>
            <div class="main-content">
                <?php if(have_posts()):while(have_posts()):the_post();$tr=cryptonews_get_translated_content(get_the_ID());$reading=cryptonews_get_reading_time(get_the_ID());?>
                <article class="news-card news-card-clickable" onclick="location.href='<?php the_permalink();?>'">
                    <?php if(has_post_thumbnail()):?>
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'news-thumbnail');?>" class="news-card-image" alt="<?php echo esc_attr($tr['title']);?>">
                    <?php endif;?>
                    <div class="news-card-content">
                        <div>
                            <h2 class="news-title"><?php echo esc_html($tr['title']);?></h2>
                            <div class="news-excerpt"><?php echo wp_trim_words($tr['excerpt'],25);?></div>
                        </div>
                        <div class="news-meta">
                            <span><span class="news-meta-icon">📅</span><?php echo cryptonews_get_translated_date(get_the_date('Y-m-d'));?></span>
                            <span class="news-meta-separator">•</span>
                            <span><span class="news-meta-icon">⏱️</span><?php echo esc_html($reading);?> <?php echo cryptonews_t('min_read');?></span>
                            <span class="news-meta-separator">•</span>
                            <span><span class="news-meta-icon">👁️</span><?php echo cryptonews_get_post_views(get_the_ID());?></span>
                            <span class="news-meta-separator">•</span>
                            <span><span class="news-meta-icon">❤️</span><?php echo cryptonews_get_post_likes(get_the_ID());?></span>
                            <span class="news-meta-separator">•</span>
                            <span><span class="news-meta-icon">💬</span><?php comments_number('0','1','%');?></span>
                        </div>
                        <div class="news-card-actions">
                            <a href="<?php the_permalink();?>" class="button-primary"><?php echo esc_html(cryptonews_t('read_more'));?></a>
                        </div>
                    </div>
                </article>
                <?php endwhile;endif;?>
                <?php the_posts_pagination(array('prev_text'=>'← '.cryptonews_t('previous'),'next_text'=>cryptonews_t('next').' →'));?>
            </div>
            <?php get_sidebar();?>
        </div>
    </div>
</main>
<?php get_footer();?>
