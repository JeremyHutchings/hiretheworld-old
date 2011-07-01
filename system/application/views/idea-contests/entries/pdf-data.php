<? if( isset($logo) ): ?>
<img src="system/application/firmlogos/<?= $logo ?>" />
<? endif ?>
<br /><br />
<hr />
<? $i = 1; ?>
<? foreach($entries as $entry): ?>
<?
	$entry = $object->load($entry);
	$bucket = $entry->project()->thumbsBucket();
	$container = $this->config->item('container_bucket');
	$src = get_link($container,$bucket.'/'.$entry->name());
?>
<span>
<img src="<?= $src ?>" style="width:185px;height:185px;border:1px solid"/>
</span>
<? if($i%3 == 0) echo '<br /><br />'; ?>
<? if($i%9 == 0): ?>
	<? if( isset($logo) ): ?>
		<img src="system/application/firmlogos/<?= $logo ?>" />
	<? else: ?>
		<div style="height:165px">&nbsp;</div>
	<? endif ?>
	<hr />
<? endif ?>
<? $i++; ?>
<? endforeach ?>
