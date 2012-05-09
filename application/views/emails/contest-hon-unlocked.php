<p>
Hi <?= $user->_html->user_name ?>,
</p>
<p>
Congratulations! Your design contest has received <?= $num_entries ?> entries, and you’ve unlocked the “Design Jury” feature. Use this tool to get input from your friends and/or our design community on the designs you've received.
</p>
<p>
<a href="<?= email_url($link, false, $email_address, false) ?>" title="<?= $project->_html->name ?>">Click here</a> to return to your contest page. <a href="">Click here</a> for more information on the "Design Jury."
</p>
<p>
Thanks!
</p>
