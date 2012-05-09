<h3> There's a New Video Ready for You to Approve! </h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  A new <a href="<?= email_url('viral-contests/contests/approve-videos/'.$entry->contest_id, false, $email_address) ?>">video</a> has been submitted to your viral contest! Please <a href="<?= email_url('viral-contests/contests/approve-videos/'.$entry->contest_id, false, $email_address) ?>">approve</a> it to start showing the video to the World!
</p>
