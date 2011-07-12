<div id="contest-form">
  <div id="header-yellow">
    <div class="container">
      <h1>
        Fill Out Your Contest Information
      </h1>
    </div>
  </div>
  <div id="content">
    <div class="container prepend-top">
      <img src="<?= site_url('application/images/brief-progressbar-step1.png') ?>" alt="step 1" />
      <form id="brief-form" action="<?= HTW.'viral-contests/contests/process' ?>" method="post" enctype="multipart/form-data">
        <div class="span-24 align-right prepend-top">
          <a href="#" class="action large save">Save for later</a>
          <a href="#" class="action large confirm last">Continue to next step</a>
        </div>
        <div class="span-24 prepend-top">
          <div class="section span-24">
            <div class="section-header">
              <div class="span-3 design-contest-header">
                <?= $is_viral ? 'Viral' : 'Video' ?> Contest
              </div>
              <h1>Styles you like</h1>
            </div>
            <div class="span-23 prepend-1 prepend-top">
              <div class="span-1">
                <?= form_checkbox('all','all',set_checkbox('all','all',false)) ?>
              </div>
              <div class="span-22 last append-bottom">
                <?= form_label('I\'m not sure what I want','all') ?>
              </div>
            </div>
          </div>
        </div>
        <div class="span-24 prepend-top">
          <div class="section span-24">
            <div class="section-header">
              <div class="span-3 design-contest-header">
                Design Contest
              </div>
              <h1>Contest Information</h1>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-5 prepend-6">
                <?= form_label('Contest Name<br />( <span class="char-count">60</span> characters remaining )','name') ?>
              </div>
              <div class="span-13 last append-bottom">
                
                <div class="tooltip">
                  Give your project a fun name but be aware this field will appear in search engines.
                </div>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-5 prepend-6">
                <?= form_label('Provide a public description of your project<br />( <span class="char-count">160</span> characters remaining )','public_description') ?>
              </div>
              <div class="span-13 last append-bottom">

                <div class="tooltip">
                  Concisely tell our community what you are looking to have designed. Do not share any sensitive details in this section as it will be made visible to the world.
                </div>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-5 prepend-6">
                <?= form_label('Set your budget','') ?>
              </div>
            </div>
            <div class="span-24 append-bottom">
              <div class="span-5 prepend-6">
                <?= form_label('Choose your contest length','length') ?>
              </div>
            </div>
          </div>
        </div>
        
        <div class="span-24 align-right prepend-top">
          <a href="#" class="action large save">Save for later</a>
          <a href="#" class="action large confirm last">Continue to next step</a>
        </div>
      </form>
    </div>
  </div>
</div>