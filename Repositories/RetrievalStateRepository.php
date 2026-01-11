<?php

class RetrievalStateRepository
{
    public function __construct(private PDO $db) {}

    public function getLastEndTime(string $ip): string
    {
        $stmt = $this->db->prepare(
            "SELECT last_endtime FROM access_control_retrieval_state
             WHERE ip_address = ? ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute([$ip]);

        if ($row = $stmt->fetch()) {
            return $row['last_endtime'];
        }

        $baseline = '2025-09-01T00:00:00Z';
        $this->update($ip, $baseline);

        return $baseline;
    }

    public function update(string $ip, string $endTime): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO access_control_retrieval_state (ip_address, last_endtime)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE last_endtime = VALUES(last_endtime)"
        );
        $stmt->execute([$ip, $endTime]);
    }
}
