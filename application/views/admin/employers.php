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
            <td>
              <? if( isset($total_employers_key[$key]) ) : ?>
                <?= $total_employers_key[$key] ?>
              <? else : ?>
                0
              <? endif ?>
            </td>
          <? endforeach ?>
        </tr>   

        <? // PERCENTAGE // ?>
        <tr>
          <td><strong>Percent of Users</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td>
              <?= round(($total_employers_key[$key] / $total_users_key[$key] ) * 100, 0) . '%' ?>
            </td>
          <? endforeach ?>
        </tr>

        <? // ACTIVE EMPLOYERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Active</strong></td>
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
              <?= $num ?>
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
      </tbody>
      <tfoot>
        <? // AVERAGE PROJECT PER EMPLOYER // ?>
        <tr>
          <td><strong>Average Projects/Employer</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key=>$name ) : ?>
            <td>
              <?= round($total_published_projects_key[$key] / $total_employers_key[$key], 3) ?>
            </td>
          <? endforeach ?>
        </tr>

        <? // AVERAGE PROJECT PER EMPLOYER // ?>
        <tr>
          <td><strong>Average Contests/Employer</strong></td>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <td>
              <?= round($total_published_contests_key[$key] / $total_employers_key[$key], 3) ?>
            </td>
          <? endforeach ?>
        </tr>
      </tfoot>
    </table>

    <h2>Freelance Projects Funnel</h2>
    <table>
      <thead>
        <tr>
          <th class="span-5" rowspan="2">Title</th>
          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <th colspan="2"><?= $name ?></th>
          <? endforeach ?>
        </tr>
        <tr>
          <? $period->set($start_date) ?>
          <? foreach( $period as $cur) : ?>
            <th>Conversion</th>
            <th>Count</th>
          <? endforeach ?>
        </tr>
      </thead>

      <tbody>
        <? foreach( $projectKeys as $stageName => $stage ) : ?>
        <tr>
          <td><strong><?= $stageName ?></strong></td>

          <? $period->set($start_date) ?>
          <? foreach( $period as $key => $name ) : ?>
            <td><?= round($projects[$stage][$key]['runnning_total'] * 100 / $projects[1][$key]['runnning_total'], 0) ?>%</td>
            <td><?= $projects[$stage][$key]['runnning_total'] ?></td>
          <? endforeach ?>
        </tr>
        <? endforeach ?>
      </tbody>
    </table>
  </div>
</div>
