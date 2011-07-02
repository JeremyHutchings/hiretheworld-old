<div class="span-24 header">
	<ul>
		<? if( $page == 'archive' ) $selected = 'selected'; else $selected = ''; ?>
		<li><a href="<?= site_url('admin/archived') ?>" class="<?= $selected ?>">Archived Project</a></li>
		<? if( $page == 'unpaid' ) $selected = 'selected'; else $selected = ''; ?>
		<li><a href="<?= site_url('admin/unpaid') ?>" class="<?= $selected ?>">Unpaid Projects</a></li>
		<? if( $page == 'survey' ) $selected = 'selected'; else $selected = ''; ?>
		<li><a href="<?= site_url('admin/surveys') ?>" class="<?= $selected ?>">Client Feedback</a></li>
	</ul>
</div>
