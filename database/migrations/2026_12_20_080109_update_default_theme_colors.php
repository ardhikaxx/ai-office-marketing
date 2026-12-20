<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private const LEGACY_TO_THEME_COLORS = [
        '#2563EB' => '#B44418',
        '#3B82F6' => '#E0561F',
        '#8B5CF6' => '#868646',
        '#EC4899' => '#B44418',
        '#10B981' => '#646435',
        '#F59E0B' => '#7A7052',
        '#06B6D4' => '#873312',
        '#6366F1' => '#6E6C5E',
    ];

    public function up(): void
    {
        DB::table('users')
            ->where('avatar_color', '#2563EB')
            ->update(['avatar_color' => '#B44418']);

        foreach (self::LEGACY_TO_THEME_COLORS as $legacy => $themed) {
            DB::table('divisions')
                ->where('color_hex', $legacy)
                ->update(['color_hex' => $themed]);

            DB::table('ai_agents')
                ->where('avatar_color', $legacy)
                ->update(['avatar_color' => $themed]);
        }
    }

    public function down(): void
    {
        $divisionCodeToLegacy = [
            'DIV-1' => '#3B82F6',
            'DIV-2' => '#8B5CF6',
            'DIV-3' => '#EC4899',
            'DIV-4' => '#10B981',
            'DIV-5' => '#F59E0B',
            'DIV-6' => '#06B6D4',
            'DIV-7' => '#6366F1',
        ];

        DB::table('users')
            ->where('avatar_color', '#B44418')
            ->update(['avatar_color' => '#2563EB']);

        foreach ($divisionCodeToLegacy as $code => $legacy) {
            DB::table('divisions')
                ->where('code', $code)
                ->update(['color_hex' => $legacy]);
        }
    }
};
