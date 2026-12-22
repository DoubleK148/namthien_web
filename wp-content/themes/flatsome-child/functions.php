<?php
add_action('flatsome_after_header','post_title');
function post_title(){
if ( is_single() && 'post' == get_post_type() ) {
echo do_shortcode('[block id="post"]');
}}
function nhan_ban_bai_viet_kem_field_acf() {

    if (isset($_GET['nhan_ban'])) {

        $post_id = $_GET['nhan_ban'];

        if (!empty($post_id)) {

            $new_post_id = wp_insert_post(wp_slash(array(

                'post_title' => get_the_title($post_id) . ' - Copy',

                'post_type' => get_post_type($post_id),

                'post_content' => get_post_field('post_content', $post_id),

                'post_status' => 'draft',

                'post_author' => get_current_user_id(),

            )));

            if (function_exists('get_fields') && function_exists('update_field')) {

                $fields = get_fields($post_id);

                if (!empty($fields)) {

                    foreach ($fields as $field_key => $field_value) {

                        update_field($field_key, $field_value, $new_post_id);

                    }

                }

            }

            wp_redirect(admin_url('post.php?action=edit&post=' . $new_post_id));

            exit;

        }

    }

}

add_action('admin_init', 'nhan_ban_bai_viet_kem_field_acf');

function kiem_tra_phan_quyen_post_bai($actions, $post) {

    if (current_user_can('edit_posts')) {

        $actions['nhanban'] = '<a href="' . admin_url('admin.php?action=nhan_ban&nhan_ban=' . $post->ID) . '">Duplicate</a>';

    }

    return $actions;

}

add_filter('post_row_actions', 'kiem_tra_phan_quyen_post_bai', 10, 2);

add_filter('page_row_actions', 'kiem_tra_phan_quyen_post_bai', 10, 2);


function flatsome_ux_builder_template_nl( $path ) {
  ob_start();
  include get_template_directory() . '/inc/builder/shortcodes/templates/' . $path;
  return ob_get_clean();
}

function flatsome_ux_builder_thumbnail_nl( $name ) {
  return get_template_directory_uri() . '/inc/builder/shortcodes/thumbnails/' . $name . '.svg';
}

function flatsome_ux_builder_template_thumb_nl( $name ) {
  return get_template_directory_uri() . '/inc/builder/templates/thumbs/' . $name . '.jpg';
}

function flatsome_ux_builder_image_sizes_nl( $sizes = array() ) {
  $image_sizes      = get_intermediate_image_sizes();
  $additional_sizes = wp_get_additional_image_sizes();

  $sizes['original'] = __( 'Original', 'flatsome' );

  foreach ( $image_sizes as $key ) {
    if ( isset( $additional_sizes[ $key ] ) ) {
      $width  = $additional_sizes[ $key ]['width'];
      $height = $additional_sizes[ $key ]['height'];
    } else {
      $width  = get_option( $key . '_size_w' );
      $height = get_option( $key . '_size_h' );
    }

    $name = ucfirst( str_replace( '_', ' ', $key ) );
    $size = join( 'x', array_filter( array( $width, $height ) ) );

    if ( $size != $key ) {
      $name .= " ($size)";
    }

    $sizes[ $key ] = $name;
  }

  if ( is_woocommerce_activated() ) {
    foreach ( array( 'shop_catalog', 'shop_single', 'shop_thumbnail' ) as $key ) {
      if ( array_key_exists( $key, $sizes ) ) {
        unset( $sizes[ $key ] );
      }
    }
  }

  return $sizes;
}
function get_flatsome_repeater_start_nl( $atts ) {
    $atts = wp_parse_args( $atts, array(
        'class'        => '',
        'visibility'   => 'visible',
        'columns'      => '',  
        'columns__sm'  => '',  
        'columns__md'  => '',
		'row_width'  => '',
		
    ) );
    $row_classes      = array();
    $row_classes_full = array();
	
    if ( $atts['class'] ) {
        $row_classes[]      = $atts['class'];
        $row_classes_full[] = $atts['class'];
    }
    if ( $atts['visibility'] ) {
        $row_classes[]      = $atts['visibility'];
        $row_classes_full[] = $atts['visibility'];
    }
	if(!empty($atts['row_width'])){
      if($atts['row_width'] == 'full-width') $row_classes[] = 'row-full-width';
    }
    if ( !empty($atts['columns']) ) {
        $row_classes[] = 'large-columns-' . $atts['columns'];
        if ( empty($atts['columns__md']) && $atts['columns'] > 3 ) {
            $row_classes[] = 'medium-columns-3';
        } else {
            $row_classes[] = 'medium-columns-' . ( !empty($atts['columns__md']) ? $atts['columns__md'] : '3' );
        }

        if ( empty($atts['columns__sm']) && $atts['columns'] > 2 ) {
            $row_classes[] = 'small-columns-2';
        } else {
            $row_classes[] = 'small-columns-' . ( !empty($atts['columns__sm']) ? $atts['columns__sm'] : '1' );
        }
    }
    $row_classes_full = array_unique( $row_classes_full );
    $row_classes      = array_unique( $row_classes );
    $row_classes_full = implode( ' ', $row_classes_full );
    $row_classes      = implode( ' ', $row_classes );
    ?>
    <div class="row <?php echo esc_attr( $row_classes ); ?>">
    <?php
}



