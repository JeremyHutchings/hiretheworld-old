CREATE TABLE users_cc_referrals
(
id INT(11) PRIMARY KEY AUTO_INCREMENT,
inviter_id INT(11),
invitee_id INT(11),
deleted TINYINT(1),
created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);