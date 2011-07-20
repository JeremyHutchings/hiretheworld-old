<div id="revenue">
  <div id="header-yellow">
    <div class="container">
      <div class="span-24">
        <h1>Promo Codes</h1>
      </div>
      <? $this->load->view('admin/admin-header') ?> 
    </div>
  </div>
  <div id="content">
    <div class="container">
      <div class="span-24 prepend-top last">
        <table>
          <tr>
            <th>Code</th>
            <th>Discount</th>
            <th>Expires</th>
            <th>Actions</th>
          <? foreach( $promo_codes as $code): ?>
            <tr>
              <td><?= $code->code ?></td>
              <td><?= $code->percentage ?></td>
              <td><?= format($code->expiry) ?></td>
              <td><a href="<?= site_url('admin/expirePromo/'.$code->id) ?>">Expire</a></td>
            </tr>
          <? endforeach ?>
        </table>
      </div>
      <div class="span-24 prepend-top">
        <form id="promo-form" method="post" action="<?= site_url('admin/addPromoCode') ?>">
        
        </form>
      </div>
    </div>
  </div>
</div>
