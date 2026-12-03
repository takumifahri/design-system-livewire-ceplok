<?php

namespace App\Docs;

final class PlaygroundOptions
{
    public const YES_NO = [
        ['value' => true, 'label' => 'Ya'],
        ['value' => false, 'label' => 'Tidak'],
    ];

    /** @return list<array{value: bool|string, label: string}> */
    public static function presence(bool|string $present = true, bool|string $absent = false): array
    {
        return [
            ['value' => $present, 'label' => 'Ada'],
            ['value' => $absent, 'label' => 'Tidak ada'],
        ];
    }
}
