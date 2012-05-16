module JobFormHelper
  def form_fill_job
    $b.text_field(:name, 'title').set('This is the best job EVAAA')
    $b.select_list(:name, 'category_id').select 'Graphic Design'
    $b.select_list(:name, 'subcategory_id').select 'Print'
    $b.text_field(:id, 'description').set('is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.')
    $b.text_field(:name, 'skills').set('Photoshop')
    $b.text_field(:name, 'budget').set('300')
  end
end
