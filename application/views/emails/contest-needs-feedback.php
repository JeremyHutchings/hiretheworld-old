<p>Hello <?= $user->_html->user_name ?>,</p>
<p>
Looks like your design contest, <a href="<?= email_url($email_address, contest_uri($project).'project/'.url_title($project->name).'/'.$project->id) ?>"><?= $project->name ?></a>, is coming along nicely.  I know you’re busy but I just wanted to suggest that providing some feedback to your designers could take your design contest to the next level. Using the star rating system and the message boxes to share your thoughts and opinions with the designers always leads to a surge of new entries.
</p>
<p>As always, if you have any questions, please feel free to contact me.
</p>
<p>
Thanks!
</p>
<?= $signature ?>