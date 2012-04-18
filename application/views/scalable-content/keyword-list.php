<? if(!empty($keywords)): ?>
<div id="keywords" class="span-24 prepend-top append-bottom">
  <h2>See Other, Similar &amp; Related Projects:</h2>
  <table>
    <? foreach ($keywords as $index => $word): ?>
      <?= ($index % 3 == 0 ? '<tr>' : '') ?>
        <td>
          <a href="<?= site_url('freelance/related/'.str_replace(' ', '-',str_replace('-', '_', $word->text))) ?>"><?= $word->text ?></a>
        </td>
      <?= ($index % 3 == 2 ? '</tr>' : '') ?>
    <? endforeach ?>
  </table>
</div>
<? endif ?>