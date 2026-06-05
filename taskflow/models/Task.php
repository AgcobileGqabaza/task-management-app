<?php

class Task
{
    public int $id;
    public int $user_id;
    public int $category_id;
    public string $title;
    public string $description;
    public string $priority;
    public string $status;
    public string $due_date;
    public string $created_at;
    public string $category_name;

    public function __construct(array $data)
    {
        $this->id = (int)$data['id'];
        $this->user_id = (int)$data['user_id'];
        $this->category_id = (int)$data['category_id'];
        $this->title = $data['title'];
        $this->description = $data['description'];
        $this->priority = $data['priority'];
        $this->status = $data['status'];
        $this->due_date = $data['due_date'];
        $this->created_at = $data['created_at'];
        $this->category_name = $data['category_name'] ?? 'Uncategorized';
    }

    public static function getAll(int $userId, array $filters = []): array
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT t.*, c.name AS category_name FROM tasks t LEFT JOIN categories c ON t.category_id = c.id WHERE t.user_id = :user_id';
        $params = ['user_id' => $userId];

        if (!empty($filters['search'])) {
            $sql .= ' AND (t.title LIKE :search OR t.description LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['category'])) {
            $sql .= ' AND t.category_id = :category_id';
            $params['category_id'] = (int)$filters['category'];
        }
        if (!empty($filters['priority'])) {
            $sql .= ' AND t.priority = :priority';
            $params['priority'] = $filters['priority'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = :status';
            $params['status'] = $filters['status'];
        }

        $sql .= ' ORDER BY t.due_date ASC, t.created_at DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return array_map(fn($row) => new self($row), $stmt->fetchAll());
    }

    public static function getById(int $id, int $userId): ?self
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT t.*, c.name AS category_name FROM tasks t LEFT JOIN categories c ON t.category_id = c.id WHERE t.id = :id AND t.user_id = :user_id LIMIT 1');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $data = $stmt->fetch();

        return $data ? new self($data) : null;
    }

    public static function create(array $data): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO tasks (user_id, category_id, title, description, priority, status, due_date, created_at) VALUES (:user_id, :category_id, :title, :description, :priority, :status, :due_date, NOW())');
        $stmt->execute([
            'user_id' => $data['user_id'],
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => $data['status'],
            'due_date' => $data['due_date'],
        ]);
    }

    public static function update(int $id, int $userId, array $data): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE tasks SET category_id = :category_id, title = :title, description = :description, priority = :priority, status = :status, due_date = :due_date WHERE id = :id AND user_id = :user_id');
        $stmt->execute([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => $data['status'],
            'due_date' => $data['due_date'],
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    public static function delete(int $id, int $userId): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public static function getStats(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT
            COUNT(*) AS total,
            SUM(status = "Completed") AS completed,
            SUM(status = "Pending") AS pending,
            SUM(due_date < CURDATE() AND status != "Completed") AS overdue
            FROM tasks WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch();
    }

    public static function getRecent(int $userId, int $limit = 4): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT t.*, c.name AS category_name FROM tasks t LEFT JOIN categories c ON t.category_id = c.id WHERE t.user_id = :user_id ORDER BY t.created_at DESC LIMIT :limit');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_map(fn($row) => new self($row), $stmt->fetchAll());
    }
}
