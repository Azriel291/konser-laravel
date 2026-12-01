<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class StoredProcedureService
{
    /**
     * Execute a SQL Server Stored Procedure and capture PRINT / RAISERROR messages.
     *
     * @return array{success: bool, message: string, raw_messages: array<int, string>}
     */
    public function execute(string $sql, array $params = []): array
    {
        if (function_exists('sqlsrv_connect')) {
            return $this->executeViaSqlsrv($sql, $params);
        }

        // Fallback to Laravel DB::statement if native sqlsrv is unavailable
        try {
            DB::statement($sql, $params);
            return [
                'success' => true,
                'message' => 'Stored Procedure berhasil dieksekusi.',
                'raw_messages' => [],
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $this->cleanSqlMessage($e->getMessage()),
                'raw_messages' => [$e->getMessage()],
            ];
        }
    }

    private function executeViaSqlsrv(string $sql, array $params): array
    {
        sqlsrv_configure('WarningsReturnAsErrors', 0);

        $config = config('database.connections.sqlsrv');
        $serverName = $config['host'] ?? 'localhost\SQLEXPRESS01';
        if (!empty($config['port']) && !str_contains($serverName, '\\')) {
            $serverName .= ',' . $config['port'];
        }

        $connectionInfo = [
            'Database' => $config['database'] ?? 'DB_KonserMusik',
            'CharacterSet' => 'UTF-8',
            'TrustServerCertificate' => true,
        ];

        if (!empty($config['username'])) {
            $connectionInfo['UID'] = $config['username'];
            $connectionInfo['PWD'] = $config['password'] ?? '';
        }

        $conn = @sqlsrv_connect($serverName, $connectionInfo);
        if ($conn === false) {
            $err = $this->extractMessages(sqlsrv_errors(SQLSRV_ERR_ERRORS));
            return [
                'success' => false,
                'message' => 'Koneksi SQL Server gagal: ' . implode(' | ', $err),
                'raw_messages' => $err,
            ];
        }

        $stmt = @sqlsrv_query($conn, $sql, $params);
        if ($stmt === false) {
            $err = $this->extractMessages(sqlsrv_errors(SQLSRV_ERR_ALL));
            sqlsrv_close($conn);
            return [
                'success' => false,
                'message' => implode(' | ', $err) ?: 'Eksekusi Stored Procedure gagal.',
                'raw_messages' => $err,
            ];
        }

        $messages = [];
        do {
            $errs = sqlsrv_errors(SQLSRV_ERR_ALL);
            if (is_array($errs)) {
                foreach ($this->extractMessages($errs) as $msg) {
                    if ($msg !== '' && !in_array($msg, $messages, true)) {
                        $messages[] = $msg;
                    }
                }
            }
        } while (sqlsrv_next_result($stmt));

        sqlsrv_free_stmt($stmt);
        sqlsrv_close($conn);

        $combined = implode(' | ', $messages);
        if ($combined === '') {
            $combined = 'Stored Procedure selesai dijalankan.';
        }

        $isSuccess = $this->inferSuccess($combined);

        return [
            'success' => $isSuccess,
            'message' => $combined,
            'raw_messages' => $messages,
        ];
    }

    private function extractMessages($errors): array
    {
        if (!is_array($errors)) {
            return [];
        }

        $cleaned = [];
        foreach ($errors as $error) {
            $msg = $this->cleanSqlMessage((string) ($error['message'] ?? ''));
            if ($msg !== '' && !str_starts_with($msg, 'Changed database context')) {
                $cleaned[] = $msg;
            }
        }

        return $cleaned;
    }

    private function cleanSqlMessage(string $message): string
    {
        return trim((string) preg_replace('/^(\[[^\]]+\])+\s*/', '', $message));
    }

    private function inferSuccess(string $message): bool
    {
        $lower = strtolower($message);
        $failKeywords = [
            'gagal',
            'tidak ditemukan',
            'tidak mencukupi',
            'belum lunas',
            'sudah pernah',
            'berakhir',
            'harus lunas',
            'hanya pemegang',
            'violation',
            'error',
        ];

        foreach ($failKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                return false;
            }
        }

        return true;
    }
}
