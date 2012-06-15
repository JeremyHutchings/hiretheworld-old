ALTER TABLE `fr_jobs`     ADD COLUMN `category_id` INT NULL AFTER `subcategory_id`;
UPDATE fr_jobs SET subcategory_id = 25 WHERE subcategory_id = 1895;
update fr_jobs set category_id = 41 where subcategory_id = 41;
update fr_jobs set category_id = 25 where subcategory_id = 25;