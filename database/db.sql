CREATE DATABASE petshop;
USE petshop;

CREATE TABLE animais_cadastrados (
    id INT AUTO_INCREMENT PRIMARY KEY;
    animal VARCHAR(200) NOT NULL;
    raca VARCHAR(200) NOT NULL;
);