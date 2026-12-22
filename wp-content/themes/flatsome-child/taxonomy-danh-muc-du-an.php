<?php
/**
 * single duan
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.18.0
 */
get_header();
$term_id = get_queried_object_id();
echo do_shortcode('[ux_banner height="600px" bg="823" bg_size="original" bg_overlay="rgba(17, 31, 39, 0.8)" divider="waves-opacity-3"] [text_box width="50" width__sm="90" scale="110" position_x="0" position_x__sm="5" position_y="15" text_align="left"] <p style="text-align: left;"><span style="font-size: 200%; color: #d9bb73;"><strong>'.single_term_title( '', false ).'</strong></span><br /><strong>KIẾN TẠO GIÁ TRỊ - KHẲNG ĐỊNH UY TÍN - LAN TỎA PHÁT TRIỂN BỀN VỮNG</strong></p> <p style="text-align: left;"><span style="font-size: 95%;">Chúng tôi tự hào đồng hành cùng hàng trăm doanh nghiệp, nhà đầu tư và tổ chức trong & ngoài nước trong các dự án đầu tư, năng lượng, ESG, thương mại, vật liệu và an ninh chuyên nghiệp.</span></p> [button text="HỒ SƠ NĂNG LỰC" color="white" style="outline" radius="8"] [button text="LIÊN HỆ" color="secondary" radius="8" link="https://namthiencorp.com.vn/lien-he/"] [/text_box] [/ux_banner]');
echo do_shortcode('[gap][duan cat="'.$term_id.'" type="row" columns="3" columns__sm="1" phantrang="yes"]');
get_footer(); 
?>
