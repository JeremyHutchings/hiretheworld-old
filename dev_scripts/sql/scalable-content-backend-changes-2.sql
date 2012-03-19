/*
 * Delete all skills from closed design jobs and add better ones for scalable content
 *
*/
DELETE FROM fr_jobs_skills WHERE job_id IN 
(SELECT fr_jobs.id FROM fr_jobs JOIN skills_and_subcategories ON fr_jobs.subcategory_id = skills_and_subcategories.id WHERE skills_and_subcategories.category_id = 25 AND fr_jobs.status = 2 AND fr_jobs.private = 0 AND fr_jobs.deleted = 0 AND fr_jobs.publish_date IS NOT NULL);

-- wordpress website design & set-up
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- CSS
(600,6),
-- WordPress
(600,23),
-- Adobe Photoshop
(600,42),
-- Website Design
(600,1993);

-- Logo Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(15,42),
-- Adobe Illustrator
(15,43),
-- Creative
(15,105),
-- Logo Design
(15,1986);

-- logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(25,42),
-- Adobe Illustrator
(25,43),
-- Logo Design
(25,1986);

-- Company Name + Logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(49,42),
-- Adobe Illustrator
(49,43),
-- CorelDraw
(49,161),
-- Graphic Design
(49,1983),
-- Logo Design
(49,1986);

-- Logo Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(50,42),
-- Adobe Illustrator
(50,43),
-- Logo Design
(50,1986);

-- Logo for WorkingTitle.com
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(52,42),
-- Adobe Illustrator
(52,43),
-- CorelDraw
(52,161),
-- Adobe Creative Suite
(52,1192),
-- Graphic Design
(52,1983),
-- Logo Design
(52,1986);

-- MedLines Inc.
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(55,42),
-- Adobe Illustrator
(55,43),
-- CorelDraw
(55,161),
-- Adobe Creative Suite
(55,1192),
-- Graphic Design
(55,1983),
-- Illustration
(55,1984),
-- Logo Design
(55,1986);

-- Edgey Wine label
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(57,42),
-- Adobe Illustrator
(57,43),
-- Labels
(57,333),
-- Adobe Creative Suite
(57,1192),
-- Graphic Design
(57,1983),
-- Packaging Design
(57,1985),
-- Logo Design
(57,1986);

-- Roots Band Website
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- HTML
(63,292),
-- Graphic Design
(63,1983),
-- Website Design
(63,1993);

-- Icon designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(67,42),
-- Adobe Illustrator
(67,43),
-- CorelDraw
(67,161),
-- Graphic Design
(67,1983);

-- Banner Design for Sports Website
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(68,42),
-- Adobe Illustrator
(68,43),
-- CorelDraw
(68,161),
-- Graphic Design
(68,1983),
-- Website Design
(68,1993);

-- Web designer for a Safari Company website
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Website Design
(69,1993);

-- Start Website for Small Online Business
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- SEO - Search Engine Optimization
(73,69),
-- Website Design
(73,1993);

-- Word Press blog page and archive
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Website Design
(75,1993);

-- Freelance Graphic Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(89,42),
-- Adobe Illustrator
(89,43),
-- CorelDraw
(89,161),
-- Adobe Creative Suite
(89,1192),
-- Graphic Design
(89,1983),
-- Logo Design
(89,1986);

-- Ray Lewis Characterization
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(100,42),
-- Adobe Illustrator
(100,43),
-- CorelDraw
(100,161),
-- Cartoons and characters
(100,1979),
-- Graphic Design
(100,1983);

-- Professional Logo designer for Luxury Brand Clothing
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(102,42),
-- Adobe Illustrator
(102,43),
-- CorelDraw
(102,161),
-- Freehand
(102,199),
-- Freelance Marketing
(102,684),
-- Cover Design
(102,737),
-- Fashion Design
(102,740),
-- Clothing Design
(102,1981),
-- Graphic Design
(102,1983),
-- Illustration
(102,1984);

-- Website and Graphic Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(103,42),
-- Adobe Illustrator
(103,43),
-- Graphic Design
(103,1983),
-- Logo Design
(103,1986),
-- Website Design
(103,1993);

-- LOGO help for an exciting startup, be part of history in the
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(105,42),
-- Adobe Illustrator
(105,43),
-- CorelDraw
(105,161),
-- Adobe Creative Suite
(105,1192),
-- Graphic Design
(105,1983),
-- Illustration
(105,1984),
-- Logo Design
(105,1986);

-- Golden Rabbit company logo design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(112,42),
-- Adobe Illustrator
(112,43),
-- CorelDraw
(112,161),
-- Logo Design
(112,1986);

