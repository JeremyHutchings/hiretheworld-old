<h3>Reminder to Rate Your Entries</h3>
<p>Hello <?= $user->first_name; ?>,</p>
<p>
	Your design contest "<?= $project->name ?>" has not been rated in over 24 hours. Please take a few minutes to review and rate the submissions for your <a href="<?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?>">design contest</a>.
</p>
<p>
	In order to receive the optimum design for your design contest, please apply star rating to your <a href="<?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?>">design contest</a> and provide feedback to your designers at least once a day.
</p>
<p>
	In order to provide feedback to a specific designer regarding their submission, please click on one of their entries, and submit your comment at the bottom of the page. The comments are only viewable by yourself and the designer. You can also send the designer a private message. In order to send a private message to a designer, you can click on one of their entries, then click on the link that's labeled "Send XXX a Private Message".
</p>
<p>
	General guidelines and comments that need to be viewable by all designers can be submitted at the bottom of the "<a href="<?= site_url('project/'.url_title($project->name).'/brief/'.$project->id) ?>">Idea Brief</a>" or the "<a href="<?= site_url('project/'.url_title($project->name).'/entries/'.$project->id) ?>">Entries</a>" page.
</p>
<p>
	We hope this helps, and please feel free to contact us and provide feedback. We have integrated lots of Project Leader input into the design of the site since we launched.
</p>
