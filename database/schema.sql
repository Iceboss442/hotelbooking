-- ============================================================
--  Aurelia Hotels — Database Schema
--  MySQL / MariaDB  (utf8mb4)
--  Run:  mysql -uhotel_user -p hotel_booking < database/schema.sql
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS room_amenities;
DROP TABLE IF EXISTS amenities;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS hotels;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------
--  Users (customers + admins)
-- ----------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    first_name    VARCHAR(64)  NOT NULL,
    last_name     VARCHAR(64)  NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(32)  NULL,
    is_admin      TINYINT(1)   NOT NULL DEFAULT 0,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
--  Amenities (master list)
-- ----------------------------------------------------------
CREATE TABLE amenities (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(64)  NOT NULL,
    icon        VARCHAR(48)  NULL DEFAULT 'check',
    PRIMARY KEY (id),
    UNIQUE KEY uq_amenities_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
--  Hotels
-- ----------------------------------------------------------
CREATE TABLE hotels (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(160) NOT NULL,
    slug          VARCHAR(160) NOT NULL,
    city          VARCHAR(96)  NOT NULL,
    country       VARCHAR(96)  NOT NULL,
    address       VARCHAR(190) NULL,
    latitude      DECIMAL(10,7) NULL,
    longitude     DECIMAL(10,7) NULL,
    star_rating   TINYINT      NOT NULL DEFAULT 5,
    short_desc    VARCHAR(255) NOT NULL,
    description   TEXT         NOT NULL,
    price_from    DECIMAL(10,2) NOT NULL DEFAULT 0,
    featured      TINYINT(1)   NOT NULL DEFAULT 0,
    main_image    VARCHAR(255) NULL,
    gallery       TEXT NULL COMMENT 'pipe-separated image URLs',
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_hotels_slug (slug),
    KEY idx_hotels_city (city),
    KEY idx_hotels_featured (featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
--  Rooms
-- ----------------------------------------------------------
CREATE TABLE rooms (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    hotel_id      INT UNSIGNED NOT NULL,
    name          VARCHAR(160) NOT NULL,
    description   TEXT         NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    capacity      TINYINT      NOT NULL DEFAULT 2,
    bed_type      VARCHAR(64)  NULL,
    size_sqm      SMALLINT     NULL,
    image         VARCHAR(255) NULL,
    available     TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_rooms_hotel (hotel_id),
    CONSTRAINT fk_rooms_hotel FOREIGN KEY (hotel_id)
        REFERENCES hotels (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
--  Room <-> Amenities
-- ----------------------------------------------------------
CREATE TABLE room_amenities (
    room_id    INT UNSIGNED NOT NULL,
    amenity_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (room_id, amenity_id),
    CONSTRAINT fk_ra_room FOREIGN KEY (room_id)
        REFERENCES rooms (id) ON DELETE CASCADE,
    CONSTRAINT fk_ra_amenity FOREIGN KEY (amenity_id)
        REFERENCES amenities (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
--  Bookings
-- ----------------------------------------------------------
CREATE TABLE bookings (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    booking_code    VARCHAR(12)  NOT NULL,
    user_id         INT UNSIGNED NOT NULL,
    hotel_id        INT UNSIGNED NOT NULL,
    room_id         INT UNSIGNED NOT NULL,
    check_in        DATE         NOT NULL,
    check_out       DATE         NOT NULL,
    guests          TINYINT      NOT NULL DEFAULT 2,
    nights          TINYINT      NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    total_amount    DECIMAL(12,2) NOT NULL,
    guest_first_name VARCHAR(64) NOT NULL,
    guest_last_name  VARCHAR(64) NOT NULL,
    guest_email      VARCHAR(190) NOT NULL,
    guest_phone      VARCHAR(32) NULL,
    special_requests TEXT NULL,
    status          ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_bookings_code (booking_code),
    KEY idx_bookings_user (user_id),
    KEY idx_bookings_hotel (hotel_id),
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_hotel FOREIGN KEY (hotel_id)
        REFERENCES hotels (id) ON DELETE CASCADE,
    CONSTRAINT fk_bookings_room FOREIGN KEY (room_id)
        REFERENCES rooms (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
--  Reviews
-- ----------------------------------------------------------
CREATE TABLE reviews (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    hotel_id   INT UNSIGNED NOT NULL,
    user_id    INT UNSIGNED NULL,
    author_name VARCHAR(96) NULL,
    rating     TINYINT      NOT NULL,
    title      VARCHAR(160) NULL,
    body       TEXT         NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_reviews_hotel (hotel_id),
    CONSTRAINT fk_reviews_hotel FOREIGN KEY (hotel_id)
        REFERENCES hotels (id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  Seed data
-- ============================================================
INSERT INTO amenities (name, icon) VALUES
('Free WiFi','wifi'),
('Swimming Pool','pool'),
('Spa & Wellness','spa'),
('Fitness Center','dumbbell'),
('Restaurant','restaurant'),
('Bar / Lounge','bar'),
('Valet Parking','car'),
('Airport Shuttle','bus'),
('Room Service','lunch'),
('Air Conditioning','snow'),
('Pet Friendly','paw'),
('Beach Access','beach'),
('Concierge','bell'),
('Business Center','briefcase'),
('Family Friendly','family'),
('Ocean View','eye'),
('Breakfast Included','breakfast'),
('Private Balcony','balcony');

INSERT INTO hotels
(name, slug, city, country, address, latitude, longitude, star_rating, short_desc, description, price_from, featured, main_image, gallery) VALUES
('Aurelia Riviera Resort','aurelia-riviera-resort','Amalfi','Italy','Via del Mare 22, Amalfi',40.6340,14.6020,5,
'A cliffside sanctuary above the sapphire Tyrrhenian Sea.',
'Perched on the legendary Amalfi cliffs, Aurelia Riviera Resort is a sanctuary of timeless Italian elegance. Hand-painted tiles, lemon groves, and infinity terraces frame panoramic sea views, while Michelin-trained chefs craft coastal cuisine daily. Each suite is a private retreat with bespoke furnishings and a sun-drenched terrace.',
480, 1,
'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1400&q=80',
'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1540541338707-0179fa012f3d?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1551882547-ff40c60fe587?auto=format&fit=crop&w=1200&q=80'),
('Aurelia Kyoto Garden','aurelia-kyoto-garden','Kyoto','Japan','Higashiyama Ward, Kyoto',34.9940,135.7849,5,
'A serene ryokan-inspired retreat hidden in the temples of Kyoto.',
'Nestled between ancient temples and moss gardens, Aurelia Kyoto Garden blends centuries of Japanese craft with modern serenity. Sliding shoji screens, tatami suites, and a private onsen create a meditative escape. The in-house tea master curates ceremonies beneath the maple canopy each autumn.',
620, 1,
'https://images.unsplash.com/photo-1525624281360-6aaa7db3c5e2?auto=format&fit=crop&w=1400&q=80',
'https://images.unsplash.com/photo-1545569310-ce1b0a8511f2?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1528360983277-13d401cdc186?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1542314831-06fcd9394450?auto=format&fit=crop&w=1200&q=80'),
('Aurelia Marrakech Riad','aurelia-marrakech-riad','Marrakech','Morocco','Medina, Marrakech 40000',31.6290,7.9810,4,
'A jasmine-scented riad in the heart of the vibrant Medina.',
'Behind an unassuming door lies Aurelia Marrakech Riad — a hidden courtyard of zellige tilework, citrus trees, and a turquoise pool. A rooftop terrace offers views of the Koutoubia at sunset. Traditional hammam rituals and tagine cuisine immerse guests in the soul of Morocco.',
210, 1,
'https://images.unsplash.com/photo-1539020140153-e479b8c22e70?auto=format&fit=crop&w=1400&q=80',
'https://images.unsplash.com/photo-1547149600-2b0bbd6c4a6e?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1559491404-b1cb6f4f0d59?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1564504310944-d8fff2b3f5b1?auto=format&fit=crop&w=1200&q=80'),
('Aurelia Alpine Lodge','aurelia-alpine-lodge','Zermatt','Switzerland','Bahnhofstrasse, Zermatt',46.0207,7.7491,5,
'A fireside chalet beneath the Matterhorn.',
'Aurelia Alpine Lodge pairs timber-framed Swiss tradition with discreet five-star service. After a day on the glacier, sink into a private sauna, dine on fondue royale, and watch the Matterhorn glow pink through floor-to-ceiling glass. The cellar holds an acclaimed Alpine wine list.',
540, 1,
'https://images.unsplash.com/photo-1551882547-ff40c60fe587?auto=format&fit=crop&w=1400&q=80',
'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1542314831-06fcd9394450?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&w=1200&q=80'),
('Aurelia Beachfront Bali','aurelia-beachfront-bali','Seminyak','Indonesia','Jl. Kayu Aja, Seminyak',8.6750,115.1640,4,
'Barefoot luxury between jungle and surf.',
'Frangipani-scented breezes drift through Aurelia Beachfront Bali, where private pool villas open onto Petitenget Beach. A cliff-edge spa, surf concierges, and a farm-to-table kitchen make every day a celebration of island life. Sunset rituals light the beachfront each evening.',
320, 1,
'https://images.unsplash.com/photo-1604669594139-da5e31f332f3?auto=format&fit=crop&w=1400&q=80',
'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1540541338707-0179fa012f3d?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=1200&q=80'),
('Aurelia Manhattan Suite','aurelia-manhattan-suite','New York','United States','5th Avenue, New York',40.7644,73.9740,5,
'A skyborne residence above the lights of Midtown.',
'On the upper floors of a landmark tower, Aurelia Manhattan Suite is a private residence in the clouds. Floor-to-ceiling windows frame Central Park and the skyline, while a 24-hour butler, subterranean spa, and Michelin dining deliver the city''s most discreet luxury.',
780, 0,
'https://images.unsplash.com/photo-1566073711256-876f6d8e5c4a?auto=format&fit=crop&w=1400&q=80',
'https://images.unsplash.com/photo-1551882547-ff40c60fe587?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1542314831-06fcd9394450?auto=format&fit=crop&w=1200&q=80|https://images.unsplash.com/photo-1517842645767-c639042777db?auto=format&fit=crop&w=1200&q=80');

INSERT INTO rooms (hotel_id, name, description, price_per_night, capacity, bed_type, size_sqm, image, available) VALUES
(1,'Garden Sea View Suite','A sunlit suite with hand-painted tiles, king bed, and a private terrace overlooking the Tyrrhenian.',480,2,'King',55,'https://images.unsplash.com/photo-1611892440504-42a797e7e3e1?auto=format&fit=crop&w=1000&q=80',1),
(1,'Cliffside Infinity Villa','A two-bedroom villa with infinity plunge pool and uninterrupted sea views.',740,4,'2 King',90,'https://images.unsplash.com/photo-1582719508461-52cc7b6fd633?auto=format&fit=crop&w=1000&q=80',1),
(2,'Tatami Garden Suite','Tatami suite with shoji screens, private garden view, and an in-room onsen.',620,2,'Futon',48,'https://images.unsplash.com/photo-1505691938895-1758d1c5d3f0?auto=format&fit=crop&w=1000&q=80',1),
(2,'Maple Pavilion','A premium suite beneath the maples with a sunken bath and tea ceremony alcove.',820,3,'King',68,'https://images.unsplash.com/photo-1525624281360-6aaa7db3c5e2?auto=format&fit=crop&w=1000&q=80',1),
(3,'Riad Deluxe Room','A serene room with zellige tilework, arched windows, and courtyard access.',210,2,'Queen',30,'https://images.unsplash.com/photo-1547149600-2b0bbd6c4a6e?auto=format&fit=crop&w=1000&q=80',1),
(3,'Rooftop Terrace Suite','Suite with a private rooftop terrace and views of the Koutoubia minaret.',330,2,'King',42,'https://images.unsplash.com/photo-1559491404-b1cb6f4f0d59?auto=format&fit=crop&w=1000&q=80',1),
(4,'Alpine Deluxe Room','Cozy timber room with Matterhorn view and a marble bath.',540,2,'King',38,'https://images.unsplash.com/photo-1551882547-ff40c60fe587?auto=format&fit=crop&w=1000&q=80',1),
(4,'Matterhorn Chalet Suite','A suite with a private sauna, fireplace, and a panoramic balcony.',720,3,'King',66,'https://images.unsplash.com/photo-1542314831-06fcd9394450?auto=format&fit=crop&w=1000&q=80',1),
(5,'Pool Villa','A thatched pool villa opening onto Petitenget Beach.',320,2,'King',70,'https://images.unsplash.com/photo-1604669594139-da5e31f332f3?auto=format&fit=crop&w=1000&q=80',1),
(5,'Garden Studio','A serene jungle studio with an outdoor shower.',190,2,'Queen',34,'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=1000&q=80',1),
(6,'Park View Suite','Skyborne suite with floor-to-ceiling windows framing Central Park.',780,2,'King',52,'https://images.unsplash.com/photo-1566073711256-876f6d8e5c4a?auto=format&fit=crop&w=1000&q=80',1),
(6,'Skyline Residence','Two-bedroom residence with butler service and skyline panoramas.',1180,4,'2 King',110,'https://images.unsplash.com/photo-1551882547-ff40c60fe587?auto=format&fit=crop&w=1000&q=80',1);

INSERT INTO room_amenities (room_id, amenity_id) VALUES
(1,1),(1,16),(1,7),(1,9),(1,10),(1,17),(1,18),
(2,1),(2,2),(2,16),(2,7),(2,9),(2,10),(2,13),(2,18),
(3,1),(3,7),(3,9),(3,10),(3,13),(3,17),
(4,1),(4,7),(4,9),(4,10),(4,13),(4,4),(4,17),(4,18),
(5,1),(5,7),(5,9),(5,10),(5,11),(5,13),
(6,1),(6,12),(6,7),(6,9),(6,10),(6,13),(6,18),(6,16),
(7,1),(7,16),(7,7),(7,9),(7,10),(7,17),
(8,1),(8,3),(8,7),(8,9),(8,10),(8,5),(8,13),(8,18),(8,16),
(9,1),(9,2),(9,12),(9,9),(9,10),(9,15),(9,7),
(10,1),(10,9),(10,10),(10,11),(10,15),
(11,1),(11,12),(11,5),(11,6),(11,7),(11,9),(11,10),(11,13),(11,14),(11,16),(11,17),
(12,1),(12,2),(12,3),(12,4),(12,5),(12,6),(12,7),(12,8),(12,9),(12,10),(12,13),(12,14),(12,16),(12,18);

INSERT INTO reviews (hotel_id, author_name, rating, title, body) VALUES
(1,'Eleanor P.',5,'Pure poetry on the Amalfi coast','From the welcome lemon granita to the turndown ritual, every detail was exquisite. Our terrace felt suspended over the sea.'),
(1,'Marcus T.',5,'Worth every penny','A Michelin-level breakfast and the most magical sunsets. The cliffside infinity villa is unforgettable.'),
(2,'Yuki A.',5,'A masterclass in omotenashi','The tea ceremony at dawn among the maples moved me to tears. Serenity perfected.'),
(3,'Salim B.',4,'A jewel in the Medina','The rooftop terrace at sunset is unreal. Only wish breakfast had more variety.'),
(4,'Anna K.',5,'Cosiest luxury in the Alps','Fondue by the fire, then sauna and the Matterhorn glowing pink. Magical.'),
(5,'Liam C.',5,'Barefoot paradise','Private pool villa steps from the beach. The surf concierge sorted everything.'),
(6,'Sophie R.',5,'The city in the clouds','The butler anticipated every need. The park-view suite is breathtaking.'),
(2,'Hiro N.',5,'Returned twice this year','Already planning our anniversary here. Impeccable service.');

-- Demo users are inserted by the data seeder (database/seed_users.php) so that
-- passwords are stored as proper bcrypt hashes. Run that after this schema.
