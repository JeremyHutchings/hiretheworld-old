<h3>
  <? if ($type=='view') echo 'Holy smokes!'; ?>
  <? if ($type=='social') echo 'The inter-webz are buzzing <h4>(and "liking", and "tweeting", and...linkedin-ing?!?)</h4> about your video!'; ?>
  <? if ($type=='feedback') echo 'The whole World is talking about your video!'; ?>
</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>
  <? if ($type=='view'): ?>
    Your video <?= $entry->_html->title ?> received <?= $points ?> view points this week, which was tops in the whole contest! As a result, you have received <?= $bonus ?> extra points. Go ahead, stand up and gloat for a second, then go and check to see where you lie on the <a href="<?= email_url('viral-contests/contests/entries/'.$entry->contest_id.'#'.$entry->_uri->identifier, false, $email_address) ?>">overall virality points list.</a> Well done!
  <? endif; ?>
  <? if ($type=='social'): ?>
    Your video <?= $entry->_html->title ?> received <?= $points ?> social points this week, which was tops in the whole contest! As a result, you have received <?= $bonus ?> extra points. Go ahead, scream out your window, and then go and check to see where you lie on the <a href="<?= email_url('viral-contests/contests/entries/'.$entry->contest_id.'#'.$entry->_uri->identifier, false, $email_address) ?>">overall virality points list.</a> Well done!
  <? endif; ?>
  <? if ($type=='feedback'): ?>
    Your video <?= $entry->_html->title ?> received <?= $points ?> feedback points this week, which was tops in the whole contest! As a result, you have received <?= $bonus ?> extra points. Go ahead, soak it in, we'll wait. Alright, now go and check to see where you lie on the <a href="<?= email_url('viral-contests/contests/entries/'.$entry->contest_id.'#'.$entry->_uri->identifier, false, $email_address) ?>">overall virality points list.</a> Well done!
  <? endif; ?>
</p>
