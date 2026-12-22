<?php
/**
 * single duan
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.18.0
 */

get_header();
$thumbnail_id = get_post_thumbnail_id(get_the_ID());
$vitri = get_field('diadiem');
$thoigianthicong = get_field('thoigianthicong');
$nghanhnghe = get_field('tongcongxuat');
$anhduan = get_field('anhduan');
if($anhduan){
$tieudehinhanh = '<div class="tieude48 tieudehinhdas chuhoa">'
    . pll__('HÌNH ẢNH DỰ ÁN') .
'</div>';
}
$vitri_map = '';
if($vitri){
$vitri_map = '<div class="sing-vitri"><span class="mapuoi"><img src="/wp-content/uploads/2025/11/MapPoint.svg"></span> '.$vitri.'</div>';	
	
}
if($thoigianthicong){
    $thoigianthicong = '[col_inner span="4" span__sm="12"] 
        <div class="icon-box featured-box icon-duan-tieu icon-box-left text-left"> 
            <div class="icon-box-img" style="width: 60px"> 
                <div class="icon"> 
                    <div class="icon-inner"> 
                        <img width="256" height="256" src="https://namthiencorp.com.vn/wp-content/uploads/2025/11/clock.png" class="attachment-medium size-medium" alt="" decoding="async" loading="lazy">
                    </div> 
                </div> 
            </div> 
            <div class="icon-box-text last-reset"> 
                <div class="tieude-thoigian">' . pll__('Thời gian thi công') . '</div>
                <div class="textndtc">'.$thoigianthicong.'</div> 		
            </div> 
        </div>
    [/col_inner]';		
}
if($nghanhnghe){
    $nghanhnghe = '[col_inner span="4" span__sm="12"] 
        <div class="icon-box featured-box icon-duan-tieu icon-box-left text-left"> 
            <div class="icon-box-img" style="width: 60px"> 
                <div class="icon"> 
                    <div class="icon-inner"> 
                        <img width="256" height="256" src="https://namthiencorp.com.vn/wp-content/uploads/2025/11/job-description.png" class="attachment-medium size-medium" alt="" decoding="async" loading="lazy">					
                    </div> 
                </div> 
            </div> 
            <div class="icon-box-text last-reset"> 
                <div class="tieude-thoigian">' . pll__('Ngành nghề') . '</div>
                <div class="textndtc">'.$nghanhnghe.'</div> 		
            </div> 
        </div>
    [/col_inner]';		
}
$diadiem = '';
if($vitri){
    $diadiem = '[col_inner span="4" span__sm="12"] 
        <div class="icon-box featured-box icon-duan-tieu icon-box-left text-left"> 
            <div class="icon-box-img" style="width: 60px"> 
                <div class="icon"> 
                    <div class="icon-inner"> 
                        <img width="256" height="256" src="https://namthiencorp.com.vn/wp-content/uploads/2025/11/maps-and-flags.png" class="attachment-medium size-medium" alt="" decoding="async" loading="lazy">					
                    </div> 
                </div> 
            </div> 
            <div class="icon-box-text last-reset"> 
                <div class="tieude-thoigian">' . pll__('Địa điểm') . '</div>
                <div class="textndtc">'.$vitri.'</div> 		
            </div> 
        </div>
    [/col_inner]';		
}
while ( have_posts() ) : the_post();
$mota = get_the_content();
if($mota){
$mota = '<div class="tieude48 chitietdaaaaaa">'
    . pll__('CHI TIẾT DỰ ÁN') .
'</div> [ux_text class="noidudngmota"]'
    . get_the_content() .
'[/ux_text]';
}
endwhile; 
 ?>

<?php do_action( 'flatsome_before_page' ); ?>

<div id="content" role="main" class="content-area">
<?php echo do_shortcode('[ux_banner height="600px"  height__sm="400px"  bg="'.$thumbnail_id.'" bg_size="original"] [/ux_banner]'); ?>	
<?php echo do_shortcode('[row class="thongtinchitietdua"] [col span__sm="12" margin="-6rem 0px 0px 0px" bg_color="rgb(255,255,255)" bg_radius="16" class="thongtinduan-info"] <div class="sing-tenduan">'.get_the_title().'</div> '.$vitri_map.' [divider width="126px" margin="1.38rem" color="rgb(229, 169, 6)"] [row_inner class="thongtintieudi"]'.$thoigianthicong.$nghanhnghe.$diadiem. '[/row_inner] [/col] [/row]'); ?>
<?php echo do_shortcode('[row class="motaduan align-center"] [col span="8" span__sm="12"]'.$mota.$tieudehinhanh.' [/col] [/row]'); ?>
<?php
if($anhduan){ 
$out_slider = '[row style="collapse" width="full-width"] [col span__sm="12"] [ux_slider style="container" slide_width="75%" class="gallryhinhanhs"]';
foreach($anhduan as $anh){
$out_slider .= '[ux_image id="'.$anh.'" image_size="original"]';		
}
$out_slider .= '[/ux_slider] [/col] [/row]';
echo do_shortcode($out_slider);
}  

while ( have_posts() ) : the_post();

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
 endwhile;
$args_lq = array(
    'post_type' => 'du-an',
    'posts_per_page' => 6, 
    'post__not_in' => array(get_the_ID()),
    'orderby' => 'rand',
    'fields' => 'ids',
);

$duan_ids_lq = get_posts($args_lq);
if (!empty($duan_ids_lq)) {
    $ids_str = implode(',', $duan_ids_lq);
    echo do_shortcode('[section padding="5rem" padding__sm="3rem" class="duankhac"] 
        [row] 
            [col span__sm="12"] 
                <div class="tieude48 tieudehinhdas chuhoa text-center duankhacss">' 
                    . pll__('DỰ ÁN KHÁC') . 
                '</div> 
                [duan ids="' . esc_attr($ids_str) . '" type="row" columns="3"] 
            [/col] 
        [/row] 
    [/section]'); 
}

?>
</div>

<?php do_action( 'flatsome_after_page' ); ?>

<?php get_footer(); ?>
