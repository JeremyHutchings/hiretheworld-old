<div id="report" class="span-24">
  <div class="span-24 prepend-top">
    <p>These users haven't been reviewed for their suitability for use in marketing yet. Go through them and choose yes or no for each one and choose a niche that the user falls into.</p>
  </div>
  <table>
    <thead>
      <tr>
        <th class="first span-1" rowspan=2>User Name</th>
        <th class="span-4" rowspan=2>Contact</th>
        <th class="span-1" rowspan=2>Profile</th>
        <th class="span-1" rowspan=2>Total Earned</th>
        <th class="span-1" rowspan=2>Niche</th>
        <th class="span-2" rowspan=2>Flag for Marketing?</th>
      </tr>
    </thead>
    <tbody>
    <? foreach ($users as $user): $userObject = $userObject->load($user) ?>
      <tr>
        <td class="first">
          <a href ="<?= site_url('profile').$user->user_name ?>"><?= $user->user_name ?></a>
        </td>
        <td>
          <?= $user->first_name.' '.$user->last_name ?><br/>
          <?= $user->email_address ?><br/>
          <? $address = $userObject->address() ?>
          <?= $address->countryCode().'-'.$address->areaCode().'-'.$address->phoneNumber() ?><br/>
          <?= $address->country()->name ?>
        </td>
        <td>
          <?= $user->profile_completeness.'%' ?>
        </td>
        <td>
          <?= money($user->total) ?>
        </td>
        <td>
            <?= form_open('admin/updateMktMaterial') ?>
            <?= form_multiselect('niches[]',$niches) ?>
          </td>
          <td>
            <?= form_hidden('user-id', $user->id) ?>
            <?= form_hidden('pageNum', $pageNum) ?>
            <? if($selected == 'waiting'): ?>
              <?= form_submit('Yes', 'Yes') ?>
              <?= form_submit('No', 'No') ?>
            <? elseif($selected == 'rejected'): ?>
              <?= form_submit('Yes', 'Yes') ?>
            <? else: ?>
              <?= form_submit('Yes', 'Update') ?>
              <?= form_submit('No', 'Remove') ?>
            <? endif ?>
            <?= form_close() ?>
            </form>
           </td>
      </tr>
    <? endforeach ?>
    </tbody>
  </table>
</div>
