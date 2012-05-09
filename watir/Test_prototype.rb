require 'rubygems'
require 'watir-webdriver'

$browser =  ARGV[0] unless ARGV[0].nil?
$browser = 'chrome' if $browser.nil?
$site = ARGV[1] unless ARGV[1].nil?
$site = 'http://test.localhost' if $site.nil?

#setup
if $browser == 'headless'
	require 'selenium/server'
	server = Selenium::Server.new("/home/jordon/selenium-server-standalone-2.0b1.jar", :background => true)
	server.start
	include Selenium
	capabilities = WebDriver::Remote::Capabilities.htmlunit(:javascript_enabled => true)
	$b = Watir::Browser.new(:remote, :url => $site, :desired_capabilities => capabilities)
elsif $browser == 'chrome'
	$b = Watir::Browser.new :chrome
	$b.goto $site
elsif $browser == 'firefox'
	$b = Watir::Browser.new :ff
	$b.goto $site
end

def wait_for_ajax
	$b.div(:id, 'ajax-loader').wait_while_present
end

puts 'Test Started'
$startTime = Time.now

#test goes here

$b.goto $site + "/designtourney/projects/new"
$b.link(:class, 'logo-design').click

#fill first page
$b.text_field(:name, 'organization_name').set('Magic/More Magic')
$b.text_field(:name, 'question_38').set('As mentioned above, we make magic and more magic.')
$b.text_field(:name, 'question_39').set('People who like magic and more magic, as opposed to less magic.')
$b.link(:id, 'show-more').click
$b.text_field(:name, 'question_41').set('Im putting shit into question 41')
$b.text_field(:name, 'question_45').set('Im putting shit into question 45')

$b.link(:id, 'from-create-brief').click

wait_for_ajax

$b.link(:id, 'continue-standard').click

wait_for_ajax

#fill third page
$b.text_field(:name, 'cardOwner').set('Han Solo')
$b.text_field(:name, 'cardNumber').set('5100000010001004')
$b.select_list(:name, 'expMonth').select '07'
$b.select_list(:name, 'expYear').select '2015'
$b.text_field(:name, 'CVDNumber').set('123')
$b.text_field(:name, 'address1').set('123 Fake st')
$b.text_field(:name, 'postalCode').set('V7H 9J9')
$b.text_field(:name, 'area_code').set('778')
$b.text_field(:name, 'number').set('1234567')
$b.checkbox(:name, 'agree').set
$b.link(:id, 'add-promo-code').click
$b.text_field(:name, 'promo_code').set('cr001')
$b.text_field(:name, 'email_address').set('han_solo_dude@mailinator.com')

$b.link(:id, 'from-start-contest').click

wait_for_ajax


if $b.text.include? 'Congratulations on starting a new contest! Be sure to check out some of our best practices!'
	puts 'Test Completed Successfully!'
else
	puts 'FAIL!!!'
end

#teardown
endTime = Time.now
puts 'Test completed in ' + (endTime - $startTime).to_s + ' seconds'
$b.close
if $browser == 'headless'
	headless.destroy
end
