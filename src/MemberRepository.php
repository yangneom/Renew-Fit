<?php
declare(strict_types=1);

final class MemberRepository
{
    private const SELECT = 'SELECT m.*, p.name AS plan_name, p.price, p.duration_months
                            FROM members m JOIN plans p ON p.id = m.plan_id';

    public function __construct(private PDO $db)
    {
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(self::SELECT . ' WHERE m.id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare(self::SELECT . ' WHERE m.email = ?');
        $statement->execute([strtolower($email)]);
        return $statement->fetch() ?: null;
    }

    public function emailTaken(string $email, ?int $exceptId = null): bool
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM members WHERE email = ? AND id <> ?');
        $statement->execute([strtolower($email), $exceptId ?? 0]);
        return (int) $statement->fetchColumn() > 0;
    }

    public function create(array $data, string $password): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO members (first_name, last_name, email, phone, birthdate, plan_id, password_hash)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([...$this->profileValues($data), password_hash($password, PASSWORD_DEFAULT)]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare(
            'UPDATE members SET first_name = ?, last_name = ?, email = ?, phone = ?, birthdate = ?, plan_id = ?
             WHERE id = ?'
        );
        $statement->execute([...$this->profileValues($data), $id]);
    }

    /** Starts a new period, or extends the current one if it has not ended yet. */
    public function activate(int $id): void
    {
        $member = $this->find($id);
        if ($member === null) {
            return;
        }
        $today = date('Y-m-d');
        $running = effective_status($member, $today) === 'active' && $member['end_date'] !== null;
        $start = $running ? $member['start_date'] : $today;
        $end = add_months($running ? $member['end_date'] : $today, (int) $member['duration_months']);

        $this->db->prepare("UPDATE members SET status = 'active', start_date = ?, end_date = ? WHERE id = ?")
            ->execute([$start, $end, $id]);
    }

    public function suspend(int $id): void
    {
        $this->db->prepare("UPDATE members SET status = 'suspended' WHERE id = ? AND status = 'active'")
            ->execute([$id]);
    }

    /** Lifts a suspension and keeps the original dates. */
    public function reactivate(int $id): void
    {
        $this->db->prepare("UPDATE members SET status = 'active' WHERE id = ? AND status = 'suspended'")
            ->execute([$id]);
    }

    public function search(string $term, string $status, int $page, int $perPage = 8): array
    {
        [$where, $params] = $this->filters($term, $status);

        $count = $this->db->prepare("SELECT COUNT(*) FROM members m $where");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $pages));
        $offset = ($page - 1) * $perPage;

        // $perPage and $offset are integers computed above, never raw input.
        $statement = $this->db->prepare(
            self::SELECT . " $where ORDER BY m.last_name, m.first_name, m.id LIMIT $perPage OFFSET $offset"
        );
        $statement->execute($params);

        return ['rows' => $statement->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public function statusCounts(): array
    {
        $counts = [];
        foreach (['active', 'pending', 'expired', 'suspended'] as $status) {
            $counts[$status] = $this->search('', $status, 1)['total'];
        }
        return $counts;
    }

    private function filters(string $term, string $status): array
    {
        $clauses = [];
        $params = [];

        if ($term !== '') {
            $like = '%' . addcslashes($term, '%_\\') . '%';
            $clauses[] = "(CONCAT(m.first_name, ' ', m.last_name) LIKE ? OR m.email LIKE ? OR m.phone LIKE ?)";
            array_push($params, $like, $like, $like);
        }

        if ($status === 'active') {
            $clauses[] = "m.status = 'active' AND (m.end_date IS NULL OR m.end_date >= ?)";
            $params[] = date('Y-m-d');
        } elseif ($status === 'expired') {
            $clauses[] = "m.status = 'active' AND m.end_date < ?";
            $params[] = date('Y-m-d');
        } elseif ($status === 'pending' || $status === 'suspended') {
            $clauses[] = 'm.status = ?';
            $params[] = $status;
        }

        return [$clauses ? 'WHERE ' . implode(' AND ', $clauses) : '', $params];
    }

    private function profileValues(array $data): array
    {
        return [
            $data['first_name'],
            $data['last_name'],
            strtolower($data['email']),
            normalize_phone($data['phone']),
            $data['birthdate'],
            (int) $data['plan_id'],
        ];
    }
}
