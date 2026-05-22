<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class StrictUuidUserProvider extends EloquentUserProvider
{
    private int $ttlSeconds = 300;

    public function retrieveById($identifier): ?Authenticatable
    {
        if (! is_string($identifier) || ! Str::isUuid($identifier)) {
            return null;
        }

        $model = $this->createModel();
        $table = str_replace('.', '_', (string) $model->getTable());
        $cacheKey = sprintf('auth:user:%s:%s', $table, $identifier);

        return Cache::remember($cacheKey, now()->addSeconds($this->ttlSeconds), function () use ($model, $identifier): ?Authenticatable {
            return $this->newModelQuery($model)
                ->where($model->getAuthIdentifierName(), $identifier)
                ->first();
        });
    }

    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?Authenticatable
    {
        if (! is_string($identifier) || ! Str::isUuid($identifier)) {
            return null;
        }

        $user = $this->retrieveById($identifier);

        if (! $user) {
            return null;
        }

        $rememberToken = $user->getRememberToken();

        return $rememberToken && hash_equals($rememberToken, $token) ? $user : null;
    }
}
