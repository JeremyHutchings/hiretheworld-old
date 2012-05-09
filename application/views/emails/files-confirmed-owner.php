<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations again on running such a great contest. You've got the design files and the winner has been paid. Attached is a copy of the final contract documenting the transfer of ownership from the designer.
</p>
<p>
  Before you go, I just wanted to thank you one last time for using our service and to remind you that you can get a design like this for your <a href="<?= email_url('/website-design', false, $email_address) ?>">website</a>, <a href="<?= email_url('/print-design', false, $email_address) ?>">brochures</a>, <a href="<?= email_url('/stationery-design', false, $email_address) ?>">business cards</a> <a href="<?= email_url('/designtourney/projects/new', false, $email_address) ?>">and more</a>. You can also hire your winning designer on an individual basis by <a href="<?= email_url('/freelance/jobs/create', false, $email_address) ?>">posting a project</a> with us.
</p>
<p>
Thanks again!
</p>
<?= $signature ?>
