SET NAMES utf8mb4;

INSERT INTO categories (name, slug) VALUES
('Сашими', 'sashimi'),
('Суши', 'sushi'),
('Роллы', 'rolls');

INSERT INTO products (category_id, name, description, price, image_path) VALUES
(1, 'Унаги', 'Копченый угорь, свежий салат, кунжут и одноименный соус. Изысканное сочетание текстур и вкусов.', 340.00, '/img/sashimi_unagi.jpg'),
(1, 'Хамачи', 'Готовится из желтохвоста, лакедры, зеленого лука, риса и дайкона. Нежное мясо с насыщенным вкусом.', 400.00, '/img/sashimi_hamachi.jpg'),
(2, 'Чукка', 'Диетические суши, приготовляемые из одноименного салата, риса, кунжута и водорослей нори.', 40.00, '/img/sushi_chukka.jpg'),
(2, 'Магуро', 'Классические суши из тунца и риса. Идеальное сочетание нежности и вкуса.', 80.00, '/img/sushi_maguro.jpg'),
(2, 'Тобико', 'Икра летучей рыбы, рис, нори. Хрустящая текстура и насыщенный вкус.', 80.00, '/img/sushi_tobiko.jpg'),
(3, 'Кунсэй батакон', 'Копченый лосось, бекон, огурец и мягкий сыр. Дымный аромат в сочетании с нежной текстурой.', 360.00, '/img/roll_kunsei_batakon.jpg'),
(3, 'Аригато', 'Готовится из креветки, рукколы, авокадо, огурца и трех фирменных соусов! Богатый вкусовой букет.', 360.00, '/img/roll_arigato.jpg'),
(3, 'Мексиканский', 'Креветка темпура, огурец и тобико. Острый ролл для любителей пикантных сочетаний.', 360.00, '/img/roll_mexican.jpg');

INSERT INTO users (name, email, phone, password_hash, role) VALUES
('Администратор', 'admin@yokohama.ru', '+7 (495) 123-45-67', '$2y$12$QE9lOYebpmrkB8xP8NrwMOFfe/U/IGbcmDero/iJFO/L1lidM6wH6', 'admin'),
('Виктор Токарев', 'user@yokohama.ru', '+7 (999) 123-45-67', '$2y$12$jtAGd8B4Fxh9vLOXspOlTehMToJJxkrRvH/Isjq18DteYfonfQ/Q6', 'user');

INSERT INTO bookings (user_id, customer_name, phone, email, booking_date, booking_time, guests_count, comments, with_children, special_occasion, status) VALUES
(2, 'Виктор Токарев', '+7 (999) 123-45-67', 'user@yokohama.ru', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:00:00', 2, 'Столик у окна, пожалуйста.', FALSE, FALSE, 'new');

INSERT INTO orders (user_id, customer_name, phone, address, delivery_time, comment, options, total_price, status, payment_method, paid_at) VALUES
(2, 'Виктор Токарев', '+7 (999) 123-45-67', 'Москва, ул. Зелёной Рощи, 17', '19:30:00', 'Палочки и соевый соус', '["chopsticks","ginger"]', 760.00, 'new', 'cash', NULL);

INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES
(1, 1, 2, 340.00),
(1, 4, 1, 80.00);
