<div id="contract-terms" class="span-18 prepend-1 append-bottom">
  <form id="dispute-form" action="<?= site_url("freelance/assignments/processDisputePaymentDecline/{$assignment->id}/$invoice_id") ?>" method="post">
    <span class="span-12 last header-lg">
      Dispute Declined Payment Request
    </span>

    <span class="span-16 last">
      <p>Most disputes arise because of a misunderstanding or miscommunication, so it stands to reason that many of these can be resolved once constructive communication is restored. Dispute mediation can be a time consuming and expensive process, we recommend the following these steps before raising a dispute:</p>
      <ul>
        <li>Make contact with the designer and identify where the confusion lies.
          <ul>
            <li>HiretheWorld only becomes involved if the disputing party can demonstrate a genuine effort to resolve the situation.</li>
          </ul>
        </li>
        <li>Try to identify how the confusion arose.</li>
        <li>Try to reach a solution that suits both parties and clarifies the situation.
          <ul>
            <li>If a solution still cannot be reached between the two parties, then a third party may be required.</li>
          </ul>
        </li>
        <li>Immediately ask the designer to stop working on the project</li>
        <li>Submit a description of the situation and your desired outcome in the box below and HiretheWorld staff will investigate the situation.</li>
      </ul>
    </span>

    <div class="span-12 last">
      <?= form_textarea('note', '', 'class="dispute-note required"') ?>
    </div>

    <div class="span-10 prepend-top append-bottom">
      <a class="action small last right" href="#" id="btn-submit">Submit</a>
      <a class="action small silver right" href="<?= site_url('freelance/assignments/payments/' . $assignment->id) ?>">Cancel</a>
    </div>
  </form>
</div>
