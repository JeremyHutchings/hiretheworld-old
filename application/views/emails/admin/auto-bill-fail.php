<?	$ci = &get_instance();
	$invoice = $ci->load->model_temp('invoice', true);
	$systemProject = $ci->load->model_temp('SystemProject', true); ?>

<p>Could not fund the following invoices : </p>
<? foreach($invoices as $invoice_id): ?>
	<?	$invoice->read($invoice_id);
	    $systemProject->read($invoice->project_id);
		$project = $systemProject->project_factory(); ?>
	<p>
    	Invoice ID: <?= $invoice_id ?> Assignment: <a href="<?= site_url('freelance/assignments/view/'.$project->id) ?>"> <?= $project->title ?> </a>
	</p>
<? endforeach ?>