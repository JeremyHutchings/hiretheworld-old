<?= form_hidden('change_url', $change_url) ?>
<div id="content" class="tag-list-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span11"><?= $title ?></h1>
        <div class="span1">
          <a title="switch to grid view" href="<?= site_url('tags/grid/all/' . join('/', array_keys($lastTags))) ?>" class="btn pull-right grid-list-toggle icon-th"></a>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">
          <div class="well-inner">

            <? // filter section ?>
            <div class="row filter">
              <div class="span3">
                <?= form_dropdown('categories', $categories, $category, 'class="categories" id="categories"') ?>
              </div>
              <div class="span8-5">
                <?= form_hidden('tags', '') ?>
                <select id="tags" class="tags-dropdown" multiple name="tags[]" data-placeholder="Select Tags">
                  <? foreach ($filterTags as $key => $tag): ?>
                    <option value="<?= $tag ?>" <?= (isset($lastTags[$key])) ? 'selected' : '' ?>><?= $tag ?></option>
                  <? endforeach ?>
                </select>
              </div>
            </div>

            <? // body section ?>
            <div class="row">

              <? // bar list ?>
              <div class="span8-5 bar-list">
                <? $last_header = '' ?>
                <? foreach ($tagGroupCounts as $tag): ?>
                  <?
                    $url = $tag->tag_url;
                    $count = $tag->count;
                    $normalized = round($tagGroupNormalized[$url] * 100);

                    $header = strtoupper($url[0]);
                    if ($header != $last_header)
                    {
                      if (!empty($last_header))
                      {
                        echo "</ul>";
                        echo "<hr>";
                      }

                      echo "<h3>{$header}</h3>";
                      echo "<ul>";

                      $last_header = $header;
                    }

                    $name = Tag::synthesizeTagNames($url);
                  ?>
                  <li class="tag-element">
                    <? $grid_url = "/tags/grid/{$url}";?>
                    <a href="<?= $grid_url ?>" rel="tag" class="tag-complement" style="width:<?= 100 - $normalized ?>%" title="<?= $count ?> designs tagged with <?= $name ?>"></a>
                    <a href="<?= $grid_url ?>" rel="tag" class="tag" style="width:<?= $normalized ?>%" title="<?= $count ?> designs tagged with <?= $name ?>">
                      <span class="tag-count"><?= $count ?></span>
                      <span class="tag-name"><?= $name ?></span>
                    </a>
                  </li>
                <? endforeach ?>
                </ul>
              </div>

              <? // latest tagged elements ?>
              <div class="span3 featured">
                <div class="latest">
                  Latest Tagged <a href="/tags/list/logo/" rel="tag">Logo</a>
                </div>
                <?
                  // 36 is the logo project type tag
                  $project_ids = Tag::getTaggedThings(36, true, 1);
                  $this->load->view('tags/element.php', array('project_id' => $project_ids[0]));
                ?>

                <div class="latest">
                  Latest Tagged <a href="/tags/list/web/" rel="tag">Website</a>
                </div>
                <?
                  // 542 is the web industry tag
                  $project_ids = Tag::getTaggedThings(542, true, 1);
                  $this->load->view('tags/element.php', array('project_id' => $project_ids[0]));
                ?>

                <?
                  // pick a random tag from this page
                  $tag = $tagGroupCounts[array_rand($tagGroupCounts)];
                ?>
                <div class="latest">
                  Latest Tagged <a href="/tags/list/<?= $tag->tag_url ?>/" rel="tag"><?= Tag::synthesizeTagNames($tag->tag_url) ?></a>
                </div>
                <?
                  $project_ids = Tag::getTaggedThings($tag->id, true, 1);
                  $this->load->view('tags/element.php', array('project_id' => $project_ids[0]));
                ?>

              </div>

            </div>

            <div class="pagination pagination-centered">
              <?= $this->pagination->create_links() ?>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>
