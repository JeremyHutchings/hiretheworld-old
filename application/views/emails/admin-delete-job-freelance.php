<h3>A Design Project You Applied for Has Been Closed</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
Unfortunately, the design project posting "<?= $job->_html->title ?>" was closed since it violated our <a href="http://hiretheworld.zendesk.com/entries/20249796-job-posting-rules"> design project board guidelines</a>. Please feel free to apply to other design projects on our <a href="<?=email_url($email_address, 'browse/projects')?>"> design project board</a>.
</p>
<p>
Thanks!
</p>
