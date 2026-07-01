<!--Blog Post-->
<div class="single-post wow fadeInUp col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class=" edu-post-item">
		<?php if(has_post_thumbnail()):?>
        <div class="img-holder">
            <?php the_post_thumbnail('full');?>
            <a href="<?php echo esc_url(get_permalink(get_the_id()));?>" class="tran4s"></a>
        </div>
        <?php endif;?>
        <ul class="post-info">
            <li><a href="<?php echo esc_url(get_permalink(get_the_id()));?>"><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo get_the_date('M d, Y');?></a></li>
            <li><i class="fa fa-tags" aria-hidden="true"></i> <?php the_category('', ', ', '');?></li>
            <li><a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ) ); ?>"><i class="fa fa-user" aria-hidden="true"></i> <?php the_author();?></a></li>
            <li><i class="fa fa-comments" aria-hidden="true"></i> <?php comments_number( '0', '1', '%' ); ?></li>
        </ul>
        <div class="text-wrapper">
            <div class="text tran4s">
                <a href="<?php echo esc_url(get_permalink(get_the_id()));?>"><?php the_title();?> </a>
                <?php the_excerpt();?>
            </div> <!-- /.text -->
        </div> <!-- /.text-wrapper -->
    </div>
</div>