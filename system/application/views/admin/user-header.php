<div class="span-24 header">
	<ul>
		<? if( $page == 'designers' ) $selected = 'selected'; else $selected = ''; ?>
		<li><a href="<?= site_url('admin/designers') ?>" class="<?= $selected ?>">Designers</a></li>
		<? if( $page == 'clients' ) $selected = 'selected'; else $selected = ''; ?>
		<li><a href="<?= site_url('admin/clients') ?>" class="<?= $selected ?>">Clients</a></li>
		<? if( $page == 'affiliates' ) $selected = 'selected'; else $selected = ''; ?>
		<li><a href="<?= site_url('admin/affiliates') ?>" class="<?= $selected ?>">Affiliates</a></li>
	</ul>
</div>