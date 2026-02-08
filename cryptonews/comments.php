<?php if(post_password_required())return;?>
<div class="comments-area" id="comments">
    <?php if(have_comments()):?>
        <h3 class="comments-title"><?php echo get_comments_number().' '.cryptonews_t('comments');?></h3>
        <ul class="comment-list"><?php wp_list_comments(array('style'=>'ul','avatar_size'=>0));?></ul>
    <?php else:?>
        <p class="comments-empty"><?php echo esc_html(cryptonews_t('be_first'));?></p>
    <?php endif;?>
    <?php comment_form(array('title_reply'=>cryptonews_t('your_comment'),'label_submit'=>cryptonews_t('submit'),'comment_field'=>'<p class="comment-form-comment"><label for="comment">'.cryptonews_t('your_comment').'</label><textarea id="comment" name="comment" rows="6" required></textarea></p>'));?>
</div>
