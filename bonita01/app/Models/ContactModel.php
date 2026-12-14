<?php
/**
 * Modelo de Consultas y Contacto - Bonita Shop
 */

namespace App\Models;

use App\Config\Database;

class ContactModel
{
    /**
     * Guarda un mensaje de contacto o preinscripción a curso.
     * Utiliza MySQL si está disponible; de lo contrario registra de forma limpia en almacenamiento JSON local.
     */
    public function saveInquiry(array $data): bool
    {
        $record = [
            'name'       => trim((string)($data['name'] ?? '')),
            'phone'      => trim((string)($data['phone'] ?? '')),
            'email'      => trim((string)($data['email'] ?? '')),
            'subject'    => trim((string)($data['subject'] ?? 'Consulta general')),
            'message'    => trim((string)($data['message'] ?? '')),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $pdo = Database::getConnection();
        if ($pdo !== null) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO inquiries (name, phone, email, subject, message, created_at)
                    VALUES (:name, :phone, :email, :subject, :message, :created_at)
                ");
                return $stmt->execute($record);
            } catch (\Throwable $e) {
                // Fallback a registro local JSON
            }
        }

        $storageDir = dirname(__DIR__, 2) . '/storage';
        if (!is_dir($storageDir)) {
            @mkdir($storageDir, 0775, true);
        }

        $file = $storageDir . '/inquiries.json';
        $existing = [];
        if (is_file($file)) {
            $decoded = json_decode((string)@file_get_contents($file), true);
            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }

        $existing[] = $record;
        return @file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    }
}
