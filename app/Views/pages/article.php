<?php /** @var string $title @var string $date @var string $dateIso @var string $thumb @var string $content @var string $physicalEditionUrl */ ?>
<article class="texto-completo">
  <h1 class="titulo-pagina"><?php echo esc_html($title); ?></h1>
  <?php if ($date) : ?><p class="texto-completo__data"><time datetime="<?php echo esc_attr($dateIso); ?>"><?php echo esc_html($date); ?></time></p><?php endif; ?>
  <?php if ($thumb) : ?><figure class="texto-completo__foto"><img src="<?php echo esc_url($thumb); ?>" alt=""></figure><?php endif; ?>
  <?php if ($physicalEditionUrl) : ?><p><a class="botao-contorno" href="<?php echo esc_url($physicalEditionUrl); ?>">Ver edição física</a></p><?php endif; ?>
  <div class="prosa"><?php echo wp_kses_post($content); ?></div>
</article>
