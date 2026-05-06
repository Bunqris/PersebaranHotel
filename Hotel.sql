CREATE DATABASE Hotel;
USE Hotel;

CREATE TABLE hotel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    latitude DOUBLE,
    longitude DOUBLE,
    bintang INT
);

INSERT INTO hotel (nama, latitude, longitude, bintang) VALUES
('Four Points',1.47040,124.83099,4),
('Ibis',1.47353,124.83326,3),
('Biz',1.48206,124.83540,3),
('Whiz',1.48172,124.83348,3),
('Aryaduta',1.48842,124.83747,4),
('Swiss',1.48897,124.84640,4),
('Gran Puri',1.45908,124.83740,4),
('Peninsula',1.49146,124.84425,5);