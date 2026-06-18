-- =====================================================================
-- Premium Rebrandable Restaurant Website  --  Database schema & seed data
-- MySQL 5.7+ / MariaDB 10.2+
-- =====================================================================
-- Create the database (optional - your host may create it for you)
CREATE DATABASE IF NOT EXISTS `restaurant_db`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `restaurant_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. admin_users
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default login: admin / admin123
INSERT INTO `admin_users` (`username`, `password_hash`) VALUES
('admin', '$2y$12$stYJITMb1iNA9BIHAm0JZuYvbxZqcBrho9GsKJ3sCai7hchzr1xIu');
-- The login page also self-heals the default password (admin123) if needed.

-- ---------------------------------------------------------------------
-- 2. site_settings (key / value)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('restaurant_name', 'Saffron & Spice'),
('tagline', 'Fresh Food. Real Taste. Perfect Experience.'),
('logo', ''),
('favicon', ''),
('hero_heading', 'Delicious Food, Fresh Taste, Perfect Experience'),
('hero_subheading', 'Enjoy freshly prepared meals, premium taste and a beautiful dining experience with our restaurant.'),
('hero_image', ''),
('about_content', 'We serve fresh, delicious and hygienic food prepared with quality ingredients. Our goal is to give every customer a memorable taste and comfortable dining experience.'),
('primary_color', '#1a1a1a'),
('secondary_color', '#f5a623'),
('button_color', '#ff6b1a'),
('accent_cream', '#fff8ec'),
('currency_symbol', '₹'),
('whatsapp_number', '919999999999'),
('phone_number', '+91 99999 99999'),
('email', 'hello@saffronspice.com'),
('address', '123 Food Street, Gourmet Plaza, New Delhi, India 110001'),
('map_embed', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.04!2d77.20!3d28.61!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjjCsDM2JzM2LjAiTiA3N8KwMTInMDAuMCJF!5e0!3m2!1sen!2sin!4v1600000000000" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'),
('opening_hours', 'Mon - Sun: 11:00 AM - 11:00 PM'),
('instagram_link', 'https://instagram.com'),
('facebook_link', 'https://facebook.com'),
('youtube_link', 'https://youtube.com'),
('footer_text', '© 2026 Saffron & Spice. All rights reserved.'),
('google_analytics', ''),
('search_console', ''),
('facebook_pixel', ''),
('default_meta_title', 'Best Restaurant Website | Fresh Food, Online Order & Table Booking'),
('default_meta_description', 'Enjoy fresh and delicious food with easy WhatsApp ordering, table booking and premium dining experience.'),
('default_meta_keywords', 'restaurant near me, best restaurant, food delivery, online food order, table booking, cafe website, family restaurant, fresh food');

-- ---------------------------------------------------------------------
-- 3. seo_settings (per page)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `seo_settings`;
CREATE TABLE `seo_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `page_key` VARCHAR(100) NOT NULL UNIQUE,
  `page_name` VARCHAR(150) NOT NULL,
  `meta_title` VARCHAR(255),
  `meta_description` TEXT,
  `meta_keywords` TEXT,
  `slug` VARCHAR(191),
  `canonical_url` VARCHAR(255),
  `robots_meta` VARCHAR(100) DEFAULT 'index, follow',
  `og_title` VARCHAR(255),
  `og_description` TEXT,
  `og_image` VARCHAR(255),
  `twitter_title` VARCHAR(255),
  `twitter_description` TEXT,
  `twitter_image` VARCHAR(255),
  `schema_json` LONGTEXT,
  `focus_keyword` VARCHAR(191),
  `custom_header_scripts` LONGTEXT,
  `custom_footer_scripts` LONGTEXT,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `seo_settings` (`page_key`,`page_name`,`meta_title`,`meta_description`,`meta_keywords`,`slug`,`robots_meta`) VALUES
