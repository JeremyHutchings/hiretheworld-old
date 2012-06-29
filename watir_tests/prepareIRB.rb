require "rubygems"
gem "test-unit"
require "test/unit"
require "mysql"
require "yaml"
require "erb"
require "watir-webdriver"
$b = Watir::Browser.new :chrome
$site = 'http://test.localhost/'
$b.goto $site
puts "\nVariables:"
puts '	$b: the browser'
puts '	$site: \'http://test.localhost/\''
puts "\n Commands:"
puts '	$b.close : close the browser'
puts '	$b.goto STRING : goto the the url in STRING, use $site to go to \'http://test.localhost/\''
puts '	$b.execute_script(STRING) : execute javascript'
puts '	$b.text_field(:attribute, value) : select text field element'
puts '	$b.element(:attribute, value) : select any element that matches parameters'
puts '	$b.button(:attribute, value) : select button element'
puts '	$b.select_list(:attribute, value) : select drop down element'
puts '	$b.checkbox(:attribute, value) : select check box element'
puts '	$b.radio(:attribute, value) : select radio button element'
puts '	$b.form(:attribute, value) : select form element'
puts '	$b.link(:attribute, value) : select anchor element'
puts '	ELEMENT.click : click on an element'
puts '	ELEMENT.set : set the value of a checkbox or radio button'
puts '	ELEMENT.set(STRING) : set the value of an input'
puts '	ELEMENT.clear : clear an element'
puts '	DROPDOWN.select STRING : select an item from a dropdown'
puts '	DROPDOWN.clearSelection : clear a dropdown'
puts '	FORM.submit : submit a form'
puts '	ELEMENT.flash : flash an element'
puts '	ELEMENT.html : get the html of an element'
puts "	ELEMENT.text : get the text of an element\n "