-- Alternativa ao instalar.php: rode no phpMyAdmin (aba SQL) como root, depois de importar schema.sql
CREATE USER IF NOT EXISTS 'IntegraTech' @'localhost' IDENTIFIED BY 'Psico3457';

GRANT ALL PRIVILEGES ON integra_tech.* TO 'IntegraTech' @'localhost';

FLUSH PRIVILEGES;
