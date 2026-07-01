<button class="search tran3s dropdown-toggle" id="searchDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-search" aria-hidden="true"></i></button>
<form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="p_color_bg dropdown-menu" aria-labelledby="searchDropdown">
    <input type="text" name="s" placeholder="<?php esc_attr_e('Search....', 'edutech');?>">
    <button class="p-color-bg"><i class="fa fa-search" aria-hidden="true"></i></button>
</form>