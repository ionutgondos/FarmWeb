<?php

namespace App\Services\Bizpharma;

use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseManager;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Database\Query\Builder;
use RuntimeException;
class BizpharmaStockService
{

    public function __construct(
        private readonly DatabaseManager $database,
        private readonly CacheRepository $cache,
    ) {}

    public function connection(): Connection
    {
        $connection = config('bizpharma.connection', 'bizpharma');

        if (! is_string($connection) || $connection === '') {
            throw new RuntimeException('Conexiunea Bizpharma nu este configurata.');
        }

        return $this->database->connection($connection);
    }

    private function column(string $key): string
    {
        $column = config("bizpharma.columns.stoc.{$key}");

        if (! is_string($column) || $column === '') {
            dd("Coloana Bizpharma pentru stoc [{$key}] nu este configurata.");
            throw new RuntimeException("Coloana Bizpharma pentru stoc [{$key}] nu este configurata.");
        }

        return $column;
    }

    private function wrap(string $column): string
    {
        return $this->connection()->getQueryGrammar()->wrap($column);
    }

    private function decimal(mixed $value): float
    {
        return round((float) $value, 2);
    }

    private function stockQuery(): Builder
    {
        return $this->connection()->table($this->stockTable());
    }

    private function stockTable(): string
    {
        $table = config('bizpharma.tables.stoc');

        if (! is_string($table) || $table === '') {
            throw new RuntimeException('Tabela Bizpharma pentru stoc nu este configurata.');
        }

        $schema = config('bizpharma.schema');

        if (! is_string($schema) || $schema === '') {
            return $table;
        }

        return "{$schema}.{$table}";
    }

    /**
     * @return array{
     *     total_lots: int,
     *     available_lots: int,
     *     empty_lots: int,
     *     expired_lots: int,
     *     expiring_lots: int,
     *     total_units: float,
     *     purchase_value: float,
     *     retail_value: float
     * }
     */
    public function summary(): array
    {
        return $this->remember('stock.summary', fn (): array => $this->buildSummary());
    }

    /**
     * @template TReturn
     *
     * @param  Closure(): TReturn  $callback
     * @return TReturn
     */
    private function remember(string $key, \Closure $callback): mixed
    {
        return $this->cache->remember(
            "bizpharma.{$key}",
            (int) config('bizpharma.cache_ttl_seconds', 600),
            $callback
        );
    }

    private function buildSummary(): array
    {
        $wholePacksQuantityColumn = $this->column('whole_packs_quantity');
        $partialPacksQuantityColumn = $this->column('partial_packs_quantity');
        $packageUnitsColumn = $this->column('package_units');

        $retailPriceColumn = $this->column('retail_price');

        $wholePacksQuantity   = $this->wrap($wholePacksQuantityColumn);
        $partialPacksQuantity = $this->wrap($partialPacksQuantityColumn);
        $packageUnits         = $this->wrap($packageUnitsColumn);
        $retailPrice          = $this->wrap($retailPriceColumn);

        $summary = $this->stockQuery()
            ->selectRaw('COUNT(*) as total_lots')
            ->selectRaw(
                "CONVERT(decimal(9,2), ROUND(SUM(  {$retailPrice} * ({$wholePacksQuantity} +  convert(decimal(9,2), {$partialPacksQuantity})/{$packageUnits}) ),2 )) AS retail_value"
            )
            ->first();

        return [
            'retail_value' => $this->decimal($summary->retail_value ?? 0),
        ];
    }
}