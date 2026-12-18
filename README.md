# Access Control Event Retrieval Service

[![CI](https://github.com/MagbanuaKarl/Access-Control-Logging/actions/workflows/ci.yml/badge.svg)](https://github.com/MagbanuaKarl/Access-Control-Logging/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
![PHP 8+](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white)

A production‑ready **PHP OOP service** for retrieving access control logs from **Hikvision biometric devices**, storing them safely in MySQL, and resuming reliably after failures.

This project is designed for **cron execution**, **high reliability**, and **enterprise maintainability** — **without Composer or vendor autoloading**.


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## ✨ Features

* ✅ Hikvision ISAPI (Digest Auth)
* 🔁 Correct pagination handling (no duplicate or missing events)
* 💾 Crash‑safe resume using retrieval state
* 🧱 Clean OOP architecture (SRP‑compliant)
* 🧪 Unit‑testable repositories (no DB required)
* 🚀 Parallel device polling (one process per device)
* ⏱️ Execution timeout protection
* ❌ Duplicate & invalid event filtering


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 📁 Project Structure

```
/access-control
│
├── config/
│   └── database.php
│
├── Core/
│   ├── Database.php
│   └── Timer.php
│
├── Repositories/
│   ├── RetrievalStateRepository.php
│   ├── EmployeeRepository.php
│   └── AccessLogRepository.php
│
├── Services/
│   ├── HikvisionClient.php
│   └── EventProcessor.php
│
├── scripts/
│   └── fetch_events.php
```


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## ⚙️ Requirements

* PHP **8.0+**
* MySQL / MariaDB
* PHP extensions:

  * `pdo_mysql`
  * `curl`
* Network access to Hikvision devices


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 🛠️ Installation

### 1️⃣ Clone or copy the project

```bash
cd /var/www
mkdir access-control
```

### 2️⃣ Configure database

Edit:

```
config/database.php
```

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'dbname',
    'username' => 'user',
    'password' => '******',
];
```


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 🗄️ Required Database Tables

### `access_control_devices`

```sql
CREATE TABLE `access_control_devices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `brand` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ip_address` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'online',
  `create_datetime` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

```

### `access_control_logs`

```sql
CREATE TABLE `access_control_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `employee_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `employee_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `card_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `event_time` datetime DEFAULT NULL,
  `create_datetime` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_event` (`ip_address`,`employee_id`,`event_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

```

### `access_control_retrieval_state`

```sql
CREATE TABLE `access_control_retrieval_state` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_endtime` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

```


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## ▶️ Running the Script

### Manual run

```bash
php scripts/fetch_events.php
```

### Cron job (recommended)

```bash
*/2 * * * * /usr/bin/php /path/access-control/scripts/fetch_events.php
```

Each device runs **in parallel** as a separate PHP process.


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 🔁 Pagination Handling (How It Works)

* Uses Hikvision `searchResultPosition`
* Fetches events in batches (`BATCH_SIZE`)
* Stops automatically when no more results
* Commits per batch
* Updates retrieval state **only after success**

This guarantees:

* ❌ No duplicates
* ❌ No missed events
* ✅ Safe resume after crash or timeout


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 🧪 Unit Testing Example (No PHPUnit)

```php
class FakeAccessLogRepository implements AccessLogRepositoryInterface
{
    public array $saved = [];

    public function save(array $event, string $ip): bool
    {
        $this->saved[] = [$event, $ip];
        return true;
    }
}
```

This allows full logic testing **without database access**.


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 🚀 Parallel Processing Strategy

* Each device runs in its **own PHP process**
* No shared memory
* No threading extensions
* Safe for cron environments

Benefits:

* One slow/offline device does NOT block others
* Linear scaling with number of devices


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 🔒 Built‑In Safeguards

* ⏱️ Script timeout protection
* 🔄 Transaction‑safe batch inserts
* ❌ Duplicate event prevention
* 🚫 Invalid employee/card filtering
* 🔁 Resume from last successful event


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 🔮 Extending the System

You can easily add:

* 🔌 Other brands (ZKTeco, Suprema)
* 📊 Metrics & logging
* 🔐 Retry & backoff strategies
* 🧠 Event classification rules
* 🧵 Worker pool instead of fork‑per‑device

The architecture is designed for **growth without refactor**.


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## 👤 Author

**Access Control Retrieval Service**
Designed for enterprise biometric systems
Built with maintainability, safety, and performance in mind


## Architecture

```mermaid
flowchart LR
    Trigger["Scheduled CLI Script"] --> Service["Access Control Retrieval Service"]
    Service -->|"ISAPI / HTTP Polling"| Device["Hikvision Biometric Devices"]
    Service --> Repo["MySQL Repositories (PDO)"]
    Repo --> DB[("MySQL Event Log Store")]
    Service --> State["Checkpoint / Resume State"]
    State -.->|"Fault-Tolerant Recovery"| Service
```
---

## ✅ Status

**Production‑ready** 🚀
