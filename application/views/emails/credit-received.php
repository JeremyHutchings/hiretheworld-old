<h3>Credit Transfer Received</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>

<? if( $invoice->isAction('subsystem_fr') and $invoice->isAction('rel_employer') and $invoice->isAction('fr_payment') ) : ?>
  <p>
    You just received a payment of <?= money( $invoice->amt_freelancer ) ?> 
    <? if ( $invoice->user_id != null ) : ?>
      <? $this->load->model('systemproject', 'systemproject', true);
         $this->load->model('job', 'job', true);
         $this->systemproject->read($invoice->project_id);
         $this->job->read($this->systemproject->project_job_id);
      ?>      
      <? $source = $this->load->model_temp('htw_user', true); $source->read($invoice->user_id); ?>
      from <?= $source->_html->displayName() ?> for "<?= $this->job->_html->title ?>".
    <? endif ?>
  </p>
<? else if ( $invoice->isAction('subsystem_dc') and $invoice->isAction('flag_final_released') ) : ?>
  <? $this->load->model('systemproject', 'systemproject', true);
     $this->load->model('project', 'project', true);
     $this->systemproject->read($invoice->project_id);
     $this->project->read($this->systemproject->project_job_id);
  ?>  
    <p>
       You just received a payment of <?= money( $invoice->amt_freelancer ) ?> from <?= $project->owner()->_html->displayName() ?> for "<?= $project->name() ?>".
    </p>
<? endif ?>