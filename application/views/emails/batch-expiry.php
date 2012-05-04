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

    $buf .= "\"<a href=\"".site_url( 'freelance/jobs/view'.$proj->id)."\">".$proj->_html->title."</a>\"";

    $plural = count($logEntries) > 1;
    if($plural)
    {
      $buf .= ", ";
    }
  } // foreach ($logEntries)
?>

<? if( !empty( $user->first_name ) ): ?>
  <p>Hello <?= $user->first_name ?>,</p>
<? else: ?>
  <p>Hello <?= $user->user_name ?></p>
<? endif ?>
<p>
  Thanks again for posting your project<? if($plural): ?>s<? endif ?> with us at HiretheWorld. I just wanted to remind you that our project postings expire after one month and that your project<? if($plural): ?>s<? endif ?> titled <?= $buf ?> <? if($pending): ?><? if($plural): ?>are<? else: ?>is<? endif ?> set to expire in the next few days<? else: ?><? if($plural): ?>have<? else: ?>has<? endif ?> recently expired<? endif ?>. If you'd like to keep <? if($plural): ?>these projects<? else: ?>this project<? endif ?> active, or if there's anything else I can help you with, please feel free to contact me.
</p>
<p>
  Thanks very much,
</p>
<p>
  Evan Duxbury, Marketing & Community Engagement Officer<br />
  HiretheWorld.com | Phone 888.771.9675
</p>
<p>
  Friend Us: Facebook.com/Hiretheworld<br />
  Follow Us: twitter.com/hiretheworld<br />
  Read our Small Business <a href="http://hiretheworld.com/blog/">Blog</a>
</p>
<p>
<a href="https://www.hiretheworld.com/how-it-works/">Design Contest</a> | <a href="https://www.hiretheworld.com/how-it-works/idea/">Idea Contest</a> |  <a href="https://www.hiretheworld.com/how-it-works/freelance/">Hire a Designer</a>  |  <a href="http://hiretheworld.com/blog/">Blog</a>
</p>
