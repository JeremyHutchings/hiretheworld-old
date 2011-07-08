<h3>Comment on Your Contest</h3>
<p>Hello <?= $user->first_name ?>,</p>
<p>
  There has been a comment by <?= $designer->displayName() ?> on your project. This is a private comment and is only viewable by yourself and <?= $designer->displayName() ?>, the designer.
</p>
<p>
  You can view the <a href="<?= site_url(contestPath($entry->project()).'entries/view/'.$entry->id) ?>">comments</a> here:
  <br />
  <a href="<?= site_url(contestPath($entry->project()).'entries/view/'.$entry->id) ?>"><?= site_url(contestPath($entry->project()).'entries/view/'.$entry->id) ?></a>
</p>
<p>
  Remember, the quicker you respond to the designer, the more likely you are to build a relationship with them. Nothing improves the chances of perfecting your final design than having an open discussion with the designer.
</p>