-- Logo design for startup nonprofit
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(113,42),
-- Adobe Illustrator
(113,43),
-- CorelDraw
(113,161),
-- Adobe Creative Suite
(113,1192),
-- Graphic Design
(113,1983),
-- Logo Design
(113,1986);

-- Need Photo Turned into Logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(114,42),
-- Adobe Illustrator
(114,43),
-- CorelDraw
(114,161),
-- Drawing & Sketching
(114,196),
-- Adobe Creative Suite
(114,1192),
-- Graphic Design
(114,1983),
-- Illustration
(114,1984),
-- Logo Design
(114,1986);

-- Logo Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(141,42),
-- Adobe Illustrator
(141,43),
-- Logo Design
(141,1986);

-- create a new logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(148,42),
-- Adobe Illustrator
(148,43),
-- CorelDraw
(148,161),
-- Graphic Design
(148,1983),
-- Illustration
(148,1984),
-- Logo Design
(148,1986);

-- Graphic/Web Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(189,42),
-- Adobe Illustrator
(189,43),
-- Graphic Design
(189,1983),
-- Website Design
(189,1993);

-- Photo Book Template Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(190,42),
-- Adobe Illustrator
(190,43),
-- CorelDraw
(190,161),
-- Drawing & Sketching
(190,196),
-- Graphic Design
(190,1983),
-- Illustration
(190,1984),
-- Book Cover Design
(190,1988);

-- Logo for Vancouver Painting
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Logo Design
(205,1986);

-- branding
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(207,42),
-- Adobe Illustrator
(207,43),
-- CorelDraw
(207,161),
-- Strong ideas
(207,1021),
-- Illustrative skills
(207,1022),
-- Adobe Creative Suite
(207,1192),
-- Graphic Design
(207,1983),
-- Logo Design
(207,1986);

-- Logo Design for fashion blog
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(215,42),
-- Adobe Illustrator
(215,43),
-- CorelDraw
(215,161),
-- Creative & Talent,
(215,1073),
-- Adobe Creative Suite
(215,1192),
-- Graphic Design
(215,1983),
-- Logo Design
(215,1986);

-- LittleFantasys.com Logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(196,42),
-- Adobe Illustrator
(196,43),
-- Graphic Design
(196,1983),
-- Logo Design
(196,1986);

-- Facebook Gateway Page
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- HTML
(219,292),
-- Web Design and Facebook Mark Up knowledge
(219,1103),
-- FBML
(219,1104),
-- Website Design
(219,1993);

-- Logo Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Logo Design
(225,1986);

-- Help Wanted - Customizing a BigCommerce or Shopify Store
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Shopify
(229,1141),
-- Liquid
(229,1142),
-- E-commerce
(229,1143),
-- Website Design
(229,1993);

-- HTML Email Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(234,42),
-- Adobe Illustrator
(234,43),
-- Email Marketing
(234,682),
-- Emails and Newsletters
(234,1982);

-- Company Logo - Passive Remediation Systems
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(238,42),
-- Adobe Illustrator
(238,43),
-- CorelDraw
(238,161),
-- Adobe Creative Suite
(238,1192),
-- Graphic Design
(238,1983),
-- Illustration
(238,1984),
-- Logo Design
(238,1986);

-- Logo design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(244,42),
-- Adobe Illustrator
(244,43),
-- Logo Design
(244,1986);

-- Freelance Illustrator
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(245,42),
-- Adobe Illustrator
(245,43),
-- Drawing & Sketching
(245,196),
-- Adobe Creative Suite
(245,1192),
-- Graphic Design
(245,1983),
-- Illustration
(245,1984);

-- Youtube Partner Background Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(250,42),
-- Adobe Illustrator
(250,43),
-- Graphic Design
(250,1983),
-- Website Design
(250,1993);

-- Design Initial Logo for independent IT business
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(251,42),
-- Adobe Illustrator
(251,43),
-- CorelDraw
(251,161),
-- Adobe Creative Suite
(251,1192),
-- Graphic Design
(251,1983),
-- Logo Design
(251,1986);

-- Website Redesign
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- SEO - Search Engine Optimization
(252,69),
-- Creative & Talent
(252,764),
-- Website Design
(252,1993);

-- Remove object from picture
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(254,42),
-- Graphic Design
(254,1983);

-- Graphic Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(258,42),
-- Adobe Illustrator
(258,43),
-- Graphic Design
(258,1983);

-- Logo for Solar Project in Ontario
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Logo Design
(261,1986);

