<div id="content">
  <? $this->load->view('admin/date-filter') ?>
  <div id="report" class="span-24 prepend-top last">
    <h2>Revenue</h2>

    <strong>Display: </strong>
    <input type="checkbox" name="total" <?= ( isset($filter['total']) )?'checked=true':''; ?> >
    <label for="total">Total</label>
    <input type="checkbox" name="revenue" <?= ( isset($filter['revenue']) )?'checked=true':''; ?> >
    <label for="revenue">HTW Revenue</label>
    <input type="checkbox" name="taxes" <?= ( isset($filter['taxes']) )?'checked=true':''; ?> >
    <label for="taxes">Taxes</label>

    <table>
      <thead>
        <tr>
          <th class="span-5" rowspan="2">Item</th>
          <? $period->set($start_date) ?>
          <? foreach( $period as $name ) : ?>
            <th><?= $name ?></th>
          <? endforeach ?>
        </tr>
      </thead>

      <tbody>
        <? 
        $filterKeys = array_keys($filter);
        $structure = array(
          'contests'  => array( 
            'caption' => 'Design Contests', 
            'key'     => 'contests'),
          'contests_breakdown'  => array( 
            'key'     => 'contests', 
            'content' => $contest_types),
          'freelance' => array( 
            'caption' => 'Freelance Projects', 
            'key'     => 'freelance'), 
          'freelance_breakdown'  => array( 
            'key'     => 'freelance', 
            'content' => $job_types),
          'total'     => array( 
            'caption' => 'TOTAL', 
            'key'     => 'total')
        );
        ?>
        <? foreach( $structure as $section ): ?>
          <? $key = $section['key']; ?>
          <? if( $key == 'total' ): ?>
            <? $breakdown = array('all' => $section['caption']); ?>
            <? $tr = '<tr>'; ?>
            </tbody>
            <tfoot>
          <? elseif( !isset($section['caption']) ): ?>
            <? $breakdown = $section['content']; ?>
            <? $tr = '<tr class="hidden breakdown details-' .$key .'">'; ?>
          <? elseif( !isset($section['content']) ): ?>
            <? $breakdown = array('all' => $section['caption']); ?>
            <? $tr = '<tr class="clickable subtotal details-' .$key .'">'; ?>
          <? endif ?>

          <? foreach( $breakdown as $subcategory => $caption): ?>
            <? if( !empty($revenue['total'][$key][$subcategory]['total']) ): ?>
              <?= $tr ?>
              <? if( $subcategory == 'all' ): ?>
                <td class="top-line">
              <? else: ?>
                <td>
              <? endif ?>

              <? if( $key == 'total' || count($filterKeys) > 1 ) echo '<strong>'; ?>

              <? foreach( $filterKeys as $n => $fk ): ?>
                <? if( $n > 0 ) echo '<br/>'; ?>
                <? 
                  if( $fk == 'total' || $n == 0 ) echo $caption; 
                  elseif( $fk == 'revenue' ) echo '..... HTW Revenue'; 
                  elseif( $fk == 'taxes' ) echo '..... Taxes'; 
                ?>
                <? if( $key == 'total' || $n == 0 && count($filterKeys) > 1 ) echo '</strong>'; ?>
              <? endforeach ?>

              </td>
              
              <? $period->rewind() ?>
              <? foreach( $period as $periodKey => $name ) : ?>
                <? if( $subcategory == 'all' ): ?>
                  <td class="top-line">
                <? else: ?>
                  <td>
                <? endif ?>
                
                <? if( $key == 'total' || count($filterKeys) > 1 ) echo '<strong>'; ?>

                <? foreach( $filterKeys as $n => $fk ): ?>
                  <? if( $n > 0 ) echo '<br/>'; ?>
                  <?= money($revenue[$periodKey][$key][$subcategory][$fk]); ?>
                  <? if( $key == 'total' || $n == 0 && count($filterKeys) > 1 ) echo '</strong>'; ?>
                <? endforeach ?>


                </td>
              <? endforeach ?>
              </tr>
            <? endif ?>
          <? endforeach ?>

        <? endforeach ?>
      </tfoot>
    </table>

    <br/>
    <select id="chart-type-select">
      <option value="revenue" <?= $chart_type=='Revenue' ? 'selected' : ''?>>Revenue</option>
      <option value="taxes" <?= $chart_type=='Taxes' ? 'selected' : ''?>>Taxes</option>
      <option value="value" <?= $chart_type=='Value' ? 'selected' : ''?>>Project Value</option>
    </select>
    <div id="revenue_chart"></div>
  </div>
  <a class="action export-btn  multi-click" href="#">export</a>
</div>

<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script type="text/javascript"><!--
  google.load("visualization", "1", {packages:["corechart"]});
  google.setOnLoadCallback(drawChart);
    function drawChart() {
      <? $data = array("1")?>
      <? foreach ($data as $d): ?>
        var <?="data" . $d?> = new google.visualization.DataTable();
      <? endforeach ?>
      <?
        $interval = $chartInterval;
        $rows = count($gchart['total']);
      ?>
      <? foreach ($data as $d): ?>
        <?="data" . $d?>.addColumn('string', <?="'".$interval."'"?>);
        <?
        switch ($d){
         case "1":
          echo "data".$d.".addColumn('number', 'Freelance');";
          echo "data".$d.".addColumn('number', 'Contests');";
          echo "data".$d.".addColumn('number', 'Total');";
          break;
        }?>
        <?="data".$d?>.addRows(<?=$rows?>);
    <? endforeach ?>
    <? for( $i = 0; $i < $rows; $i ++ ): ?>
        <? foreach( $data as $d ): ?>
           <?="data".$d?>.setValue(<?=$i?>, 0, '<?= $gchart_xname[$i] ?>');
        <? endforeach ?>
        data1.setValue(<?=$i?>, 1, <?= $gchart['freelance'][$i] ?>);
        data1.setValue(<?=$i?>, 2, <?= $gchart['contests'][$i] ?>);
        data1.setValue(<?=$i?>, 3, <?= $gchart['total'][$i] ?>);
    <? endfor ?>

    var chart1 = new google.visualization.LineChart(document.getElementById("revenue_chart"));
    chart1.draw(data1, {width: 700, height: 300, title: <?="'" . $chart_type . " by " . $interval . "'"?>});
  }
--></script>