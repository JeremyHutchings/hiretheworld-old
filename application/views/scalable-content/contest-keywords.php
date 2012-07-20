<ul class="tagcloud">
  <? foreach ($keywords as $url => $text): ?>
    <li><a class="taglink" href="<?=site_url('scalable_content/contestPage/'.$url) ?>">
          <?=$text ?> Design
        </a></li>
  <? endforeach ?>
</ul>