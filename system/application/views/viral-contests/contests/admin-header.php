<div class="span-24 listFilter">
  <div class="span-3 append-1">
    <a href="<?= HTW.'viral-contests/contests/approve-videos/'.$contest->id ?>" <?= ( $page == 'approve-videos' )? 'class="current"' : '' ?>>Video Queue</a>
    <? if( $contest->numberOfVideos() > 0 ): ?>
      <span class="remaining-count video-queue">
        <?= $contest->numberOfVideos() ?>
      </span>
    <? endif ?>
  </div>
  <div class="span-3 append-1">							
    <a href="<?= HTW.'viral-contests/contests/approve-pitches/'.$contest->id ?>" <?= ( $page == 'approve-pitches' )? 'class="current"' : '' ?>>Pitch Queue</a>
    <? if( $contest->numberOfPitches() > 0 ): ?>
      <span class="remaining-count pitch-queue">
        <?= $contest->numberOfPitches() ?>
      </span>
    <? endif ?>
  </div>
  <div class="span-4">
		<a href="<?= HTW.'viral-contests/contests/client-analytics/'.$contest->id ?>" <?= ( $page == 'client-analytics' )? 'class="current"' : '' ?>>Contest Analytics</a>
  </div>
</div>
