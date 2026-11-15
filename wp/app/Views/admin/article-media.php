<?php /** @var array $values */ ?>
<p>
  <label for="_clo_article_ad_code"><strong>Código ou link HTTPS da publicidade</strong></label><br>
  <textarea id="_clo_article_ad_code" name="_clo_article_ad_code" class="large-text" rows="5" placeholder='<iframe src="https://..."></iframe>'><?php echo esc_textarea($values['_clo_article_ad_code']); ?></textarea>
  <span class="description">Use um iframe HTTPS, um link reconhecido pelo WordPress ou o script de afiliados da UOL (conteudo.jsuol.com.br).</span>
</p>
<p>
  <label for="_clo_article_playlist"><strong>Link ou código incorporado da playlist</strong></label><br>
  <textarea id="_clo_article_playlist" name="_clo_article_playlist" class="large-text" rows="5" placeholder="Link do YouTube ou iframe do serviço de streaming"><?php echo esc_textarea($values['_clo_article_playlist']); ?></textarea>
  <span class="description">Links de playlists do YouTube e de serviços compatíveis são incorporados automaticamente; para outros serviços, cole o iframe HTTPS.</span>
</p>
