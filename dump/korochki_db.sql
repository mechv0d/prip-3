-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0:3306
-- Время создания: Мар 10 2026 г., 22:30
-- Версия сервера: 8.0.44
-- Версия PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `korochki_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `Courses`
--

CREATE TABLE `Courses` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Courses`
--

INSERT INTO `Courses` (`id`, `name`) VALUES
(1, 'Основы алгоритмизации и программирования'),
(2, 'Основы веб-дизайна'),
(3, 'Основы проектирования баз данных');

-- --------------------------------------------------------

--
-- Структура таблицы `EduRequests`
--

CREATE TABLE `EduRequests` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `course_id` int NOT NULL,
  `start_date` date NOT NULL,
  `payment_method_id` int NOT NULL,
  `status_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `EduRequests`
--

INSERT INTO `EduRequests` (`id`, `user_id`, `course_id`, `start_date`, `payment_method_id`, `status_id`) VALUES
(1, 2, 1, '2026-09-01', 1, 3),
(2, 2, 3, '2026-05-01', 2, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `EduStatuses`
--

CREATE TABLE `EduStatuses` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `EduStatuses`
--

INSERT INTO `EduStatuses` (`id`, `name`) VALUES
(1, 'Новая'),
(2, 'Идет обучение'),
(3, 'Обучение завершено');

-- --------------------------------------------------------

--
-- Структура таблицы `PaymentMethods`
--

CREATE TABLE `PaymentMethods` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `PaymentMethods`
--

INSERT INTO `PaymentMethods` (`id`, `name`) VALUES
(1, 'Наличными'),
(2, 'Переводом по номеру телефона');

-- --------------------------------------------------------

--
-- Структура таблицы `Reviews`
--

CREATE TABLE `Reviews` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `request_id` int NOT NULL,
  `review_text` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Reviews`
--

INSERT INTO `Reviews` (`id`, `user_id`, `request_id`, `review_text`) VALUES
(1, 2, 1, 'отлично'),
(2, 2, 2, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.');

-- --------------------------------------------------------

--
-- Структура таблицы `Users`
--

CREATE TABLE `Users` (
  `id` int NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `Users`
--

INSERT INTO `Users` (`id`, `login`, `password`, `full_name`, `phone`, `email`, `is_admin`) VALUES
(1, 'Admin', '$2y$10$L6icJO37V8CtzpCg8LSCjuf1gdhgrPzLV6QzWXoGO3foUOhk4BVHu', 'Администратор Системы', '8(000)000-00-00', 'admin@korochki.est', 1),
(2, '123123', '$2y$10$FP2lUWjeXcPAD7AtfYVyD.5PlNytktEIrx7oRbB72KxITISgTzSuK', 'Фамилия Имя', '8(555)333-32-32', 'goodgame@email.com', 0),
(3, 'YetAnotherLogin', '$2y$10$EU.LBC91bzOJfpb9NmAGWOp4GCAUwyXbSixaaBd9jL6i22eY/HA5K', 'Терентий', '8(555)322-32-32', 'goodgame@email.com', 0);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `EduRequests`
--
ALTER TABLE `EduRequests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `payment_method_id` (`payment_method_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Индексы таблицы `EduStatuses`
--
ALTER TABLE `EduStatuses`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `PaymentMethods`
--
ALTER TABLE `PaymentMethods`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `Reviews`
--
ALTER TABLE `Reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `request_id` (`request_id`);

--
-- Индексы таблицы `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `Courses`
--
ALTER TABLE `Courses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `EduRequests`
--
ALTER TABLE `EduRequests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `EduStatuses`
--
ALTER TABLE `EduStatuses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `PaymentMethods`
--
ALTER TABLE `PaymentMethods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `Reviews`
--
ALTER TABLE `Reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `Users`
--
ALTER TABLE `Users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `EduRequests`
--
ALTER TABLE `EduRequests`
  ADD CONSTRAINT `edurequests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `edurequests_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `Courses` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `edurequests_ibfk_3` FOREIGN KEY (`payment_method_id`) REFERENCES `PaymentMethods` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `edurequests_ibfk_4` FOREIGN KEY (`status_id`) REFERENCES `EduStatuses` (`id`) ON DELETE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `Reviews`
--
ALTER TABLE `Reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `Users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`request_id`) REFERENCES `EduRequests` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
