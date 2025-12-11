<?php

namespace DbStudio\Http\Controllers;

use DbStudio\Services\DatabaseService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DBStudioController extends Controller
{
    protected DatabaseService $databaseService;

    public function __construct(DatabaseService $databaseService)
    {
        $this->databaseService = $databaseService;
    }

    /**
     * Display the main UI
     */
    public function index()
    {
        return view('db-studio::index');
    }

    /**
     * Get all tables
     */
    public function getTables()
    {
        try {
            $tables = $this->databaseService->getTables();
            return response()->json(['success' => true, 'data' => $tables]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get table structure (columns, indexes, foreign keys)
     */
    public function getTableStructure(string $table)
    {
        try {
            $structure = [
                'columns' => $this->databaseService->getTableStructure($table),
                'indexes' => $this->databaseService->getTableIndexes($table),
                'foreign_keys' => $this->databaseService->getTableForeignKeys($table),
                'primary_key' => $this->databaseService->getPrimaryKey($table),
            ];
            return response()->json(['success' => true, 'data' => $structure]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get table data with pagination
     */
    public function getTableData(Request $request, string $table)
    {
        try {
            $data = $this->databaseService->getTableData(
                $table,
                $request->get('page', 1),
                $request->get('per_page', 50),
                $request->get('search'),
                $request->get('order_by'),
                $request->get('order_direction', 'asc')
            );
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get a single row
     */
    public function getRow(string $table, $id)
    {
        try {
            $primaryKey = $this->databaseService->getPrimaryKey($table);
            $row = $this->databaseService->getRow($table, $id, $primaryKey);

            if (!$row) {
                return response()->json(['success' => false, 'message' => 'Row not found'], 404);
            }

            return response()->json(['success' => true, 'data' => $row]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Create a new row
     */
    public function createRow(Request $request, string $table)
    {
        try {
            $id = $this->databaseService->insertRow($table, $request->all());
            return response()->json(['success' => true, 'message' => 'Row created successfully', 'id' => $id], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update a row
     */
    public function updateRow(Request $request, string $table, $id)
    {
        try {
            $primaryKey = $this->databaseService->getPrimaryKey($table);
            $this->databaseService->updateRow($table, $id, $request->all(), $primaryKey);
            return response()->json(['success' => true, 'message' => 'Row updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete a row
     */
    public function deleteRow(string $table, $id)
    {
        try {
            $primaryKey = $this->databaseService->getPrimaryKey($table);
            $this->databaseService->deleteRow($table, $id, $primaryKey);
            return response()->json(['success' => true, 'message' => 'Row deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Execute a custom SQL query
     */
    public function executeQuery(Request $request)
    {
        try {
            $sql = $request->input('sql');
            $bindings = $request->input('bindings', []);

            $results = $this->databaseService->executeQuery($sql, $bindings);
            return response()->json(['success' => true, 'data' => $results]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}