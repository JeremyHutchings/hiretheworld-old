<? $this->load->view('admin/date-filter') ?>
<div id="content">
  <div id="report" class="span-24 prepend-top last">
    <h2>Freelancers Stats</h2>
    <table>
      <thead>
        <tr>
          <th class="span-4">Freelancer Accounts</th>
          <? 
          $period->set($start_date);
          do 
          { 
            echo '<th>' .$period->name() .'</th>';
          } 
          while( $period->next() );
          ?>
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

        <? // NEW INACTIVE FREELANCERS // ?>
        <tr>
          <td><strong>New Prospective Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <? $num = 0 ?>
            <? foreach ( $new_inactive_freelancers as $index=>$cur ) : ?>
              <? if( $cur->array_key == $period->key() ) : ?>
                <? $num = $cur->cnt ?>
                <? unset($new_inactive_freelancers[$index]) ?>
                <? break ?>
              <? endif ?>
            <? endforeach ?>
            <td>
              <? 
              $filter = array(
                'prospective_freelancer[min]='.$period->firstDate(),
                'prospective_freelancer[max]='.$period->lastDate());
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // TOTAL FREELANCERS // ?>
        <tr>
          <td><strong>Total Freelancers</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <td>
              <? if( isset($total_freelancers_key[$key]) ): ?>
              <? 
              $filter = array(
                'activity[entries]=on',
                'activity[applications]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>">
                <?= $total_freelancers_key[$key] ?>
              </a>
            <? else: ?>
              &nbsp;
            <? endif; ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>   

        <? // PERCENTAGE FREELANCERS // ?>
        <tr>
          <td><strong>Percent of Users</strong></td>
          <? $period->set($start_date) ?>
          <? do { ?>
            <td>
              <?= round(($total_freelancers_key[$period->key()] / $total_users_key[$period->key()] ) * 100, 0) . '%' ?>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>       

        <? // ACTIVE FREELANCERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Active</strong></td>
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
              <? 
              $filter = array(
                'active_freelancer[min]='.$period->firstDate(),
                'active_freelancer[max]='.$period->lastDate());
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // NEW FREELANCERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;New</strong></td>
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
              <?
              $filter = array(
                'active_freelancer[min]='.$period->firstDate(),
                'active_freelancer[max]='.$period->lastDate(),
                'active_freelancer[new]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

        <? // REPEAT FREELANCERS // ?>
        <tr>
          <td><strong>&nbsp;&nbsp;Repeat</strong></td>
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
              <?
              $filter = array(
                'active_freelancer[min]='.$period->firstDate(),
                'active_freelancer[max]='.$period->lastDate(),
                'active_freelancer[repeat]=on');
               ?>
              <a href="<?= site_url('admin/listUsers').'?'.implode('&',$filter) ?>"><?= $num ?></a>
            </td>
          <? } while( $period->next() ) ; ?>
        </tr>

      </tbody>
    </table>
  </div>
</div>