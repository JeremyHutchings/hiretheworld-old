/* add new columns for counting new blog entries and jobs per user */
ALTER TABLE users ADD unread_blog_posts INT NOT NULL;
ALTER TABLE users ADD new_projects INT NOT NULL;