-- Graphic Designer with PhotoShop and PowerPoint
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(263,42),
-- Adobe Illustrator
(263,43),
-- PowerPoint
(263,1251),
-- Excellent Creative Imagination
(263,1252),
-- Graphic Design
(263,1983),
-- Presentations
(263,1989);

-- Logo design for Lingerie brand
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(269,42),
-- Adobe Illustrator
(269,43),
-- CorelDraw
(269,161),
-- Drawing & Sketching
(269,196),
-- Adobe Creative Suite
(269,1192),
-- Graphic Design
(269,1983),
-- Illustration
(269,1984),
-- Packaging Design
(269,1985),
-- Logo Design
(269,1986);

-- Google Sketch Up Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Google SketchUp
(271,1280),
-- 3D Modelling
(271,1305),
-- Graphic Design
(271,1983);

-- Flyer Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(275,42),
-- Adobe Illustrator
(275,43),
-- CorelDraw
(275,161),
-- Drawing & Sketching
(275,196),
-- Adobe Creative Suite
(275,1192),
-- Brochure Design
(275,1978),
-- Graphic Design
(275,1983);

-- A simple classy home page for a female singer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(284,42),
-- Adobe Illustrator
(284,43),
-- CorelDraw
(284,161),
-- Adobe Creative Suite
(284,1192),
-- Graphic Design
(284,1983),
-- Illustration
(284,1984),
-- Website Design
(284,1993);

-- Logo Design for Small Business
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(286,42),
-- Adobe Illustrator
(286,43),
-- CorelDraw
(286,161),
-- Drawing & Sketching
(286,196),
-- Adobe Creative Suite
(286,1192),
-- Graphic Design
(286,1983),
-- Illustration
(286,1984),
-- Logo Design
(286,1986);

-- Bryll Hair Lounge
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(289,42),
-- Adobe Illustrator
(289,43),
-- Drawing & Sketching
(289,196),
-- Cover Design
(289,737),
-- Adobe Creative Suite
(289,1192),
-- Graphic Design
(289,1983),
-- Illustration
(289,1984),
-- Logo Design
(289,1986);

-- Design E-Save the Date (embedded email design)
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(291,42),
-- Adobe Illustrator
(291,43),
-- Adobe Creative Suite
(291,1192),
-- Emails and Newsletters
(291,1982),
-- Website Design
(291,1993);

-- Web and Logo Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- CSS
(293,6),
-- PHP
(293,13),
-- Adobe Photoshop
(293,42),
-- Adobe Illustrator
(293,43),
-- HTML
(293,292),
-- Adobe Dreamweaver
(293,993),
-- Adobe Creative Suite
(293,1192),
-- Graphic Design
(293,1983),
-- Website Design
(293,1993);

-- FaceBook Landing page
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(294,42),
-- Adobe Illustrator
(294,43),
-- CorelDraw
(294,161),
-- Cover Design
(294,737),
-- User Interface Design
(294,1992),
-- Website Design
(294,1993);

-- 3 Panel Brochure for Painting Contractor
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(304,42),
-- Adobe Illustrator
(304,43),
-- Brochure Design
(304,1978);

-- Labels for Products
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- WordPress
(312,23),
-- Adobe Photoshop
(312,42),
-- Adobe Illustrator
(312,43),
-- CorelDraw
(312,161),
-- Illustrator
(312,287),
-- Labels
(312,333),
-- Microsoft Excel
(312,388),
-- Social Networking & Social Media
(312,592),
-- Adobe Creative Suite
(312,1192),
-- Microsoft Word
(312,1423),
-- Graphic Design
(312,1983),
-- Packaging Design
(312,1985);

-- Tumblr Blog Customization
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- CSS
(319,6),
-- HTML
(319,292),
-- Website Design
(319,1993);

-- Simple Job: Resume/Cover Letter Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(333,42),
-- Adobe Illustrator
(333,43),
-- Adobe InDesign
(333,131),
-- CorelDraw
(333,161),
-- Cover Design
(333,737),
-- Graphic Design
(333,1983),
-- Print
(333,1990);

-- Creative thinker/Internet Marketer/Writer/Web Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Creative Suite
(334,1192),
-- Internet creativity and will to succeed in task
(334,1418),
-- Website Design
(334,1993);

-- Logo and WordPress Blog design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- WordPress
(336,23),
-- Adobe Photoshop
(336,42),
-- Adobe Illustrator
(336,43),
-- CorelDraw
(336,161),
-- Adobe Dreamweaver
(336,993),
-- Adobe Creative Suite
(336,1192),
-- Graphic Design
(336,1983),
-- Website Design
(336,1993);

-- Paint Large Graphic on Restaurant Wall
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Painting
(346,1195),
-- Illustration
(346,1984);

