<?php

namespace App\Support;

/**
 * Catalog of earnable achievement badges and the visual identity for each
 * tier. Each badge is awarded at most once per student (keyed by `kind`).
 */
class BadgeCatalog
{
    /** key => [title, icon, tier, xp, description] */
    public const BADGES = [
        // ── Quiz performance ──
        'perfect_score'  => ['Perfect Score',   '💯', 'platinum', 120, 'A flawless 100% — not a single mistake.'],
        'quiz_conqueror' => ['Quiz Conqueror',  '🔥', 'gold',      70, 'Crushed the quiz with a top score.'],
        'sharp_mind'     => ['Sharp Mind',      '🧠', 'silver',    45, 'Scored 80% or higher. Crisp thinking!'],
        'quiz_winner'    => ['Quiz Winner',     '🎉', 'bronze',    30, 'Passed the quiz — momentum building!'],
        'fast_finisher'  => ['Fast Finisher',   '🚀', 'gold',      55, 'Aced it in record time.'],
        'flawless_combo' => ['Flawless Victory','👑', 'platinum', 150, 'Perfect score, lightning fast. Elite.'],

        // ── Subject mastery (mapped by subject name) ──
        'number_ninja'   => ['Number Ninja',    '🧮', 'gold',      55, 'Mastered a Mathematics challenge.'],
        'logic_explorer' => ['Logic Explorer',  '🧪', 'gold',      55, 'Conquered a Science quiz.'],
        'word_wizard'    => ['Word Wizard',     '📖', 'gold',      55, 'Top marks in language & literature.'],
        'concept_master' => ['Concept Master',  '🎓', 'gold',      55, 'Deep mastery of the subject.'],

        // ── Milestones ──
        'first_steps'    => ['First Steps',     '🌱', 'bronze',    25, 'Completed your very first quiz.'],
    ];

    /** Tier visual identity: [label, ring-gradient stops, glow color]. */
    public const TIERS = [
        'bronze'   => ['Bronze',   ['#F6D9B8', '#CD7F32', '#8C5A24'], 'rgba(205,127,50,.55)'],
        'silver'   => ['Silver',   ['#F4F7FA', '#AEB8C2', '#7D8893'], 'rgba(174,184,194,.55)'],
        'gold'     => ['Gold',     ['#FFF1C9', '#F5C84B', '#C9982E'], 'rgba(245,200,75,.6)'],
        'platinum' => ['Platinum', ['#EAFBFF', '#B9F2FF', '#6DD5FA'], 'rgba(109,213,250,.6)'],
    ];

    public static function get(string $key): ?array
    {
        if (! isset(self::BADGES[$key])) {
            return null;
        }
        [$title, $icon, $tier, $xp, $desc] = self::BADGES[$key];

        return [
            'key' => $key, 'title' => $title, 'icon' => $icon,
            'tier' => $tier, 'xp' => $xp, 'desc' => $desc,
        ] + ['tierMeta' => self::tier($tier)];
    }

    public static function tier(string $tier): array
    {
        [$label, $stops, $glow] = self::TIERS[$tier] ?? self::TIERS['bronze'];

        return ['label' => $label, 'stops' => $stops, 'glow' => $glow];
    }

    /**
     * Merge the full catalog with a student's earned achievements (keyed by
     * `kind`). Single source of truth for both the web badges page and the
     * mobile API. Earned badges sort first, then by tier (platinum → bronze).
     *
     * @param  \Illuminate\Support\Collection  $earnedByKind  Achievement models keyed by `kind`.
     * @return array{badges: array<int, array>, earned_count: int, total: int, total_xp: int, completion_percent: int}
     */
    public static function collection(\Illuminate\Support\Collection $earnedByKind): array
    {
        $badges = [];
        foreach (array_keys(self::BADGES) as $key) {
            $b = self::get($key);
            $row = $earnedByKind->get($key);
            $b['earned'] = (bool) $row;
            $b['earned_at'] = $row?->earned_at;
            $badges[] = $b;
        }

        usort($badges, function ($a, $c) {
            if ($a['earned'] !== $c['earned']) {
                return $a['earned'] ? -1 : 1;
            }

            return self::tierRank($c['tier']) <=> self::tierRank($a['tier']);
        });

        $total = count(self::BADGES);
        $earnedCount = $earnedByKind->count();

        return [
            'badges' => $badges,
            'earned_count' => $earnedCount,
            'total' => $total,
            'total_xp' => (int) $earnedByKind->sum(fn ($a) => $a->meta['xp'] ?? 0),
            'completion_percent' => $total > 0 ? (int) round($earnedCount / $total * 100) : 0,
        ];
    }

    /** platinum > gold > silver > bronze — for picking the "headline" badge. */
    public static function tierRank(string $tier): int
    {
        return ['bronze' => 1, 'silver' => 2, 'gold' => 3, 'platinum' => 4][$tier] ?? 0;
    }
}
