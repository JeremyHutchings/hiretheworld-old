<? if (!$project->status('Complete')) : ?>
<div class="portalContent winner-feedback">
  <p> Congratulations! Your entry has been selected as the winner.  </p>
  
  <? if ( !$this->auth_user->rated( $entryObject->winner(), 'user', 'idea_contests' ) and !$this->auth_user->rated( $entryObject->winner(), 'site', 'idea_contests' ) ): ?>
  <p>	Please fill out he following feedback survery for the Contest Holder to complete the contest and receive your payment.</p>
  	<form class="winner-feedback" method="post" action="<?= HTW.'idea-contests/projects/saveRating' ?>">
      <div class="span-22 last">
    		
    		<? if ( !$this->auth_user->rated( $entryObject->winner() ) ): ?>
	        <div class="span-22 last">
	          <div class="span-22 last">
	            <?= form_label('How would you rate the employer?') ?>
	          </div>
	          <div class="span-14 prepend-8 last">
	            <? foreach( $client_ratings as $rating ): ?>
	              <div class="span-14 last">
	                <div class="span-3">
	                  <?= $rating->name ?>:
	                </div>
	                <div class="span-11 last">
	                  <? for( $i=1; $i<=5; $i++ ): ?>
	                    <?= form_radio('client_rating['.$rating->id.']',$i,false,'class="rating required star-form-rating"') ?>
	                  <? endfor ?>
	                </div>
	              </div>
	            <? endforeach ?>
	          </div>
	        </div>
	        <div class="span-22 prepend-top last">
	          <div class="span-8">
	            <?= form_label('Do you have any comments on the employer?') ?>
	          </div>
	          <div class="span-14 last">
	            <?= form_textarea('comments_for_client','','class="span-9 last"') ?>
	          </div>
	        </div>
        <? endif ?>
        <? if ( !$this->auth_user->rated( $entryObject->winner() , 'site' ) ): ?>
	        <div class="span-22 last">
	          <div class="span-22 last">
	            <?= form_label('How would you rate Hiretheworld.com?') ?>
	          </div>
	          <div class="span-14 prepend-8 last">
	            <? foreach( $site_ratings as $rating ): ?>
	              <div class="span-14 last">
	                <div class="span-6">
	                  <?= $rating->name ?>:
	                </div>
	                <div class="span-8 last">
	                  <? for( $i=1; $i<=5; $i++ ): ?>
	                    <?= form_radio('site_rating['.$rating->id.']',$i,false,'class="rating required star-form-rating"') ?>
	                  <? endfor ?>
	                </div>
	              </div>
	            <? endforeach ?>
	          </div>
	        </div>
				  <div class="span-22 prepend-top last">
	          <div class="span-8">
	            <?= form_label('Do you have any comments on Hiretheworld.com?') ?>
	          </div>
	          <div class="span-14 last">
	            <?= form_textarea('site_comments','','class="span-9 last"') ?>
	          </div>
	        </div>
	      <? endif ?>
        <div class="span-4 prepend-19 prepend-top last">
          <a href="#" class="action submit-rating append-bottom">Submit</a>
        </div>
      </div>
      <?= form_hidden('project_winner_id', $entryObject->winner()->id) ?>
    </form>
  <? endif ?>
</div>
<? endif ?>

       	