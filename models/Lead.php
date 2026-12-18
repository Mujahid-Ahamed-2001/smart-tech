<?php

require_once __DIR__ . '/../core/Database.php';

class Lead
{
    public static function create($data)
    {
        $sql = "
            INSERT INTO leads
                (lead_type, customer_name, email, phone, subject, message, source_url, ip_address, user_agent)
            VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        return Database::execute($sql, [
            'general',
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['subject'],
            $data['message'],
            $data['source_url'],
            $data['ip_address'],
            $data['user_agent'],
        ]);
    }
}