('home','Home','Best Restaurant | Fresh Food, Online Order & Table Booking','Enjoy fresh and delicious food with easy WhatsApp ordering, table booking and premium dining experience.','restaurant near me, best restaurant, food delivery, online food order, table booking','','index, follow'),
('about','About','About Us | Our Story & Kitchen','Learn about our restaurant story, our chefs and our commitment to fresh, hygienic and delicious food.','about restaurant, our story, best chefs','about','index, follow'),
('menu','Menu','Our Menu | Starters, Biryani, Pizza, Burgers & More','Explore our delicious menu with starters, main course, biryani, pizza, burgers, Chinese, desserts and beverages.','restaurant menu, food menu, biryani, pizza, burger','menu','index, follow'),
('offers','Offers','Special Offers & Combos','Grab our family combos, weekend specials, student discounts and buy one get one offers.','restaurant offers, food combo, discount','offers','index, follow'),
('gallery','Gallery','Food Gallery | Our Dishes & Ambience','Take a look at our delicious dishes and beautiful dining ambience.','food gallery, restaurant photos','gallery','index, follow'),
('book-table','Book Table','Book a Table Online','Reserve your table online and enjoy a comfortable dining experience with family and friends.','table booking, reserve table, restaurant reservation','book-table','index, follow'),
('blog','Blog','Food Blog | Recipes, Tips & News','Read our latest food blogs, recipes, cooking tips and restaurant news.','food blog, recipes, cooking tips','blog','index, follow'),
('contact','Contact','Contact Us','Get in touch with us. Call, WhatsApp, email or visit our restaurant.','contact restaurant, restaurant address, phone','contact','index, follow');

-- ---------------------------------------------------------------------
-- 4. menu_categories
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `menu_categories`;
CREATE TABLE `menu_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(150) NOT NULL,
  `category_slug` VARCHAR(191) NOT NULL,
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `menu_categories` (`category_name`,`category_slug`,`sort_order`) VALUES
('Starters','starters',1),
('Main Course','main-course',2),
('Biryani','biryani',3),
('Pizza','pizza',4),
('Burger','burger',5),
('Chinese','chinese',6),
('South Indian','south-indian',7),
('Beverages','beverages',8),
('Desserts','desserts',9);

-- ---------------------------------------------------------------------
-- 5. menu_items
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE `menu_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT,
  `item_name` VARCHAR(191) NOT NULL,
  `item_slug` VARCHAR(191) NOT NULL,
  `item_image` VARCHAR(255),
  `description` TEXT,
  `price` DECIMAL(10,2) DEFAULT 0,
  `discount_price` DECIMAL(10,2) DEFAULT NULL,
  `food_type` ENUM('veg','non-veg') DEFAULT 'veg',
  `spicy_level` ENUM('mild','medium','hot') DEFAULT 'medium',
  `is_best_seller` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `menu_items`
