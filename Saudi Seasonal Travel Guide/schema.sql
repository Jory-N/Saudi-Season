CREATE DATABASE IF NOT EXISTS saudi_season;
USE saudi_season;

DROP TABLE IF EXISTS trip_plans;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE trip_plans (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    destination_id INT NOT NULL,
    season VARCHAR(30) NOT NULL,
    duration_days INT NOT NULL,
    travelers INT NOT NULL,
    notes VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (destination_id) REFERENCES destination(id)
);

INSERT INTO users (full_name, email) VALUES
('Noura Al-Qahtani', 'noura.qahtani@example.com'),
('Faisal Al-Harbi', 'faisal.harbi@example.com'),
('Reem Al-Dosari', 'reem.dosari@example.com'),
('Tariq Al-Ghamdi', 'tariq.ghamdi@example.com'),
('Lama Al-Otaibi', 'lama.otaibi@example.com'),
('Omar Al-Zahrani', 'omar.zahrani@example.com'),
('Huda Al-Shehri', 'huda.shehri@example.com'),
('Yousef Al-Mutairi', 'yousef.mutairi@example.com'),
('Dana Al-Sulaiman', 'dana.sulaiman@example.com'),
('Khalid Al-Shammari', 'khalid.shammari@example.com');

INSERT INTO trip_plans (user_id, destination_id, season, duration_days, travelers, notes) VALUES
(1, 2, 'Winter', 4, 2, 'Companions: friends | Duration range: 3-4 | Interests: heritage, nature'),
(2, 5, 'Summer', 4, 4, 'Companions: family | Duration range: 3-4 | Interests: nature, adventure'),
(3, 8, 'Autumn', 2, 2, 'Companions: friends | Duration range: 1-2 | Interests: heritage, beaches'),
(4, 3, 'Winter', 2, 4, 'Companions: family | Duration range: 1-2 | Interests: nature, heritage'),
(5, 7, 'Spring', 2, 2, 'Companions: friends | Duration range: 1-2 | Interests: nature'),
(6, 1, 'Winter', 4, 2, 'Companions: friends | Duration range: 3-4 | Interests: city, heritage'),
(7, 6, 'Summer', 4, 4, 'Companions: family | Duration range: 3-4 | Interests: nature'),
(8, 4, 'Winter', 2, 1, 'Companions: solo | Duration range: 1-2 | Interests: beaches, city'),
(9, 2, 'Winter', 6, 2, 'Companions: friends | Duration range: 5+ | Interests: adventure, nature'),
(10, 8, 'Winter', 4, 4, 'Companions: family | Duration range: 3-4 | Interests: beaches, city');
