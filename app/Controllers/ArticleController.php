<?php
namespace CamilaOliveira\Controllers;

use CamilaOliveira\Core\Controller;

/** Texto individual do blog (single.php) e de vídeos/sons (single-video.php, single-som.php). */
final class ArticleController extends Controller
{
    public function show(): void
    {
        the_post();
        $isProduct = is_singular('product');
        $product = $isProduct && function_exists('wc_get_product') ? wc_get_product(get_the_ID()) : false;
        $productPrice = '';
        $productShortDescription = '';
        $productSku = '';
        $productCategories = [];
        $productTags = [];
        $productPurchaseForm = '';
        $affiliateUrl = '';
        $affiliateButtonText = '';

        if ($product instanceof \WC_Product) {
            $GLOBALS['product'] = $product;
            $productPrice = $product->get_price_html();
            $productShortDescription = apply_filters('woocommerce_short_description', $product->get_short_description());
            $productSku = (string) $product->get_sku();
            $productCategories = self::productTerms($product->get_id(), 'product_cat');
            $productTags = self::productTerms($product->get_id(), 'product_tag');

            if ($product->is_type('external')) {
                $affiliateUrl = (string) $product->get_product_url();
                $affiliateButtonText = (string) $product->get_button_text();
            } elseif (function_exists('woocommerce_template_single_add_to_cart')) {
                ob_start();
                woocommerce_template_single_add_to_cart();
                $productPurchaseForm = (string) ob_get_clean();
            }
        }

        $this->render('pages/article', [
            'title'     => get_the_title(),
            'date'      => $isProduct ? '' : get_the_date(),
            'dateIso'   => $isProduct ? '' : get_the_date('c'),
            'thumb'     => get_the_post_thumbnail_url(null, 'full') ?: '',
            'content'   => apply_filters('the_content', get_the_content()),
            'physicalEditionUrl' => $isProduct ? (string) get_post_meta(get_the_ID(), '_clo_physical_edition_url', true) : '',
            'ebookEditionUrl' => $isProduct ? (string) get_post_meta(get_the_ID(), '_clo_ebook_affiliate_url', true) : '',
            'isProduct' => $isProduct,
            'productPrice' => $productPrice,
            'productShortDescription' => $productShortDescription,
            'productSku' => $productSku,
            'productCategories' => $productCategories,
            'productTags' => $productTags,
            'productPurchaseForm' => $productPurchaseForm,
            'affiliateUrl' => $affiliateUrl,
            'affiliateButtonText' => $affiliateButtonText,
            'bodyClass' => $isProduct ? 'pg-produto' . ($affiliateUrl ? ' pg-produto--afiliado' : '') : 'pg-texto',
        ]);
    }

    private static function productTerms(int $productId, string $taxonomy): array
    {
        $terms = get_the_terms($productId, $taxonomy);
        if (!$terms || is_wp_error($terms)) {
            return [];
        }

        $links = [];
        foreach ($terms as $term) {
            $url = get_term_link($term);
            if (!is_wp_error($url)) {
                $links[] = ['name' => $term->name, 'url' => $url];
            }
        }
        return $links;
    }
}
