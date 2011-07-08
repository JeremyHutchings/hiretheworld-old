<div class="span-24 last">
  <h4 class="alt">Winning Design Contests</h4>
</div>
<? if( count($entries) > 0 ): ?>
  <div class="span-24 prepend-top last">
    <? foreach( $entries as $entry ): $entry = $entryObject->load($entry) ?>
      <div class="span-5">
        <? $link = get_link( $this->config->item('container_bucket'),$entry->project()->thumbsBucket().'/'.$entry->name() ); ?>
        <img src="<?= $link ?>" alt="winning entry for <?= $entry->project()->_html->name ?>" class="entry" />
        <div class="tooltip tooltip-image">
          <img src="<?= $link ?>" alt="winning entry for <?= $entry->project()->_html->name ?>" />
          <br />
          Winning entry for design contest <a href="<?= HTW.'designtourney/project/'.url_title($entry->project()->_html->name).'/entries/'.$entry->project()->id.'/' ?>" title="view all entries"><?= $entry->project()->_html->name ?></a>
        </div>
      </div> 
    <? endforeach ?>
  </div>
<? else: ?>
  <div class="span-24 prepend-top last">
    <strong><?= $user->_html->displayName() ?> does not have any entries in their portfolio</strong>
  </div>
<? endif ?>
