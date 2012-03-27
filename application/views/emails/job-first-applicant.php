<p>Hello <?= $user->_html->user_name ?>!<br/>Congratulations! Your job: <a href="<?= site_url('freelance/jobs/view/').$job->id ?>"><?=$job->title ?></a> has received its first application. </p>
<p>
Here are a few tips to help you get the most out of your job posting:
  <ol>
    <li>Ensure you’ve added a <a href="<?= site_url('financials/payment') ?>">payment method</a> to show applicants you’re ready to start quickly.</li>
    <li>Review your <a href="<?= site_url('freelance/jobs/applicants/').$job->id ?>">applicants</a> or <a href="<?= site_url('contractors/browse-by-category') ?>">search</a> for workers and invite the best to apply.</li>
    <li>Ask specific questions to quickly find your leading candidates.</li>
  </ol>
</p>
<p>As always, if you have any questions about the process, feel free to get in touch.
</p>
<p>
Thanks!
</p>
<?=$signature ?>