<?php

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
$dotenv->safeLoad();

function getConnection(): PDO
{
    $server = $_ENV['DB_HOST'];
    $database = $_ENV['DB_DATABASE'];
    $encrypt = filter_var($_ENV['DB_ENCRYPT'], FILTER_VALIDATE_BOOLEAN);
    $trustCertificate = filter_var($_ENV['DB_TRUST_SERVER_CERTIFICATE'], FILTER_VALIDATE_BOOLEAN);

    $dsn = "sqlsrv:Server=$server;Database=$database;Encrypt=" .
        ($encrypt ? 'true' : 'false') .
        ";TrustServerCertificate=" .
        ($trustCertificate ? 'true' : 'false');

    try {
        $connection = new PDO($dsn);
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $connection;
    } catch (PDOException $e) {
        throw new RuntimeException(
            'No se pudo conectar con la base de datos.',
            0,
            $e
        );
    }
}