UPDATE users AS u
INNER JOIN user_avatar_check AS a ON u.id = a.id
SET u.avatar_custom = a.avatar_custom, u.avatar_check_time = a.avatar_check_time;

DROP TABLE IF EXISTS `user_avatar_check`;

