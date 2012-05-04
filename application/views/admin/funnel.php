<? $this->load->view('admin/date-filter') ?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <h2>Freelance Projects Funnel</h2>
    <h2 class="hint">(percent of funnel passed a certain workflow stage by the end of each month)</h2>
    <br/>
    <table>
      <thead>
        <tr>
          <th class="span-5" rowspan="2">Workflow Stage</th>
          <? $period->rewind() ?>
          <? foreach( $period as $key => $name ) : ?>
            <th><?= $name ?></th>
          <? endforeach ?>
        </tr>
      </thead>

      <?
        $stages = array(
          'Posted'          => '1',
          'With Applicants' => '2',
          'With Interviews' => '3',
          'Started'         => '4',
          'With Payments'   => '5',
          'Ended'           => '6'
        );
      ?>
      <tbody>
        <? foreach( $stages as $stageName => $stage ) : ?>
        <tr>
          <td><strong><?= ($stage == 1) ? 'Posted (100%)' : $stageName ?></strong></td>

          <? $period->rewind() ?>
          <? foreach( $period as $key => $name ) : ?>
            <td><?= ($stage == 1) ? $funnel[$stage][$key] : round($funnel[$stage][$key] * 100 / $funnel[1][$key], 0).'%' ?></td>
          <? endforeach ?>
        </tr>
        <? endforeach ?>
      </tbody>
    </table>

    <br/>
    <h2>Projects History</h2>
    <h2 class="hint">(number of projects passed certain workflow stages during each month)</h2>
    <br/>
    <table>
      <thead>
        <tr>
          <th class="span-5" rowspan="2">Workflow Stage</th>
          <? $period->rewind() ?>
          <? foreach( $period as $key => $name ) : ?>
            <th><?= $name ?></th>
          <? endforeach ?>
        </tr>
      </thead>

      <tbody>
        <? foreach( $stages as $stageName => $stage ) : ?>
        <tr>
          <td><strong><?= $stageName ?></strong></td>

          <? $period->rewind() ?>
          <? foreach( $period as $key => $name ) : ?>
            <td>
              <? if( isset($history[$stage][$key]) ) : ?>
                <?= $history[$stage][$key] ?>
              <? else : ?>
                &nbsp;
              <? endif ?>
            </td>
          <? endforeach ?>
        </tr>
        <? endforeach ?>
      </tbody>
    </table>

  </div>
</div>
