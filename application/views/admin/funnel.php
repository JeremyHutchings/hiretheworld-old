<? $this->load->view('admin/date-filter') ?>
<?
  $stages = array(
    'Draft'           => '0',
    'Posted'          => '1',
    'With Applicants' => '2',
    'With Interviews' => '3',
    'Started'         => '4',
    'With Payments'   => '5',
    'Ended'           => '6'
  );

  $realtime_stages = array(
    'drafts'    => array(
      'title'   => 'Drafts',
      'help'    => '<b>Progress:</b> Pass moderation <br /><b>Exit:</b> Deleted or after 7 days',
      'filters' => array('funnel[stage]=drafts')
    ),
    'posted'    => array(
      'title'   => 'Posted (no applicants)',
      'help'    => '<b>Progress:</b> Receives applicant <br /><b>Exit:</b> Expires',
      'filters' => array('funnel[stage]=posted')
    ),
    'applicants' => array(
      'title'    => 'Projects With Applicants (no messages)',
      'help'    => '<b>Progress:</b> Employer sends a message <br /><b>Exit:</b> 30 days with no messages',
      'filters'  => array('funnel[stage]=applicants')
    ),
    'message'   => array(
      'title'   => 'Projects With Employer messages',
      'help'    => '<b>Progress:</b> Employer sends offer <br /><b>Exit:</b> After 30 days',
      'filters' => array('funnel[stage]=message')
    ),
    'pending'   => array(
      'title'   => 'Projects With Offer sent',
      'help'    => '<b>Progress:</b> Offer is accepted and escrow is funded <br /><b>Exit:</b> After 30 days',
      'filters' => array('funnel[stage]=pending')
    ),
    'projects_only_escrow'  => array(
      'title'   => 'Projects With Escrow (no payments)',
      'help'    => '<b>Progress:</b> Payment is released <br /><b>Exit:</b> Never',
      'filters' => array('funnel[stage]=projects_only_escrow')
    ),
    'projects_with_payment' => array(
      'title'   => 'Projects With Payments',
      'help'    => '<b>Progress:</b> Contract is closed <br /><b>Exit:</b> Never',
      'filters' => array('funnel[stage]=projects_with_payment')
    ),
  );
?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <br/>
    <h2>Real Time</h2>
    <br/>
    <table>
      <thead>
        <tr>
          <th class="span-7" rowspan="2">Workflow Stage</th>
          <th>Number of projects</th>
          <th>In Escrow</th>
        </tr>
      </thead>

      <tbody>
        <? foreach($realtime as $type=>$data) : ?>
          <tr>
            <td>
              <strong><?= $realtime_stages[$type]['title'] ?></strong>
              <? if( isset($realtime_stages[$type]['help']) ) : ?>
                <?= zenhelp(null, $realtime_stages[$type]['help']) ?>
              <? endif ?>
            </td>
          <? if(is_numeric($data)) : ?>
              <td>
                <a href="<?= site_url('admin/jobs').'?'.implode('&',$realtime_stages[$type]['filters']) ?>"><?= $data ?></a>
              </td>
              <td>&nbsp;</td>
          <? else : ?>
              <td><a href="<?= site_url('admin/jobs').'?'.implode('&',$realtime_stages[$type]['filters']) ?>"><?= $data->cnt ?></a></td>
              <td><?= money($data->escrow) ?></td>
          <? endif ?>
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
          <th>Total</th>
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
                0
              <? endif ?>
            </td>
          <? endforeach ?>
          <td>
            <? if( isset($history['total'][$stage]) ) : ?>
              <?= $history['total'][$stage] ?>
            <? else : ?>
              0
            <? endif ?>
          </td>
        </tr>
        <? endforeach ?>
      </tbody>
    </table>
    <br />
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

      <tbody>
        <? foreach( $stages as $stageName => $stage ) : ?>
        <tr>
          <td><strong><?= ($stage == 1) ? 'Posted (100%)' : $stageName ?></strong></td>

          <? $period->rewind() ?>
          <? foreach( $period as $key => $name ) : ?>
            <td>
              <? if( isset($funnel[$stage][$key]) ) : ?>
                <?= ($stage == 1 || $stage == 0) ? $funnel[$stage][$key] : round($funnel[$stage][$key] * 100 / $funnel[1][$key] , 0).'%' ?>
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
