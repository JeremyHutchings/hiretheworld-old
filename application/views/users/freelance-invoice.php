<html>
<body>

<table style="margin:10px;border-collapse:collapse;font-size:10px;">
  <tr>
    <td width="150"><img src=<?= site_url("/application/images/htw_b_sm.png") ?> /></td>
    <td width="150"><h1>Invoice</h1></td>
  </tr>
  <tr>
    <td width="150" style="padding-top:20px; padding-right: 250px">
      HiretheWorld Suite 320<br />
      887 Great Northern Way<br />
      Vancouver BC Canada V5T 4T5<br />
      Phone 1-888-771-9675
    </td>
    <td width="150">
      <strong>Date: </strong><?= format( $financial->created ) ?><br />
      <strong>Invoice #: </strong><?= $financial->id ?><br />
      <strong>GST / HST #: </strong>82814 8668 RT0001 <br />
      <strong>Payment type: </strong><?= financial_description($financial, $source ) ?>
    </td>
  </tr>
  <tr>
    <td width="150" style="padding-top:20px;">
      <strong>Bill to: </strong><br />
      <?= $source->job()->owner()->_html->first_name.' '.$source->job()->owner()->_html->last_name ?> ( <?= $source->job()->owner()->_html->user_name ?> )<br />
      <?= $source->job()->owner()->_html->company_name ?>
    </td>
    <td width="150">&nbsp;</td>
  </tr>
  <tr>
    <td width="150" style="padding-top:20px;">
      <strong><?= $source->job()->_html->title ?></strong><br />
      <?= $financial->note ?>
    </td>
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
    <td class="header" colspan="3">Description</td>
    <td class="header">Total Amount</td>
  </tr>
  <tr>
    <td class="content">1</td>
    <td class="content" colspan="3">Payment for Freelance Assignment "<?= $source->application()->_html->provider_title ?>"</td>
    <td class="content"><?= money( abs( $financial->amt_total - $financial->amt_tax ) ) ?></td>
  </tr>
  <tr><td class="vspacer" colspan="5">&nbsp;</td></tr>
  <tr>
    <td class="vspacer" colspan="2">&nbsp;</td>
    <td class="header" colspan="2">Cost Breakdown</td>
    <td class="header">Amount</td>
  </tr>
  <tr>
    <td class="" colspan="2">&nbsp;</td>
    <td class="content" colspan="2">Payment to <?=$source->provider()->_html->displayLegalName() ?></td>
    <td class="content"><?= money($auth_user_owns_invoice ? $financial->rawTotal() : $financial->amt_freelancer) ?></td>
  </tr>
  <? if (!$auth_user_owns_invoice): ?>
    <tr>
      <td class="" colspan="2">&nbsp;</td>
      <td class="content" colspan="2">HTW Commission</td>
      <td class="content"><?= money( $financial->amt_htw ) ?></td>
    </tr>
  <? endif ?>
  <? if ($financial->amt_tax > 0): ?>
    <tr>
      <td class="" colspan="2">&nbsp;</td>
      <td class="content" colspan="2">Commission Tax (<?= number_format($source->taxRate() * 100, 2) ?>%)</td>
      <td class="content"><?= money($financial->amt_tax) ?></td>
    </tr>
  <? endif ?>
  <tr>
    <td class="" colspan="2">&nbsp;</td>
    <td class="content" colspan="2"><strong>Total (USD)</strong></td>
    <td class="content"><?= money( abs( $financial->amt_total ) ) ?></td>
  </tr>
</table>
<table>
  <tr><td style="padding-top: 15px">&nbsp;</td></tr>
  <tr><td style="padding-left:180px"><strong>Thank you for your business</strong></td></tr>
</table>

</body>
</html>