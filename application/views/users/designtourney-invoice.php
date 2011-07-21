<html>
<body>

<table style="margin:10px;border-collapse:collapse;font-size:10px">
  <tr>
    <td width="150"><img src=<?= site_url("/application/images/htw_b_sm.png") ?> /></td>
    <td width="150"><h1>Invoice</h1></td>
  </tr>
  <tr>
    <td width="150" style="padding-top:20px; padding-right: 250px">
      Hiretheworld.com
      Innovation Offrice
      89000 Nelson Way, MTF Room #230<br />
      Burnaby BC Canada V5A 4W9<br />
      Phone 1-888-771-9675<br />
      Fax 778-782-3477
    </td>
    <td>
      <strong>Date: </strong><?= format( $financial->date ) ?><br />
      <strong>Invoice #: </strong><?= $financial->id ?><br />
      <strong>GST / HST #: </strong>82814 8668 RT0001
    </td>
  </tr>
  <tr>
    <td width="150" style="padding-top:20px;">
      <strong>Bill to: </strong><br />
      <?= $project->owner()->_html->first_name.' '.$project->owner()->_html->last_name ?> ( <?= $project->owner()->_html->user_name ?> )<br />
      <?= $project->owner()->_html->company_name ?><br />
    </td>
    <td width="150">&nbsp;</td>
  </tr>
</table>

<style type="text/css">
table.invoice-list
{
  border-collapse: collapse;
  margin-left: 37px;
  font-size: 10px;
}

table.invoice-list td.vspacer
{
  height: 20px;
}

table.invoice-list td.ahelper
{
  height: 1px;
}

table.invoice-list td.header
{
  background-color: #FECE02;
  border: 1px solid black;
  font-weight: bold;
  padding: 5px;
  text-align: center;
}

table.invoice-list td.content
{
  border: 1px solid black;
  padding: 5px;
  vertical-align: top;
}

table.invoice-list td.c1
{
  width: 75px;
}

table.invoice-list td.c2
{
  width: 225px;
}

table.invoice-list td.c3
{
  width: 25px;
}

table.invoice-list td.c4
{
  width: 100px;
}

table.invoice-list td.c5
{
  width: 100px;
}
</style>

<table class="invoice-list">
  <tr>
    <td class="ahelper c1">&nbsp;</td>
    <td class="ahelper c2">&nbsp;</td>
    <td class="ahelper c3">&nbsp;</td>
    <td class="ahelper c4">&nbsp;</td>
    <td class="ahelper c5">&nbsp;</td>
  </tr>
  <tr><td class="vspacer" colspan="5">&nbsp;</td></tr>
  <tr>
    <td class="header">Quantity</td>
    <td class="header" colspan="2">Description</td>
    <td class="header">Unit Price</td>
    <td class="header">Amount</td>
  </tr>
  <? if( $listing_fee ): ?>
    <tr>
      <td class="content">1</td>
      <td class="content" colspan="2">Listing fee for "<?= $project->_html->name ?>"</td>
      <td class="content"><?= money( $listing_fee ) ?></td>
      <td class="content"><?= money( $listing_fee ) ?></td>
    </tr>
  <? endif ?>
  <? if( $commission ): ?>
    <tr>
      <td class="content">1</td>
      <td class="content" colspan="2">Creative Contest commission for "<?= $project->_html->name ?>"</td>
      <td class="content"><?= money( $commission ) ?></td>
      <td class="content"><?= money( $commission ) ?></td>
    </tr>
  <? endif ?>
  <? if( $adjustment < 0 ): ?>
    <tr>
      <td class="content">1</td>
      <td class="content" colspan="2">Discount for promo code "<?= $project->promoCode()->_html->code?>"</td>
      <td class="content"><?= money( $adjustment ) ?></td>
      <td class="content"><?= money( $adjustment ) ?></td>
    </tr>
  <? endif ?>
  <? if( count($features) > 0 ): ?>
    <? foreach($features as $feature): $feature_fee += $feature['price'] ?>
      <tr>
        <td class="content">1</td>
        <td class="content" colspan="2"><?= $feature['name'] ?> fee for "<?= $project->_html->name ?>"</td>
        <td class="content"><?= money( $feature['price']) ?></td>
        <td class="content"><?= money( $feature['price']) ?></td>
      </tr>
    <? endforeach ?>
  <? endif ?>
  <? if( $extension_fee ): ?>
    <tr>
      <td class="content">1</td>
      <td class="content" colspan="2">Contest Extension fee for "<?= $project->_html->name ?>"</td>
      <td class="content"><?= money( $extension_fee ) ?></td>
      <td class="content"><?= money( $extension_fee ) ?></td>
    </tr>
  <? endif ?>
  <tr><td class="vspacer" colspan="5">&nbsp;</td></tr>
  <tr>
    <td class="" colspan="2">&nbsp;</td>
    <td class="content" colspan="2">Subtotal</td>
    <td class="content"><?= money( $subtotal ) ?></td>
  </tr>
  <tr>
    <td class="" colspan="2">&nbsp;</td>
    <td class="content" colspan="2">Tax</td>
    <td class="content"><?= number_format( $project->taxRate() * 100, 2 ) ?>%</td>
  </tr>
  <tr>
    <td class="" colspan="2">&nbsp;</td>
    <td class="content" colspan="2">Subtotal plus Tax</td>
    <td class="content"><?= money( $subtotal * (1 + $project->taxRate() ) )?></td>
  </tr>
  <tr>
    <td class="" colspan="2">&nbsp;</td>
    <td class="content" colspan="2">Prize minus Commission</td>
    <td class="content"><?= money( $prize_amount - $commission ) ?></td>
  </tr>
  <tr>
    <td class="" colspan="2">&nbsp;</td>
    <td class="content" colspan="2"><strong>Total (USD)</strong></td>
    <td class="content"><?= money( $total ) ?></td>
  </tr>
</table>
<table>
  <tr><td style="padding-top: 15px">&nbsp;</td></tr>
  <tr><td style="padding-left:180px"><strong>Thank you for your business</strong></td></tr>
</table>

</body>
</html>
