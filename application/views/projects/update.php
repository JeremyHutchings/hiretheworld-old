<? $debug = false ?>
<pre><?= print_r($post) ?></pre>
<? $items = array_slice($list, 0, 7) ?>
<? foreach ( $items as $res ): ?>
  <? $res = (object)$res ?>
  <div class="result">
    <div class="<?= $res->project_status == 2 ? 'open' : 'closed' ?>" title="open design contest">
      <img src="<?= site_url('application/images/employers-profile-icons-design.png') ?>" title="design contest" class="project-icon" />
      <a href="" class="large"><?= $res->project_name ?></a>
      <div class="small">Design Contest: Logo</div>
    </div>
    <div class="project-info">
      <div class="budget">
        <div class="small">Budget</div>
        <div class="giant">$100 dollahz</div>
      </div>
      <div class="end-date">
        <div class="small">Estimated End Date</div>
        $100 dollahz
      </div>
      <div class="entries">
        <div class="small">Entries</div>
        $100 dollahz
      </div>
      <a href="<?= site_url() ?>" class="small action">
        Submit Entry
      <a>
    </div>
    <pre><? $debug and var_dump($res) ?></pre>
  </div>
<? endforeach ?>