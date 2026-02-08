<aside class="sidebar-right" aria-label="Popular posts">
    <div class="widget">
        <h3 class="widget-title"><?php echo cryptonews_t('popular_posts');?></h3>
        <?php $cl=cryptonews_get_current_language();$pop=new WP_Query(array('posts_per_page'=>5,'orderby'=>'comment_count','order'=>'DESC'));?>
        <?php if($pop->have_posts()):while($pop->have_posts()):$pop->the_post();$tr=cryptonews_get_translated_content(get_the_ID(),$cl);?>
            <a href="<?php the_permalink();?>" class="popular-post">
                <?php if(has_post_thumbnail()):?><img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'thumbnail');?>" class="popular-post-thumb" alt="<?php echo esc_attr($tr['title']);?>"><?php endif;?>
                <div class="popular-post-title"><?php echo esc_html($tr['title']);?></div>
            </a>
        <?php endwhile;wp_reset_postdata();else:?>
            <p class="sidebar-empty"><?php echo esc_html(cryptonews_t('no_popular_posts'));?></p>
        <?php endif;?>
    </div>
</aside>
