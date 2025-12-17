<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * The template to display product listing as classic grid
 *
 * Copy it to your theme implecode folder to edit the output: your-theme-folder-name/implecode/classic-grid.php
 *
 * @version        1.1.2
 * @package        ecommerce-product-catalog/templates/template-parts/product-listing
 * @author        impleCode
 */
$product               = ic_get_product_object();
$classic_grid_settings = get_classic_grid_settings();
?>
    <div class="archive-listing product-<?php echo $product->ID ?> classic-grid <?php echo product_class( $product->ID ) ?>" style="box-shadow: 0 16px 16px rgba(0,0,0,.16);">
        <a href="<?php echo $product->url() ?>">
            <h3 class="product-name" style="border-bottom: 1px solid #e0ebf3;"><?php echo $product->name() ?></h3>
            <div class="classic-grid-image-wrapper" style="border-bottom: 1px solid #e0ebf3;">
                <div class="pseudo"></div>
                <div class="image"><?php echo $product->listing_image_html() ?></div>
            </div>
            <?php 
            $product_desc = c_list_desc( $product->ID );
            if ( ! empty( $product_desc ) ) {
                echo '<div class="product-description" style="max-height: 4.5em; overflow: hidden; line-height: 1.5em; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; text-overflow: ellipsis; padding: 1.5rem; font-size: 0.7em;">' . esc_html( $product_desc ) . '</div>';            }
            ?>
            <?php echo $product->archive_price_html() ?>
			<?php
			do_action( 'classic_grid_product_listing_element_inside', $product->ID, $classic_grid_settings );
			?>
        </a>
        <a href="<?php echo $product->url() ?>" class="product-details-button" style="background-color: #00457e; color: #fff; padding: 10px 20px; text-decoration: none; display: block; border-radius: 4px; margin-top: 10px; font-size: 14px; text-align: center; transition: background-color 0.3s ease; font-weight: 500;">Details</a>
		<?php
		do_action( 'classic_grid_product_listing_element', $product->ID, $classic_grid_settings );
		?>
    </div>

<?php
