<p>
Hi <?= $user->_html->user_name ?>,
</p>
<p>
Congratulations! Your design contest has received <?= $num_entries ?> entries, which means the “Design Jury” feature is now unlocked. Use this tool to get input from your friends and/or our design community on the designs you've received.
</p>
<p>
<a href="<?= email_url($email_address, $link) ?>" title="<?= $project->_html->name ?>">Click here</a> to return to your design contest page. <a href="http://www.hiretheworld.com/blog/designers/site-updates/put-your-entries-on-trial-with-design-jury">Click here</a> for more information on the "Design Jury."
</p>
<p>
Thanks!
</p>
