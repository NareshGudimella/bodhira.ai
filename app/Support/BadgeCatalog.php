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

    /** platinum > gold > silver > bronze — for picking the "headline" badge. */
    public static function tierRank(string $tier): int
    {
        return ['bronze' => 1, 'silver' => 2, 'gold' => 3, 'platinum' => 4][$tier] ?? 0;
    }
}
