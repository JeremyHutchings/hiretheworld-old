<? $basic = $project->budgetType( 'budget' ); ?>
<? $standard = $project->budgetType( 'Standard' ); ?>
<? $pro = $project->budgetType( 'pro' ); ?>
<div class="span9" id="pricing">
  <h4 class="subheading">All packages include our Money-Back Guarantee <i class="icon-question-sign" title="Only Pay for Results You Love" data-content="We’re so confident you’ll receive a wonderful result, that we’ll refund 100% of your prize amount if you don’t find a design you love."></i>, Legal Ownership <i class="icon-question-sign" title="You Own It" data-content="Did you know that many traditional graphic design firms don’t grant you legal ownership over your designs? At HiretheWorld you get 100% ownership &amp; control over your artwork."></i> &amp Design Jury <i class="icon-question-sign" title="Free Market Research" data-content="Design Jury is an easy way to get friends, colleagues or customers to tell you which designs they like best &ndash; before you choose the final design."></i></h4>
  <div id="pricing-guide">
    <div class = "table">
      <div class = "trow title">
        <div class = "tcolumn">
          <h2>BUDGET</h2>
          <p>Great designs at an unbeatable price</p>
        </div>
        <div class = "tcolumn pro">
          <div class="tcell">
            <span class="popular-badge"></span>
            <h2>PRO</h2>
            <p>Attract better designers without breaking the bank</p>
          </div>
        </div>
        <div class = "tcolumn elite last">
          <h2>ELITE</h2>
          <p>An exclusive contest with only our best designers</p>
        </div>
      </div>
      <div class = "trow">
        <div class = "tcolumn">
          <p>40+ Designs</p>
        </div>
        <div class = "tcolumn pro larger">
          <p>85+ Designs</p>
        </div>
        <div class = "tcolumn elite larger last">
          <p>Unlimited revisions</p>
        </div>
      </div>
      <div class = "trow">
        <div class = "tcolumn">
          <div class="budget-badge"></div>
          <p>Some Professional and Elite designers</p>
        </div>
        <div class = "tcolumn pro">
          <div class="pro-badge"></div>
          <p>Professional and Elite designers only</p>
        </div>
        <div class = "tcolumn elite last">
          <div class="elite-badge"></div>
          <p>Elite designers only</p>
        </div>
      </div>

      <div class = "trow last">
        <div class = "tcolumn budget price">
          <p><?= money( $project->minimumPrize() * $basic->prize_multiplier + $basic->fee, true ) ?></p>
          <a href="#" id="basic-package" data-package-type="Basic" data-price="<?= money( $project->minimumPrize() * $basic->prize_multiplier + $basic->fee, true ) ?>" data-budget-type-id="<?= $basic->id ?>" class="select-package btn btn-success">Choose BUDGET</a>
        </div>
        <div class = "tcolumn pro price">
          <p><?= money( $project->minimumPrize() * $standard->prize_multiplier + $standard->fee, true ) ?></p>
          <a href="#" id="standard-package" data-package-type="Standard" data-price="<?= money( $project->minimumPrize() * $standard->prize_multiplier + $standard->fee, true ) ?>" data-budget-type-id="<?= $standard->id ?>" class="select-package btn btn-success">Choose PRO</a>
        </div>
        <div class = "tcolumn last price">
          <p><?= money( $project->minimumPrize() * $pro->prize_multiplier + $pro->fee, true ) ?></p>
          <a href="#" id="pro-package" data-package-type="Pro" data-price="<?= money( $project->minimumPrize() * $pro->prize_multiplier + $pro->fee, true ) ?>" data-budget-type-id="<?= $pro->id ?>" class="select-package btn btn-success">Choose ELITE</a>
        </div>
      </div>

    </div>
  </div>
</div>
