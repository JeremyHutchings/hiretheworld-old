<? if(!empty($keywords)): ?>
<div id="keywords" class="span-24 prepend-top">
  <h2>See related projects:</h2>
  <ul class="tagcloud">
    <? foreach ($keywords as $index => $word): ?>
      <li><a class="taglink" href="<?= site_url('freelance/related/'.str_replace(' ', '-',str_replace('-', '_', $word->text))) ?>"><?= $word->text ?></a></li>
    <? endforeach ?>
  </ul>
</div>
<? endif ?>