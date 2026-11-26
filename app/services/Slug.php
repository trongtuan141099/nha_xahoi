<?php

function fold_vietnamese(string $title): string
{
    $title = strtr(mb_strtolower($title, 'UTF-8'), ['đ' => 'd']);
    $groups = [
        'a' => 'àáạảãâầấậẩẫăằắặẳẵ', 'e' => 'èéẹẻẽêềếệểễ', 'i' => 'ìíịỉĩ',
        'o' => 'òóọỏõôồốộổỗơờớợởỡ', 'u' => 'ùúụủũưừứựửữ', 'y' => 'ỳýỵỷỹ',
    ];
    foreach ($groups as $letter => $characters) {
        $title = preg_replace('/[' . $characters . ']/u', $letter, $title);
    }
    return preg_replace('/\p{Mn}+/u', '', $title);
}

function vietnamese_slug(string $title): string
{
    $title = fold_vietnamese($title);
    return trim(substr(trim(preg_replace('~[^a-z0-9]+~', '-', $title), '-'), 0, 160), '-');
}
