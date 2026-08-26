CREATE DATABASE petshop;
USE petshop;


CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    email VARCHAR(200) NOT NULL
);

CREATE TABLE animais_cadastrados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    animal VARCHAR(200) NOT NULL,
    raca VARCHAR(200) NOT NULL,
    idade VARCHAR(200) NOT NULL,

    id_cliente INT,

    FOREIGN KEY (id_cliente) REFERENCES clientes(id)
);

