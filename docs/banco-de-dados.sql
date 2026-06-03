create database bd_sistema;
use bd_sistema;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(150) NOT NULL,
    senha varchar(150) not null
);

ALTER TABLE `usuarios` ADD `nivel` ENUM("0", "1", "2") NOT NULL AFTER `senha`;

INSERT INTO `usuarios` (`id`, `usuario`, `senha`, `nivel`) VALUES (NULL, 'alguem@sistema.com', '123456', '0');

INSERT INTO `usuarios` (`id`, `usuario`, `senha`, `nivel`) VALUES (NULL, 'maria@sistema.com', '123456', '1');

INSERT INTO `usuarios` (`id`, `usuario`, `senha`, `nivel`) VALUES (NULL, 'pessoa@sistema.com', '123456', '2');