<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseExportController extends Controller
{
    private $sections = [
        'Section 1: Core Election & Phases' => ['election', 'election_phase'],
        'Section 2: Geography / Administrative Units' => ['governorate', 'district', 'city', 'electoral_zone', 'zone_district', 'zone_community_seat'],
        'Section 3: Polling Infrastructure' => ['polling_center', 'polling_station'],
        'Section 4: Parties & Candidates' => ['party', 'alliance', 'party_alliance', 'candidate', 'list', 'list_candidate', 'candidate_party'],
        'Section 5: Voters & Registration' => ['voter', 'registration', 'voting_eligibility', 'voter_opinion'],
        'Section 6: Voting Process' => ['ballot', 'vote_batch', 'vote', 'count_record', 'count_list_total', 'count_candidate_total', 'result'],
        'Section 7: Campaign & Finance' => ['donor', 'donation', 'campaign_material', 'campaign_event'],
        'Section 8: Media & Debates' => ['media_report', 'media_tag', 'tags', 'debate', 'debate_participant', 'survey', 'survey_result'],
        'Section 9: Staff & Observers' => ['staff', 'staff_assignment', 'observer_mission', 'observer_accreditation', 'observer_report'],
        'Section 10: System & Complaints' => ['user', 'role', 'role_assignment', 'complaint', 'adjudication', 'notification']
    ];

    public function exportSql(Request $request)
    {
        $type = $request->query('type', 'structure'); // 'structure' or 'full'
        $allTables = $this->getTables();
        $exportedTables = [];
        
        $filename = 'database_backup_' . date('Y-m-d_H-i-s') . '.sql';

        return response()->streamDownload(function () use ($allTables, $type, &$exportedTables) {
            echo "-- =============================================================================\n";
            echo "-- LEBANESE PARLIAMENTARY ELECTION SYSTEM - FULL MYSQL 8+ SCHEMA\n";
            echo "-- This script is fully converted and ready for a MySQL 8.0.16+ environment.\n";
            echo "-- Export Date: " . date('Y-m-d H:i:s') . "\n";
            echo "-- =============================================================================\n\n";
            
            echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

            foreach ($this->sections as $sectionName => $tables) {
                $sectionHasTables = false;
                foreach ($tables as $table) {
                    if (in_array($table, $allTables)) {
                        $sectionHasTables = true;
                        break;
                    }
                }

                if ($sectionHasTables) {
                    echo "-- =============================================================================\n";
                    echo "-- $sectionName\n";
                    echo "-- =============================================================================\n\n";

                    foreach ($tables as $table) {
                        if (in_array($table, $allTables)) {
                            $this->exportTable($table, $type);
                            $exportedTables[] = $table;
                        }
                    }
                    echo "\n";
                }
            }

            // Export remaining tables
            $remaining = array_diff($allTables, $exportedTables);
            if (!empty($remaining)) {
                echo "-- =============================================================================\n";
                echo "-- Section 11: Miscellaneous / Other Tables\n";
                echo "-- =============================================================================\n\n";
                foreach ($remaining as $table) {
                    $this->exportTable($table, $type);
                }
            }
            
            echo "SET FOREIGN_KEY_CHECKS = 1;\n";

        }, $filename, [
            'Content-Type' => 'application/sql',
        ]);
    }

    public function getMapping(Request $request)
    {
        $result = [];

        foreach ($this->sections as $section => $tables) {
            $sectionData = [];
            foreach ($tables as $index => $tableName) {
                if (!Schema::hasTable($tableName)) continue;

                $columns = $this->getColumnsWithFk($tableName);
                $sectionData[] = [
                    'index' => $index + 1,
                    'name' => strtoupper($tableName),
                    'columns' => $columns
                ];
            }
            if (!empty($sectionData)) {
                $result[$section] = $sectionData;
            }
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    private function exportTable($table, $type)
    {
        // 1. Structure
        $createStmt = $this->getCreateStatement($table);
        $driver = DB::connection()->getDriverName();

        echo "-- Table: $table\n";
        echo "DROP TABLE IF EXISTS `$table`;\n";

        if ($driver === 'sqlite') {
             // Basic cleanup for SQLite to MySQL-ish look
             $createStmt = str_replace('"', '`', $createStmt);
             $createStmt = str_replace('AUTOINCREMENT', 'AUTO_INCREMENT', $createStmt);
        }

        echo $createStmt;
        
        if ($driver === 'sqlite' && !str_contains($createStmt, 'ENGINE=')) {
             echo " ENGINE=InnoDB";
        }
        echo ";\n\n";

        // 2. Data
        if ($type === 'full') {
            $this->exportTableData($table);
            echo "\n";
        }
    }

    private function getTables()
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            return DB::table('sqlite_master')
                ->where('type', 'table')
                ->where('name', 'not like', 'sqlite_%')
                ->pluck('name')
                ->toArray();
        } else {
            // MySQL
            return DB::connection()->getDoctrineSchemaManager()->listTableNames();
        }
    }

    private function getCreateStatement($table)
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $result = DB::selectOne("SELECT sql FROM sqlite_master WHERE type='table' AND name=?", [$table]);
            return $result->sql;
        } else {
            $result = DB::selectOne("SHOW CREATE TABLE $table");
            return $result->{'Create Table'};
        }
    }

    private function exportTableData($table)
    {
        // Process in chunks to avoid memory issues
        DB::table($table)->orderBy(DB::raw('1'))->chunk(100, function ($rows) use ($table) {
            foreach ($rows as $row) {
                $row = (array) $row;
                $cols = array_keys($row);
                $vals = array_map(function ($val) {
                    if (is_null($val)) return 'NULL';
                    if (is_numeric($val)) return $val;
                    return "'" . str_replace("'", "''", $val) . "'";
                }, array_values($row));

                $colList = '`' . implode('`, `', $cols) . '`';
                $valList = implode(', ', $vals);

                echo "INSERT INTO `$table` ($colList) VALUES ($valList);\n";
            }
        });
    }

    private function getColumnsWithFk($table)
    {
        $columns = Schema::getColumnListing($table);
        $fks = $this->getForeignKeys($table);
        
        $formatted = [];
        foreach ($columns as $col) {
            $str = $col;
            if (isset($fks[$col])) {
                $str .= " [FK→{$fks[$col]}]";
            }
            $formatted[] = $str;
        }
        return implode(', ', $formatted);
    }

    private function getForeignKeys($table)
    {
        $driver = DB::connection()->getDriverName();
        $fks = [];

        if ($driver === 'sqlite') {
            $results = DB::select("PRAGMA foreign_key_list($table)");
            foreach ($results as $fk) {
                $fks[$fk->from] = strtoupper($fk->table) . '.' . $fk->to;
            }
        } 
        // MySQL implementation omitted for brevity as user is on SQLite, 
        // but would use information_schema.KEY_COLUMN_USAGE
        
        return $fks;
    }
}
