<?
  // buffer all list output because we want to introduce what is happening before listing which jobs are
  // going to be/have been expired
  $buf = '';

  // sort pending entries by log (because we don't have a better way
  // to sort for now TODO:)
  ksort($logEntries);
  foreach ($logEntries as $entry)
  {
    $this->SystemLog->load($entry->data, true, true);
    $proj = $this->SystemLog->_logged_object;
    
    $buf .= "\"<a href=\"".site_url( 'freelance/jobs/view'.$proj->id)."\">".$proj->title."</a>\"";

    if(count($logEntries) > 1)
    {
      buf .= ", ";
    }
  } // foreach ($logEntries)
?>

<? if( !empty( $user->first_name ) ): ?>
  <p>Hello <?= $user->first_name ?>,</p>
<? else: ?>
  <p>Hello <?= $user->user_name ?></p>
<? endif ?>
<p>
  Thanks again for posting your job with us at HiretheWorld. I just wanted to remind you that our job postings expire after one month and that your job<? if(count($logEntries) > 1): ?>s<? endif ?> titled <?= $buf ?> <? if($pending): ?>is set to expire in the next few days<? else ?>has recently expired<? endif ?>. If you'd like to keep this job active, or if there's anything else I can help you with, please feel free to contact me.

  Thanks very much,

</p>