-- t-shirt logo design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Logo Design
(358,1986);

-- t-shirt logo design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(359,42),
-- Adobe Illustrator
(359,43),
-- Drawing & Sketching
(359,196),
-- Adobe Creative Suite
(359,1192),
-- Graphic Design
(359,1983),
-- Logo Design
(359,1986);

-- Logo/Wordpress Video Blog
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- WordPress
(364,23),
-- Adobe Photoshop
(364,42),
-- Adobe Illustrator
(364,43),
-- HTML
(364,292),
-- Graphic Design
(364,1983),
-- Logo Design
(364,1986);

-- Adult Web Designer Needed
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- PHP
(372,13),
-- Adobe Photoshop
(372,42),
-- HTML,
(372,1468),
-- Website Design
(372,1993);

-- Website Designer, Graphics Artist, and Logo Designer Needed
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(376,42),
-- Adobe Illustrator
(376,43),
-- HTML
(376,292),
-- Adobe Dreamweaver
(376,993),
-- Programming
(376,1025),
-- Graphic Design
(376,1983),
-- Illustration
(376,1984),
-- Website Design
(376,1993);

-- Model with Dermographia Skin
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Dermographia
(382,1477),
-- Model
(382,1478),
-- Graphic Design
(382,1983);

-- Comic illustrator/letterer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(384,42),
-- Adobe Illustrator
(384,43),
-- Illustration
(384,1984);

-- Designer & SEO
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Banner Ad Design
(401,1977);

-- Design/PDF Template
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(409,42),
-- Adobe Illustrator
(409,43),
-- Adobe InDesign
(409,131),
-- CorelDraw
(409,161),
-- Print
(409,1990);

-- Stationary and Business Card Design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(447,42),
-- Adobe Illustrator
(447,43),
-- Adobe Creative Suite
(447,1192),
-- Graphic Design
(447,1983),
-- Logo Design
(447,1986),
-- Stationery Design
(447,1991);

-- Designer
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(453,42),
-- Visual Basic 2010
(453,1693),
-- User Interface Design
(453,1992);

-- ios iphone app ui/ux wireframe
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(489,42),
-- Adobe Illustrator
(489,43),
-- CorelDraw
(489,161),
-- Wireframe program
(489,1785),
-- User Interface Design
(489,1992);

-- Save the Date Cards
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(494,42),
-- Adobe Illustrator
(494,43),
-- Graphic Design
(494,1983),
-- Stationery Design
(494,1991);

-- RECREATE Business Card (Already been designed)
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(495,42),
-- Adobe Illustrator
(495,43),
-- Business Cards
(495,1788),
-- Graphic Design
(495,1983),
-- Print
(495,1990);

-- CanadaTaxOnline.com
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(499,42),
-- Adobe Illustrator
(499,43),
-- CorelDraw
(499,161),
-- Logo Design
(499,1986);

-- Graphic designer for website
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(506,42),
-- Adobe Illustrator
(506,43),
-- CorelDraw
(506,161),
-- Adobe Creative Suite
(506,1192),
-- Graphic Design
(506,1983),
-- Website Design
(506,1993);

-- Online storefront design needed!
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(517,42),
-- Adobe Illustrator
(517,43),
-- HTML
(517,292),
-- Adobe Dreamweaver
(517,993),
-- Adobe Creative Suite
(517,1192),
-- Graphic Design
(517,1983),
-- Website Design
(517,1993);

-- Website Redesign
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(521,42),
-- Adobe Illustrator
(521,43),
-- CorelDraw
(521,161),
-- Adobe Dreamweaver
(521,993),
-- Adobe Creative Suite
(521,1192),
-- Graphic Design
(521,1983),
-- Website Design
(521,1993);

-- Design a logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(525,42),
-- Adobe Illustrator
(525,43),
-- CorelDraw
(525,161),
-- Adobe Creative Suite
(525,1192),
-- Graphic Design
(525,1983),
-- Logo Design
(525,1986);

-- creating a new webside
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Website Design
(546,1993);

-- make a logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(562,42),
-- Adobe Illustrator
(562,43),
-- CorelDraw
(562,161),
-- Graphic Design
(562,1983),
-- Logo Design
(562,1986),
-- Website Design
(562,1993);

-- Combine three logo's into one design or logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(564,42),
-- Adobe Illustrator
(564,43),
-- CorelDraw
(564,161),
-- Graphic Design
(564,1983),
-- Logo Design
(564,1986);

-- Website design (no coding) for sandwichbar
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(566,42),
-- Adobe Illustrator
(566,43),
-- CorelDraw
(566,161),
-- Adobe Dreamweaver
(566,993),
-- Adobe Creative Suite
(566,1192),
-- Graphic Design
(566,1983),
-- Illustration
(566,1984),
-- Website Design
(566,1993);

