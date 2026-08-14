<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FenixLookupService
{
    // Consulta via linked server, ya configurado en el SQL Server de Speede.
    protected static string $table = '[10.0.7.143].[FenixDB].dbo.Account';

    public static function findByNit(?string $nit): ?object
    {
        $normalized = self::normalizeNit($nit);

        if (blank($normalized)) {
            return null;
        }

        return DB::table(DB::raw(self::$table))
            ->whereRaw(
                "REPLACE(REPLACE(REPLACE(identificationValue, '-', ''), ' ', ''), '.', '') = ?",
                [$normalized]
            )
            ->first();
    }

    public static function search(string $term): Collection
    {
        $term = trim($term);
        $normalized = self::normalizeNit($term);

        return DB::table(DB::raw(self::$table))
            ->where(function ($query) use ($term, $normalized) {
                $query->where('accountName', 'like', "%{$term}%");

                if (filled($normalized)) {
                    $query->orWhereRaw(
                        "REPLACE(REPLACE(REPLACE(identificationValue, '-', ''), ' ', ''), '.', '') like ?",
                        ["%{$normalized}%"]
                    );
                }
            })
            ->orderBy('accountName')
            ->limit(15)
            ->get(['account_Id', 'accountName', 'identificationValue', 'alias', 'telephone']);
    }

    public static function find(int $accountId): ?object
    {
        return DB::table(DB::raw(self::$table))
            ->where('account_Id', $accountId)
            ->first();
    }

    public static function normalizeNit(?string $nit): string
    {
        return preg_replace('/[^0-9]/', '', (string) $nit) ?? '';
    }
}