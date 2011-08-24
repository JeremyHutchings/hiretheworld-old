<pre><?= print_r($post) ?></pre>
<? $items = array_slice($list, 0, 7) ?>
<? foreach ( $items as $res ): ?>
  <? $res = (object)$res ?>
  <div class="result">
    <a href="" class="large"><?= $res->project_name ?></a>
    <pre><? var_dump($res) ?></pre>
  </div>
<? endforeach ?>