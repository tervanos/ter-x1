<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class DeployController extends Controller
{
    public function run(Request $request): JsonResponse
    {
        $expected = (string) config('services.deploy.token');
        $provided = (string) ($request->header('X-Deploy-Token') ?: $request->input('token', ''));

        if ($expected === '' || ! hash_equals($expected, $provided)) {
            return response()->json([
                'ok' => false,
                'message' => 'Unauthorized deploy token.',
            ], 403);
        }

        $steps = [];

        $run = function (string $command, array $params = []) use (&$steps): void {
            Artisan::call($command, $params);
            $steps[] = [
                'command' => $command,
                'output' => trim(Artisan::output()),
            ];
        };

        try {
            // Ensure runtime storage/cache directories exist before clears, migrations, and view caching
            $runtimeDirs = [
                storage_path('framework/views'),
                storage_path('framework/cache/data'),
                storage_path('framework/sessions'),
                storage_path('logs'),
                storage_path('app/public'),
                base_path('bootstrap/cache'),
            ];
            foreach ($runtimeDirs as $dir) {
                if (! is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
            }

            // File-only clears safe to run before database tables exist
            $run('config:clear');
            $run('route:clear');
            $run('view:clear');

            // Run pending migrations before touching cache/sessions tables
            $run('migrate', ['--force' => true]);

            try {
                $run('cache:clear');
            } catch (\Throwable $e) {
                $steps[] = [
                    'command' => 'cache:clear',
                    'output' => 'Skipped: '.$e->getMessage(),
                ];
            }

            try {
                $run('storage:link');
            } catch (\Throwable $e) {
                $steps[] = [
                    'command' => 'storage:link',
                    'output' => 'Skipped: '.$e->getMessage(),
                ];
            }

            if ($request->boolean('seed')) {
                $run('db:seed', [
                    '--class' => 'Database\\Seeders\\TervanosDemoSeeder',
                    '--force' => true,
                ]);
            }

            $run('config:cache');
            $run('route:cache');
            $run('view:cache');
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => $e->getMessage(),
                'steps' => $steps,
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'timestamp' => now()->toIso8601String(),
            'steps' => $steps,
        ]);
    }
}
