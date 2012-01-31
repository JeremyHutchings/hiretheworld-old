<?
if(!empty($keyword_description_html))
  echo '<div itemprop="description" class = "left" id="body">'.$keyword_description_html.'</div>';
if($edit)
  echo '<div class="left highlight hidden" id="body-edit"></div>';
?>