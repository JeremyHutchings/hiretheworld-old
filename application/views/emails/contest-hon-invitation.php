<p>
Hi <?= $user->_html->user_name ?>!
</p>
<p>
The design contest holder has invited you to share your feedback on the designs he/she has received in <?= $project->_html->name ?> through the "Design Jury."
Use this tool to help the design contest holder choose the perfect design for his/her design contest and to express your admiration for your fellow designers' great work.
</p>
<p>
<a href="<?= email_url($email_address, $link) ?>" title="Design Jury invitation for <?= $project->_html->name ?>" >Click here to start rating.</a>
</p>
<p>
Thanks!
</p>