<?php

namespace App\Services;

use App\Models\EducationArticle;
use App\Models\GlobalDataVersion;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class GlobalDataVersionService
{
    public const MIDWIVES_KEY = 'midwives.directory';
    public const EDUCATION_KEY = 'education.articles';
    public const SCHEDULES_KEY = 'schedules.global';

    public function getMidwifeSummary(): array
    {
        return $this->refreshKey(self::MIDWIVES_KEY);
    }

    public function snapshotAll(): array
    {
        $sources = $this->sources();
        return collect(array_keys($sources))
            ->mapWithKeys(fn (string $key) => [$key => $this->refreshKey($key)])
            ->all();
    }

    public function compareWithClientVersions(array $clientVersions): array
    {
        $snapshot = $this->snapshotAll();
        $changed = [];

        foreach ($snapshot as $key => $meta) {
            $clientVersion = (string) Arr::get($clientVersions, $key, '');
            if ($clientVersion !== (string) ($meta['version'] ?? '')) {
                $changed[] = $key;
            }
        }

        return [
            'changed_keys' => $changed,
            'versions' => $snapshot,
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * @return array{total:int,latest_updated_at:?string,version:string}
     */
    public function refreshKey(string $key): array
    {
        $sources = $this->sources();
        $builderFactory = $sources[$key] ?? null;
        if (! $builderFactory) {
            return [
                'total' => 0,
                'latest_updated_at' => null,
                'version' => md5('0|0'),
            ];
        }

        /** @var Builder $query */
        $query = $builderFactory();
        $summary = $query
            ->selectRaw('COUNT(*) as total_items, MAX(updated_at) as latest_updated_at')
            ->first();

        $total = (int) ($summary?->total_items ?? 0);
        $latest = $summary?->latest_updated_at ? Carbon::parse((string) $summary->latest_updated_at) : null;
        $version = md5($total.'|'.($latest?->toISOString() ?? '0'));

        GlobalDataVersion::query()->updateOrCreate(
            ['key_name' => $key],
            [
                'total_items' => $total,
                'latest_source_updated_at' => $latest,
                'version_hash' => $version,
                'refreshed_at' => now(),
            ]
        );

        return [
            'total' => $total,
            'latest_updated_at' => $latest?->toISOString(),
            'version' => $version,
        ];
    }

    /**
     * @return array<string, callable():Builder>
     */
    private function sources(): array
    {
        return [
            self::MIDWIVES_KEY => fn (): Builder => User::query()->midwives(),
            self::EDUCATION_KEY => fn (): Builder => EducationArticle::query(),
            self::SCHEDULES_KEY => fn (): Builder => Schedule::query(),
        ];
    }
}
