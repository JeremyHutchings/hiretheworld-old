<p>Hello <?= $user->_html->user_name ?>!<br/>Congratulations! Your job: <a href="<?= createFreelanceJobURL($job) ?>"><?=$job->title ?></a> has received its first application. </p>
<p>
Here are a few tips to help you get the most out of your job posting:
  <ol>
    <li>Ensure you’ve added a <a href="<?= email_url('financials/payment', false, $email_address) ?>">payment method</a> to show applicants you’re ready to start quickly.</li>
    <li>Review your <a href="<?= email_url(createFreelanceJobURL($job), false, $email_address, false) ?>">applicants</a> or <a href="<?= email_url('contractors/browse-by-category', false, $email_address) ?>">search</a> for workers and invite the best to apply.</li>
    <li>Ask specific questions to quickly find your leading candidates.</li>
  </ol>
</p>
<p>As always, if you have any questions about the process, feel free to get in touch.
</p>
<p>
Thanks!
</p>
<?=$signature ?>