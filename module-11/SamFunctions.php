<?php
/**
 * Name: Samuel Sidzyik
 * Assignment: Module 11
 * Purpose: Provide a reusable MySQLi connection for the game collection report.
 */

declare(strict_types=1);

/**
 * Open a MySQL connection with UTF-8 encoding.
 * Update the database name and credentials to match your Module 8 setup.
 * @return mysqli Connected database instance.
 * @throws mysqli_sql_exception If the database connection fails.
 */
function connectDatabase(): mysqli
{
    $host = 'localhost';
    $username = 'student1';
    $password = 'pass';
    $databaseName = 'baseball_01';

    $connection = new mysqli($host, $username, $password, $databaseName);
    $connection->set_charset('utf8mb4');
    return $connection;
}
