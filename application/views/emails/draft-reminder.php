<h3>Your contest is almost ready!</h3>
<? if( isset($user->first_name) ): ?>
  <p>Hello <?= $user->_html->first_name ?>,</p>
<? else: ?>
  <p>Hello <?= $user->_html->user_name ?>,</p>
<? endif ?>
<p>
  <? if( $project->isType('dt_project') ): ?>
    Your contest: <a href="<?= site_url( 'designtourney/projects/new/'.$this->project->id ) ?>" title="View Brief"><?= $project->_html->name ?></a> is almost ready to get started. It is currently saved in draft!
  <? else: ?>
    Your contest: <a href="<?= site_url( contest_uri($project).'projects/create/'.$project->project_type_id.'/'.$project->budget_type_id.'/'.$project->id ) ?>" title="View Brief"><?= $project->_html->name ?></a> is almost ready to get started. It is currently saved in draft!
  <? endif ?>
</p>
<p>
  If you have any questions, you can <a href="mailto:support@hiretheworld.com">email us</a> or you can take a look at our <a href="http://hiretheworld.zendesk.com/entries/471447-how-can-i-ensure-that-my-contest-will-receive-a-lot-of-entries">best practices</a>.
</p>
