-- Give some subcategories display orders, to tidy up the P2H drop-downs

-- Office & Admin Support
-- Data Enrty
update skills_and_subcategories set display_order = 1 where id = 1932;
-- Personal Assistant
update skills_and_subcategories set display_order = 2 where id = 1935;
-- Transcription
update skills_and_subcategories set display_order = 3 where id = 1936;
-- Email Response Handling
update skills_and_subcategories set display_order = 4 where id = 1933;
-- Web Research
update skills_and_subcategories set display_order = 5 where id = 1937;
-- 'Other - Administrative Support'
update skills_and_subcategories set display_order = 99, name = 'Other - Custom Office & Admin Support Project' where id = 1934;

-- Websites, IT & Software
-- Other - Web & Programming
update skills_and_subcategories set display_order = 99, name = 'Other - Custom Website, IT & Software Project' where id = 1898;

-- Writing & Research
-- Other - Writing & Translation
update skills_and_subcategories set display_order = 99, name = 'Other - Custom Writing & Research Project' where id = 1921;

-- Video & Multimedia
-- Other - Multimedia services
update skills_and_subcategories set display_order = 99, name = 'Other - Custom Video & Multimedia Project' where id = 1946;

-- Sales & Marketing
-- Other - Sales & Marketing
update skills_and_subcategories set display_order = 99, name = 'Other - Custom Sales & Marketing Project' where id = 1961;