<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CreatePedidosViews extends Command
{
    protected $signature = 'make:pedidos-views';
    protected $description = 'Crea las vistas Blade para el módulo Pedidos en el dashboard';

    public function handle()
    {
        $basePath = resource_path('views/auth/dashboard/pedidos');

        if (!File::exists($basePath)) {
            File::makeDirectory($basePath, 0755, true);
            $this->info("📂 Carpeta creada: {$basePath}");
        }

        $views = ['registrar', 'listado', 'antiguos'];

        foreach ($views as $view) {
            $filePath = $basePath . '/' . $view . '.blade.php';

            if (!File::exists($filePath)) {
                File::put(
                    $filePath,
                    "@extends('layouts.app')\n\n@section('content')\n    <h1>" . ucfirst($view) . " Pedido</h1>\n    <p>Vista creada automáticamente.</p>\n@endsection\n"
                );
                $this->info("✅ Vista creada: {$filePath}");
            } else {
                $this->warn("⚠️ Ya existe: {$filePath} (no se reemplazó)");
            }
        }

        $this->info('🎉 Vistas de Pedidos listas.');
    }
}