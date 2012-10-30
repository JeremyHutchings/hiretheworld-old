<div class="online">
  <span class="show-online-minutes">Show users online from the last <?= form_input('minutes', $minutes, 'id="minutes"') ?> minutes:</span>
  <table id="data-container">
    <tr class="header-row">
      <th class="full_name">name</th>
      <th class="time_begin">first action</th>
      <th class="modified">last action</th>
      <th class="update_count">action count</th>
      <th class="ip_address">ip address</th>
      <th class="city">city</th>
      <th class="region">region</th>
      <th class="country">country</th>
      <th class="lat">lat</th>
      <th class="long">lon</th>
    </tr>
  </table><!-- data container -->
  <table id="template-container">
    <tr class="template-row">
      <td class="full_name">full_name</td>
      <td class="time_begin">time_begin</td>
      <td class="modified">modified</td>
      <td class="update_count">update_count</td>
      <td class="ip_address">ip_address</td>
      <td class="city">city</td>
      <td class="region">region</td>
      <td class="country">country</td>
      <td class="lat">lat</td>
      <td class="long">lon</td>
    </tr>
  </table><!-- template container -->
</div><!-- online -->
