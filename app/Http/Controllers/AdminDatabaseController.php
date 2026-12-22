<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDatabaseController extends Controller
{
    /**
     * Display a list of all database tables.
     */
    public function index()
    {
        // Get all tables based on the default connection
        $tables = DB::select('SHOW TABLES');
        $dbName = DB::connection()->getDatabaseName();
        $tableKey = 'Tables_in_' . $dbName;

        $tableList = [];
        foreach ($tables as $table) {
            $tableName = $table->$tableKey;
            
            // Get row count for each table
            try {
                $count = DB::table($tableName)->count();
            } catch (\Exception $e) {
                $count = 0;
            }

            $tableList[] = [
                'name' => $tableName,
                'count' => $count
            ];
        }

        return view('admin.database.index', compact('tableList', 'dbName'));
    }

    /**
     * Display the records for a specific table.
     */
    public function show($table)
    {
        // Validate table exists to prevent errors
        if (!Schema::hasTable($table)) {
            return redirect()->route('admin.database.index')->with('error', 'Table does not exist.');
        }

        // Get columns
        $columns = Schema::getColumnListing($table);
        $pk = $this->getPrimaryKey($table);

        // Fetch paginated data
        $records = DB::table($table)->paginate(50);

        return view('admin.database.show', compact('table', 'columns', 'records', 'pk'));
    }

    /**
     * Get the primary key for a table (defaults to 'id' or first column)
     */
    private function getPrimaryKey($table)
    {
        $columns = Schema::getColumnListing($table);
        if (in_array('id', $columns)) {
            return 'id';
        }
        return $columns[0] ?? null;
    }

    /**
     * Show form to create a new record.
     */
    public function create($table)
    {
        if (!Schema::hasTable($table)) {
            return redirect()->route('admin.database.index')->with('error', 'Table does not exist.');
        }

        $columns = Schema::getColumnListing($table);
        return view('admin.database.create', compact('table', 'columns'));
    }

    /**
     * Store a new record.
     */
    public function store(Request $request, $table)
    {
        if (!Schema::hasTable($table)) {
            return redirect()->route('admin.database.index')->with('error', 'Table does not exist.');
        }

        $data = $request->except('_token');
        
        // Remove empty fields to allow DB defaults
        $data = array_filter($data, function($value) {
            return $value !== null && $value !== '';
        });

        DB::table($table)->insert($data);

        return redirect()->route('admin.database.show', $table)->with('success', 'Record inserted successfully.');
    }

    /**
     * Show form to edit an existing record.
     */
    public function edit($table, $id)
    {
        if (!Schema::hasTable($table)) {
            return redirect()->route('admin.database.index')->with('error', 'Table does not exist.');
        }

        $pk = $this->getPrimaryKey($table);
        $record = DB::table($table)->where($pk, $id)->first();
        
        if (!$record) {
            return redirect()->route('admin.database.show', $table)->with('error', 'Record not found.');
        }

        $columns = Schema::getColumnListing($table);
        return view('admin.database.edit', compact('table', 'columns', 'record', 'pk', 'id'));
    }

    /**
     * Update an existing record.
     */
    public function update(Request $request, $table, $id)
    {
        if (!Schema::hasTable($table)) {
            return redirect()->route('admin.database.index')->with('error', 'Table does not exist.');
        }

        $pk = $this->getPrimaryKey($table);
        $data = $request->except(['_token', '_method']);

        DB::table($table)->where($pk, $id)->update($data);

        return redirect()->route('admin.database.show', $table)->with('success', 'Record updated successfully.');
    }

    /**
     * Delete a record.
     */
    public function destroy($table, $id)
    {
        if (!Schema::hasTable($table)) {
            return redirect()->route('admin.database.index')->with('error', 'Table does not exist.');
        }

        $pk = $this->getPrimaryKey($table);
        DB::table($table)->where($pk, $id)->delete();

        return redirect()->route('admin.database.show', $table)->with('success', 'Record deleted successfully.');
    }

    /**
     * Export a specific table to CSV.
     */
    public function exportTable($table)
    {
        if (!Schema::hasTable($table)) {
            return back()->with('error', 'Table does not exist.');
        }

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$table}_" . date('Y-m-d_H-i-s') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = Schema::getColumnListing($table);
        $firstCol = $columns[0] ?? null;

        $callback = function() use($table, $columns, $firstCol) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $query = DB::table($table);
            if ($firstCol) {
                $query->orderBy($firstCol);
            }

            $query->chunk(1000, function($rows) use ($file, $columns) {
                foreach ($rows as $row) {
                    $rowArray = [];
                    foreach ($columns as $col) {
                        $rowArray[] = $row->$col;
                    }
                    fputcsv($file, $rowArray);
                }
            });
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export the entire database to a SQL dump.
     */
    public function exportDatabase()
    {
        $dbName = DB::connection()->getDatabaseName();
        $tables = DB::select('SHOW TABLES');
        $tableKey = 'Tables_in_' . $dbName;

        $headers = [
            "Content-type"        => "text/plain",
            "Content-Disposition" => "attachment; filename={$dbName}_backup_" . date('Y-m-d_H-i-s') . ".sql",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($tables, $tableKey) {
            $file = fopen('php://output', 'w');
            fwrite($file, "-- Database: " . DB::connection()->getDatabaseName() . "\n");
            fwrite($file, "-- Generation Time: " . date('Y-m-d H:i:s') . "\n\n");
            fwrite($file, "SET FOREIGN_KEY_CHECKS=0;\n\n");

            foreach ($tables as $tableInfo) {
                $tableName = $tableInfo->$tableKey;
                
                // Structure
                fwrite($file, "--\n-- Table structure for table `{$tableName}`\n--\n\n");
                fwrite($file, "DROP TABLE IF EXISTS `{$tableName}`;\n");
                
                $createTableQuery = DB::select("SHOW CREATE TABLE `{$tableName}`");
                if (isset($createTableQuery[0]->{'Create Table'})) {
                    fwrite($file, $createTableQuery[0]->{'Create Table'} . ";\n\n");
                }

                // Data
                fwrite($file, "--\n-- Dumping data for table `{$tableName}`\n--\n\n");
                
                $columns = Schema::getColumnListing($tableName);
                $firstCol = $columns[0] ?? null;

                $query = DB::table($tableName);
                if ($firstCol) {
                    $query->orderBy($firstCol);
                }

                $query->chunk(1000, function($rows) use ($file, $tableName) {
                    foreach ($rows as $row) {
                        $rowArray = (array) $row;
                        if (empty($rowArray)) continue;
                        
                        $keys = array_keys($rowArray);
                        $values = array_values($rowArray);
                        
                        $escapedValues = array_map(function($val) {
                            if (is_null($val)) return 'NULL';
                            // Basic escaping for SQL dump
                            $val = str_replace(["\\", "'", "\r", "\n"], ["\\\\", "''", "\\r", "\\n"], $val);
                            return "'" . $val . "'";
                        }, $values);
                        
                        $keysString = implode('`, `', $keys);
                        $valuesString = implode(', ', $escapedValues);
                        
                        fwrite($file, "INSERT INTO `{$tableName}` (`{$keysString}`) VALUES ({$valuesString});\n");
                    }
                });
                
                fwrite($file, "\n");
            }

            fwrite($file, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
