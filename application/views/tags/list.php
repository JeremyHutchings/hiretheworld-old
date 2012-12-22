<div id="content" class="tag-list-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12"><?= $title ?></h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">
          <div class="well-inner">

            <div class="row">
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
                    <a href="#" class="tag-complement" style="width:<?= 100 - $normalized ?>%" title="<?= $count ?> designs tagged with <?= $name ?>"></a>
                    <a href="#" class="tag" style="width:<?= $normalized ?>%" title="<?= $count ?> designs tagged with <?= $name ?>">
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
                  Latest Tagged Logo
                </div>
                <div class="set-wrapper">
                  <div class="set">
                    <div class="thumb">
                      <img alt="New Logo Design for TheSilverPlan.com" src="https://s3.amazonaws.com/htwdev/dt-contest-entries/thumbs/45090/canada-logo-design.png" class="portfolio-thumb">
                    </div>
                    <div class="set-info-overlay hide">
                      <h3 class="set-title">set title</h3>
                      <div class="set-description">set description</div>
                      <div class="last-modified">last modified</div>
                      <div class="set-count">set count</div>
                    </div>
                    <div class="set-stats">
                      <div class="project-stats">
                        project stats
                      </div>
                    </div>
                  </div>
                </div>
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
