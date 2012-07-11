<?php if (!defined('APPLICATION')) exit();

// Conversations
$Configuration['Conversations']['Version'] = '2.0.18';

// Database
$Configuration['Database']['Name'] = 'htw';
$Configuration['Database']['Host'] = 'localhost';
$Configuration['Database']['User'] = 'root';
$Configuration['Database']['Password'] = '';

// EnabledApplications
$Configuration['EnabledApplications']['Vanilla'] = 'vanilla';

// EnabledPlugins
$Configuration['EnabledPlugins']['HtmLawed'] = 'HtmLawed';
$Configuration['EnabledPlugins']['ProxyConnectManual'] = TRUE;
$Configuration['EnabledPlugins']['ProxyConnect'] = TRUE;
$Configuration['EnabledPlugins']['VanillaStats'] = TRUE;
$Configuration['EnabledPlugins']['Tagging'] = TRUE;
$Configuration['EnabledPlugins']['Quotes'] = TRUE;
$Configuration['EnabledPlugins']['Signatures'] = TRUE;
$Configuration['EnabledPlugins']['SplitMerge'] = TRUE;
$Configuration['EnabledPlugins']['LastEdited'] = TRUE;
$Configuration['EnabledPlugins']['Gravatar'] = TRUE;
$Configuration['EnabledPlugins']['Emotify'] = TRUE;
$Configuration['EnabledPlugins']['Analytics'] = TRUE;
$Configuration['EnabledPlugins']['RoleTitle'] = TRUE;
$Configuration['EnabledPlugins']['ThankfulPeople'] = TRUE;
$Configuration['EnabledPlugins']['VanillaSEO'] = TRUE;
$Configuration['EnabledPlugins']['WhosOnline'] = TRUE;

// Garden
$Configuration['Garden']['Title'] = 'HiretheWorld Forum';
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
$Configuration['Garden']['InstallationID'] = '0BC5-71A86945-E12A7BC1';
$Configuration['Garden']['InstallationSecret'] = 'cee8ba9ba3183eac0bb8e20506c752151a1cb40e';
$Configuration['Garden']['Theme'] = 'HTW';
$Configuration['Garden']['Logo'] = '2NMBQYBTQ8QI.png';

// Modules
$Configuration['Modules']['Vanilla']['Panel'] = array('NewDiscussionModule', 'CategoriesModule', 'TagModule', 'LinkModule');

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
$Configuration['Plugins']['Signatures']['Enabled'] = TRUE;
$Configuration['Plugins']['SEO']['Enabled'] = TRUE;
$Configuration['Plugins']['SEO']['DynamicTitles']['categories_all'] = 'All Categories on %garden%';
$Configuration['Plugins']['SEO']['DynamicTitles']['category_single'] = '%category% Discussions on %garden%';
$Configuration['Plugins']['SEO']['DynamicTitles']['category_discussions'] = 'View Discussions and Categories on %garden%';
$Configuration['Plugins']['SEO']['DynamicTitles']['activity'] = 'Recent Activity on %garden%';
$Configuration['Plugins']['SEO']['DynamicTitles']['discussions'] = 'Recent Discussions on %garden%';
$Configuration['Plugins']['SEO']['DynamicTitles']['discussion_single'] = '%title% - %category% Discussions on %garden%';
$Configuration['Plugins']['SEO']['DynamicTitles']['search_results'] = '%search% - Search Results on %garden%';

// Routes
$Configuration['Routes']['DefaultController'] = 'a:2:{i:0;s:11:"discussions";i:1;s:8:"Internal";}';

// Vanilla
$Configuration['Vanilla']['Version'] = '2.0.18';
$Configuration['Vanilla']['Comments']['AutoOffset'] = TRUE;
$Configuration['Vanilla']['Comments']['AutoRefresh'] = '10';
$Configuration['Vanilla']['Comments']['PerPage'] = '15';
$Configuration['Vanilla']['AdminCheckboxes']['Use'] = FALSE;
$Configuration['Vanilla']['Discussions']['PerPage'] = '15';
$Configuration['Vanilla']['Archive']['Date'] = '';
$Configuration['Vanilla']['Archive']['Exclude'] = FALSE;

// WhosOnline
$Configuration['WhosOnline']['Frequency'] = '5';
$Configuration['WhosOnline']['Location']['Show'] = 'discussion';
$Configuration['WhosOnline']['Hide'] = '1';

// Last edited by michellengai (24.84.201.210)2011-11-07 17:23:34