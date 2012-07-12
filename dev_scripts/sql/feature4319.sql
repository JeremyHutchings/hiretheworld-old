ALTER TABLE `users` DROP COLUMN `rating_weight_client`,
 DROP COLUMN `rating_weight_provider`,
 DROP COLUMN `rating_client`,
 DROP COLUMN `rating_provider`;

DROP TABLE bp_ratings;
DROP TABLE bp_ratings_transpose;
DROP TABLE bp_ratings_summary;
