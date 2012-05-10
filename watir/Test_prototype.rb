require 'rubygems'
require 'test/unit'
require 'watir-webdriver'

class Test_prototype < Test::Unit::TestCase 
	def setup 
		$browser =  ARGV[0] unless ARGV[0].nil?
		$browser = 'chrome' if $browser.nil?
		$site = ARGV[1] unless ARGV[1].nil?
		$site = 'http://test.localhost' if $site.nil?

		if $browser == 'headless'
			require 'headless'
			headless = Headless.new
			headless.start
			$b = Watir::Browser.start 'www.google.com'
		elsif $browser == 'chrome'
			$b = Watir::Browser.new :chrome
			$b.goto $site
		elsif $browser == 'firefox'
			$b = Watir::Browser.new :ff
			$b.goto $site
		elsif $browser == 'ie'
			$b = Watir::Browser.new :ie
			$b.goto $site
		end
	end

	def teardown
		$b.close
		if $browser == 'headless'
			headless.destroy
		end
	end

	def wait_for_ajax
		$b.div(:id, 'ajax-loader').wait_while_present
	end

	def fill_first_page
		$b.text_field(:name, 'organization_name').set('Magic/More Magic')
		$b.text_field(:name, 'question_38').set('As mentioned above, we make magic and more magic.')
		$b.text_field(:name, 'question_39').set('People who like magic and more magic, as opposed to less magic.')
		$b.link(:id, 'show-more').click
		$b.text_field(:name, 'question_41').set('Im putting shit into question 41')
		$b.text_field(:name, 'question_45').set('Im putting shit into question 45')
	end

	def fill_third_page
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
	end

	def test_start_logo_default
		$b.goto $site + "/designtourney/projects/new"
		$b.link(:class, 'logo-design').click

		fill_first_page

		$b.link(:id, 'from-create-brief').click

		wait_for_ajax

		$b.link(:id, 'continue-standard').click

		wait_for_ajax

		fill_third_page

		$b.link(:id, 'from-start-contest').click

		wait_for_ajax

		assert $b.text.include? 'Congratulations on starting a new contest! Be sure to check out some of our best practices!'
	end
end