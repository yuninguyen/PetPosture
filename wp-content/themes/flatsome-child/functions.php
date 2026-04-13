<?php
// Add custom Theme Functions here

/**
 * Loại bỏ phần tử cuối cùng (ví dụ: 'Trang 2') khỏi Breadcrumb của Yoast
 * khi đang ở các trang *phân loại* (taxonomy) đã phân trang.
 * Sẽ không ảnh hưởng đến trang Shop chính.
 */
function customize_yoast_breadcrumb_links( $links ) {

    // Chỉ chạy code này nếu là trang lưu trữ PHÂN LOẠI (như danh mục, thẻ...) VÀ đang phân trang
    if ( is_tax() && is_paged() ) {
        // Loại bỏ phần tử cuối cùng (chính là 'Trang X')
        array_pop( $links );
    }

    return $links;
}

add_filter( 'wpseo_breadcrumb_links', 'customize_yoast_breadcrumb_links' );

// Tắt redirect category chỉ có 1 sản phẩm
add_filter('woocommerce_category_redirect_single_product', '__return_false');



// Tách REVIEWS - SINGLE PRODUCT PAGE
add_filter( 'woocommerce_product_tabs', 'woo_remove_product_tabs', 98 );
function woo_remove_product_tabs( $tabs ) {
unset( $tabs['reviews'] ); // Bỏ tab đánh giá
return $tabs;
}


// Khởi tạo shortcode để tách tab reviews thành một tab riêng trong theme Flatsome
/**
 * Shortcode Review by <a href="https://liemmkt.com/">Liemmkt</a>.com
 */
function liemmkt_reviews_shortcode() {
    ob_start();
    global $product;

    if ( ! $product ) {
        return;
    }

    $args = array(
        'post_id' => $product->get_id(),
    );

    $comments = get_comments( $args );

    if ( $comments ) :
    ?>

        <div id="reviews">
            <div id="comments">
                <ol class="commentlist">
                    <?php
                    wp_list_comments( apply_filters( 'woocommerce_product_review_list_args', array( 'callback' => 'woocommerce_comments' ) ), $comments );
                    ?>
                </ol>
            </div>

            <?php
            if ( get_comment_pages_count( $comments ) > 1 && get_option( 'page_comments' ) ) :
                echo '<nav class="woocommerce-pagination">';
                paginate_comments_links(
                    array(
                        'prev_text' => '←',
                        'next_text' => '→',
                        'type'      => 'list',
                    )
                );
                echo '</nav>';
            endif;
            ?>
        </div>

    <?php
    else :
        echo '<p class="woocommerce-noreviews">' . esc_html__( 'There are no reviews yet.', 'woocommerce' ) . '</p>';
    endif;

    $req = get_option( 'require_name_email' );
    $aria_req = ( $req ? " aria-required='true'" : '' );

    ?>

    <div class="col large-12">
        <div id="review_form_wrapper">
            <div id="review_form">
                <?php
                $commenter = wp_get_current_commenter();
                $comment_form = array(
                    /* translators: %s is product title */
                    'title_reply'          => have_comments() ? esc_html__( 'Add a review', 'woocommerce' ) : sprintf( esc_html__( 'Be the first to review “%s”', 'woocommerce' ), get_the_title() ),
                    'title_reply_to'       => esc_html__( 'Leave a Reply to %s', 'woocommerce' ),
                    'title_reply_before'   => '<span id="reply-title" class="comment-reply-title">',
                    'title_reply_after'    => '</span>',
                    'fields'               => array(
                        'author' => '<p class="comment-form-author">' . '<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" size="30"' . $aria_req . ' placeholder="' . esc_attr__( 'Name *', 'woocommerce' ) . '" /></p>',
                        'email'  => '<p class="comment-form-email">' . '<input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" size="30"' . $aria_req . ' placeholder="' . esc_attr__( 'Email *', 'woocommerce' ) . '" /></p>',
                    ),

                    'label_submit'         => esc_html__( 'Submit', 'woocommerce' ),
                    'logged_in_as'         => '',
                    'comment_field'        => '',
                );

                $account_page_url = wc_get_page_permalink( 'myaccount' );
                if ( $account_page_url ) {
                    /* translators: %s opening and closing link tags respectively */
                    $comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf( esc_html__( 'You must be %1$slogged in%2$s to post a review.', 'woocommerce' ), '<a href="' . esc_url( $account_page_url ) . '">', '</a>' ) . '</p>';
                }

                if ( get_option( 'woocommerce_enable_review_rating' ) === 'yes' && wc_review_ratings_enabled() ) {
                    $comment_form['comment_field'] = '<div class="comment-form-rating"><label for="rating">' . esc_html__( 'Your rating', 'woocommerce' ) . '</label><select name="rating" id="rating" required>
                                <option value="5">' . esc_html__( 'Perfect', 'woocommerce' ) . '</option>
                                <option value="4">' . esc_html__( 'Good', 'woocommerce' ) . '</option>
                                <option value="3">' . esc_html__( 'Average', 'woocommerce' ) . '</option>
                                <option value="2">' . esc_html__( 'Not that bad', 'woocommerce' ) . '</option>
                                <option value="1">' . esc_html__( 'Very poor', 'woocommerce' ) . '</option>
                            </select></div>';
                }
                $comment_form['comment_field'] .= '<p class="comment-form-comment"><textarea id="comment" name="comment" placeholder="' . esc_attr__( 'Your review *', 'woocommerce' ) . '" cols="45" rows="8" required></textarea></p>';
                comment_form( apply_filters( 'woocommerce_product_review_comment_form_args', $comment_form ) );
                ?>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode( 'liemmkt_reviews', 'liemmkt_reviews_shortcode' );

// ORDER COMPLETE PAGE 2 COLUMN
// 1. Ẩn các thành phần mặc định
remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );
remove_action( 'woocommerce_thankyou', 'woocommerce_customer_details', 20 );

