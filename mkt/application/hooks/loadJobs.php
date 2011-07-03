<?php

/** Automatically load the job model and grab 6 most recent, open jobs to put into the footer. */

function load_footer_jobs() {
  $ci = & get_instance();
  $ci->load->model('job','job',true);
  $footer_jobs = $ci->job->footer_jobs();
  $ci->load->vars( array('footer_jobs'=>$footer_jobs) );
}

?>
