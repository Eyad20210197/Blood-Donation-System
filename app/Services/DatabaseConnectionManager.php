<?php

namespace App\Services;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\DatabaseManager;

/**
 * Documented Singleton adapter around Laravel's shared DatabaseManager.
 *
 * Academic Design Pattern Note:
 * Laravel already manages database connections as shared instances via its
 * Service Container (`db` -> Illuminate\Database\DatabaseManager). Rather than
 * opening a competing raw PDO connection (which would bypass Eloquent, migrations,
 * and transaction handling), this class is registered as a container singleton in
 * AppServiceProvider and delegates directly to Laravel's DatabaseManager.
 */
class DatabaseConnectionManager
{
    private DatabaseManager $databaseManager;

    public function __construct(DatabaseManager $databaseManager)
    {
        $this->databaseManager = $databaseManager;
    }

    /**
     * Retrieve the shared Laravel database connection instance.
     *
     * @param  string|null  $name  Optional connection name; null uses the default connection.
     * @return ConnectionInterface
     */
    public function connection(?string $name = null): ConnectionInterface
    {
        return $this->databaseManager->connection($name);
    }

    /**
     * Access the underlying Laravel DatabaseManager shared by the container.
     *
     * @return DatabaseManager
     */
    public function getManager(): DatabaseManager
    {
        return $this->databaseManager;
    }
}
