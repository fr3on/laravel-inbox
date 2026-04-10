<?php

namespace Fr3on\Inbox\Storage;

use PDO;

class InboxStore
{
    protected ?PDO $pdo = null;

    public function __construct(protected string $databasePath) {}

    protected function getPdo(): PDO
    {
        if ($this->pdo) {
            return $this->pdo;
        }

        $dir = dirname($this->databasePath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (! file_exists($this->databasePath)) {
            touch($this->databasePath);
        }

        $this->pdo = new PDO("sqlite:{$this->databasePath}");
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $this->ensureSchema();

        return $this->pdo;
    }

    protected function ensureSchema(): void
    {
        $this->pdo->exec('
            CREATE TABLE IF NOT EXISTS notifications (
                id TEXT PRIMARY KEY,
                channel TEXT,
                summary TEXT,
                notification_class TEXT,
                notifiable_type TEXT,
                notifiable_id TEXT,
                notifiable_routing TEXT,
                payload TEXT,
                environment TEXT,
                created_at DATETIME
            )
        ');

        // Migration: Add missing columns if they don't exist
        $columns = $this->pdo->query('PRAGMA table_info(notifications)')->fetchAll(PDO::FETCH_COLUMN, 1);

        if (! in_array('notifiable_routing', $columns)) {
            $this->pdo->exec('ALTER TABLE notifications ADD COLUMN notifiable_routing TEXT');
        }

        if (! in_array('environment', $columns)) {
            $this->pdo->exec('ALTER TABLE notifications ADD COLUMN environment TEXT');
        }

        $this->pdo->exec('CREATE INDEX IF NOT EXISTS idx_notifications_created_at ON notifications(created_at)');
        $this->pdo->exec('CREATE INDEX IF NOT EXISTS idx_notifications_channel ON notifications(channel)');
    }

    public function store(array $data): void
    {
        $pdo = $this->getPdo();
        $stmt = $pdo->prepare('
            INSERT INTO notifications (id, channel, summary, notification_class, notifiable_type, notifiable_id, notifiable_routing, payload, environment, created_at)
            VALUES (:id, :channel, :summary, :class, :type, :notifiable_id, :routing, :payload, :environment, :created_at)
        ');

        $stmt->execute([
            ':id' => $data['id'],
            ':channel' => $data['channel'],
            ':summary' => $data['summary'] ?? '',
            ':class' => $data['notification_class'],
            ':type' => $data['notifiable_type'] ?? null,
            ':notifiable_id' => $data['notifiable_id'] ?? null,
            ':routing' => json_encode($data['notifiable_routing'] ?? []),
            ':payload' => json_encode($data['payload']),
            ':environment' => $data['environment'] ?? 'web',
            ':created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function all(int $limit = 50): array
    {
        $pdo = $this->getPdo();
        $stmt = $pdo->prepare('SELECT * FROM notifications ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll();

        return array_map(fn ($row) => $this->unserialize($row), $results);
    }

    public function find(string $id): ?array
    {
        $pdo = $this->getPdo();
        $stmt = $pdo->prepare('SELECT * FROM notifications WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->unserialize($row) : null;
    }

    public function delete(string $id): void
    {
        $this->getPdo()->prepare('DELETE FROM notifications WHERE id = :id')->execute([':id' => $id]);
    }

    public function clear(): void
    {
        $this->getPdo()->exec('DELETE FROM notifications');
    }

    public function getHistory(string $class, string $notifiableType, ?string $notifiableId, string $channel): array
    {
        $pdo = $this->getPdo();
        $stmt = $pdo->prepare('
            SELECT * FROM notifications 
            WHERE notification_class = :class 
            AND notifiable_type = :notifiableType 
            AND notifiable_id IS :notifiableId 
            AND channel = :channel
            ORDER BY created_at DESC
        ');

        $stmt->execute([
            ':class' => $class,
            ':notifiableType' => $notifiableType,
            ':notifiableId' => $notifiableId,
            ':channel' => $channel,
        ]);

        return array_map(fn ($row) => $this->unserialize($row), $stmt->fetchAll());
    }

    protected function unserialize(array $row): array
    {
        $row['payload'] = json_decode($row['payload'], true);
        $row['notifiable_routing'] = json_decode($row['notifiable_routing'] ?? '[]', true);

        return $row;
    }
}
