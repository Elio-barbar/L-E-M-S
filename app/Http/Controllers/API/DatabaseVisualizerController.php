<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;

class DatabaseVisualizerController extends Controller
{
    /**
     * List all available tables in the database
     */
    public function listTables()
    {
        try {
            // Get all table names from the database
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            
            $tableList = array_map(function($table) {
                return $table->name;
            }, $tables);

            // Sort alphabetically
            sort($tableList);

            return response()->json([
                'success' => true,
                'total' => count($tableList),
                'tables' => $tableList
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching tables: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data from a specific table with pagination
     */
    public function getTableData(Request $request, $tableName)
    {
        try {
            // Validate table name to prevent SQL injection
            if (!$this->isValidTableName($tableName)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid table name'
                ], 400);
            }

            // Check if table exists
            if (!Schema::hasTable($tableName)) {
                return response()->json([
                    'success' => false,
                    'message' => "Table '{$tableName}' does not exist"
                ], 404);
            }

            // Get pagination parameters
            $limit = $request->input('limit', 50);
            $offset = $request->input('offset', 0);
            
            // Validate limit and offset
            $limit = min(max(1, (int)$limit), 1000); // Max 1000 records
            $offset = max(0, (int)$offset);

            // Get total count
            $total = DB::table($tableName)->count();

            // Get paginated data
            $data = DB::table($tableName)
                ->offset($offset)
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'table' => $tableName,
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset,
                'count' => $data->count(),
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get database summary statistics
     */
    public function getDatabaseSummary()
    {
        try {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            
            $summary = [];
            $totalRecords = 0;
            $populatedTables = 0;
            $emptyTables = 0;

            foreach ($tables as $table) {
                $tableName = $table->name;
                $count = DB::table($tableName)->count();
                
                $summary[] = [
                    'table' => $tableName,
                    'records' => $count,
                    'status' => $count > 0 ? 'populated' : 'empty'
                ];

                $totalRecords += $count;
                if ($count > 0) {
                    $populatedTables++;
                } else {
                    $emptyTables++;
                }
            }

            // Sort by record count descending
            usort($summary, function($a, $b) {
                return $b['records'] - $a['records'];
            });

            return response()->json([
                'success' => true,
                'statistics' => [
                    'total_tables' => count($tables),
                    'populated_tables' => $populatedTables,
                    'empty_tables' => $emptyTables,
                    'total_records' => $totalRecords,
                    'coverage_percentage' => count($tables) > 0 
                        ? round(($populatedTables / count($tables)) * 100, 2) 
                        : 0
                ],
                'tables' => $summary
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating summary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get specific table information (columns, indexes, etc.)
     */
    public function getTableInfo($tableName)
    {
        try {
            if (!$this->isValidTableName($tableName)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid table name'
                ], 400);
            }

            if (!Schema::hasTable($tableName)) {
                return response()->json([
                    'success' => false,
                    'message' => "Table '{$tableName}' does not exist"
                ], 404);
            }

            // Get column information
            $columns = DB::select("PRAGMA table_info($tableName)");
            
            // Get record count
            $recordCount = DB::table($tableName)->count();

            // Get indexes
            $indexes = DB::select("PRAGMA index_list($tableName)");

            return response()->json([
                'success' => true,
                'table' => $tableName,
                'record_count' => $recordCount,
                'columns' => $columns,
                'indexes' => $indexes
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching table info: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Execute raw SQL query
     */
    public function executeSql(Request $request)
    {
        try {
            $query = $request->input('query');
            
            if (empty($query)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Query is required'
                ], 400);
            }

            // Determine query type
            $lowerQuery = strtolower(trim($query));
            $isSelect = str_starts_with($lowerQuery, 'select') || 
                        str_starts_with($lowerQuery, 'show') || 
                        str_starts_with($lowerQuery, 'describe') || 
                        str_starts_with($lowerQuery, 'pragma');

            if ($isSelect) {
                $results = DB::select($query);
                $count = count($results);
                $message = "Query executed successfully. {$count} rows returned.";
            } else {
                // For INSERT, UPDATE, DELETE, etc.
                $affected = DB::statement($query);
                $results = [];
                $message = "Query executed successfully.";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'SQL Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search across a specific table
     */
    public function searchTable(Request $request, $tableName)
    {
        try {
            if (!$this->isValidTableName($tableName)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid table name'
                ], 400);
            }

            if (!Schema::hasTable($tableName)) {
                return response()->json([
                    'success' => false,
                    'message' => "Table '{$tableName}' does not exist"
                ], 404);
            }

            $searchTerm = $request->input('q', '');
            $limit = min(max(1, (int)$request->input('limit', 50)), 1000);

            if (empty($searchTerm)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search term is required (parameter: q)'
                ], 400);
            }

            // Get column names
            $columns = Schema::getColumnListing($tableName);
            
            // Build search query
            $query = DB::table($tableName);
            
            foreach ($columns as $index => $column) {
                if ($index === 0) {
                    $query->where($column, 'LIKE', "%{$searchTerm}%");
                } else {
                    $query->orWhere($column, 'LIKE', "%{$searchTerm}%");
                }
            }

            $results = $query->limit($limit)->get();

            return response()->json([
                'success' => true,
                'table' => $tableName,
                'search_term' => $searchTerm,
                'count' => $results->count(),
                'data' => $results
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching table: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate table name to prevent SQL injection
     */
    private function isValidTableName($tableName)
    {
        // Only allow alphanumeric characters and underscores
        return preg_match('/^[a-zA-Z0-9_]+$/', $tableName);
    }

    /**
     * Legacy generic table data access
     * Replaces the closure-based routes in api.php for better performance
     * Uses Caching to improve frontend load times significantly
     */
    public function getLegacyTableData(Request $request)
    {
        // Get table name from the last segment of the URL
        $tableName = basename($request->path());
        
        // Security check
        if (!Schema::hasTable($tableName)) {
             return response()->json(['error' => 'Table not found'], 404);
        }

        $limit = (int) $request->input('limit', 2000);
        
        // Cache key based on table and limit
        // Cache for 30 seconds: fast navigation, relatively fresh data
        $cacheKey = "api_legacy_{$tableName}_{$limit}";

        try {
            $result = Cache::remember($cacheKey, 30, function () use ($tableName, $limit) {
                $query = DB::table($tableName);
                $total = $query->count();

                if ($limit == -1) {
                    // Fetch all data if explicitly requested
                    $data = $query->get();
                } else {
                    $data = $query->limit($limit)->get();
                }
                
                return ['data' => $data, 'total' => $total];
            });

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
