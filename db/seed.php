<?php
require_once '../inc/conn.php';
// CREATE TABLE IF NOT EXISTS `c45_shop2`.`categories` (
//   `id` INT NOT NULL AUTO_INCREMENT,
//   `name_ar` VARCHAR(100) NOT NULL,
//   `name_en` VARCHAR(100) NOT NULL,
//   `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP(),
//   PRIMARY KEY (`id`))
// ENGINE = InnoDB;

// $categories = [
//     ['name_ar' => 'موبايل', 'name_en' => 'Mobile'],
//     ['name_ar' => 'كاميرا', 'name_en' => 'Camera'],
//     ['name_ar' => 'لابتوب', 'name_en' => 'Laptop'],
//     ['name_ar' => 'ساعة', 'name_en' => 'Watch'],
//     ['name_ar' => 'كمبيوتر', 'name_en' => 'Computer'],
//     ['name_ar' => 'اكسسوارات', 'name_en' => 'Accessories'],
// ];

// foreach ($categories as $category) {
//     $query = "INSERT INTO `categories`(`name_ar`, `name_en`) VALUES ('{$category['name_ar']}', '{$category['name_en']}')";
//     $result = mysqli_query($conn, $query);
// }



// CREATE TABLE IF NOT EXISTS `c45_shop2`.`products` (
//   `id` INT NOT NULL AUTO_INCREMENT,
//   `name_ar` VARCHAR(100) NOT NULL,
//   `name_em` VARCHAR(100) NOT NULL,
//   `desciption_ar` TEXT NULL,
//   `desciption_en` TEXT NULL,
//   `price` DECIMAL NOT NULL,
//   `stock` INT NOT NULL DEFAULT 0,
//   `image` VARCHAR(100) NOT NULL,
//   `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP(),
//   `categories_id` INT NOT NULL,
//   PRIMARY KEY (`id`),
//   INDEX `fk_products_categories_idx` (`categories_id` ASC) ,
//   CONSTRAINT `fk_products_categories`
//     FOREIGN KEY (`categories_id`)
//     REFERENCES `c45_shop2`.`categories` (`id`)
//     ON DELETE CASCADE
//     ON UPDATE CASCADE)
// ENGINE = InnoDB;


// $products = [

//     /* ================= MOBILES (1) ================= */
//     [
//         'categories_id' => 1,
//         'name_ar' => 'آيفون 14 برو',
//         'name_en' => 'iPhone 14 Pro',
//         'price' => 52000,
//         'stock' => 10,
//         'description_ar' => 'هاتف رائد بشاشة OLED وكاميرا احترافية',
//         'description_en' => 'Flagship smartphone with OLED display',
//         'image' => 'iphone-14-pro.jpg'
//     ],
//     [
//         'categories_id' => 1,
//         'name_ar' => 'سامسونج S23',
//         'name_en' => 'Samsung Galaxy S23',
//         'price' => 47000,
//         'stock' => 8,
//         'description_ar' => 'أداء قوي وتصميم أنيق',
//         'description_en' => 'Powerful performance and elegant design',
//         'image' => 'samsung-s23.jpg'
//     ],
//     [
//         'categories_id' => 1,
//         'name_ar' => 'شاومي نوت 12',
//         'name_en' => 'Xiaomi Note 12',
//         'price' => 18000,
//         'stock' => 20,
//         'description_ar' => 'موبايل اقتصادي بإمكانيات قوية',
//         'description_en' => 'Affordable phone with strong specs',
//         'image' => 'xiaomi-note-12.jpg'
//     ],
//     [
//         'categories_id' => 1,
//         'name_ar' => 'هواوي نوفا',
//         'name_en' => 'Huawei Nova',
//         'price' => 24000,
//         'stock' => 12,
//         'description_ar' => 'كاميرات ممتازة',
//         'description_en' => 'Excellent camera setup',
//         'image' => 'huawei-nova.jpg'
//     ],
//     [
//         'categories_id' => 1,
//         'name_ar' => 'ريلمي GT',
//         'name_en' => 'Realme GT',
//         'price' => 21000,
//         'stock' => 15,
//         'description_ar' => 'أداء ألعاب قوي',
//         'description_en' => 'Gaming-focused performance',
//         'image' => 'realme-gt.jpg'
//     ],

