<?php
declare(strict_types=1);

final class PlanRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM plans ORDER BY duration_months, price')->fetchAll();
    }

    public function ids(): array
    {
        return array_map('intval', array_column($this->all(), 'id'));
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM plans WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }
}
