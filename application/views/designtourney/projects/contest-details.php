<div id="design-categories" class="container">
  <div class="span-23 box">
    <div class="boxContent">
      <h1 class="title">Design Contest Details</h1>
      <div class="span-23">
        <div class="span-11">
          <h5>Continue on with our most popular setting:</h5>
        </div>
        <div class="span-11 button-container silver">
          <a href="#" class="action go-right right">Start Your Contest</a>
          <h5>Standard Contest</h5>
          <p>Total: $###</p>
        </div>
      </div>

      <div class="span-23 or">
        <p>OR</p>
      </div>

      <div class="span-23">
        <h5>Choose &amp; customize your settings:</h5>
      </div>

      <div class="span-23 budget-level">
        <table>
          <thead>
            <tr>
              <th class="first">Choose your feature set:</th>
              <th>
                <div class="budget-type">Budget</div class="budget-type">
                <div class="budget-level-top">
                  <div class="price">$235</div>
                </div>
                <div class="budget-level-bottom">
                </div>
              </th>
              <th class="popular">
                <div class="budget-type">Standard</div class="budget-type">
                <div class="budget-level-top">
                  <div class="price">$465</div>
                  <p class="popular">Most Popular</p>
                </div>
                <div class="budget-level-bottom popular">
                </div>
              </th>
              <th>
                <div class="budget-type">Pro</div class="budget-type">
                <div class="budget-level-top">
                  <div class="price">$765</div>
                </div>
                <div class="budget-level-bottom">
                </div>
              </th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <td class="feature"></td>
              <td class="feature-col first"></td>
              <td class="feature-col popular"></td>
              <td class="feature-col last"></td>
            </tr>
          </tfoot>
          <tbody>
            <tr>
              <td class="feature"><span class="tip" title="Unlike traditional design firms, purchasing a design through us grants you exclusive ownership rights. We take care of all that paperwork for you.">Legal Contract</span></td>
              <td class="inc feature-col first"><img src="/application/images/checkmark.png" alt="Included" /></td>
              <td class="inc feature-col popular"><img src="/application/images/checkmark.png" alt="Included" /></td>
              <td class="inc feature-col last"><img src="/application/images/checkmark.png" alt="Included" /></td>
            </tr>
            <tr>
              <td class="feature"><span>Quality of Designers</span></td>
              <td class="opt feature-col first">Good</td>
              <td class="inc feature-col popular">Great</td>
              <td class="inc feature-col">Best</td>
            </tr>
            <tr>
              <td class="feature"><span>Number of Designs Expected</span></td>
              <td class="opt feature-col first">40+ designs</td>
              <td class="inc feature-col popular">60+ designs</td>
              <td class="inc feature-col">90+ designs</td>
            </tr>
            <tr>
              <td class="feature"><span class="tip" title="todo: Tip text here">Promotion to Top Designers</span></td>
              <td class="opt feature-col first">Optional</td>
              <td class="inc feature-col popular"><img src="/application/images/checkmark.png" alt="Included" /></td>
              <td class="inc feature-col"><img src="/application/images/checkmark.png" alt="Included" /></td>
            </tr>
            <tr>
              <td class="feature"><span>Promotion Priority</span></td>
              <td class="opt feature-col first">Last</td>
              <td class="inc feature-col popular">Third</td>
              <td class="inc feature-col">Second</td>
            </tr>
            <tr>
              <td class="feature"><span>Contest Length</span></td>
              <td class="opt feature-col first">7 days</td>
              <td class="inc feature-col popular">7 days</td>
              <td class="inc feature-col">3 - 11 days</td>
            </tr>
          </tbody>
        </table>

    <div class="span-23">
      <h5>Choose &amp; customize your settings:</h5>
    </div>

    <div class="span-23 budget-level">
      <table>
        <thead>
          <tr>
            <th class="first">Choose your feature set:</th>
            <th>
              <div class="budget-type">Budget</div class="budget-type">
              <div class="budget-level-top">
                <div class="price"><?= $project_type->minimum_price * $project->budgetType( 'budget' )->prize_multiplier ?></div>
              </div>
              <div class="budget-level-bottom">
              </div>
            </th>
            <th class="popular">
              <div class="budget-type">Standard</div class="budget-type">
              <div class="budget-level-top">
                <div class="price"><?= $project_type->minimum_price * $project->budgetType( 'standard' )->prize_multiplier ?></div>
                <p class="popular">Most Popular</p>
              </div>
              <div class="budget-level-bottom popular">
              </div>
            </th>
            <th>
              <div class="budget-type">Pro</div class="budget-type">
              <div class="budget-level-top">
                <div class="price"><?= $project_type->minimum_price * $project->budgetType( 'pro' )->prize_multiplier ?></div>
              </div>
              <div class="budget-level-bottom">
              </div>
            </th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td class="feature"></td>
            <td class="feature-col first"></td>
            <td class="feature-col popular"></td>
            <td class="feature-col last"></td>
          </tr>
        </tfoot>
        <tbody>
          <tr>
            <td class="feature"><span class="tip" title="Unlike traditional design firms, purchasing a design through us grants you exclusive ownership rights. We take care of all that paperwork for you.">Legal Contract</span></td>
            <td class="inc feature-col first"><img src="/application/images/checkmark.png" alt="Included" /></td>
            <td class="inc feature-col popular"><img src="/application/images/checkmark.png" alt="Included" /></td>
            <td class="inc feature-col last"><img src="/application/images/checkmark.png" alt="Included" /></td>
          </tr>
          <tr>
            <td class="feature"><span>Quality of Designers</span></td>
            <td class="opt feature-col first">Good</td>
            <td class="inc feature-col popular">Great</td>
            <td class="inc feature-col">Best</td>
          </tr>
          <tr>
            <td class="feature"><span>Number of Designs Expected</span></td>
            <td class="opt feature-col first">40+ designs</td>
            <td class="inc feature-col popular">60+ designs</td>
            <td class="inc feature-col">90+ designs</td>
          </tr>
          <tr>
            <td class="feature"><span class="tip" title="todo: Tip text here">Promotion to Top Designers</span></td>
            <td class="opt feature-col first">Optional</td>
            <td class="inc feature-col popular"><img src="/application/images/checkmark.png" alt="Included" /></td>
            <td class="inc feature-col"><img src="/application/images/checkmark.png" alt="Included" /></td>
          </tr>
          <tr>
            <td class="feature"><span>Promotion Priority</span></td>
            <td class="opt feature-col first">Last</td>
            <td class="inc feature-col popular">Third</td>
            <td class="inc feature-col">Second</td>
          </tr>
          <tr>
            <td class="feature"><span>Contest Length</span></td>
            <td class="opt feature-col first">7 days</td>
            <td class="inc feature-col popular">7 days</td>
            <td class="inc feature-col">3 - 11 days</td>
          </tr>
        </tbody>
      </table>

      <div class="span-23">
        <h2>Contest Preferences. You have selected a <strong>Blah Contest</strong></h2>
        <p>Customize your settings below or choose a different festure set.</p>

        <h3>Privacy Options</h3>
        <p>Is your company cyrrently in stealth mode? Customize your contest to meet 
        the unique needs of your business.</p>

        <div class="span-1"><?= form_checkbox(array( 'name' => 'stealth_mode', 'id' => 'stealth_mode', 'value' => 0, 'checked' => FALSE)); ?></div>
        <div class="span-22 append-bottom last">
          <?= form_label('Stealth Mode (+$69)', 'stealth_mode'); ?>
          <?= form_label('<span>Want to keep your contest out of the public eye? Stealth mode requires every designer
                  to sign a Non Disclosure Agreement prior to seeing your contest details. Your contest is also
                  excluded from search engines such as Google and Bing.</span>', 'stealth_mode'); ?>
        </div>

        <div class="span-1"><?= form_checkbox(array( 'name' => 'search_engine_exclusion', 'id' => 'search_engine_exclusion', 'value' => 0, 'checked' => FALSE)); ?></div>
        <div class="span-22 last">
          <?= form_label('Search Engine Exclusion (+$39)', 'search_engine_exclusion'); ?>
          <?= form_label('<span>Keep your entries out of the public search engines, such as Google and Bing.</span>', 'search_engine_exclusion'); ?>
        </div>

        <hr class="space" />
        <p>Want to keep all of your entires between you and the designer?</p>
        
        <div class="span-1"><?= form_checkbox(array( 'name' => 'search_engine_exclusion', 'id' => 'search_engine_exclusion', 'value' => 0, 'checked' => FALSE)); ?></div>
        <div class="span-22 append-bottom last">
          <?= form_label('Blind Mode (+$149)', 'blind_mode'); ?>
          <?= form_label('<span>During the course of the contest</span>', 'search_engine_exclusion'); ?>
        </div>

      </div>

      <h3>Promotion Options</h3>
      <hr class="space" />

      <h3>Contest Timeline</h3>
      <p>In a Standard Contest, the contest length is 7 days.  However if you need a faster contest or would like to take more time then you may choose a custom length between 3 to 11 days. (+19)</p>
              <div class="span-23 last prepend-top">
                  <div id="length" class="span-8 value-slider center"></div>
                  <input type="hidden" name="length" value="7">
              </div>

      <hr class="space" />
      <h3>Bonus Prize Options</h3>
      <p>Increase or add prizes to reward more designers for participating and doing a good job.  Higher prize amounts willa tttract a higher quality and quantity of designers than other similar projects.</p>
      <hr class="space" />
      <p>Note: if any single bonus is greather than $200 then you can own an additional logo.</p>

      <div class="span-22 prepend-1"><p>First Place Bonus Prize     $</p>
        <?= form_input('bonus_prize[]', ''); ?>
      </div>
        <a href="#">Add more prizes</a>
    </div>
    <a href="#">Add more prizes</a>
	</div>
  </div>
</div>
