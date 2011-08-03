<div id="header-yellow">
  <div class="container">
    <h1>Viral Contests</h1>
    <div id="sub-tabs" class="span-24 last">
      <ul>
        <li><a href="<?= site_url('designtourney/projects')?>">Design Contests</a></li>
        <li><a href="<?= site_url('idea-contests/projects')?>">Idea Contests</a></li>
        <li class="current"><a href="<?= site_url('viral-contests/contests') ?>">Viral Contests</a></li>
      </ul>
    </div>
  </div>
</div>
<div class="container prepend-top">
  <table class="span-24">
    <tr>
      <th class="span-12">Contest</th>
      <th class="span-3">Type</th>
      <th class="span-3">Ends in</th>
      <th class="span-3">Prizes</th>
      <th class="span-3 last">Entries</th>
    </tr>
    <? foreach ( $contests as $contest ): ?>
      <? $contestObj->load($contest) ?>
      <tr>
        <td class="span-12"><a href="<?= site_url('viral-contests/contests/brief/'.$contestObj->id) ?>"><?= $contestObj->name ?></a></td>
        <td class="span-3"><?= ucfirst($contestObj->contestType()) ?></td>
        <td class="span-3"><?= $contestObj->timeLeft()->days ?> days <?= $contestObj->timeLeft()->hours ?> hours</td>
        <td class="span-3"><a href="<?= site_url('viral-contests/contests/brief/'.$contestObj->id.'#prizes', true) ?>"><?= money($contestObj->prizeAmount()) ?></a></td>
        <td class="span-3 last"><a href="<?= site_url('viral-contests/contests/entries/'.$contestObj->id) ?>"><?= $contestObj->numberOfVideos('approved') ?></a></td>
      </tr>
    <? endforeach ?>
  </table>
</div>