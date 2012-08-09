<div class="span-18 contests last align-center">
  <div class="span-18 contests last">
    <hr class="space">
    <div class="span-18 frame grey align-center append-bottom last">
      <hr class="space" />
      <div class="text-padding">
        <h4 class="prepend-top">
          You don't have any
          <? if( $filter_tab == 'hired' ): ?>
          active projects.
          <? elseif( $filter_tab == 'open' ): ?>
          project applications.
          <? else: ?>
          contests entries.
          <? endif ?>
          <br/>The best way to get started is to use the "Find Work" button below. Happy Hunting!
        </h4>
      </div>
      <a class="action large" href="<?= site_url('browse/projects') ?>" title="Browse Projects and Contests">Find Work</a>
      <hr class="space" />
    </div>
  </div>
</div>