(`category_id`,`item_name`,`item_slug`,`item_image`,`description`,`price`,`discount_price`,`food_type`,`spicy_level`,`is_best_seller`) VALUES
(3,'Hyderabadi Chicken Biryani','hyderabadi-chicken-biryani','https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=800&q=80','Fragrant basmati rice layered with tender chicken, saffron and aromatic spices, slow-cooked dum style.',320,279,'non-veg','hot',1),
(3,'Veg Dum Biryani','veg-dum-biryani','https://images.unsplash.com/photo-1631515243349-e0cb75fb8d3a?auto=format&fit=crop&w=800&q=80','Garden-fresh vegetables and basmati rice cooked on dum with house-blend masala and fried onions.',240,NULL,'veg','medium',1),
(1,'Paneer Tikka','paneer-tikka','https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?auto=format&fit=crop&w=800&q=80','Cottage cheese cubes marinated in spiced yogurt and char-grilled in the tandoor.',260,229,'veg','medium',1),
(1,'Chicken 65','chicken-65','https://images.unsplash.com/photo-1606491956689-2ea866880c84?auto=format&fit=crop&w=800&q=80','Crispy deep-fried chicken tossed with curry leaves, red chilli and a tangy South Indian spice mix.',280,NULL,'non-veg','hot',0),
(4,'Margherita Pizza','margherita-pizza','https://images.unsplash.com/photo-1604382354936-07c5d9983bd3?auto=format&fit=crop&w=800&q=80','Classic hand-tossed pizza with fresh mozzarella, basil and our signature tomato sauce.',299,249,'veg','mild',1),
(4,'Peri Peri Chicken Pizza','peri-peri-chicken-pizza','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=800&q=80','Loaded with peri peri chicken, peppers, onions and a blend of cheese on a crispy base.',389,NULL,'non-veg','hot',0),
(5,'Classic Veg Burger','classic-veg-burger','https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80','Crunchy veggie patty, fresh lettuce, tomato and creamy sauces in a toasted bun.',149,129,'veg','mild',0),
(5,'Crispy Chicken Burger','crispy-chicken-burger','https://images.unsplash.com/photo-1571091718767-18b5b1457add?auto=format&fit=crop&w=800&q=80','Juicy fried chicken fillet with melting cheese, pickles and smoky mayo.',199,NULL,'non-veg','medium',1),
(6,'Veg Hakka Noodles','veg-hakka-noodles','https://images.unsplash.com/photo-1585032226651-759b368d7246?auto=format&fit=crop&w=800&q=80','Wok-tossed noodles with crunchy vegetables and authentic Indo-Chinese sauces.',189,NULL,'veg','medium',0),
(6,'Chilli Chicken','chilli-chicken','https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=800&q=80','Crispy chicken tossed in a spicy, tangy and sweet chilli garlic sauce.',249,219,'non-veg','hot',1),
(7,'Masala Dosa','masala-dosa','https://images.unsplash.com/photo-1668236543090-82eba5ee5976?auto=format&fit=crop&w=800&q=80','Crispy golden dosa filled with spiced potato masala, served with sambar and chutney.',129,NULL,'veg','mild',1),
(8,'Fresh Lime Soda','fresh-lime-soda','https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=800&q=80','Refreshing soda with fresh lime, mint and a choice of sweet or salted.',79,NULL,'veg','mild',0),
(9,'Gulab Jamun','gulab-jamun','https://images.unsplash.com/photo-1666190092159-3171cf0fbb12?auto=format&fit=crop&w=800&q=80','Soft milk dumplings soaked in warm cardamom-scented sugar syrup.',99,79,'veg','mild',1),
(2,'Butter Chicken','butter-chicken','https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?auto=format&fit=crop&w=800&q=80','Tandoori chicken simmered in a rich, creamy tomato and butter gravy.',349,299,'non-veg','medium',1);

-- ---------------------------------------------------------------------
-- 6. offers
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `offers`;
CREATE TABLE `offers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `offer_title` VARCHAR(191) NOT NULL,
  `offer_description` TEXT,
  `offer_image` VARCHAR(255),
  `discount_text` VARCHAR(100),
  `valid_till` DATE DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `offers` (`offer_title`,`offer_description`,`offer_image`,`discount_text`,`valid_till`) VALUES
('Family Combo Offer','A complete feast for 4 - biryani, starters, breads and dessert at one special price.','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80','Save 25%','2026-12-31'),
('Weekend Special','Enjoy chef special dishes every Saturday and Sunday at unbeatable prices.','https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80','Flat 20% OFF','2026-12-31'),
('Student Discount','Show your student ID and get a delicious discount on your entire order.','https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80','15% OFF','2026-12-31'),
('Buy 1 Get 1 Offer','Order any pizza or burger and get a second one absolutely free, every Tuesday.','https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=800&q=80','BOGO','2026-12-31');

-- ---------------------------------------------------------------------
-- 7. gallery
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(191),
  `image` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100),
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gallery` (`title`,`image`,`category`) VALUES
('Sizzling Grills','https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=80','Food'),
('Fresh Salads','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80','Food'),
('Dining Ambience','https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80','Ambience'),
('Gourmet Pizza','https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=800&q=80','Food'),
('Cozy Interior','https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=800&q=80','Ambience'),
('Dessert Platter','https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=800&q=80','Food'),
('Coffee & Drinks','https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=80','Beverages'),
('Chef at Work','https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=800&q=80','Kitchen');

