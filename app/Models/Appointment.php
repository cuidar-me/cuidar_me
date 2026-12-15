<?php
class Appointment extends Model {
    public function create(int $userId, int $psychId, string $date, string $time): bool {
        $_SESSION['appointments'][] = [
            'id' => count($_SESSION['appointments'] ?? []) + 1,
            'user_id' => $userId,
            'psych_id' => $psychId,
            'date' => $date,
            'time' => $time,
            'status' => 'pending',
        ];
        return true;
    }

    public function byUser(int $userId): array {
        return array_values(array_filter(
            $_SESSION['appointments'] ?? [],
            fn($a) => $a['user_id'] === $userId
        ));
    }
}