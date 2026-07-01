<form action="<?php echo esc_url(home_url('/'));?>" method="get">
                <div class="row">
                    <div class="single-input float-left input-one">
                        <div>
                            <input type="text" name="s" id="s" placeholder="<?php esc_attr_e('Enter course name', 'edutech');?>">
                            <input type="hidden" name="post_type" value="bunch_services" />
                        </div> 
                    </div> <!-- /.single-input -->
                    
                    <div class="single-input float-left input-two">
                        <div>
                        	<?php $args = array(
											'show_option_all'    => 'All Categories',
											'show_option_none'   => '',
											'option_none_value'  => '-1',
											'orderby'            => 'ID',
											'order'              => 'ASC',
											'show_count'         => 0,
											'hide_empty'         => 1,
											'child_of'           => 0,
											'exclude'            => '',
											'include'            => '',
											'echo'               => 1,
											'selected'           => 0,
											'hierarchical'       => 0,
											'name'               => 'services_category',
											'id'                 => 'services_category',
											'class'              => 'selectpicker',
											'depth'              => 0,
											'tab_index'          => 0,
											'taxonomy'           => 'services_category',
											'hide_if_empty'      => false,
											'value_field'	     => 'slug',
										); ?>
							<?php wp_dropdown_categories( $args ); ?> 
                        </div>
                    </div> <!-- /.single-input -->
    
                    <div class="single-input float-left input-three">
                        <div>
                            <button class="tran3s p-color-bg themehover"><?php esc_html_e('search', 'edutech');?></button>
                        </div>
                    </div> <!-- /.single-input -->
    
                </div>
            </form>