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

        $run('optimize:clear');
        $run('migrate', ['--force' => true]);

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

        return response()->json([
            'ok' => true,
            'timestamp' => now()->toIso8601String(),
            'steps' => $steps,
        ]);
    }
}
