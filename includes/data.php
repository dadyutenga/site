<?php
/**
 * Utenga Creative Studios — content data
 *
 * Content rule: every entry here must be traceable to something real
 * (a public repo, a verifiable org fact, or the studio's own stated
 * philosophy). Nothing here is a placeholder statistic, fake client,
 * or invented achievement.
 */

$site = [
    'name'        => 'Utenga Creative Studios',
    'tagline'     => 'Games on one side. Intelligence on the other.',
    'description' => 'Utenga Creative Studios is a small, founder-led creative technology studio out of Tanzania — the shared foundation behind Utenga Game Studio and Utenga Intelligence Labs.',
    'url'         => 'https://utenga.studio',
    'email'       => null, // no confirmed contact email yet — rendered as "coming soon"
    'twitter'     => 'https://x.com/DadyUtenga',
    'github_game' => 'https://github.com/Utenga-Game-studio',
    'github_labs' => 'https://github.com/Utenga-Intelligence-Labs',
];

// Real, currently-public experiments — early stage, labelled honestly.
$experiments = [
    [
        'id'          => 'EXPERIMENT_001',
        'name'        => 'new-game-project',
        'world'       => 'game',
        'status'      => 'active build',
        'description' => 'An interactive project taking shape in Godot — the seed of what Utenga Game Studio is building toward.',
        'stack'       => 'Godot / GDScript',
        'url'         => 'https://github.com/Utenga-Game-studio/new-game-project',
    ],
    [
        'id'          => 'EXPERIMENT_002',
        'name'        => 'harness1',
        'world'       => 'labs',
        'status'      => 'active tinkering — forked base',
        'description' => 'A multiplayer agent harness, adapted from an open-source base, used to explore how autonomous agents coordinate and hand off work.',
        'stack'       => 'TypeScript',
        'url'         => 'https://github.com/Utenga-Intelligence-Labs/harness1',
    ],
];

// Technology actually in use — split between "what's shipping now" and
// the builder's own verified toolkit, kept clearly labelled and separate.
$tech_current = ['Godot', 'GDScript', 'TypeScript'];
$tech_toolkit = ['Go', 'PHP', 'Python', 'Flutter', 'Kotlin', 'PostgreSQL', 'Docker', 'Linux'];

// Studio philosophy — short, editorial, not a "values" list.
$philosophy = [
    ['word' => 'BUILD', 'note' => '01'],
    ['word' => 'BREAK', 'note' => '02'],
    ['word' => 'LEARN', 'note' => '03'],
    ['word' => 'REBUILD', 'note' => '04'],
];
