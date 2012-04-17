module JobFormHelper
  def form_fill_job
    sendKeys $driver[:name => 'title'], 'This is the best job EVAAA'
    category = $driver[:name => 'category_id']
    click category
    category.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Graphic Design'
    end.click
    sleep 1
    subcategory = $driver[:name => 'subcategory_id']
    click subcategory
    subcategory.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Print'
    end.click

    sendKeys $driver[:id => 'description'], 'is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.'

    sendKeys $driver[:name => 'skills'], 'Photoshop'
    sendKeys $driver[:name => 'budget'], '300'

  end
end
