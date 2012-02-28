<h3>Your Contest is Complete!</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations! You just ran an amazing contest! Now comes the toughest part: choosing a winner! Feel free to ask your friends and family for help using the "share with colleagues" feature at the top right of your contest page:
  <a href="<?= site_url(contest_uri($project).'project/'.url_title($project->name).'/'.$project->id) ?>"><?= site_url(contest_uri($project).'project/'.url_title($project->name).'/'.$project->id) ?></a>
</p>
<p>
  Once you've chosen a winning design, the designer will be notified and will upload the high resolution design files into the wrap-up section of your contest page. Review the files and make sure they are exactly what you're looking for. Feel free to ask the designer for any small changes.
</p>
<p>
  Once you are satisfied, click "I'm happy with these files" and continue to the last step, which is providing feedback about the designer and HiretheWorld.
</p>
<p>
  All done! Wasn't that easy?
</p>
<?= $signature ?>
