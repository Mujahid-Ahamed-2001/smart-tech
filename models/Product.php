<?php

require_once __DIR__ . '/../core/Database.php';

class Product
{
    public static function getAll($type = 1)
    {
        $sql = "
            SELECT *
            FROM products
            WHERE type = ?
            AND status = 1
            ORDER BY display_order ASC, id DESC
        ";

        return Database::fetchAll($sql, [$type]);
    }

    public static function getBySlug($slug, $type = null)
    {
        $sql = "
            SELECT *
            FROM products
            WHERE slug = ?
            AND status = 1
        ";

        $params = [$slug];

        if ($type !== null) {
            $sql .= " AND type = ?";
            $params[] = $type;
        }

        return Database::fetch($sql, $params);
    }
}
