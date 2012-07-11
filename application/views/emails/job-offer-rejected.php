<h3>Design Project Offer Declined</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $sender->_html->displayName(true, false) ?> has declined your hiring offer for the design project "<?= $job->_html->title ?>".
</p>
<p>
  Click <a href="<?= email_url($email_address, 'freelance/applications/view/'.$job->id) ?>">here</a> to send them a message.
</p>