//     /* ================= CAMERAS (2) ================= */
//     [
//         'categories_id' => 2,
//         'name_ar' => 'كانون EOS',
//         'name_en' => 'Canon EOS',
//         'price' => 19500,
//         'stock' => 5,
//         'description_ar' => 'كاميرا احترافية للتصوير',
//         'description_en' => 'Professional photography camera',
//         'image' => 'canon-eos.jpg'
//     ],
//     [
//         'categories_id' => 2,
//         'name_ar' => 'نيكون DSLR',
//         'name_en' => 'Nikon DSLR',
//         'price' => 22500,
//         'stock' => 6,
//         'description_ar' => 'كاميرا عالية الدقة',
//         'description_en' => 'High resolution DSLR',
//         'image' => 'nikon-dslr.jpg'
//     ],
//     [
//         'categories_id' => 2,
//         'name_ar' => 'سوني ألفا',
//         'name_en' => 'Sony Alpha',
//         'price' => 32000,
//         'stock' => 4,
//         'description_ar' => 'Mirrorless احترافية',
//         'description_en' => 'Professional mirrorless camera',
//         'image' => 'sony-alpha.jpg'
//     ],
//     [
//         'categories_id' => 2,
//         'name_ar' => 'فوجي فيلم',
//         'name_en' => 'Fujifilm',
//         'price' => 27000,
//         'stock' => 7,
//         'description_ar' => 'ألوان سينمائية',
//         'description_en' => 'Cinematic colors',
//         'image' => 'fujifilm.jpg'
//     ],
//     [
//         'categories_id' => 2,
//         'name_ar' => 'جوبرو',
//         'name_en' => 'GoPro Action Cam',
//         'price' => 16000,
//         'stock' => 9,
//         'description_ar' => 'كاميرا رياضية مقاومة للماء',
//         'description_en' => 'Waterproof action camera',
//         'image' => 'gopro.jpg'
//     ],

//     /* ================= LAPTOPS (3) ================= */
//     [
//         'categories_id' => 3,
//         'name_ar' => 'ماك بوك برو',
//         'name_en' => 'MacBook Pro',
//         'price' => 75000,
//         'stock' => 3,
//         'description_ar' => 'للمصممين والمبرمجين',
//         'description_en' => 'For designers and developers',
//         'image' => 'macbook-pro.jpg'
//     ],
//     [
//         'categories_id' => 3,
//         'name_ar' => 'لينوفو Legion',
//         'name_en' => 'Lenovo Legion',
//         'price' => 48000,
//         'stock' => 6,
//         'description_ar' => 'لاب جيمينج قوي',
//         'description_en' => 'High performance gaming laptop',
//         'image' => 'lenovo-legion.jpg'
//     ],
//     [
//         'categories_id' => 3,
//         'name_ar' => 'HP Pavilion',
//         'name_en' => 'HP Pavilion',
//         'price' => 36000,
//         'stock' => 9,
//         'description_ar' => 'للعمل اليومي',
//         'description_en' => 'Everyday productivity laptop',
//         'image' => 'hp-pavilion.jpg'
//     ],
//     [
//         'categories_id' => 3,
//         'name_ar' => 'Dell XPS',
//         'name_en' => 'Dell XPS',
//         'price' => 62000,
//         'stock' => 4,
//         'description_ar' => 'شاشة مذهلة',
//         'description_en' => 'Amazing display',
//         'image' => 'dell-xps.jpg'
//     ],
//     [
//         'categories_id' => 3,
//         'name_ar' => 'Acer Nitro',
//         'name_en' => 'Acer Nitro',
//         'price' => 43000,
//         'stock' => 5,
//         'description_ar' => 'جيمينج متوسط السعر',
//         'description_en' => 'Mid-range gaming laptop',
//         'image' => 'acer-nitro.jpg'
//     ],

//     /* ================= WATCHES (4) ================= */
//     [
//         'categories_id' => 4,
//         'name_ar' => 'Apple Watch',
//         'name_en' => 'Apple Watch',
//         'price' => 18000,
//         'stock' => 11,
//         'description_ar' => 'ساعة ذكية فاخرة',
//         'description_en' => 'Premium smartwatch',
//         'image' => 'apple-watch.jpg'
//     ],
//     [
//         'categories_id' => 4,
//         'name_ar' => 'Galaxy Watch',
//         'name_en' => 'Galaxy Watch',
//         'price' => 14000,
//         'stock' => 10,
//         'description_ar' => 'تصميم رياضي',
//         'description_en' => 'Sporty design',
//         'image' => 'galaxy-watch.jpg'
//     ],
//     [
//         'categories_id' => 4,
//         'name_ar' => 'Huawei Watch',
//         'name_en' => 'Huawei Watch',
//         'price' => 12500,
//         'stock' => 9,
//         'description_ar' => 'بطارية قوية',
//         'description_en' => 'Strong battery life',
//         'image' => 'huawei-watch.jpg'
//     ],
//     [
//         'categories_id' => 4,
//         'name_ar' => 'Xiaomi Band',
//         'name_en' => 'Xiaomi Band',
//         'price' => 3500,
//         'stock' => 25,
//         'description_ar' => 'سوار ذكي اقتصادي',
//         'description_en' => 'Affordable fitness band',
//         'image' => 'xiaomi-band.jpg'
//     ],
//     [
//         'categories_id' => 4,
//         'name_ar' => 'Amazfit',
//         'name_en' => 'Amazfit Watch',
//         'price' => 7200,
//         'stock' => 14,
//         'description_ar' => 'عملية وخفيفة',
//         'description_en' => 'Lightweight and practical',
//         'image' => 'amazfit-watch.jpg'
//     ],