add_action( 'woocommerce_thankyou', 'petposture_final_luxury_thankyou', 10 );
function petposture_final_luxury_thankyou( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order ) return;

    // Ép ẩn hàng mặc định của Flatsome
    echo '<style>.woocommerce-order > .row, .woocommerce-order > p { display: none !important; }</style>';
    
    echo '<div class="pp-quiet-luxury-wrapper">';
    
    // --- PHẦN 1: HERO SECTION ---
    echo '<div class="pp-hero-luxury">';
        echo '<div class="pp-icon-circle">✓</div>'; // Icon ✓ trong vòng tròn mảnh
        echo '<h1>Thank you, ' . $order->get_billing_first_name() . '!</h1>';
        echo '<p>Your order <strong>#' . $order_id . '</strong> has been placed successfully.</p>';
    echo '</div>';

    // --- PHẦN 2: GRID LAYOUT (7-5) ---
    echo '<div class="pp-luxury-grid">';
        
        // CỘT TRÁI (COL-7)
        echo '<div class="pp-card-left">';
            // Box 1: Xác nhận đơn hàng
            echo '<div class="pp-card-box pp-confirm-box">';
                echo '<h3 class="pp-card-label">Your order is confirmed</h3>';
                echo '<p>You\'ll receive a confirmation email soon.</p>';
            echo '</div>';

            // Box 2: Thông tin đơn hàng & Khách hàng
            echo '<div class="pp-card-box pp-summary-box">';
                echo '<h3 class="pp-card-label">Order received</h3>';
                echo '<div class="pp-summary-row"><span>Order number</span> <strong>' . $order->get_order_number() . '</strong></div>';
                echo '<div class="pp-summary-row"><span>Date</span> <strong>' . wc_format_datetime( $order->get_date_created() ) . '</strong></div>';
                echo '<div class="pp-summary-row"><span>Payment method</span> <strong>' . $order->get_payment_method_title() . '</strong></div>';
                
                echo '<div class="pp-luxury-line"></div>';

                echo '<h3 class="pp-card-label">Customer details</h3>';
                echo '<div class="pp-email-block">';
                    echo '<strong>Email</strong>';
                    echo '<span>' . $order->get_billing_email() . '</span>';
                echo '</div>';
                
                echo '<div class="pp-luxury-line"></div>';

                echo '<div class="pp-address-container">';
                    echo '<div class="pp-addr-item"><h5>Billing address</h5>' . $order->get_formatted_billing_address() . '</div>';
                    if($order->get_formatted_shipping_address()) {
                        echo '<div class="pp-addr-item"><h5>Shipping address</h5>' . $order->get_formatted_shipping_address() . '</div>';
                    }
                echo '</div>';
            echo '</div>';
        echo '</div>';

        // CỘT PHẢI (COL-5): ORDER DETAILS
        echo '<div class="pp-card-right">';
            echo '<div class="pp-card-box">';
                echo '<h3 class="pp-card-label">Order details</h3>';
                echo '<table class="pp-luxury-table">';
                    // Sản phẩm
                    foreach ( $order->get_items() as $item_id => $item ) {
                        echo '<tr>';
                            echo '<td class="pp-prod-name">' . $item->get_name() . ' × ' . $item->get_quantity() . '</td>';
                            echo '<td class="pp-amount-right">' . $order->get_formatted_line_subtotal( $item ) . '</td>';
                        echo '</tr>';
                    }
                    // Tóm tắt giá tiền
                    foreach ( $order->get_order_item_totals() as $key => $total ) {
                        if ( $key === 'order_total' || $key === 'payment_method' ) continue;

                        $label = str_replace(':', '', $total['label']);
                        $label = ($key === 'tax') ? 'Estimated taxes' : ucfirst(strtolower($label));

                        $value = $total['value'];
                        if ( $key === 'shipping' ) {
                            $value = preg_replace('/<small.*<\/small>/i', '', $value);
                            $value = preg_replace('/ via.*/i', '', $value);
                        }

                        echo '<tr class="pp-sub-item">';
                            echo '<th>' . $label . '</th>';
                            echo '<td class="pp-amount-right">' . $value . '</td>';
                        echo '</tr>';
                    }
                    // Dòng Total
                    echo '<tr class="pp-total-highlight">';
                        echo '<th>Total</th>';
                        echo '<td class="pp-amount-right">' . $order->get_formatted_order_total() . '</td>';
                    echo '</tr>';
                echo '</table>';
            echo '</div>';
        echo '</div>';

    echo '</div>'; // Đóng grid
    echo '</div>'; // Đóng wrapper
}

// Xóa margin right 30px của Logo 
/* PETPOSTURE: SUPREME DESKTOP LOGO FIX */
add_action('wp_head', function() {
    ?>
    <style id="petposture-nuclear-fix">
        /* Chỉ áp dụng cho màn hình Desktop (từ 1025px trở lên) */
        @media (min-width: 851px) {
            /* Dùng selector cực dài để thắng mọi tệp CSS của Flatsome */
            html body #wrapper #header .header-main .flex-row .flex-col#logo.logo {
                margin-right: 0px !important;
                padding-right: 0px !important;
                margin-left: 0px !important;
            }
        }
    </style>
    <?php
}, 9999);

?>