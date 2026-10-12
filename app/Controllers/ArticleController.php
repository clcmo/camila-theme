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
        $this->render('pages/article', [
            'title'     => get_the_title(),
            'date'      => $isProduct ? '' : get_the_date(),
            'dateIso'   => $isProduct ? '' : get_the_date('c'),
            'thumb'     => get_the_post_thumbnail_url(null, 'full') ?: '',
            'content'   => apply_filters('the_content', get_the_content()),
            'physicalEditionUrl' => $isProduct ? (string) get_post_meta(get_the_ID(), '_clo_physical_edition_url', true) : '',
            'bodyClass' => 'pg-texto',
        ]);
    }
}
