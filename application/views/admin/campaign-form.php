<div id="edit" class="span-24 prepend-top last">
  <h3><a href="<?= site_url('admin/'.$page) ?>"><?= ucfirst($page) ?></a>&nbsp;&gt;&nbsp;<?= $page_description ?></h3>
  <form id="edit-form" method="post" action="<?= site_url('admin/process/campaign') ?>">
    <?= form_hidden('id',$campaign->id) ?> 
    <?= form_label('Code','code') ?>
    <?= form_input('code',$campaign->code,'class="required campaign_code" maxlength=10') ?> 
    <br />
    <?= form_label('Description','description') ?>
    <?= form_input('description',$campaign->description,'class="required" maxlength=250') ?> 
    <br />
    <?= form_label('Landing Page','landing_page') ?>
    <?= form_input('landing_page',$campaign->landing_page,'maxlength=100') ?> 
    <br />
    <?= form_label('Expiration Date','expiry') ?>
    <?= form_input('expiry',(!$campaign->expiry)?date('Y-m-d',strtotime('+5 years')):$campaign->expiry,'class="dateISO date required"') ?>
    <br />
    <?= form_label('Email Template','email_file') ?>
    <?= form_input('email_file',$campaign->email_file,'maxlength="50"') ?>
    <br />
    <?= form_label('Email Subject','email_subject') ?>
    <?= form_input('email_subject',$campaign->email_subject,'maxlength="250"') ?>
    <br />
    <?= form_label('Email Attachement','email_attachment') ?>
    <?= form_input('email_attachment',$campaign->email_attachment,'maxlength="50"') ?>
    <br />
    <?= form_label('Include Promo Code ID','promo_code_id') ?>
    <?= form_input('promo_code_id',$campaign->promo_code_id) ?>
    <br /><br />
    <a href="#" class="action">Save</a>
  </form>
</div>
