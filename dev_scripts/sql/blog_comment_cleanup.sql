DELETE FROM wp_comments
WHERE comment_ID > 25;

UPDATE wp_posts
SET comment_count = 0;

UPDATE wp_posts
SET comment_count = 5
WHERE id = 46;

UPDATE wp_posts
SET comment_count = 3
WHERE id = 71;

UPDATE wp_posts
SET comment_count = 4
WHERE id = 1;
