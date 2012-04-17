<?php if (!defined('APPLICATION')) exit();

// Conversations
$Configuration['Conversations']['Version'] = '2.0.18b2';

// Database
$Configuration['Database']['Name'] = 'htw';
$Configuration['Database']['Host'] = 'localhost';
$Configuration['Database']['User'] = 'root';
$Configuration['Database']['Password'] = '';

// EnabledApplications
$Configuration['EnabledApplications']['Vanilla'] = 'vanilla';
$Configuration['EnabledApplications']['Conversations'] = 'conversations';

// EnabledPlugins
$Configuration['EnabledPlugins']['HtmLawed'] = 'HtmLawed';
$Configuration['EnabledPlugins']['ProxyConnectManual'] = TRUE;
$Configuration['EnabledPlugins']['ProxyConnect'] = TRUE;
$Configuration['EnabledPlugins']['VanillaStats'] = TRUE;
$Configuration['EnabledPlugins']['Tagging'] = TRUE;
$Configuration['EnabledPlugins']['FileUpload'] = TRUE;
$Configuration['EnabledPlugins']['WhosOnline'] = FALSE;
$Configuration['EnabledPlugins']['Quotes'] = TRUE;
$Configuration['EnabledPlugins']['Signatures'] = TRUE;
$Configuration['EnabledPlugins']['SplitMerge'] = TRUE;
$Configuration['EnabledPlugins']['LastEdited'] = TRUE;
$Configuration['EnabledPlugins']['Gravatar'] = TRUE;
$Configuration['EnabledPlugins']['PrivateCommunity'] = TRUE;

// Modules
$Configuration['Modules']['Vanilla']['Panel'] = array('NewDiscussionModule', 'CategoriesModule', 'TagModule', 'LinkModule');

// Garden
$Configuration['Garden']['Title'] = 'Hire the World';
$Configuration['Garden']['Cookie']['Salt'] = '4H8D4KLIX8';
$Configuration['Garden']['Cookie']['Domain'] = '';
$Configuration['Garden']['Registration']['ConfirmEmail'] = FALSE;
$Configuration['Garden']['Registration']['Method'] = 'Connect';
$Configuration['Garden']['Registration']['CaptchaPrivateKey'] = '';
$Configuration['Garden']['Registration']['CaptchaPublicKey'] = '';
$Configuration['Garden']['Registration']['InviteExpiration'] = '-1 week';
$Configuration['Garden']['Registration']['ConfirmEmailRole'] = '3';
$Configuration['Garden']['Registration']['InviteRoles'] = 'a:5:{i:3;s:1:"0";i:4;s:1:"0";i:8;s:1:"0";i:32;s:1:"0";i:16;s:1:"0";}';
$Configuration['Garden']['Email']['SupportName'] = 'Hire the World';
$Configuration['Garden']['Version'] = '2.0.18b2';
$Configuration['Garden']['RewriteUrls'] = TRUE;
$Configuration['Garden']['CanProcessImages'] = TRUE;
$Configuration['Garden']['Installed'] = TRUE;
$Configuration['Garden']['PluginManager']['Search'] = 'a:1:{s:64:"C:\xampp\htdocs\hiretheworld\forum/plugins/ProxyConnect/internal";s:17:"ProxyConnect RIMs";}';
$Configuration['Garden']['Authenticator']['EnabledSchemes'] = 'a:2:{i:0;s:8:"password";i:1;s:5:"proxy";}';
$Configuration['Garden']['Authenticator']['DefaultScheme'] = 'proxy';
$Configuration['Garden']['Authenticators']['proxy']['Name'] = 'ProxyConnect';
$Configuration['Garden']['Authenticators']['proxy']['CookieName'] = 'VanillaProxy';
$Configuration['Garden']['SignIn']['Popup'] = FALSE;
$Configuration['Garden']['Errors']['MasterView'] = 'deverror.master.php';
$Configuration['Garden']['Html']['SafeStyles'] = FALSE;
$Configuration['Garden']['EditContentTimeout'] = '-1';
$Configuration['Garden']['PrivateCommunity'] = FALSE;
$Configuration['Garden']['UserAccount']['AllowEdit'] = FALSE;
$Configuration['Garden']['Profile']['ShowActivities'] = FALSE;

// Plugin
$Configuration['Plugin']['ProxyConnect']['IntegrationManager'] = 'proxyconnectmanual';

// Plugins
$Configuration['Plugins']['GettingStarted']['Dashboard'] = '1';
$Configuration['Plugins']['GettingStarted']['Plugins'] = '1';
$Configuration['Plugins']['GettingStarted']['Discussion'] = '1';
$Configuration['Plugins']['GettingStarted']['Registration'] = '1';
$Configuration['Plugins']['GettingStarted']['Categories'] = '1';
$Configuration['Plugins']['GettingStarted']['Profile'] = '1';
$Configuration['Plugins']['ProxyConnect']['Enabled'] = TRUE;
$Configuration['Plugins']['Voting']['Enabled'] = TRUE;
$Configuration['Plugins']['Tagging']['Enabled'] = TRUE;
$Configuration['Plugins']['FileUpload']['Enabled'] = TRUE;
$Configuration['Plugins']['Signatures']['Enabled'] = TRUE;

// Routes
$Configuration['Routes']['DefaultController'] = 'a:2:{i:0;s:11:"discussions";i:1;s:8:"Internal";}';

// Vanilla
$Configuration['Vanilla']['Version'] = '2.0.18b2';
$Configuration['Vanilla']['Comments']['AutoOffset'] = TRUE;
$Configuration['Vanilla']['Comments']['AutoRefresh'] = '10';
$Configuration['Vanilla']['Comments']['PerPage'] = '7';
$Configuration['Vanilla']['AdminCheckboxes']['Use'] = FALSE;
$Configuration['Vanilla']['Discussions']['PerPage'] = '33';
$Configuration['Vanilla']['Archive']['Date'] = '';
$Configuration['Vanilla']['Archive']['Exclude'] = FALSE;

// WhosOnline
$Configuration['WhosOnline']['Frequency'] = '5';
$Configuration['WhosOnline']['Location']['Show'] = 'discussion';
$Configuration['WhosOnline']['Hide'] = '1';

// Last edited by aafrooze (127.0.0.1)2011-06-30 10:06:29