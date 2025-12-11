<?php

namespace DbStudio\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseService
{
    /**
     * Get all tables in the database
     */
    public function getTables(): array
    {
        $tables = [];
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");

        if ($driver === 'mysql') {
            $tables = DB::select('SHOW TABLES');
            $key = 'Tables_in_' . config("database.connections.{$connection}.database");
            $tables = array_map(fn($table) => $table->$key, $tables);
        } elseif ($driver === 'pgsql') {
            $tables = DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
            $tables = array_map(fn($table) => $table->tablename, $tables);
        } elseif ($driver === 'sqlite') {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            $tables = array_map(fn($table) => $table->name, $tables);
        }

        return collect($tables)->map(function ($tableName) {
            return [
                'name' => $tableName,
                'row_count' => DB::table($tableName)->count(),
                'columns' => count(Schema::getColumnListing($tableName)),
            ];
        })->toArray();
    }

    /**
     * Get table structure (columns info)
     */
    public function getTableStructure(string $table): array
    {
        $columns = Schema::getColumns($table);

        return array_map(function ($column) {
            return [
                'name' => $column['name'],
                'type' => $column['type_name'] ?? $column['type'],
                'nullable' => $column['nullable'],
                'default' => $column['default'],
                'auto_increment' => $column['auto_increment'] ?? false,
            ];
        }, $columns);
    }

    /**
     * Get table indexes
     */
    public function getTableIndexes(string $table): array
    {
        return Schema::getIndexes($table);
    }

    /**
     * Get table foreign keys
     */
    public function getTableForeignKeys(string $table): array
    {
        return Schema::getForeignKeys($table);
    }

    /**
     * Get paginated data from a table
     */
    public function getTableData(string $table, int $page = 1, int $perPage = 50, ?string $search = null, ?string $orderBy = null, string $orderDirection = 'asc')
    {
        $query = DB::table($table);

        // Search across all columns
        if ($search) {
            $columns = Schema::getColumnListing($table);
            $query->where(function ($q) use ($columns, $search) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'LIKE', "%{$search}%");
                }
            });
        }

        // Order by
        if ($orderBy && Schema::hasColumn($table, $orderBy)) {
            $query->orderBy($orderBy, $orderDirection);
        }

        // Get total count before pagination
        $total = $query->count();

        // Paginate
        $data = $query->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
        ];
    }

    /**
     * Get a single row by primary key
     */
    public function getRow(string $table, $id, ?string $primaryKey = 'id')
    {
        return DB::table($table)->where($primaryKey, $id)->first();
    }

    /**
     * Insert a new row
     */
    public function insertRow(string $table, array $data)
    {
        return DB::table($table)->insertGetId($data);
    }

    /**
     * Update a row
     */
    public function updateRow(string $table, $id, array $data, ?string $primaryKey = 'id')
    {
        return DB::table($table)->where($primaryKey, $id)->update($data);
    }

    /**
     * Delete a row
     */
    public function deleteRow(string $table, $id, ?string $primaryKey = 'id')
    {
        return DB::table($table)->where($primaryKey, $id)->delete();
    }

    /**
     * Execute a raw SQL query (SELECT only for safety)
     */
    public function executeQuery(string $sql, array $bindings = [])
    {
        // Basic security: only allow SELECT queries
        $sql = trim($sql);
        if (!preg_match('/^SELECT/i', $sql)) {
            throw new \Exception('Only SELECT queries are allowed');
        }

        return DB::select($sql, $bindings);
    }

    /**
     * Get primary key column name for a table
     */
    public function getPrimaryKey(string $table): ?string
    {
        $indexes = Schema::getIndexes($table);

        foreach ($indexes as $index) {
            if ($index['primary']) {
                return $index['columns'][0] ?? 'id';
            }
        }

        return 'id'; // fallback
    }
}

