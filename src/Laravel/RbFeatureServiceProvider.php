<?php

declare(strict_types=1);

namespace Rubick\RbFeature\Laravel;

use Illuminate\Support\ServiceProvider;
use Rubick\RbFeature\Config\RbFeatureConfig;
use Rubick\RbFeature\Console\FeatureCommand;

/**
 * Service Provider Laravel do RbFeature.
 *
 * Mantém o pacote "plug-and-play" via auto-discovery (declarado em
 * `composer.json` `extra.laravel.providers`):
 *
 * - `register()`: mescla `config/rbfeature.php` em `config('rbfeature.*')` e
 *   registra o {@see RbFeatureConfig} como singleton (resolução única por
 *   processo), hidratado a partir da config mesclada.
 * - `boot()`: apenas quando rodando em console (otimização de memória em runtime
 *   web), registra os `publishes` da config (tag `rbfeature-config`) e dos stubs
 *   (tag `rbfeature-stubs`) e o {@see FeatureCommand} (nome dinâmico via config).
 *
 * Segue o padrão dos pacotes Rb* (RbCurr/RbPdf), com `configPath()`/`basePath()`
 * de fallback para funcionar sob `Illuminate\Container\Container` puro nos testes.
 */
final class RbFeatureServiceProvider extends ServiceProvider
{
    public const CONFIG_PATH = __DIR__.'/../../config/rbfeature.php';

    public const STUBS_PATH = __DIR__.'/../../stubs';

    public const CONFIG_TAG = 'rbfeature-config';

    public const STUBS_TAG = 'rbfeature-stubs';

    public function register(): void
    {
        $this->mergeConfigFrom(self::CONFIG_PATH, 'rbfeature');

        $this->app->singleton(
            RbFeatureConfig::class,
            static fn ($app): RbFeatureConfig => RbFeatureConfig::fromArray(
                (array) $app->make('config')->get('rbfeature', []),
            ),
        );
    }

    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            self::CONFIG_PATH => $this->configPath('rbfeature.php'),
        ], self::CONFIG_TAG);

        $this->publishes([
            self::STUBS_PATH => $this->basePath('stubs/rbfeature'),
        ], self::STUBS_TAG);

        $this->commands([FeatureCommand::class]);
    }

    /**
     * Resolve o destino do publish da config. Em ambiente Laravel completo usa o
     * helper `config_path()`; em testes sob `Illuminate\Container\Container`
     * puro, faz fallback para `basePath('config/...')`.
     */
    protected function configPath(string $file): string
    {
        return function_exists('config_path')
            ? config_path($file)
            : $this->app->basePath('config/'.$file);
    }

    /**
     * Resolve um caminho relativo à base do app. Usa o helper `base_path()`
     * quando disponível; caso contrário, recorre ao `basePath()` do container.
     */
    protected function basePath(string $path): string
    {
        return function_exists('base_path')
            ? base_path($path)
            : $this->app->basePath($path);
    }
}
