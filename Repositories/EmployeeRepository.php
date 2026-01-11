<?php

class EmployeeRepository
{
    public function __construct(private PDO $db) {}

    public function getEmployeeName(?string $employeeId): ?string
    {
        if (!$employeeId) return null;

        $queries = [
            "SELECT CONCAT(first_name,' ',last_name) AS name
             FROM mes.active_employee WHERE employee_id = ? LIMIT 1",

            "SELECT employee_name AS name
             FROM biometric.access_control_users WHERE employee_id = ? LIMIT 1",

            "SELECT CONCAT(first_name,' ',last_name) AS name
             FROM scrf.scrf_user WHERE user_id = ? LIMIT 1"
        ];

        foreach ($queries as $sql) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$employeeId]);
            if ($row = $stmt->fetch()) {
                return $row['name'];
            }
        }

        return null;
    }
}