//     /* ================= ACCESSORIES (6) ================= */
//     [
//         'categories_id' => 6,
//         'name_ar' => 'سماعة بلوتوث',
//         'name_en' => 'Bluetooth Headphones',
//         'price' => 2200,
//         'stock' => 40,
//         'description_ar' => 'سماعة لاسلكية',
//         'description_en' => 'Wireless headphones',
//         'image' => 'bluetooth-headphones.jpg'
//     ],
//     [
//         'categories_id' => 6,
//         'name_ar' => 'ماوس جيمينج',
//         'name_en' => 'Gaming Mouse',
//         'price' => 1500,
//         'stock' => 35,
//         'description_ar' => 'ماوس احترافي',
//         'description_en' => 'Professional gaming mouse',
//         'image' => 'gaming-mouse.jpg'
//     ],
//     [
//         'categories_id' => 6,
//         'name_ar' => 'كيبورد ميكانيكال',
//         'name_en' => 'Mechanical Keyboard',
//         'price' => 4200,
//         'stock' => 18,
//         'description_ar' => 'لوحة مفاتيح احترافية',
//         'description_en' => 'Mechanical keyboard',
//         'image' => 'mechanical-keyboard.jpg'
//     ],
//     [
//         'categories_id' => 6,
//         'name_ar' => 'باور بنك',
//         'name_en' => 'Power Bank',
//         'price' => 1800,
//         'stock' => 50,
//         'description_ar' => 'شحن متنقل',
//         'description_en' => 'Portable charging',
//         'image' => 'power-bank.jpg'
//     ],
//     [
//         'categories_id' => 6,
//         'name_ar' => 'USB Hub',
//         'name_en' => 'USB Hub',
//         'price' => 900,
//         'stock' => 60,
//         'description_ar' => 'توسيع منافذ',
//         'description_en' => 'USB port extender',
//         'image' => 'usb-hub.jpg'
//     ]

// ];
// foreach ($products as $product) {
//     $query2 = "INSERT INTO products (`categories_id`, `name_ar`, `name_en`, `price`, `stock`, `description_ar`, `description_en`, `image`) VALUES
//     ('{$product['categories_id']}', '{$product['name_ar']}', '{$product['name_en']}', {$product['price']}, {$product['stock']},
//      '{$product['description_ar']}', '{$product['description_en']}', '{$product['image']}')";
//     $result2 = mysqli_query($conn, $query2);


// }
// -- -----------------------------------------------------
// -- Table `c45_shop2`.`users`
// -- -----------------------------------------------------
// CREATE TABLE IF NOT EXISTS `c45_shop2`.`users` (
//   `id` INT NOT NULL AUTO_INCREMENT,
//   `username` VARCHAR(100) NOT NULL,
//   `email` VARCHAR(100) NOT NULL,
//   `phone` VARCHAR(45) NOT NULL,
//   `password` VARCHAR(255) NOT NULL,
//   `address` TEXT NULL,
//   `role` ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
//   `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP(),
//   PRIMARY KEY (`id`),
//   UNIQUE INDEX `email_UNIQUE` (`email` ASC) ,
//   UNIQUE INDEX `phone_UNIQUE` (`phone` ASC) )
// ENGINE = InnoDB;

//  $users = [
//      ['username' => 'admin', 'email' => 'admin@shop.com', 'phone' => '0123756789', 'password' => password_hash('admin', PASSWORD_DEFAULT), 'role' => 'admin', 'address' => 'Cairo, Egypt'],
//      ['username' => 'customer', 'email' => 'customer@shop.com', 'phone' => '0123456689', 'password' => password_hash('customer', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Alexandria, Egypt'],
//      ['username' => 'user', 'email' => 'user@shop.com', 'phone' => '0124566789', 'password' => password_hash('user', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Cairo, Egypt'],
//      ['username' => 'user2', 'email' => 'user2@shop.com', 'phone' => '0123456788', 'password' => password_hash('user2', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Cairo, Egypt'],
//      ['username' => 'user3', 'email' => 'user3@shop.com', 'phone' => '0123456759', 'password' => password_hash('user3', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Cairo, Egypt'],
//      ['username' => 'user4', 'email' => 'user4@shop.com', 'phone' => '0123456489', 'password' => password_hash('user4', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Cairo, Egypt'],
//      ['username' => 'user5', 'email' => 'user5@shop.com', 'phone' => '0123466789', 'password' => password_hash('user5', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Cairo, Egypt'],
//      ['username' => 'user6', 'email' => 'user6@shop.com', 'phone' => '0123446789', 'password' => password_hash('user6', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Cairo, Egypt'],
//      ['username' => 'Mina', 'email' => 'mina@yahoo.com', 'phone' => '0123456789', 'password' => password_hash('mina123456', PASSWORD_DEFAULT), 'role' => 'customer', 'address' => 'Cairo, Egypt'],
//  ];
//  foreach ($users as $user) {
//      $query2 = "INSERT INTO users (`username`, `email`, `phone`, `password`, `role`, `address`) VALUES
//      ('{$user['username']}', '{$user['email']}', '{$user['phone']}', '{$user['password']}', '{$user['role']}', '{$user['address']}')";
//      $result2 = mysqli_query($conn, $query2);
//  }

