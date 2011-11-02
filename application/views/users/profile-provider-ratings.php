<div id="feedbackSummary" class="span-7 append-bottom">
<? if (count($this->feedback)>0): ?>
  <div class="span-7 header-lg last"><strong>Feedback</strong></div>
  <span itemscope="itemscope" itemtype="http://schema.org/AggregateRating">
    <meta itemprop="ratingValue" content="<?= $this->feedback_score ?>" />
    <meta itemprop="bestRating" content="5" />
    <meta itemprop="reviewCount" content="<?= round($this->feedback[0]->rating_count) ?>" />
  </span>
  <? foreach ($this->feedback as $cur): ?>
  <div itemscope="itemscope" itemtype="http://schema.org/AggregateRating" class="span-7 last">
    <div itemprop="name" class="span-3"><?= _htmltransform($cur->name) ?></div>
    <div class="span-3 align-right"><?= starRating(round($cur->value)) ?></div>
    <meta itemprop="ratingValue" content="<?= round($cur->value) ?>" />
    <meta itemprop="bestRating" content="5" />
    <meta itemprop="reviewCount" content="<?= round($cur->rating_count) ?>" />
  </div>
  <? endforeach ?>
<? else: ?>
  <div class="span-7 header-lg last"><strong>This person did not work yet</strong></div>
<? endif ?>
</div>
