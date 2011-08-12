<div class="span-24 last pagination">
<? $cur_page = 0; ?>
<? if( $page_number > 1 and $total_pages > $total_links ): ?>
  <span><a href="#" class="pagination" data="<?= 1 ?>">&lt;&lt;</a></span>
  <span><a href="#" class="pagination" data="<?= $page_number-1 ?>">&lt;</a></span>
<? endif ?>
<? if( $first_page > 1 ): ?>
  <span>...</span>
<? endif ?>
<? for( $i = 0; $i < min($total_links, $total_pages); $i++ ): ?>
  <? $cur_page = $first_page + $i; ?>
  <? if( $cur_page == $page_number ): ?>
  <span class="current-link current"><?= $cur_page ?></span>
  <? else: ?>
  <span class="page-2-link"><a href="#" class="pagination" data="<?= $cur_page ?>"><?= $cur_page ?></a></span>
  <? endif ?>
<? endfor ?>
<? if( $cur_page < $total_pages ): ?>
  <span>...</span>
<? endif ?>
<? if( $page_number < $total_pages and $total_pages > $total_links ): ?>
  <span><a href="#" class="pagination" data="<?= $page_number+1 ?>">&gt;</a></span>
  <span><a href="#" class="pagination" data="<?= $total_pages ?>">&gt;&gt;</a></span>
<? endif ?>
  &nbsp;(page <?= $page_number ?> of <?= $total_pages ?>)
</div>
