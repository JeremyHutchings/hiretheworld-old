<? $this->load->view('admin/date-filter') ?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <h2>Employer Stats</h2>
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
              <?= $num ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // TOTAL EMPLOYERS // ?>
        <tr>
          <td><strong>Total Employers</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td><?= ( isset($total_employers_key[$key]) ) ? $total_employers_key[$key] : ' ' ?></td>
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
              <?= $num ?>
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
              <?= $num ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // REPEAT EMPLOYERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Repeat</strong></td>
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
              <?= $num ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // PROJECTS POSTED THIS MONTH // ?>
        <tr>
          <td class="top-line"><strong>Projects Posted</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td class="top-line">
              <?= $total_published_projects_key[$key] ?>
            </td>
          <? endforeach ?>
        </tr>

        <? // CONTESTS STARTED THIS MONTH // ?>
        <tr>
          <td><strong>Contests Started</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <td>
              <?= $total_published_contests_key[$key] ?>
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

    <br/>
    <h2>Freelance Projects Funnel</h2>
    <h2 class="hint">(percent of projects passed a certain workflow stage by the end of each month)</h2>
    <br/>
    <table>
      <thead>
        <tr>
          <th class="span-5" rowspan="2">Title</th>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <th><?= $name ?></th>
          <? endforeach ?>
        </tr>
      </thead>

      <tbody>
        <? foreach( $projectKeys as $stageName => $stage ) : ?>
        <tr>
          <td><strong><?= ($stage == 1) ? 'Posted (100%)' : $stageName ?></strong></td>

          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <td><?= ($stage == 1) ? $projects[$stage][$key]['running_total'] : round($projects[$stage][$key]['running_total'] * 100 / $projects[1][$key]['running_total'], 0).'%' ?></td>
          <? endforeach ?>
        </tr>
        <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
