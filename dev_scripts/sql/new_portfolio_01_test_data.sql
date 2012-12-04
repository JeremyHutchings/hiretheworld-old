-- DELETE FILE DURING CODE REVIEW

INSERT INTO `tags` VALUES
(50,'test-industry',2,'test-industry'),
(51,'test1-industry',2,'test1-industry'),
(52,'test2-industry',2,'test2-industry'),
(53,'test3-industry',2,'test3-industry'),
(54,'test4-adjective',3,'test4-adjective')
;

truncate table tag_links;
INSERT INTO `tag_links` VALUES
-- Project type tags
(36,5849),
(36,5850),
(36,5851),
(41,5852),
(41,5853),

-- Adjective tags
(50,123076),
(51,123076),
(52,123076),
(53,123076),
(54,123076)
;
