USE testdb;

INSERT INTO person (nama, alamat) VALUES
('Sentot', 'Aaa 11'),
('Anna', 'Bbb 21');

INSERT INTO hobi (person_id, hobi) VALUES
(1, 'Futsal'),
(1, 'Basket'),
(2, 'Basket');
