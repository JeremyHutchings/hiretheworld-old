<? $this->load->view('admin/date-filter') ?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <table class="span-22">
      <thead>
        <tr>
          <th>Report</th>
          <? $period->set($start_date) ?>
          <? do{ ?>
            <th><?= $period->name() ?></th>
          <? }while( $period->next() ); ?>
        </tr>
      </thead>
      <tbody>

        <? // ACTIVE FREELANCERS // ?>
        <tr>
          <td><strong>Active Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $active_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($active_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?= $num ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // NEW FREELANCERS // ?>
        <tr>
          <td><strong>New Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $new_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($new_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?= $num ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // REPEAT FREELANCERS // ?>
        <tr>
          <td><strong>Repeat Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $repeat_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($repeat_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <?= $num ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // TOTAL FREELANCERS // ?>
        <tr>
          <td><strong>Total Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <td>
              <? if( isset($total_freelancers_key[$period->key()]) ) : ?>
                <?= $total_freelancers_key[$period->key()] ?>
              <? else : ?>
                0
              <? endif ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>   

        <? // PERCENTAGE FREELANCERS // ?>
        <tr>
          <td><strong>Total Freelancers Percentage</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <td>
              <?= round(($total_freelancers_key[$period->key()] / $total_users_key[$period->key()] ) * 100, 0) . '%' ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>       

      </tbody>
    </table>
  </div>
</div>