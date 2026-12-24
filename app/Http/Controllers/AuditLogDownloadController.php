<?php
// app/Http/Controllers/AuditLogDownloadController.php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class AuditLogDownloadController extends Controller
{
    /**
     * Descarga los logs filtrados
     */
    public function downloadFiltered(Request $request)
    {
        $filters = session('download_filters', []);

        $query = AuditLog::with('user')
            ->when($filters['search'] ?? null, function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('description', 'like', '%' . $filters['search'] . '%')
                      ->orWhere('model_type', 'like', '%' . $filters['search'] . '%')
                      ->orWhere('ip_address', 'like', '%' . $filters['search'] . '%')
                      ->orWhereHas('user', function ($userQuery) use ($filters) {
                          $userQuery->where('name', 'like', '%' . $filters['search'] . '%')
                                   ->orWhere('email', 'like', '%' . $filters['search'] . '%');
                      });
                });
            })
            ->when($filters['actionFilter'] ?? null, function ($query) use ($filters) {
                $query->where('action', $filters['actionFilter']);
            })
            ->when($filters['userFilter'] ?? null, function ($query) use ($filters) {
                $query->where('user_id', $filters['userFilter']);
            })
            ->when(($filters['dateFrom'] ?? null) && ($filters['dateTo'] ?? null), function ($query) use ($filters) {
                $query->whereBetween('created_at', [
                    $filters['dateFrom'] . ' 00:00:00',
                    $filters['dateTo'] . ' 23:59:59'
                ]);
            })
            ->when(($filters['dateFrom'] ?? null) && !($filters['dateTo'] ?? null), function ($query) use ($filters) {
                $query->where('created_at', '>=', $filters['dateFrom'] . ' 00:00:00');
            })
            ->when(($filters['dateTo'] ?? null) && !($filters['dateFrom'] ?? null), function ($query) use ($filters) {
                $query->where('created_at', '<=', $filters['dateTo'] . ' 23:59:59');
            })
            ->orderBy('created_at', 'desc');

        $totalLogs = $query->count();

        if ($totalLogs === 0) {
            return redirect()->back()->with('error', 'No hay logs para descargar.');
        }

        $filename = 'audit_logs_filtered_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, must-revalidate',
            'X-Accel-Buffering' => 'no',
        ];

        $callback = function() use ($query) {
            $file = fopen('php://output', 'w');

            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID', 'Fecha y Hora', 'Usuario', 'Email', 'Acción', 'Modelo',
                'ID del Modelo', 'Descripción', 'IP', 'User Agent', 'URL',
                'Valores Antiguos', 'Valores Nuevos'
            ]);

            $query->select('id', 'created_at', 'user_id', 'action', 'model_type', 'model_id',
                           'description', 'ip_address', 'user_agent', 'url', 'old_values', 'new_values')
                  ->chunkById(1000, function ($logs) use ($file) {
                      foreach ($logs as $log) {
                          fputcsv($file, [
                              $log->id,
                              $log->created_at->format('Y-m-d H:i:s'),
                              $log->user->name ?? 'Sistema',
                              $log->user->email ?? '',
                              $log->action,
                              $log->model_type ?? '',
                              $log->model_id ?? '',
                              $log->description,
                              $log->ip_address ?? '',
                              $this->cleanUserAgent($log->user_agent ?? ''),
                              $log->url ?? '',
                              $this->formatJsonForCsv($log->old_values),
                              $this->formatJsonForCsv($log->new_values)
                          ]);
                      }
                      flush();
                  }, 'id');

            fclose($file);
        };

        // Limpiar la sesión después de usar los filtros
        session()->forget('download_filters');

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Descarga logs antiguos
     */
    public function downloadOld()
    {
        $cutoffDate = session('old_logs_cutoff_date', now()->subMonths(6));

        $query = AuditLog::with('user')
            ->where('created_at', '<', $cutoffDate)
            ->orderBy('created_at', 'asc');

        $totalLogs = $query->count();

        if ($totalLogs === 0) {
            return redirect()->back()->with('message', 'No hay logs antiguos para descargar.');
        }

        $filename = 'audit_logs_backup_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, must-revalidate',
            'X-Accel-Buffering' => 'no',
        ];

        $callback = function() use ($query) {
            $file = fopen('php://output', 'w');

            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID', 'Fecha y Hora', 'Usuario', 'Email', 'Acción', 'Modelo',
                'ID del Modelo', 'Descripción', 'IP', 'User Agent', 'URL',
                'Valores Antiguos', 'Valores Nuevos'
            ]);

            $query->chunkById(1000, function ($logs) use ($file) {
                foreach ($logs as $log) {
                    fputcsv($file, [
                        $log->id,
                        $log->created_at->format('Y-m-d H:i:s'),
                        $log->user->name ?? 'Sistema',
                        $log->user->email ?? '',
                        $log->action,
                        $log->model_type ?? '',
                        $log->model_id ?? '',
                        $log->description,
                        $log->ip_address ?? '',
                        $this->cleanUserAgent($log->user_agent ?? ''),
                        $log->url ?? '',
                        $this->formatJsonForCsv($log->old_values),
                        $this->formatJsonForCsv($log->new_values)
                    ]);
                }
                flush();
            }, 'id');

            fclose($file);
        };

        // Limpiar la sesión después de usar
        session()->forget('old_logs_cutoff_date');

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Limpia el User Agent
     */
    protected function cleanUserAgent($userAgent)
    {
        return preg_replace('/[\x00-\x1F\x7F-\x9F]/u', '', $userAgent);
    }

    /**
     * Formatea JSON para CSV
     */
    protected function formatJsonForCsv($data)
    {
        if (empty($data)) {
            return '';
        }

        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        if (is_array($data)) {
            $formatted = [];
            foreach ($data as $key => $value) {
                if (is_array($value)) {
                    $value = json_encode($value, JSON_UNESCAPED_UNICODE);
                }
                $formatted[] = $key . ': ' . $value;
            }
            return implode('; ', $formatted);
        }

        return (string) $data;
    }
}