-- logo design for China equestrian audience
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(574,42),
-- Adobe Illustrator
(574,43),
-- Adobe Creative Suite
(574,1192),
-- Graphic Design
(574,1983),
-- Logo Design
(574,1986);

-- Logo
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(576,42),
-- Adobe Illustrator
(576,43),
-- CorelDraw
(576,161),
-- Graphic Design
(576,1983),
-- Logo Design
(576,1986);

-- design a portfolio for our company
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(577,42),
-- Adobe Illustrator
(577,43),
-- Adobe InDesign
(577,131),
-- CorelDraw
(577,161),
-- Adobe Creative Suite
(577,1192),
-- Graphic Design
(577,1983),
-- Illustration
(577,1984),
-- Menu or Catalogue Design
(577,1987),
-- Print
(577,1990);

-- Need an image replaced on every page of a 152 page PDF
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(583,42),
-- Adobe Illustrator
(583,43),
-- Data Entry
(583,64),
-- CorelDraw
(583,161),
-- Admin Assistant
(583,649),
-- Adobe Acrobat
(583,1106),
-- Graphic Design
(583,1983),
-- Book Cover Design
(583,1988);

-- Webdesign
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(585,42),
-- Adobe Illustrator
(585,43),
-- CorelDraw
(585,161),
-- Adobe Dreamweaver
(585,993),
-- Graphic Design
(585,1983),
-- Website Design
(585,1993);

-- New design for current php gallery site
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- CSS
(616,6),
-- PHP
(616,13),
-- Adobe Flash
(616,27),
-- Adobe Photoshop
(616,42),
-- Adobe Illustrator
(616,43),
-- HTML
(616,292),
-- Website Design
(616,1993);

-- Creation of a new LOGO
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(617,42),
-- Adobe Illustrator
(617,43),
-- CorelDraw
(617,161),
-- Drawing & Sketching
(617,196),
-- Graphic Design
(617,1983),
-- Illustration
(617,1984),
-- Logo Design
(617,1986),
-- Print
(617,1990);

-- New website for healthcare education
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(631,42),
-- Adobe Illustrator
(631,43),
-- Graphic Design
(631,1983),
-- User Interface Design
(631,1992),
-- Website Design
(631,1993);

-- Need graphic design for new healthcare education website
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(632,42),
-- Adobe Illustrator
(632,43),
-- Graphic Design
(632,1983),
-- Website Design
(632,1993);

-- blog design
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Website Design
(634,1993),
-- BLOG CREATION OR MODIFICATION OF EXISTING DESIGN
(634,2192);

-- Looking for an amazing artist to design my logo!
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(645,42),
-- Adobe Illustrator
(645,43),
-- CorelDraw
(645,161),
-- Graphic Design
(645,1983),
-- Illustration
(645,1984),
-- Packaging Design
(645,1985),
-- Logo Design
(645,1986),
-- Print
(645,1990),
-- Website Design
(645,1993);

-- ongoing design work
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(648,42),
-- Adobe Illustrator
(648,43),
-- CorelDraw
(648,161),
-- Graphic Design
(648,1983),
-- Logo Design
(648,1986);

-- Simple Graphic Logo for Theatre Company
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(659,42),
-- Adobe Illustrator
(659,43),
-- CorelDraw
(659,161),
-- Graphic Design
(659,1983),
-- Logo Design
(659,1986);

-- Graphic Design for silk screening on items
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(662,42),
-- Adobe Illustrator
(662,43),
-- CorelDraw
(662,161),
-- Cover Design
(662,737),
-- Brochure Design
(662,1978),
-- Clothing Design
(662,1981),
-- Print
(662,1990);

-- New logo design needed
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(663,42),
-- Adobe Illustrator
(663,43),
-- CorelDraw
(663,161),
-- Graphic Design
(663,1983),
-- Logo Design
(663,1986);

-- Graphic designer for promotional items
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(668,42),
-- Adobe Illustrator
(668,43),
-- CorelDraw
(668,161),
-- Brochure Design
(668,1978),
-- Clothing Design
(668,1981),
-- Graphic Design
(668,1983),
-- Logo Design
(668,1986);

-- Niburski Realty
INSERT IGNORE INTO fr_jobs_skills (job_id, skill_id)
VALUES
-- Adobe Photoshop
(704,42),
-- Adobe Illustrator
(704,43),
-- CorelDraw
(704,161),
-- Graphic Design
(704,1983),
-- Logo Design
(704,1986);