-- Inicialização do banco de dados HyperF
CREATE DATABASE IF NOT EXISTS `hyperf_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON `hyperf_db`.* TO 'hyperf'@'%';
FLUSH PRIVILEGES;
