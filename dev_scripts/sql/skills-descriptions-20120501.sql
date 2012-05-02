-- /////////////////////////////////////////
--
--  Assign named variables to categories
--
-- /////////////////////////////////////////

set @cat_software_and_web = 1;
set @cat_writing = 4;
set @cat_office_admin = 5;
set @cat_video_and_multimedia = 6;
set @cat_sales_and_marketing = 8;
set @cat_business = 9;
set @cat_databases = 11;
set @cat_design = 25;
set @cat_system_admin = 14;


set @jquery = 1511;
set @ui_design = 1922;
set @android_dev = 1019;
set @virtual_assistant = 1935;
set @cd_cover_design = 1980;
set @book_cover_design = 1988;



-- Split CD/DVD Cover into two skills and assign everyone who currently has it to both

insert into skills_and_subcategories (name, category_id, freelancer_description, skill_url) values ('DVD Cover Design', @cat_design, 'DVD Cover Designers', 'dvd-cover-design');
set @dvd_cover_design = LAST_INSERT_ID();


-- Consolidate 'Album cover' - 1487 into @cd_cover_design
-- Give everyone who has @cd_cover_design, @dvd_cover_design as well
insert ignore into users_skills (user_id, skill_id, level)
select user_id, @cd_cover_design, level from users_skills where skill_id in (1487)
union
select user_id, @dvd_cover_design, level from users_skills where skill_id in (1487, @cd_cover_design)
;
insert ignore into fr_jobs_skills (job_id, skill_id)
select job_id, @cd_cover_design from fr_jobs_skills where skill_id in (1487)
union
select job_id, @dvd_cover_design from fr_jobs_skills where skill_id in (1487, @cd_cover_design)
;
delete from users_skills where skill_id in       (1487);
delete from fr_jobs_skills where skill_id in     (1487);
delete from skills_and_subcategories where id in (1487);


-- Rename 'CD/DVD Cover'
update skills_and_subcategories set name = 'Album/CD Cover Design' where id = @cd_cover_design;


UPDATE skills_and_subcategories SET description = '<strong>jQuery</strong> is a javascript library designed to simplify HTML scripting on the client-side, and is one of the most popular JavaScript libraries available today. The software is free and open source, and is designed to make it easier for developers to navigate documents, select DOM elements, and create animations. It also offers the ability for developers to create plug-ins on top of the JQuery library, meaning that developers can create advanced effects and high-level widgets, as well as dynamic web pages and web applications. If you have <strong>jQuery</strong> projects, HiretheWorld can help you find an expert to help you achieve your goals. Post a job on HiretheWorld today and begin receiving bids from experienced contractors in just minutes.' where id = @jquery;
UPDATE skills_and_subcategories SET description = '<strong>User Interface Design</strong> - also known as user interface engineering - is the design of computers and other mobile communication devices, software applications and websites with the focus on the user\'s experience and interaction. User Interface Design focuses on the interaction of the user with a website or product, and the goal is to make it as simple and efficient as possible, whether browsing a website or using a cellular phone or tablet. Good User Interface Design allows users to complete tasks simply and without frustration, and User Interface Design is thought to be imperative when drawing people to a website or encouraging them to buy a product. The ultimate goal is to create a product or website that is not just operational, but is easily usable and adaptable. If you have User Interface Design needs, post a job on HiretheWorld today and find an expert to help you design the perfect product for your company. HiretheWorld can help you find a contractor experienced in User Interface Design in just minutes!' where id = @ui_design;
UPDATE skills_and_subcategories SET description = '<strong>Android Development</strong>, or Android software development, is the process of creating new applications for the Android operating system, which powers many cell phones and tablets. While applications are usually developed in the Java programming language, other development tools are available. Because of the popularity of the Android operating system and accessibility of the Android Software Development Kit, the Android platform is one of the favorites amongst mobile developers. A strong community of Android Developers assures that Android apps and programing are constantly cutting-edge. If you have an app or program you want developed, post a job on HiretheWorld and find a contractor to help you with your Android Development needs in just minutes' where id = @android_dev;
UPDATE skills_and_subcategories SET description = 'A <strong>Virtual Assistant</strong> is an administrative assistant who works remotely in a separate location from the business hiring and utilizing them. Often, Virtual Assistants may be self-employed freelancers who work from home, and who provide high-level professional administrative, technical or creative assistance to clients and companies. Virtual Assistants are popular with start-up companies who may not be able to afford the costs associated with a full-time receptionist or assistant, or large companies who utilize a large number of customer service representatives. Virtual Assistants can work from a different city or even a different country, and allow employers to outsource a significant amount of labor - especially work relying on email and phone communication. If you need a Virtual Assistant for your company, post a job on HiretheWorld today! HiretheWorld will help you find an experienced assistant in just minutes.' where id = @virtual_assistant;
UPDATE skills_and_subcategories SET description = 'An Album Cover Design for a Music CD is an important part of music and CD production. Typically, an album cover refers to the front- facing panel of a CD package, and is considered both a significant aspect of the CD album itself, as well as a culturally important piece of artwork. Album Covers, from records to CD\'s, have always been considered culturally important, and are often created by famous designers. Album Covers may relate directly to the theme of the album, or may be completely graphic and abstract; most often album covers include text and graphics that represent the thematic elements of the album and the attitude of the band or artist that recorded the album. If you are looking for a graphic designer to help design a CD album cover, post a job on HiretheWorld today and begin receiving offers from expert contractors in just minutes!' where id = @cd_cover_design;
UPDATE skills_and_subcategories SET description = 'A DVD Cover Design is an important aspect of graphic design, and is significant in releasing a DVD for sale after a movie has left the theater. Often a DVD cover will include the movie poster, and photos from the movie, but it may also include other graphics and text that allude to the movie\'s theme or plot. DVD cover design usually integrates the major actors in a movie, as well as crediting the producer and director of the movie. An important aspect of DVD cover design is synthesizing all these aspects - the movie poster, actor\'s names, and other credits - into an attractive and cohesive design. HiretheWorld can help you find an experienced graphic designer to help design a DVD cover. Simply post a job on HiretheWorld today and begin receiving bids from contractors in just minutes!' where id = @dvd_cover_design;
UPDATE skills_and_subcategories SET description = 'Getting a great <strong>Book Cover Design</strong> is an important part of publishing a book. A good book cover should incorporate thematic elements of the book with other relevant information including the book title, author\'s name, and publisher. While book cover designs are often abstract, they may also include graphics, images and text that allude to the story or plot of the book. Having a well-designed book cover is an important aspect of selling a book, so if you\'re looking for a designer to create a book cover design, be sure to find an expert. Post a job on HiretheWorld today and begin receiving bids from experienced graphic designers to help with your Book Cover Design projects.' where id = @book_cover_design;


-- Remove some junk skills
DELETE FROM users_skills WHERE       skill_id in (2482, 2159, 2191, 2150);
DELETE FROM fr_jobs_skills WHERE     skill_id in (2482, 2159, 2191, 2150);
DELETE FROM skills_and_subcategories WHERE id in (2482, 2159, 2191, 2150);