add_action( 'ux_builder_setup', function () {
add_ux_builder_shortcode('breadcumpage', array(
        'name' => __('Breadcum page', 'flatsome'), 
        'category' => __('Content', 'flatsome'), 
        'thumbnail' => get_template_directory_uri() . '/inc/builder/shortcodes/thumbnails/ux_video.svg',
        'options' => array(
            'class' => array(
                'type' => 'textfield',
                'heading' => 'Class',
                'value' => '',
            ),  
            'visibility' => array(
                'type' => 'select',
                'heading' => 'Visibility',
                'default' => '',
                'options' => array(
                    '' => 'Visible',
                    'hidden' => 'Hidden',
                    'hide-for-medium' => 'Only for Desktop',
                    'show-for-small' => 'Only for Mobile',
                    'show-for-medium hide-for-small' => 'Only for Tablet',
                    'show-for-medium' => 'Hide for Desktop',
                    'hide-for-small' => 'Hide for Mobile',
                ),
            ),
        ),
    ));			
$duan = array(
'duan_meta' => array(
    'type' => 'group',
    'heading' => __( 'Options' ),
    'options' => array(
    'ids' => array(
        'type' => 'select',
        'heading' => 'Ids',
        'config' => array(
            'multiple' => true,
            'placeholder' => 'Select..',
            'postSelect' => array(
                'post_type' => array('du-an' )
            ),
        )
    ),
	
    'cat' => array(
        'type' => 'select',
        'heading' => 'Category',
        'conditions' => 'ids == ""',
        'config' => array(
		
            'placeholder' => 'Select..',
            'termSelect' => array(
                'post_type' => array('du-an' ),
                'taxonomies' => array('danh-muc-du-an' ),
            ),
        )
    ),
	'type' => array(
              'type' => 'select',
              'heading' => 'Style',
              'default' => 'slider',
              'options' => array(
                  'slider' => 'Slider',
                  'row' => 'row',
              ),            
            ),	
    'number' => array(
        'type' => 'textfield',
        'heading' => 'Total',
        'conditions' => 'ids == ""',
        'default' => '',
    ),

    'offset' => array(
        'type' => 'textfield',
        'heading' => 'Offset',
        'conditions' => 'ids == ""',
        'default' => '',
    ),

    'orderby' => array(
        'type' => 'select',
        'heading' => __( 'Order By' ),
        'default' => 'menu_order',
        'conditions' => 'ids == ""',
        'options' => array(
			'title' => 'Title',
            'name' => 'Name',
            'date' => 'Date',
            'menu_order' => 'Menu Order',
        )
    ),
    'order' => array(
        'type' => 'select',
        'heading' => __( 'Order' ),
        'conditions' => 'ids == ""',
        'default' => 'desc',
        'options' => array(
          'desc' => 'DESC',
          'asc' => 'ASC',
        )
    ),
	'columns' => array(
        'type' => 'slider',
        'heading' => 'Columns',
        'default' => '4',
        'responsive' => true,
        'max' => '8',
        'min' => '1',
    ),
	'phantrang' => array(
  'type'    => 'select',
  'heading' => 'Phân trang',
  'default' => 'no',
  'conditions' => 'type != "slider"',
  'options' => array(
    'no'           => 'No',
    'yes' => 'Yes',
  )
),

'width' => array(
        'type' => 'select',
        'heading' => 'Width',
        'default' => '',
        'options' => array(
            '' => 'Container',
            'full-width' => 'Full Width',
        )
    ),
	'class'         => array(
				'type'    => 'textfield',
				'heading' => 'Class',
				'value'   => '',
			),			
	'visibility'=>array(
	'type' => 'select',
    'heading' => 'Visibility',
    'default' => '',
    'options' => array(
        ''   => 'Visible',
        'hidden'  => 'Hidden',
        'hide-for-medium'  => 'Only for Desktop',
        'show-for-small'   =>  'Only for Mobile',
        'show-for-medium hide-for-small' =>  'Only for Tablet',
        'show-for-medium'   =>  'Hide for Desktop',
        'hide-for-small'   =>  'Hide for Mobile',
    ),
	),
  ),
),
);	
add_ux_builder_shortcode( 'duan', array(
   'name' => __( 'Dự án' ),
   'category' => __( 'Content' ),
   'wrap' => false,
   'thumbnail' => flatsome_ux_builder_thumbnail_nl( 'ux_video' ), 
   'options' => $duan
) );

} );

