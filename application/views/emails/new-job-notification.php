<h3>HiretheWorld Has a New Freelance Job</h3>
<p>Hello,</p>
<p>
  A new job has been posted at HiretheWorld under the category "<?= $subcategory->_html->name ?>"!
</p>

<p>Job Title: <?= $job->_html->title ?> </p>
<p>Job Description: <?= $job->_html->description ?> </p>
<p>Budget: $<?= $job->budget ?> </p>

<p>
  Please click <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>">here</a> to view the job:
  <br />
  <a href="<?= site_url('freelance/jobs/view/'.$job->id) ?>"><?= site_url('freelance/jobs/view/'.$job->id) ?></a>
</p>

<p>You are receiving this email because you have selected "<?= $subcategory->_html->name ?>" as one of your interested job categories. You can change this in your <a href="<?= HTW.'freelancer-profile/' ?>">Profile</a>.</p>
