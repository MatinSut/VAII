CREATE TABLE experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cat_id INT NOT NULL,
    comment TEXT NOT NULL,
    CONSTRAINT fk_experiences_cat FOREIGN KEY (cat_id) REFERENCES cats (id) ON DELETE CASCADE
);

INSERT INTO experiences (cat_id, comment) VALUES
   (1, 'Huno prišiel pozdraviť a počas návštevy pokojne oddychoval pri našom stole.'),
   (2, 'Shaila sa hrala s pierkom a spríjemnila nám popoludnie.');