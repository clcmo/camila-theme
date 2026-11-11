<?php /** @var array $values */ ?>
<p>
  <label for="_clo_article_ad_code"><strong>Código ou link HTTPS da publicidade</strong></label><br>
  <textarea id="_clo_article_ad_code" name="_clo_article_ad_code" class="large-text" rows="5" placeholder='<script id="affiliatedScript" language="JavaScript1.1" src="https://conteudo.jsuol.com.br/..."></script>'><?php echo esc_textarea($values['_clo_article_ad_code']); ?></textarea>
  <span class="description">Use um iframe HTTPS, um link reconhecido pelo WordPress ou o script de afiliados da UOL (conteudo.jsuol.com.br).</span>
</p>
