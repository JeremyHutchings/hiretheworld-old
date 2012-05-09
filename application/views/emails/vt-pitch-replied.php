<h3> You have received new feedback for your pitch: <?= $pitch->_html->title ?> </h3>
<p> Hello <?= $user->_html->first_name ?>, </p>
<p>
  The employer has replied to <a href="<?= email_url('viral-contests/contests/my-pitches/'.$pitch->contest_id, false, $email_address) ?>">your pitch.</a><br>
  Good luck on your video!
</p>
