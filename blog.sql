-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 07:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(1, 'admin@example.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `author` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `post_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `date` datetime(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `author`, `content`, `post_id`, `email`, `date`) VALUES
(1, 'Demo User', 'Totally love this this recipe, it took me quite sometime understanding the directions but, the dish eventually tasted greet, you should definetely try it out', 9, 'demo@example.com', '2025-07-31 21:09:53.466062'),
(2, 'Webbit Technology', 'Nice Recipe', 9, '', '2025-07-31 21:10:20.916892'),
(3, 'Donald Trump', 'Fake news, so fake, TVC fake', 8, '', '2025-07-31 21:12:31.777795'),
(4, 'admin', 'Nice Content, keep it up ma, we see you. Hearts...', 9, 'admin@mail.com', '2025-07-31 21:14:18.179548'),
(5, 'Osato Igiebe', 'Omo this food sweet die', 6, '', '2025-07-31 21:22:14.789341'),
(6, 'Allen Willy', 'This guide is to complicated, please break it down more', 4, 'allenwill9@gmail.com', '2025-07-31 21:24:35.643073'),
(7, 'Joe Biden', 'you are so arrogant', 8, '', '2025-08-04 07:58:19.725241'),
(8, 'tstuser', 'gdwgfUKCGV', 8, '', '2025-08-05 13:59:05.544867');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `email` varchar(225) NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `email`, `time`) VALUES
(1, 'demo@example.com', '2025-07-31 21:20:18'),
(2, 'demo@example.com', '2025-07-31 21:20:28'),
(3, 'elonmusk@tesla.com', '2025-07-31 21:20:55'),
(4, 'jobs@amazon.com', '2025-07-31 21:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `desc` text NOT NULL,
  `ingredients` text NOT NULL,
  `directions` text NOT NULL,
  `serves` int(6) NOT NULL,
  `prep_time` varchar(225) NOT NULL,
  `kcals` double NOT NULL,
  `image` varchar(255) NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `date` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `author` enum('admin','users') NOT NULL,
  `audience` enum('public','private') NOT NULL DEFAULT 'private',
  `status` enum('popular','normal') NOT NULL DEFAULT 'normal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`id`, `title`, `desc`, `ingredients`, `directions`, `serves`, `prep_time`, `kcals`, `image`, `cover_image`, `date`, `author`, `audience`, `status`) VALUES
(1, 'Mexican Grilled Corn Recipe', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 4, '36 min', 641, 'poster_688bc55d36dfe.jpg', 'cover_688bc55d36de8.jpg', '2025-07-31 20:34:53.225362', 'admin', 'public', 'normal'),
(2, 'Choclate Cake With Green Tea Cream', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 2, '1hr 30min', 221, 'poster_688bc5f21a037.jpg', 'cover_688bc5f21a021.jpg', '2025-07-31 20:37:22.106874', 'admin', 'public', 'normal'),
(3, 'Thai Yellow Curry Chicken', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 4, '45 min', 143, 'poster_688bc65f3558a.jpg', 'cover_688bc65f3554f.jpg', '2025-07-31 20:39:11.219101', 'admin', 'public', 'popular'),
(4, 'Pollo Borracho With Homemade Tortillas', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 1, '45 min', 149, 'poster_688bc6d3eadb4.jpg', 'cover_688bc6d3ead9c.jpg', '2025-07-31 20:41:07.962563', 'admin', 'public', 'normal'),
(5, 'Avocado Melon Salad With Lime Vinaigrette', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 5, '1hour', 788, 'poster_688bc718ddb22.jpg', 'cover_688bc718ddb0a.jpg', '2025-07-31 20:42:16.908409', 'admin', 'public', 'normal'),
(6, 'Sweet Chilli and Lime Chicken Wings', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 4, '56 min', 350, 'poster_688bc783dcbde.jpg', 'cover_688bc783dcbc3.jpg', '2025-07-31 20:44:03.904482', 'admin', 'public', 'normal'),
(7, 'Roast Chicken With Lemon Gravy', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 3, '37 min', 290, 'poster_688bc80b78cae.jpg', 'cover_688bc80b78c8f.jpg', '2025-07-31 20:46:19.495446', 'admin', 'private', 'normal'),
(8, 'Farmhouse Vegetable And Barley Soup', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 3, '45 min', 540, 'poster_688bc8c120a4c.jpg', 'cover_688bc8c120966.jpg', '2025-07-31 20:49:21.134703', 'admin', 'public', 'popular'),
(9, 'Chunky Beef Stew', 'This is a very basic beef stew. It’s easy, delicious and inexpensive to make. While there are hundreds of variations of this traditional recipe, it’s hard to improve on this version’s savory and comforting goodness.', '2 pounds cubed beef stew meat<br>\r\n3 tablespoons vegetable oil<br>\r\n4 cubes beef bouillon, crumbled<br>\r\n1 large onion, chopped<br>\r\n1 teaspoon dried rosemary<br>\r\n1/2 teaspoon ground black pepper<br>\r\n3 large potatoes, peeled and cubed<br>\r\n4 carrots, cut into 1 inch pieces<br>\r\n4 stalks celery, cut into 1 inch pieces', '<li>In a Dutch oven, heat oil over medium heat until hot, but not smoking. Pat the meat dry with paper towels and brown in batches, transferring the meat with a slotted spoon to a bowl as they are done.</li>\r\n<li>In the fat remaining in the pot, cook the onions until softened, about 5 minutes.</li>\r\n<li>Return meat to the pot with any juices in the bowl and add the tomatoes with juice, chiles, beer, beef broth, oregano, cumin, and Worcestershire sauce. Season with salt and pepper to taste.</li>\r\n<li>Bring to a boil and reduce heat. Simmer, partially covered, for 2 1/2 hours or until meat is tender.</li>', 4, '2hrs 30min', 632, 'poster_688bc9a3baebe.jpg', 'cover_688bc9a3baea1.jpg', '2025-07-31 20:53:07.765933', 'users', 'public', 'popular');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `category` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` double NOT NULL,
  `audience` enum('public','private') NOT NULL DEFAULT 'private',
  `description` text NOT NULL,
  `weight` double NOT NULL,
  `info` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `image`, `price`, `audience`, `description`, `weight`, `info`) VALUES
(1, 'Cardamom Pods', 'SPICES', 'product_688bd3014ac36.jpg', 2.99, 'public', 'Maecenas consequat mauris nec semper tristique. Etiam fermentum augue ac vulputate pulvinar. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Pellentesque arcu.', 0.6, 'Lorem ipsum pharetra lorem felis. Aliquam egestas consectetur elementum class aptentea taciti sociosqu ad litora torquent perea conubia nostra lorem consectetur adipiscing elit. Donec vestibulum justo a diam ultricies pellentesque. Fusce vehicula libero arcu, vitae ornare turpis elementum at. Etiam posuere quam nec ligula dignissim iaculis donec eleifend laoreet ornare. Quisque mattis luctus est, a placerat elit pharetra.'),
(2, 'Mixed Herb', 'SPICES', 'product_688bd3bf787d2.jpg', 5.45, 'public', 'Lorem ipsum pharetra lorem felis. Aliquam egestas consectetur elementum class aptentea taciti sociosqu ad litora torquent perea conubia nostra lorem consectetur adipiscing elit. Donec vestibulum justo a diam ultricies pellentesque. Fusce vehicula libero arcu, vitae ornare turpis elementum at. Etiam posuere quam nec ligula dignissim iaculis donec eleifend laoreet ornare. Quisque mattis luctus est, a placerat elit pharetra.', 0.6, 'Maecenas consequat mauris nec semper tristique. Etiam fermentum augue ac vulputate pulvinar. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Pellentesque arcu.'),
(3, 'Chilli Powder', 'SPICES', 'product_688bd41682860.jpg', 1.55, 'public', 'Lorem ipsum pharetra lorem felis. Aliquam egestas consectetur elementum class aptentea taciti sociosqu ad litora torquent perea conubia nostra lorem consectetur adipiscing elit. Donec vestibulum justo a diam ultricies pellentesque. Fusce vehicula libero arcu, vitae ornare turpis elementum at. Etiam posuere quam nec ligula dignissim iaculis donec eleifend laoreet ornare. Quisque mattis luctus est, a placerat elit pharetra.', 1.23, 'Maecenas consequat mauris nec semper tristique. Etiam fermentum augue ac vulputate pulvinar. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Pellentesque arcu.'),
(4, 'Black Peppercorns', 'SPICES', 'product_688bd450a5af5.jpg', 2.66, 'public', 'Lorem ipsum pharetra lorem felis. Aliquam egestas consectetur elementum class aptentea taciti sociosqu ad litora torquent perea conubia nostra lorem consectetur adipiscing elit. Donec vestibulum justo a diam ultricies pellentesque. Fusce vehicula libero arcu, vitae ornare turpis elementum at. Etiam posuere quam nec ligula dignissim iaculis donec eleifend laoreet ornare. Quisque mattis luctus est, a placerat elit pharetra.', 3.66, 'Maecenas consequat mauris nec semper tristique. Etiam fermentum augue ac vulputate pulvinar. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Pellentesque arcu.'),
(5, 'Cumin Seeds', 'SPICES', 'product_688bd4960fd05.jpg', 4.99, 'public', 'Lorem ipsum pharetra lorem felis. Aliquam egestas consectetur elementum class aptentea taciti sociosqu ad litora torquent perea conubia nostra lorem consectetur adipiscing elit. Donec vestibulum justo a diam ultricies pellentesque. Fusce vehicula libero arcu, vitae ornare turpis elementum at. Etiam posuere quam nec ligula dignissim iaculis donec eleifend laoreet ornare. Quisque mattis luctus est, a placerat elit pharetra.', 1.66, 'Maecenas consequat mauris nec semper tristique. Etiam fermentum augue ac vulputate pulvinar. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Pellentesque arcu.'),
(6, 'Garlic Granules', 'SPICES', 'product_688bd4cf782bb.jpg', 1.2, 'public', 'Lorem ipsum pharetra lorem felis. Aliquam egestas consectetur elementum class aptentea taciti sociosqu ad litora torquent perea conubia nostra lorem consectetur adipiscing elit. Donec vestibulum justo a diam ultricies pellentesque. Fusce vehicula libero arcu, vitae ornare turpis elementum at. Etiam posuere quam nec ligula dignissim iaculis donec eleifend laoreet ornare. Quisque mattis luctus est, a placerat elit pharetra.', 3.21, 'Maecenas consequat mauris nec semper tristique. Etiam fermentum augue ac vulputate pulvinar. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Pellentesque arcu.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`),
  ADD KEY `title` (`title`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `name` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `post` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
