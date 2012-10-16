<div id="content" class="browse-contests-container">
  <div class="container">

    <div class="row">
      <div class="page-header">
        <h1 class="span12">Browse Contests</h1>
      </div>
    </div>

    <div class="row">
      <div class="span12">
        <div class="well well-white">
          <div class="well-inner">

            <div class="row">
              <div class="span12">
                <?= form_dropdown('categories', $categories, '', 'class="categories" id="categories"') ?>
                <?= form_input('search', '', 'class="span6 search" id="search" placeholder="Search"') ?>
              </div>
            </div>

            <div class="row">
              <div class="span12 header text-center">
                <div class="row">
                  <div class="span6 text-left">
                    <div class="project-name">
                      Project Name
                    </div>
                  </div>
                  <div class="span1">
                    &nbsp;
                  </div>
                  <div class="span2">
                    Time Left
                  </div>
                  <div class="span1-5">
                    Entries
                  </div>
                  <div class="span1-5">
                    Prize
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="span12 element highlight text-center">
                <div class="row">
                  <div class="span6 text-left">
                    <div class="project-name">
                      <div class="element-block">
                        <div class="span5-5">
                          Project Name<br>
                          Project Name<br>
                          Project Name
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="span1">
                    <div class="element-block">
                      <img src="<?= site_url('application/images/icon/browse-icons-star.png') ?>">
                      <img src="<?= site_url('application/images/icon/browse-icons-lock.png') ?>">
                      <img src="<?= site_url('application/images/icon/browse-icons-blind.png') ?>">
                    </div>
                  </div>
                  <div class="span2">
                    <div class="element-block">
                      Time Left
                    </div>
                  </div>
                  <div class="span1-5">
                    <div class="element-block">
                      Entries
                    </div>
                  </div>
                  <div class="span1-5">
                    <div class="element-block">
                      <div class="span1-5">
                        <img class="pro" src="<?= site_url('application/images/icon/browse-icons-pro.png') ?>"><br/>
                        Price
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>
