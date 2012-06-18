<? $this->load->view('admin/date-filter') ?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <h2>Employers Stats</h2>
    <table>
      <thead>
        <tr>
          <th class="span-5">Title</th>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <th><?= $name ?></th>
          <? endforeach ?>
        </tr>
      </thead>
      <tbody>

        <? // TOTAL USERS // ?>
        <tr>
          <td><strong>Total HTW Users</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td><?= ( isset($total_users_key[$key]) ) ? $total_users_key[$key] : ' ' ?></td>
          <? endforeach ?>
        </tr>

        <? // NEW INACTIVE EMPLOYERS // ?>
        <tr>
          <td><strong>New Prospective Employers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $new_inactive_employers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($new_inactive_employers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'prospective_employer[min]='.$period->firstDate(),
                'prospective_employer[max]='.$period->lastDate());
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // TOTAL EMPLOYERS // ?>
        <tr>
          <td><strong>Total Employers</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td>
              <? if( isset($total_employers_key[$key]) ): ?>
              <?
              $filter = array(
                'activity[contests]=on',
                'activity[jobs]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
                <?= $total_employers_key[$key] ?>
              </a>
            <? else: ?>
              &nbsp;
            <? endif; ?>
            </td>
          <? endforeach ?>
        </tr>

        <? // PERCENTAGE // ?>
        <tr>
          <td><strong>Percent of Users</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td><?= round(($total_employers_key[$key] / $total_users_key[$key] ) * 100, 0) . '%' ?></td>
          <? endforeach ?>
        </tr>

        <? // ACTIVE EMPLOYERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Active</strong></td>
          <? $active_employers_key = array(); ?>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $active_employers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($active_employers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <strong>
                <? $active_employers_key[$period->key()] = $num; ?>
                <?
                $filter = array(
                  'active_employer[min]='.$period->firstDate(),
                  'active_employer[max]='.$period->lastDate());
                 ?>
                <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
              </strong>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // NEW EMPLOYERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;New</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $new_employers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($new_employers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'active_employer[min]='.$period->firstDate(),
                'active_employer[max]='.$period->lastDate(),
                'active_employer[new]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // REPEAT EMPLOYERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Repeat (Aggregate)</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $repeat_employers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($repeat_employers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'active_employer[min]='.$period->firstDate(),
                'active_employer[max]='.$period->lastDate(),
                'active_employer[repeat]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // REPEAT FREELANCE EMPLOYERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Repeat (Freelance)</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $repeat_employers_freelance as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($repeat_employers_freelance[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?
              $filter = array(
                'active_employer[min]='.$period->firstDate(),
                'active_employer[max]='.$period->lastDate(),
                'active_employer[repeat]=on',
                'active_employer[freelance]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // PROJECTS POSTED THIS MONTH // ?>
        <tr>
          <td class="top-line"><strong>Projects Posted</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td class="top-line">
              <?
              $filter = array(
                'publish_date[min]='.$period->firstDate(),
                'publish_date[max]='.$period->lastDate(),
                'status[open]=on',
                'status[closed]=on',
                'live=on');
               ?>
              <a href="<?= site_url('admin/jobs').'?'.implode('&',$filter) ?>">
                <?= $total_published_projects_key[$key] ?>
              </a>
            </td>
          <? endforeach ?>
        </tr>

        <? // CONTESTS STARTED THIS MONTH // ?>
        <tr>
          <td><strong>Contests Started</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <td>
              <?
              $filter = array(
                'start_date[min]='.$period->firstDate(),
                'start_date[max]='.$period->lastDate(),
                'live=on');
               ?>
              <a href="<?= site_url('admin/designContests').'?'.implode('&',$filter) ?>">
                <?= $total_published_contests_key[$key] ?>
              </a>
            </td>
          <? endforeach ?>
        </tr>

        <? // MONEY SPENT BY EMPLOYERS THIS MONTH // ?>
        <tr>
          <td><strong>Employers Spend</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td><?= ( isset($total_spend_key[$key]['total']) ) ? money($total_spend_key[$key]['total']) : ' ' ?></td>
          <? endforeach ?>
        </tr>

        <? // MONEY MADE BY HTW THIS MONTH // ?>
        <tr>
          <td><strong>HTW Revenue</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td><?= ( isset($total_spend_key[$key]['htw']) ) ? money($total_spend_key[$key]['htw']) : ' ' ?></td>
          <? endforeach ?>
        </tr>
      </tbody>

      <tfoot>
      <? // AVERAGE PROJECTS PER ACTIVE EMPLOYER THIS MONTH // ?>
      <tr>
        <td><strong>Projects/Employer</strong></td>
        <? $period->set($start_date) ?>
        <? foreach( $period as $key => $name ) : ?>
          <td>
            <?= round($total_published_projects_key[$key] / $active_employers_key[$key], 2) ?>
          </td>
        <? endforeach ?>
      </tr>

      <? // AVERAGE CONTESTS PER ACTIVE EMPLOYER THIS MONTH // ?>
      <tr>
        <td><strong>Contests/Employer</strong></td>
        <? $period->set($start_date) ?>
        <? foreach( $period as $key => $name ) : ?>
          <td>
            <?= round($total_published_contests_key[$key] / $active_employers_key[$key], 2) ?>
          </td>
        <? endforeach ?>
      </tr>

      <? // AVERAGE MONEY SPENT BY EMPLOYERS THIS MONTH (PER ACTIVE EMPLOYER) // ?>
      <tr>
        <td><strong>Average Spend</strong></td>
        <? $period->set($start_date) ?>
        <? foreach( $period as $key => $name ) : ?>
          <td>
            <?= money(round($total_spend_key[$key]['total'] / $active_employers_key[$key], 2)) ?>
          </td>
        <? endforeach ?>
      </tr>

      <? // AVERAGE MONEY MADE BY HTW THIS MONTH (PER ACTIVE EMPLOYER) // ?>
      <tr>
        <td><strong>Average HTW Revenue</strong></td>
        <? $period->set($start_date) ?>
        <? foreach( $period as $key => $name ) : ?>
          <td>
            <?= money(round($total_spend_key[$key]['htw'] / $active_employers_key[$key], 2)) ?>
          </td>
        <? endforeach ?>
      </tr>
      </tfoot>
    </table>
  </div>
</div>
