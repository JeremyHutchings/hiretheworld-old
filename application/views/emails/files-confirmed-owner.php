<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations again on running such a great design contest. You've got the design files and the winner has been paid. Attached is a copy of the final contract documenting the transfer of ownership from the designer.
</p>
<p>
  Before you go, I just wanted to thank you one last time for using our service and to remind you that you can get a design like this for your <a href="<?= email_url($email_address, '/website-design') ?>">website</a>, <a href="<?= email_url($email_address, '/print-design') ?>">brochures</a>, <a href="<?= email_url($email_address, '/business-card-design') ?>">business cards</a> <a href="<?= email_url($email_address, '/designtourney/projects/new') ?>">and more</a>. You can also hire your winning designer on an individual basis by <a href="<?= email_url($email_address, '/start-a-design-project') ?>">posting a design project</a> with us.
</p>
<p>
Thanks again!
</p>
<?= $signature ?>
