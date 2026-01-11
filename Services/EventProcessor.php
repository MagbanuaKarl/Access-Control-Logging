<?php

class EventProcessor
{
    public function __construct(
        private PDO $db,
        private RetrievalStateRepository $stateRepo,
        private AccessLogRepository $logRepo,
        private Timer $timer
    ) {}

    public function processDevice(array $device): void
    {
        if ($this->timer->isExpired()) {
            echo "⏹️ Script timeout reached\n";
            exit;
        }

        $client = new HikvisionClient(
            $device['ip_address'],
            $device['username'],
            $device['password']
        );

        $start = $this->stateRepo->getLastEndTime($device['ip_address']);
        $end   = gmdate('Y-m-d\TH:i:s\Z');

        echo "\n📡 {$device['ip_address']} | {$start} → {$end}\n";

        $events = $client->fetchEvents($start, $end, BATCH_SIZE);

        if (!$events) {
            echo "No events\n";
            return;
        }

        $this->db->beginTransaction();
        $lastTime = $start;

        foreach ($events as $event) {
            if ($this->logRepo->save($event, $device['ip_address'])) {
                $lastTime = $event['time'];
                echo "✅ {$lastTime}\n";
            }
        }

        $this->stateRepo->update($device['ip_address'], $lastTime);
        $this->db->commit();
    }
}
