<h3>HiretheWorld Invoice</h3>
<p><a href="<?= site_url() ?>">HiretheWorld</a></p>
<p>Hello <?= $user->first_name; ?>,</p>
<p>
	This is an email receipt to acknowledge your payment, in the amount of $<?= number_format($project->amount(),2) ?> USD, paid to Crowdsource Networks Inc.:
</p>
<table style="margin:20px 0;">
  <tr>
    <td width="200"><strong>Subtotal</strong></td>
    <td>$<?= number_format($project->amount() - $project->tax(),2) ?> USD</td>
  </tr>
  <tr>
    <td><strong>Tax</strong></td>
    <td>$<?= number_format($project->tax(),2) ?> USD</td>
  </tr>
  <tr>
    <td><strong>Total</strong></td>
    <td>$<?= number_format($project->amount(),2) ?> USD</td>
  </tr>
</table>
<p>
	Good luck on your next design contest!
</p>
