<?php
/**
 * conexao.php - Cria e retorna uma instância PDO.
 * Ajuste as constantes conforme seu ambiente local (XAMPP/WAMP).
 * Boas práticas: uso de PDO, charset UTF8 e tratamento de exceções.
 */

// Configurações de conexão (ajuste conforme necessidade)
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'teste'; // adaptado ao banco existente mostrado no print
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

/**
 * Retorna uma conexão PDO singleton (evita múltiplas instâncias).
 */
function getPDO(bool $force = false): PDO {
    static $pdo = null;
    if (!$force && $pdo instanceof PDO) {
        try { $pdo->query('SELECT 1'); return $pdo; } catch (Exception $e) { $pdo = null; }
    }
    $dsnNoDb = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=' . DB_CHARSET;
    $dsn     = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        // cria banco se não existir
        $tmp = new PDO($dsnNoDb, DB_USER, DB_PASS, $options);
        $tmp->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET " . DB_CHARSET . " COLLATE utf8mb4_unicode_ci");
        // conexão definitiva
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        // garante tabela tierlist básica (coluna img presente)
        $pdo->exec("CREATE TABLE IF NOT EXISTS `tierlist` (\n            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,\n            `titulo` VARCHAR(255) NOT NULL,\n            `descricao` TEXT NOT NULL,\n            `img` VARCHAR(255) NULL,\n            `criado_em` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,\n            PRIMARY KEY (`id`)\n          ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } catch (PDOException $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['erro' => 'Falha conexão BD', 'detalhe' => $e->getMessage()]);
        exit;
    }
    return $pdo;
}
