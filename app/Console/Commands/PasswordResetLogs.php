<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SystemLog;
use Carbon\Carbon;

class PasswordResetLogs extends Command
{
    protected $signature = 'password-reset:logs {--user= : ID utilisateur (optionnel)} {--watch : Affichage en temps réel} {--last=20 : Nombre de logs à afficher}';
    protected $description = 'Afficher les logs des password reset avec filtres';

    public function handle()
    {
        $userId = $this->option('user');
        $watch = $this->option('watch');
        $last = $this->option('last');

        $this->info('📊 Logs Password Reset');
        $this->info('======================');
        $this->line('');

        while (true) {
            $query = SystemLog::where('action_type', 'like', 'password_reset%');

            if ($userId) {
                $query->where('id_user', $userId);
            }

            $logs = $query->latest('created_at')
                         ->take($last)
                         ->get();

            if ($logs->isEmpty()) {
                $this->warn('❌ Aucun log trouvé');
                return 0;
            }

            // Afficher les logs
            $this->displayLogs($logs);

            if (!$watch) {
                break;
            }

            sleep(2); // Actualiser tous les 2 secondes
        }

        return 0;
    }

    protected function displayLogs($logs)
    {
        $this->line('');
        $this->table(
            [
                'ID',
                'Utilisateur',
                'Action',
                'Statut',
                'Description',
                'IP',
                'Date',
            ],
            $logs->map(function ($log) {
                $statusIcon = $log->status === 'success' ? '✅' : '❌';
                
                return [
                    $log->id,
                    'User #' . $log->id_user,
                    $this->formatAction($log->action_type),
                    $statusIcon . ' ' . strtoupper($log->status),
                    substr($log->description, 0, 40) . (strlen($log->description) > 40 ? '...' : ''),
                    $log->ip_address ?? 'N/A',
                    $log->created_at->format('d/m H:i:s'),
                ];
            })->toArray()
        );

        // Statistiques
        $this->displayStats($logs);
    }

    protected function displayStats($logs)
    {
        $this->line('');
        $this->info('📈 Statistiques');
        
        $successCount = $logs->where('status', 'success')->count();
        $failCount = $logs->where('status', 'failed')->count();
        
        $this->line('  ✅ Réussis: ' . $successCount);
        $this->line('  ❌ Échoués: ' . $failCount);
        
        $actionCounts = $logs->groupBy('action_type')->map->count();
        $this->line('');
        $this->info('  Par action:');
        foreach ($actionCounts as $action => $count) {
            $this->line('    • ' . $this->formatAction($action) . ': ' . $count);
        }

        $ipCounts = $logs->groupBy('ip_address')->map->count();
        $this->line('');
        $this->info('  Par IP:');
        foreach ($ipCounts->take(5) as $ip => $count) {
            $this->line('    • ' . ($ip ?? 'Inconnue') . ': ' . $count);
        }
    }

    protected function formatAction($actionType)
    {
        return match ($actionType) {
            'password_reset_requested' => '📧 Demande',
            'password_reset_code_verified' => '✔️ Code OK',
            'password_reset_code_verification_failed' => '❌ Code KO',
            'password_reset_max_attempts_reached' => '⛔ Max tentatives',
            'password_reset_completed' => '✅ Complété',
            default => $actionType,
        };
    }
}
