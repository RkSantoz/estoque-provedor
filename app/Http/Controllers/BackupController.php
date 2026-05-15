<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class BackupController extends Controller
{
    public function download()
    {
        // Nome do arquivo
        $filename = 'backup-netstock-' . now()->format('Y-m-d-H-i-s') . '.sql';
        
        // Cabeçalho do SQL
        $sql = "-- Backup NetStock Pro\n";
        $sql .= "-- Gerado em: " . now()->format('d/m/Y H:i:s') . "\n";
        $sql .= "-- Por: " . auth()->user()->name . "\n\n";
        
        // Pegar todas as tabelas
        $tables = DB::select('SHOW TABLES');
        $dbName = env('DB_DATABASE');
        $tableKey = 'Tables_in_' . $dbName;
        
        foreach ($tables as $table) {
            $tableName = $table->$tableKey;
            
            // Estrutura da tabela
            $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
            $sql .= $createTable[0]->{'Create Table'} . ";\n\n";
            
            // Dados da tabela
            $rows = DB::table($tableName)->get();
            if ($rows->count() > 0) {
                $sql .= "INSERT INTO `{$tableName}` VALUES\n";
                $values = [];
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $vals = array_map(function($v) {
                        if (is_null($v)) return 'NULL';
                        return "'" . addslashes($v) . "'";
                    }, $rowArray);
                    $values[] = '(' . implode(', ', $vals) . ')';
                }
                $sql .= implode(",\n", $values) . ";\n\n";
            }
        }
        
        // Retornar download
        return Response::make($sql, 200, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}