<?php
/**
 * Konvertuje tekst (uključujući srpska slova) u URL-bezbedan slug.
 */
function slugify(string $text): string
{
    static $map = [
        'č' => 'c', 'ć' => 'c', 'š' => 's', 'ž' => 'z', 'đ' => 'dj',
        'Č' => 'c', 'Ć' => 'c', 'Š' => 's', 'Ž' => 'z', 'Đ' => 'dj',
        'dž' => 'dz', 'Dž' => 'dz', 'DŽ' => 'dz',
    ];
    $text = strtr($text, $map);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Generiše jedinstven slug za tablicu $table, kolona $col, isključujući $excludeId.
 */
function uniqueSlug(PDO $db, string $table, string $col, string $base, int $excludeId = 0): string
{
    static $allowed = ['articles' => ['slug'], 'categories' => ['slug']];
    if (!isset($allowed[$table]) || !in_array($col, $allowed[$table], true)) {
        throw new InvalidArgumentException("uniqueSlug: nedozvoljena tabela/kolona '$table.$col'");
    }

    $slug = $base;
    $i    = 2;
    while (true) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM `$table` WHERE `$col` = :s AND id != :id");
        $stmt->execute([':s' => $slug, ':id' => $excludeId]);
        if ((int)$stmt->fetchColumn() === 0) return $slug;
        $slug = $base . '-' . $i++;
    }
}
