<?= form_hidden('change_url', $change_url) ?>
<div id="content" class="tag-grid-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span11"><?= $title ?></h1>
        <div class="span1">
          <a title="switch to list view" href="<?= site_url('tags/list/all/' . join('/', array_keys($lastTags))) ?>" class="btn pull-right grid-list-toggle icon-list"></a>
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
            <?
              $columns = 4;
              $max = count($projectIds);

              $i = 0;
              foreach ($projectIds as $projectId)
              {
                if (($i % $columns) == 0)
                {
                  // end a row div for every 4th iteration (except the
                  // first)
                  if ($i)
                  {
                    echo '</div>';
                  }

                  // start a row div for every 4th iteration
                  echo '<div class="row">';
                }

                // render each column
                echo '<div class="span3">';
                $this->load->view('tags/element.php', array('project_id' => $projectId));
                echo '</div>';

                $i++;
              }

              // end a row div because we're guaranteed to have started
              // one
              echo '</div>';
            ?>

            <div class="pagination pagination-centered">
              <?= $this->pagination->create_links() ?>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>
