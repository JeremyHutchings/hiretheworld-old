<div id="report" class="span-24">
  <? $this->load->view('admin/pagination') ?>
  <table>
    <thead>
      <tr>
        <th class="first span-1">Id</th>
        <th class="span-5">Job</th>
        <th class="span-2">Visibility</th>
        <th class="span-2"><a href="#" class="sort" id="status">Job Status</a></th>
        <th class="span-1">Appli cants</th>
        <th class="span-1"><a href="#" class="sort" id="type">Payment Type</a></th>
        <th class="span-1"><a href="#" class="sort" id="publish_date">Publish Date</a></th>
        <th class="span-4">Posted By</th>
        <th class="span-1">Last Active</th>
        <th class="span-2">Actions</th>
      </tr>
    </thead>
    <tbody>
    <? foreach( $projects as $project ): $project = $projectObject->load($project) ?>
      <tr>
        <td class="first">
          <a href="<?= site_url('/freelance/projects/view/'.$project->id) ?>" title="View Contest"><?= $project->_html->id ?></a>
        </td>
        <td>
          <a href="<?= site_url('/freelance/projects/view/'.$project->id) ?>" title="View Contest"><?= $project->_html->title ?></a><br />
          Category: <?= $project->subcategory()->category()->_html->name ?> &raquo; <?= $project->subcategory()->_html->name ?><br />
        </td>
        <td>
          <?= $project->visibility() ?>
        </td>
        <td>
          <? if ($project->deleted): ?>
          <strong class="red">deleted</strong>
          <? else: ?>
          <?= $project->status('short') ?>
          <? endif ?>
        </td>      
        <td>
          <a href="<?= site_url('freelance/projects/view/'.$project->id) ?>" title="View Applicants"><?= $project->numberOfCandidates() ?></a>
        </td>
        <td>
          <?= $project->type() ?><br />
          <? if ($project->type() == 'Fixed Budget'): ?>
            <nobr>( <?=money($project->budget) ?> )</nobr>
          <? endif ?>
        </td>      
        <td><? if ($project->publish_date) echo format($project->publish_date,'m/d/y g:ia'); ?></td>
        <td>
          <a href="<?= site_url('admin/loginAs/'.$project->owner_id.'/') ?>" target="_blank" title="Login as User">
            <?= $project->owner()->_html->user_name ?>
          </a><br />
          <?= $project->owner()->_html->first_name.' '.$project->owner()->_html->last_name ?><br />
          <?= $project->owner()->_html->email_address ?><br />
          <?= $project->owner()->address()->phone_number ?><br />
        </td>
        <td><? if ($project->owner()->_html->last_active) echo format($project->owner()->_html->last_active,'m/d/y g:ia') ?></td>
        <td>
          <? if ($project->deleted): ?>
          <a href="<?= site_url('/freelance/projects/adminRestore/'.$project->id) ?>" class="delete">[Restore]</a>
          <? else: ?>
          <? if ($project->is('pending')): ?>
          <a href="<?= site_url('freelance/projects/adminApprove/'.$project->id) ?>">[Approve]</a>
          <? endif ?>
          <a href="<?= site_url('/freelance/projects/adminDelete/'.$project->id) ?>" class="delete">[Delete]</a>
          <? endif ?>
        </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
  <? $this->load->view('admin/pagination') ?>
</div>