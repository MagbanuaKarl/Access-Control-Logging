<?php

class AccessLogRepository
{
    public function __construct(
        private PDO $db,
        private EmployeeRepository $employeeRepo
    ) {}

    public function save(array $event, string $ip): bool
    {
        $employeeId = $event['employeeNoString'] ?? null;
        $cardNo     = $event['cardNo'] ?? null;

        if ($employeeId === '999999' || $cardNo === '0431964120') {
            return false;
        }

        $employeeName = $this->employeeRepo->getEmployeeName($employeeId);

        if (!$employeeId && !$employeeName && !$cardNo) {
            return false;
        }

        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO access_control_logs
            (ip_address, employee_id, employee_name, card_no, event_time)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $ip,
            $employeeId,
            $employeeName,
            $cardNo,
            $event['time']
        ]);

        return $stmt->rowCount() > 0;
    }
}
