<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class Setting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'group',
        'key',
        'value',
        'is_encrypted',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'value',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public static function getValue(string $group, string $key, mixed $default = null, ?int $projectId = null): mixed
    {
        $query = static::query()->where('group', $group)->where('key', $key);

        if ($projectId === null) {
            $query->whereNull('project_id');
        } else {
            $query->where('project_id', $projectId);
        }

        $setting = $query->first();

        if (! $setting || $setting->value === null || $setting->value === '') {
            return $default;
        }

        if ($setting->is_encrypted) {
            try {
                return Crypt::decryptString($setting->value);
            } catch (Throwable) {
                return $default;
            }
        }

        return $setting->value;
    }

    public static function setValue(string $group, string $key, ?string $value, bool $encrypt = false, ?int $projectId = null): static
    {
        $storedValue = ($encrypt && $value !== null && $value !== '')
            ? Crypt::encryptString($value)
            : $value;

        return static::query()->updateOrCreate(
            [
                'project_id' => $projectId,
                'group' => $group,
                'key' => $key,
            ],
            [
                'value' => $storedValue,
                'is_encrypted' => $encrypt,
            ]
        );
    }

    public static function maskSecret(?string $secret): ?string
    {
        if ($secret === null || trim($secret) === '') {
            return null;
        }

        $length = strlen($secret);
        if ($length <= 8) {
            return str_repeat('•', $length);
        }

        return substr($secret, 0, 5).'••••••'.substr($secret, -4);
    }
}
