<?php /** @var string $title @var string $date @var string $dateIso @var string $thumb @var string $content @var string $physicalEditionUrl @var string $ebookEditionUrl @var bool $isProduct @var string $productPrice @var string $productSku @var array $productCategories @var array $productTags @var string $productPurchaseForm @var string $affiliateUrl @var string $affiliateButtonText */ ?>
<article class="texto-completo<?php echo $isProduct ? ' texto-completo--produto' : ''; ?>">
  <h1 class="titulo-pagina"><?php echo esc_html($title); ?></h1>
  <?php if ($isProduct && $productPrice) : ?><p class="produto__preco"><?php echo wp_kses_post($productPrice); ?></p><?php endif; ?>
  <?php if ($date) : ?><p class="texto-completo__data"><time datetime="<?php echo esc_attr($dateIso); ?>"><?php echo esc_html($date); ?></time></p><?php endif; ?>
  <?php if ($thumb) : ?><figure class="texto-completo__foto"><img src="<?php echo esc_url($thumb); ?>" alt=""></figure><?php endif; ?>
  <?php if ($physicalEditionUrl) : ?><p class="produto__alternativa"><a class="produto__pill" href="<?php echo esc_url($physicalEditionUrl); ?>" target="_blank" rel="nofollow sponsored noopener">Comprar edição física</a></p><?php endif; ?>
  <div class="prosa"><?php echo wp_kses_post($content); ?></div>
  <?php if ($isProduct && ($productSku || $productCategories || $productTags)) : ?>
    <div class="produto__detalhes" aria-label="Detalhes do produto">
      <?php if ($productCategories) : ?><div class="produto__grupo"><span class="produto__rotulo">Categorias</span><?php foreach ($productCategories as $category) : ?><a class="produto__pill" href="<?php echo esc_url($category['url']); ?>"><?php echo esc_html($category['name']); ?></a><?php endforeach; ?></div><?php endif; ?>
      <?php if ($productTags) : ?><div class="produto__grupo"><span class="produto__rotulo">Tags</span><?php foreach ($productTags as $tag) : ?><a class="produto__pill" href="<?php echo esc_url($tag['url']); ?>"><?php echo esc_html($tag['name']); ?></a><?php endforeach; ?></div><?php endif; ?>
      <?php if ($productSku) : ?><div class="produto__grupo"><span class="produto__rotulo">SKU</span><span class="produto__pill produto__pill--sku"><?php echo esc_html($productSku); ?></span></div><?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if ($isProduct && ($affiliateUrl || $productPurchaseForm)) : ?>
    <div class="produto__compra" aria-label="Comprar produto">
      <?php if ($affiliateUrl) : ?><a class="produto__cta" href="<?php echo esc_url($affiliateUrl); ?>" target="_blank" rel="nofollow sponsored noopener"><?php echo esc_html($affiliateButtonText ?: 'Comprar'); ?></a>
      <?php else : ?><?php echo $productPurchaseForm; ?><?php endif; ?>
    </div>
  <?php endif; ?>
  <?php if ($isProduct && $ebookEditionUrl) : ?><p class="produto__alternativa"><a class="produto__pill" href="<?php echo esc_url($ebookEditionUrl); ?>" target="_blank" rel="nofollow sponsored noopener">Comprar e-book</a></p><?php endif; ?>
</article>