function duan($atts, $content = null, $tag = '') {
    if (!is_array($atts)) $atts = array();

    $defaults = array(
        'cat' => '',
        'offset' => '',
        'ids' => '',
        'type' => 'slider',
        'order' => 'DESC',
        'orderby' => 'date',
        'number' => '6',
        'page_number' => 1,
        'columns' => '4',
        'columns__sm' => '1',
        'columns__md' => '',
        'phantrang' => 'no',
        'class' => '',
        'visibility' => '',
		'width' => '',
		'post_type'=> 'duan',
    );

    $atts = array_merge($defaults, $atts);
    extract($atts);

    if ($visibility === 'hidden') return;

   
	
    ob_start();
	 $repeater = array(
		'row_width' => $width,
        'class'         => $class,
        'visibility'    => $visibility,
        'columns'       => $columns,
        'columns__md'   => $columns__md,
        'columns__sm'   => $columns__sm,
    );
 $unique_id = 'duan-' . uniqid();
    $paged = isset($_POST['page_number']) ? intval($_POST['page_number']) : $page_number;

    $args = array(
        'post_type' => 'du-an',
        'paged' => $paged,
        'posts_per_page' => intval($number),
        'order' => $order,
        'orderby' => $orderby,
    );

    if (!empty($ids)) {
        $args['post__in'] = array_map('trim', explode(',', $ids));
        $args['orderby'] = 'post__in';
    } elseif (!empty($cat)) {
        $args['tax_query'] = array(array(
            'taxonomy' => 'danh-muc-du-an',
            'field' => 'id',
            'terms' => $cat,
        ));
    }

    $duan_qr = new WP_Query($args);
    

    if ($duan_qr->have_posts()) {
		
	if($type == 'slider'){
	$duan_out = '<div class="nguyenlan-duan row  equalize-box large-columns-'.$columns.' medium-columns-'.$columns__md.' small-columns-'.$columns__sm.' row-small slider row-slider slider-nav-reveal slider-nav-push"  data-flickity-options="{&quot;imagesLoaded&quot;: true, &quot;groupCells&quot;: &quot;100%&quot;, &quot;dragThreshold&quot; : 5, &quot;cellAlign&quot;: &quot;left&quot;,&quot;wrapAround&quot;: true,&quot;prevNextButtons&quot;: true,&quot;percentPosition&quot;: true,&quot;pageDots&quot;: false, &quot;rightToLeft&quot;: false, &quot;autoPlay&quot; : false}" >';	
while ($duan_qr->have_posts()) : $duan_qr->the_post();
        	 $link = get_permalink();
            $image = get_post_thumbnail_id();
			$image_full = wp_get_attachment_image_src($image, 'full');
            $diadiem = get_field('diadiem');		 
    $duan_out .='<div class="col post-item"> <div class="col-inner"> <div class="box has-hover duan  has-hover box-shade dark box-text-bottom"> <div class="box-image"> <div class="image-cover image-zoom" style="padding-top:72%;"> <a href="'. esc_url($link).'" class="plain" aria-label="'. get_the_title().'"> <img width="582" height="392" src="'.$image_full[0].'" class="attachment-original size-original wp-post-image" alt="'. get_the_title().'"> <div class="shade"></div> </a> </div> </div> <div class="box-text text-center"> <div class="box-text-inner"> <div class="tieudedn"><a href="'.esc_url($link).'" class="plain">'.get_the_title().'</a></div> <a href="'. esc_url($link).'" class="button white is-underline is-small" style="border-radius:8px;"> <span>XEM CHI TIẾT</span> </a> </div> </div> </div> </div> </div>';    
 endwhile; 
 $duan_out .='</div>';
 echo do_shortcode($duan_out);	
	}else{	
	echo '<div class="hiendanhsachduan" data-id="' . esc_attr($unique_id) . '" ><div class="nguyenlan-duan duan-container" data-id="' . esc_attr($unique_id) . '" data-atts=\'' . json_encode($atts) . '\'>';
	get_flatsome_repeater_start_nl($repeater);
        while ($duan_qr->have_posts()) : $duan_qr->the_post();
            $link = get_permalink();
            $image = get_post_thumbnail_id();
			$image_full = wp_get_attachment_image_src($image, 'full');
            $diadiem = get_field('diadiem');
            ?>
            <div class="col post-item">				
				<div class="col-inner">						
	<div class="box has-hover duan  has-hover box-shade dark box-text-bottom">

			<div class="box-image">
  						<div class="image-cover image-zoom" style="padding-top:72%;">
						<a href="<?php echo esc_url($link); ?>" class="plain" aria-label="<?php the_title(); ?>.">
						<img width="582" height="392" src="<?php echo $image_full[0]; ?>" class="attachment-original size-original wp-post-image" alt="<?php the_title(); ?>">
						<div class="shade"></div>	
						</a>
  						</div>
				
  					</div> 

		<div class="box-text text-center">
			<div class="box-text-inner">
				
 <div class="tieudedn"><a href="<?php echo esc_url($link); ?>" class="plain"><?php the_title(); ?></a></div>
<a href="<?php echo esc_url($link); ?>" class="button white is-underline is-small" style="border-radius:8px;">
		<span>XEM CHI TIẾT</span>
	</a>

			</div>
		</div>
	</div>
	
		</div>
				
            </div>
            <?php
        endwhile;
		 echo '</div>';
        echo '</div>';
		if($phantrang =='yes'){
        $total_pages = $duan_qr->max_num_pages;
        if ($total_pages > 1) {
		echo '<ul class="duan-pagination page-numbers nav-pagination links text-center">';
		
		for ($i = 1; $i <= $total_pages; $i++) {
			$page = '<a href="#" class="duan-page" data-page="' . $i . '">' . $i . '</a>';
			
			$page = str_replace("page-numbers", "page-number", $page);
			
			if ($i == 1) {
				$page = str_replace('<a class="next page-number', '<a aria-label="' . esc_attr__( 'Next', 'flatsome' ) . '" class="next page-number', $page);
			} elseif ($i == $total_pages) {
				$page = str_replace('<a class="prev page-number', '<a aria-label="' . esc_attr__( 'Previous', 'flatsome' ) . '" class="prev page-number', $page);
			}
			echo "<li>$page</li>";
		}

		echo '</ul>';
		
	}
		}
		 echo '</div>';
    }
	
    wp_reset_postdata();
    
	}

    return ob_get_clean();
}
add_shortcode('duan', 'duan');
function duan_enqueue_scripts() {
    wp_enqueue_script('jquery');
    wp_add_inline_script('jquery', '
        jQuery(document).on("click", ".duan-page", function(e) {
            e.preventDefault();
            var page = jQuery(this).data("page");
			var container_bao = jQuery(this).closest(".hiendanhsachduan");  
			var container = container_bao.find(".duan-container");
            var unique_id = container_bao.data("id");
			console.log(unique_id);
            var atts = container.data("atts");
				console.log(atts);

            atts.page_number = page;
			console.log(atts.page_number);
            jQuery.ajax({
                url: "' . admin_url('admin-ajax.php') . '",
                type: "POST",
                data: {
                    action: "duan_ajax_pagination",
                    atts: atts,
                    page_number: page,
                    unique_id: unique_id
                },
                beforeSend: function() {
                    container.addClass("loading");
                },
                success: function(response) {
                    var newEl = jQuery(response);
                    container_bao.replaceWith(newEl);
                },
                complete: function() {
                    container.removeClass("loading");
                }
            });
        });
    ');
}
add_action('wp_enqueue_scripts', 'duan_enqueue_scripts');

function duan_ajax_pagination_callback() {
    $atts = isset($_POST['atts']) ? $_POST['atts'] : array();
    $unique_id = isset($_POST['unique_id']) ? sanitize_text_field($_POST['unique_id']) : 'duan-' . uniqid();
    $atts_str = '';
    foreach ($atts as $key => $val) {
        $atts_str .= $key . '="' . esc_attr($val) . '" ';
    }
	if (isset($atts['post_type']) && $atts['post_type'] === 'duan') {
	echo do_shortcode('[duan ' . trim($atts_str) . ']');
    }   
    wp_die();
}
add_action('wp_ajax_duan_ajax_pagination', 'duan_ajax_pagination_callback');
add_action('wp_ajax_nopriv_duan_ajax_pagination', 'duan_ajax_pagination_callback');
function them_js(){
	?>
<script>
jQuery(document).ready(function ($) {
   function updateLandaicaClass(flkty) {
        let slides = $(".duannoibat-slider");
        slides.removeClass("daonguoc");
        let selectedSlide = $(".duannoibat-slider.is-selected"); 
        if (selectedSlide.length) {
            let nextSlide = selectedSlide.next().length ? selectedSlide.next() : slides.first();
            nextSlide.addClass("daonguoc");
        }
    }
    function Doi_Flickity_Tai($slider, callback) {
        let checkFlickity = setInterval(function () {
            let flkty = $slider.data("flickity");
            if (flkty) {
                clearInterval(checkFlickity);
                callback(flkty);
            }
        }, 100);
    }
    $(".duannoibat .slider").each(function () {
        let $this = $(this);
        Doi_Flickity_Tai($this, function (flkty) {
            $this.on("change.flickity", function () {
                updateLandaicaClass(flkty);
            });
            updateLandaicaClass(flkty);
        });
    });
	

	
	
	
  });
</script>

<?php
}
add_action('wp_footer','them_js');

add_shortcode('breadcumpage', function ($atts, $content = null, $tag = '' ) {
    extract(shortcode_atts(array(     
        'class' => '',
        'visibility' => '',
    ), $atts));
    if ($visibility === 'hidden') { return; }   
	   ob_start();
	?>
<div class="footer-navigation-bar-wrapper <?php echo $class; echo $visibility; ?>">
<div class="navigation-inner">
    <a href="/" aria-label="home">Trang chủ</a>       
<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M4.81385 9.98339L8.85845 5.98559L4.81505 1.98779L4.18625 2.6166L7.60085 5.98559L4.18625 9.3546L4.81385 9.98339Z" fill="#BABABA"></path>
</svg>
<a href="<?php echo get_permalink(); ?>" aria-label="<?php echo get_the_title(); ?>"><?php echo get_the_title(); ?></a>     
  </div>
</div>
	<?php
 return ob_get_clean();	
});

if ( function_exists( 'pll_register_string' ) ) {

    pll_register_string('project_images', 'HÌNH ẢNH DỰ ÁN', 'Nam Thien Project');
    pll_register_string('project_detail', 'CHI TIẾT DỰ ÁN', 'Nam Thien Project');
    pll_register_string('construction_time', 'Thời gian thi công', 'Nam Thien Project');
    pll_register_string('industry', 'Ngành nghề', 'Nam Thien Project');
    pll_register_string('location', 'Địa điểm', 'Nam Thien Project');
    pll_register_string('other_projects', 'DỰ ÁN KHÁC', 'Nam Thien Project');

}


function namthien_pll_text($atts) {
    $atts = shortcode_atts(array(
        'text' => '',
    ), $atts, 'pll_text');

    if(function_exists('pll__')){
        return pll__($atts['text']);
    }

    return $atts['text'];
}
add_shortcode('pll_text', 'namthien_pll_text');