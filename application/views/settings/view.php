<div id="content" class="container">
<? // SIDEBAR ?>
<div class="span-5">
<? $this->load->view('includes/sidebar'); ?>
</div>

<div class="container" id = "setting">
 <? $this->load->view('settings/header') ?>
 <? $this->load->view('settings/'.$filter_tab) ?>
</div>
</div>