<?
  $urlTitle = url_title($project->name);
  $projectId = $project->id;
?>
<h3>Your Contest is being held for Payment Verification</h3>
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Thank you so much for hosting your contest with us at HiretheWorld!  Your contest, "<a href="<?= site_url("designtourney/project/$urlTitle/brief/$projectId/") ?>"><?= $project->_html->name ?></a>", is currently being held for payment verification. We may contact you at the <a href="<?= site_url('users/contactInformation') ?>">phone number you supplied with your contact information</a> to confirm your payment.  Please make sure that the phone number is correct.
</p>
<p>
  The length of your contest will not be affected by this verification process.
</p>