-- ---------------------------------------------------------------------
-- 8. testimonials
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_name` VARCHAR(150) NOT NULL,
  `photo` VARCHAR(255),
  `rating` TINYINT DEFAULT 5,
  `review` TEXT,
  `city` VARCHAR(100),
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`customer_name`,`photo`,`rating`,`review`,`city`) VALUES
('Priya Sharma','https://i.pravatar.cc/150?img=47',5,'The biryani here is absolutely the best in town. Fresh, flavourful and served piping hot. Highly recommended!','Delhi'),
('Rahul Verma','https://i.pravatar.cc/150?img=12',5,'Loved the ambience and the food was outstanding. The staff was very friendly and quick. Will visit again!','Gurgaon'),
('Ananya Iyer','https://i.pravatar.cc/150?img=32',4,'Great variety on the menu and the WhatsApp ordering made everything so convenient. Tasty and hygienic.','Noida'),
('Mohit Kapoor','https://i.pravatar.cc/150?img=8',5,'Booked a table for a family dinner and it was a wonderful experience. Premium quality at a fair price.','Delhi');

-- ---------------------------------------------------------------------
-- 9. table_bookings
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `table_bookings`;
CREATE TABLE `table_bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `whatsapp` VARCHAR(50),
  `email` VARCHAR(150),
  `guests` INT DEFAULT 1,
  `booking_date` DATE,
  `booking_time` TIME,
  `special_request` TEXT,
  `status` ENUM('new','confirmed','contacted','cancelled') DEFAULT 'new',
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. enquiries
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `enquiries`;
CREATE TABLE `enquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50),
  `email` VARCHAR(150),
  `message` TEXT,
  `status` ENUM('new','contacted') DEFAULT 'new',
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. blog_posts
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(191) NOT NULL UNIQUE,
  `category` VARCHAR(100),
  `author` VARCHAR(100),
  `featured_image` VARCHAR(255),
  `content` LONGTEXT,
  `meta_title` VARCHAR(255),
  `meta_description` TEXT,
  `meta_keywords` TEXT,
  `canonical_url` VARCHAR(255),
  `schema_json` LONGTEXT,
  `status` ENUM('draft','published') DEFAULT 'published',
  `published_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blog_posts`
(`title`,`slug`,`category`,`author`,`featured_image`,`content`,`meta_title`,`meta_description`,`status`,`published_at`) VALUES
('5 Secrets Behind Our Signature Biryani','5-secrets-behind-our-signature-biryani','Recipes','Chef Arjun','https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=1200&q=80','<p>Our signature biryani has been winning hearts for years. The magic lies in the details: aged basmati rice, hand-pounded spices, slow dum cooking, quality saffron and a whole lot of love.</p><p>We source our spices fresh every week and marinate the meat overnight so every grain of rice carries the flavour. The result is a biryani that is aromatic, never greasy, and perfectly balanced.</p><p>Next time you visit, ask our chef about the secret layering technique that keeps the rice fluffy and the meat tender.</p>','5 Secrets Behind Our Signature Biryani','Discover what makes our biryani special - from aged basmati rice to slow dum cooking and hand-pounded spices.','published','2026-05-01 10:00:00'),
('How We Keep Our Kitchen 100% Hygienic','how-we-keep-our-kitchen-hygienic','Tips','Admin','https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1200&q=80','<p>Hygiene is the foundation of great food. Our kitchen follows strict cleaning routines, daily sanitisation and careful ingredient handling.</p><p>Every team member is trained in food safety, and we conduct regular quality checks. From storage to plating, cleanliness is never compromised.</p><p>When you eat with us, you can trust that your meal is prepared in a spotless, professional kitchen.</p>','How We Keep Our Kitchen 100% Hygienic','A behind-the-scenes look at the hygiene standards and food safety practices in our restaurant kitchen.','published','2026-05-10 12:00:00'),
('The Ultimate Guide to Ordering Food on WhatsApp','guide-to-ordering-food-on-whatsapp','News','Admin','https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80','<p>Ordering your favourite meal has never been easier. With our WhatsApp ordering system, you can browse the menu, tap an item, and send your order in seconds.</p><p>No apps to download, no long forms. Just chat, confirm and enjoy hot food delivered to your door or ready for pickup.</p><p>Try it today and experience the most convenient way to order delicious food.</p>','The Ultimate Guide to Ordering Food on WhatsApp','Learn how easy it is to order your favourite dishes through our quick WhatsApp ordering system.','published','2026-05-20 09:30:00');

SET FOREIGN_KEY_CHECKS = 1;
-- =====================================================================
-- End of schema
-- =====================================================================
