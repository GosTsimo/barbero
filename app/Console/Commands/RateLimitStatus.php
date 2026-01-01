<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RateLimitStatus extends Command
{
    protected $signature = 'rate-limit:status {--filter=* : Filter by limiter name} {--clear : Clear all throttle cache} {--watch : Watch mode (refresh every 2s)}';

    protected $description = 'Show current rate limiting status and attempt counts';

    public function handle(): int
    {
        if ($this->option('clear')) {
            return $this->clearThrottle();
        }

        if ($this->option('watch')) {
            return $this->watchMode();
        }

        return $this->showStatus();
    }

    private function showStatus(): int
    {
        $keys = $this->getThrottleKeys();

        if (empty($keys)) {
            $this->info('✅ Aucune limite de taux active actuellement.');
            return 0;
        }

        // Grouper par type de limiter
        $grouped = [];
        foreach ($keys as $key) {
            preg_match('/throttle:([^:]+):(.+)/', $key, $matches);
            if (isset($matches[1])) {
                $limiter = $matches[1];
                $identifier = $matches[2];
                $attempts = Cache::get($key, 0);

                if (!isset($grouped[$limiter])) {
                    $grouped[$limiter] = [];
                }
                $grouped[$limiter][] = [
                    'Identifier' => $identifier,
                    'Attempts' => $attempts,
                ];
            }
        }

        // Afficher les statistiques
        $this->newLine();
        $this->info('📊 STATUT DU RATE LIMITING');
        $this->line(str_repeat('=', 80));

        $limits = $this->getLimits();

        foreach ($grouped as $limiter => $items) {
            $limit = $limits[$limiter] ?? null;

            $this->newLine();
            $this->line("🔒 <fg=cyan>$limiter</>");
            if ($limit) {
                $this->line("   Limite: <fg=yellow>{$limit['limit']} tentatives / {$limit['window']}</>");
            }
            $this->line(str_repeat('-', 80));

            $table = [];
            foreach ($items as $item) {
                $identifier = $item['Identifier'];
                $attempts = $item['Attempts'];
                $status = '✅ OK';

                if ($limit && $attempts >= $limit['limit']) {
                    $status = '<fg=red>⛔ BLOQUÉ</>';
                } elseif ($limit && $attempts >= ($limit['limit'] * 0.8)) {
                    $status = '<fg=yellow>⚠️  PROCHE DE LA LIMITE</>';
                }

                $table[] = [
                    $identifier,
                    $attempts . '/' . ($limit['limit'] ?? 'N/A'),
                    $status,
                ];
            }

            $this->table(['Identifier', 'Tentatives', 'Statut'], $table);
        }

        $this->newLine();
        $this->line(str_repeat('=', 80));
        $this->info("Total: " . count($keys) . " entrées de throttle");

        return 0;
    }

    private function watchMode(): int
    {
        while (true) {
            system('clear || cls');
            $this->showStatus();
            $this->newLine();
            $this->info('🔄 En attente... (Ctrl+C pour arrêter)');
            sleep(2);
        }
    }

    private function clearThrottle(): int
    {
        $keys = $this->getThrottleKeys();

        if (empty($keys)) {
            $this->info('✅ Pas de limites à effacer.');
            return 0;
        }

        if (!$this->confirm("Êtes-vous sûr de vouloir effacer " . count($keys) . " entrées?")) {
            return 1;
        }

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        $this->info('✅ ' . count($keys) . ' entrées supprimées.');

        return 0;
    }

    /**
     * Get all throttle keys from cache regardless of driver
     */
    private function getThrottleKeys(): array
    {
        $driver = config('cache.default');
        
        try {
            switch ($driver) {
                case 'redis':
                    return Cache::getStore()->connection()->keys('throttle:*');
                
                case 'database':
                    // Pour le driver database, requête directe à la table
                    return \DB::table(config('cache.stores.database.table'))
                        ->where('key', 'like', 'throttle:%')
                        ->pluck('key')
                        ->toArray();
                
                case 'file':
                case 'array':
                    // Pour file et array, on doit récupérer autrement
                    return $this->getAllCacheKeys();
                
                default:
                    return [];
            }
        } catch (\Exception $e) {
            $this->warn('⚠️  Impossible de récupérer les clés: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all cache keys (fallback pour file/array drivers)
     */
    private function getAllCacheKeys(): array
    {
        $keys = [];
        $driver = config('cache.default');
        
        if ($driver === 'array') {
            // Accès direct au store array
            $store = Cache::store('array');
            // L'array driver stocke les données dans une propriété protégée
            // C'est une limitation connue - pas de méthode keys() pour array driver
            $this->warn('⚠️  Le driver "array" ne supporte pas l\'énumération des clés.');
            return $keys;
        }
        
        return $keys;
    }

    private function getLimits(): array
    {
        return [
            'login' => ['limit' => 5, 'window' => '15 minutes'],
            'register' => ['limit' => 3, 'window' => '30 minutes'],
            'password-reset-request' => ['limit' => 3, 'window' => '30 minutes'],
            'password-reset-verify' => ['limit' => 5, 'window' => '15 minutes'],
            'add-role' => ['limit' => 5, 'window' => '1 heure'],
            'protected' => ['limit' => 100, 'window' => '1 minute'],
        ];
    }
}
