<h3>Project Offer Declined</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  <?= $sender->_html->displayName() ?> has declined your hiring offer for the project "<?= $job->_html->title ?>".
</p>
<p>
  Click <a href="<?= site_url('freelance/applications/view/'.$job->id) ?>">here</a> to send them a message.
</p>
