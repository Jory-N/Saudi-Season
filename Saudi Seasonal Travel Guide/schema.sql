CREATE DATABASE IF NOT EXISTS saudi_season
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE saudi_season;

DROP TABLE IF EXISTS trip_plans;
DROP TABLE IF EXISTS activities;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS destination;

CREATE TABLE destination (
    id          INT NOT NULL AUTO_INCREMENT,
    name        VARCHAR(60)  NOT NULL,
    region      VARCHAR(30)  NOT NULL,
    best_season VARCHAR(30)  NOT NULL,
    description VARCHAR(500) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_destination_name (name)
) ENGINE=InnoDB;

CREATE TABLE activities (
    id             INT NOT NULL AUTO_INCREMENT,
    destination_id INT NOT NULL,
    name           VARCHAR(100) NOT NULL,
    description    VARCHAR(500) NOT NULL DEFAULT '',
    PRIMARY KEY (id),
    CONSTRAINT fk_activity_destination
        FOREIGN KEY (destination_id) REFERENCES destination(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE users (
    id        INT NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(80)  NOT NULL,
    email     VARCHAR(120) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE trip_plans (
    id             INT NOT NULL AUTO_INCREMENT,
    user_id        INT NOT NULL,
    destination_id INT NOT NULL,
    season         VARCHAR(30) NOT NULL,
    duration_days  INT NOT NULL,
    travelers      INT NOT NULL,
    notes          VARCHAR(255) NOT NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_trip_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_trip_destination
        FOREIGN KEY (destination_id) REFERENCES destination(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO destination (id, name, region, best_season, description) VALUES
(1,  'Riyadh',    'Central',  'Winter',        'Experience city life, cultural attractions, and winter activities.'),
(2,  'AlUla',     'Northern', 'Winter',        'Explore ancient heritage sites and breathtaking desert landscapes.'),
(3,  'Al-Ahsa',   'Eastern',  'Winter',        'Discover the oasis, traditional markets, and historic landmarks.'),
(4,  'Al-Khobar', 'Eastern',  'Autumn/Winter', 'Enjoy the waterfront, city attractions, and a relaxing coastal atmosphere.'),
(5,  'Abha',      'Southern', 'Summer',        'Experience cool temperatures, mountain scenery, and green landscapes.'),
(6,  'Al-Baha',   'Southern', 'Spring/Summer', 'Relax among forests, mountains, and refreshing weather.'),
(7,  'Taif',      'Southern', 'Spring',        'Enjoy blooming roses, mountain views, and pleasant weather.'),
(8,  'Jeddah',    'Western',  'Autumn/Winter', 'Explore the Red Sea coast, Al-Balad, and cultural attractions.'),
(9,  'Yanbu',     'Western',  'Autumn/Winter', 'Relax on Red Sea beaches and explore the historic old town and waterfront.'),
(10, 'Tabuk',     'Northern', 'Winter',        'Discover cool winter weather, rugged mountains, and desert adventures in the north.');

INSERT INTO activities (destination_id, name, description) VALUES
(2,  'Explore Hegra',                  'Visit the ancient Nabataean tombs at Hegra in AlUla.'),
(1,  'Visit Diriyah',                  'Walk through the historic mud-brick district of Diriyah.'),
(8,  'Walk through Al-Balad',          'Stroll the old streets and coral-stone houses of historic Jeddah.'),
(3,  'Visit Al-Qaisariya Souq',        'Browse traditional crafts and goods in this historic market.'),
(5,  'Explore the mountains of Abha',  'Enjoy cool mountain views and green highland scenery.'),
(3,  'Visit Al-Ahsa Oasis',            'Explore one of the largest date-palm oases in the world.'),
(6,  'Enjoy Al-Baha scenery',          'Take in forests, valleys, and misty mountain landscapes.'),
(7,  'Discover the landscapes of Taif','Drive the scenic mountain ridges and visit the rose farms.'),
(8,  'Walk along Jeddah Corniche',     'Enjoy the Red Sea waterfront, especially in the evening.'),
(8,  'Explore the Red Sea coast',      'Spend a day on the beaches and coastal viewpoints around Jeddah.'),
(4,  'Visit Al-Khobar Corniche',       'Relax by the Gulf waterfront with cafes and walking paths.'),
(5,  'Hike mountain trails in Abha',   'Follow marked hiking trails through the Sarawat mountains.'),
(2,  'Desert landscapes of AlUla',     'Explore rock formations and desert scenery at sunrise or sunset.'),
(6,  'Outdoor activities in Al-Baha',  'Try hiking and nature walks in the forests of Al-Baha.'),
(1,  'Explore Riyadh modern attractions','Visit modern districts, shopping, and entertainment venues.'),
(8,  'Cafes and restaurants in Jeddah','Sample local and international food across the city.'),
(4,  'Enjoy the Al-Khobar waterfront', 'Walk, cycle, or dine along the Gulf coast.'),
(9,  'Relax on Yanbu beaches',          'Swim and unwind on the calm Red Sea coast near Yanbu.'),
(9,  'Walk through Yanbu Old Town',    'Explore the restored historic coral-stone quarter.'),
(10, 'Hike the Tabuk mountains',       'Take winter hikes in the rugged mountains around Tabuk.');

INSERT INTO users (full_name, email) VALUES
('Noura Al-Qahtani',   'noura.qahtani@example.com'),
('Faisal Al-Harbi',    'faisal.harbi@example.com'),
('Reem Al-Dosari',     'reem.dosari@example.com'),
('Tariq Al-Ghamdi',    'tariq.ghamdi@example.com'),
('Lama Al-Otaibi',     'lama.otaibi@example.com'),
('Omar Al-Zahrani',    'omar.zahrani@example.com'),
('Huda Al-Shehri',     'huda.shehri@example.com'),
('Yousef Al-Mutairi',  'yousef.mutairi@example.com'),
('Dana Al-Sulaiman',   'dana.sulaiman@example.com'),
('Khalid Al-Shammari', 'khalid.shammari@example.com');

INSERT INTO trip_plans (user_id, destination_id, season, duration_days, travelers, notes) VALUES
(1,  2,  'Winter', 4, 2, 'Companions: friends | Duration range: 3-4 | Interests: heritage, nature'),
(2,  5,  'Summer', 4, 4, 'Companions: family | Duration range: 3-4 | Interests: nature, adventure'),
(3,  8,  'Autumn', 2, 2, 'Companions: friends | Duration range: 1-2 | Interests: heritage, beaches'),
(4,  3,  'Winter', 2, 4, 'Companions: family | Duration range: 1-2 | Interests: nature, heritage'),
(5,  7,  'Spring', 2, 2, 'Companions: friends | Duration range: 1-2 | Interests: nature'),
(6,  1,  'Winter', 4, 2, 'Companions: friends | Duration range: 3-4 | Interests: city, heritage'),
(7,  6,  'Summer', 4, 4, 'Companions: family | Duration range: 3-4 | Interests: nature'),
(8,  4,  'Winter', 2, 1, 'Companions: solo | Duration range: 1-2 | Interests: beaches, city'),
(9,  9,  'Autumn', 4, 2, 'Companions: friends | Duration range: 3-4 | Interests: beaches, adventure'),
(10, 10, 'Winter', 6, 4, 'Companions: family | Duration range: 5+ | Interests: adventure, nature');
