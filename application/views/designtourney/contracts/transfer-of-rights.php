<div style="margin:10px">
<h2>AGREEMENT OF DESIGN TRANSFER OF RIGHTS</h2>

<h3>Project Leader Contact Information:</h3>
<p>
	<?= $project->owner()->_html->displayName() ?>
  <br />
	<?= $project->owner()->_html->email_address ?>
	<br />
	<?= $project->owner()->address()->country()->_html->name ?>
</p>
<h3>Designer Contact Information:</h3>
<p>
	<?= $project->winners($prize_rank)->entry()->designer()->_html->displayName() ?>
	<br />
	<?= $project->winners($prize_rank)->entry()->designer()->_html->email_address ?>
	<br />
	<?= $project->winners($prize_rank)->entry()->designer()->address()->country()->_html->name ?>
</p>
<p>
	This agreement is made on <?= date('M j, Y') ?> between <?= $project->owner()->_html->displayName() ?> ("Buyer") residing in the country of <?= $project->owner()->address()->country()->_html->name ?> and <?= $project->winners($prize_rank)->entry()->designer()->_html->displayName() ?> ("The Designer") residing in the country of <?= $project->winners($prize_rank)->entry()->designer()->address()->country()->_html->name ?>. The parties hereby agree as follows:
</p>
<ol>
	<li>
		Design (Logo or Otherwise): The designer/vendor agrees to provide the buyer with a vector file in .EPS format as well as a .JPG of the winning design. The designer/vendor also agrees to provide additional variations upon request including:
		<ul>
			<li>
				White Background, Colored Background, Black & White, and Solid Colors. Additional requested formats can include .AI and .PNG. All deliverables are referenced herein as defined as the ("Design"). Variation requests are required to take place within 2 weeks of selecting a winner.
			</li>
		</ul>
	</li>
	<li>
		Representation: The designer/vendor represents that, other than materials provided to the designer/vendor from the buyer, the design is a wholly original work and was not copied in part or whole from an existing Design or work or otherwise violates any intellectual property law or any other law or right belonging to a third party. The designer/vendor represents that they are the sole author or owner of the Design, and that the Design does not violate any patents, trademarks, service or copyrights of another person, form, or entity.
	</li>
	<li>
		Transfer of Ownership: The designer/vendor, upon purchase, thereby irrevocably transfers all rights, ownership, intellectual property interest and legal title of the Design to the buyer. The designer/vendor will not use the Design in any further or derivative work (except for display as an example of the designer's work for portfolio purposes except as indicated herein) nor offer to resell the Design to anyone else as the buyer obtains sole and exclusive ownership to the Design via the purchase: it cannot be resold.
	</li>
</ol>
<? if( isset($file) ): ?>
  <p>
    GRAPHICAL REPRESENTATION OF THE Design is below:
    <br /><br />
    <img src="<?= $file ?>" />
  </p>
<? endif ?>
</div>
