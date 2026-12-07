<?php
class TagRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        return $this->db->query(
            'SELECT t.id, t.name, COUNT(at2.article_id) AS article_count
             FROM tags t
             LEFT JOIN article_tag at2 ON at2.tag_id = t.id
             GROUP BY t.id ORDER BY t.name ASC'
        )->fetchAll();
    }

    public function getByArticle(int $articleId): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.id, t.name FROM tags t
             JOIN article_tag at2 ON at2.tag_id = t.id
             WHERE at2.article_id = :id ORDER BY t.name'
        );
        $stmt->execute([':id' => $articleId]);
        return $stmt->fetchAll();
    }

    public function findByName(string $name): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tags WHERE name = :name');
        $stmt->execute([':name' => trim($name)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findOrCreate(string $name): int
    {
        $name = trim($name);
        $row  = $this->findByName($name);
        if ($row) return (int)$row['id'];

        $this->db->prepare('INSERT IGNORE INTO tags (name) VALUES (:name)')
                 ->execute([':name' => $name]);
        return (int)$this->db->lastInsertId();
    }

    public function create(string $name): void
    {
        $this->db->prepare('INSERT IGNORE INTO tags (name) VALUES (:name)')
                 ->execute([':name' => trim($name)]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM article_tag WHERE tag_id = :id')->execute([':id' => $id]);
        $this->db->prepare('DELETE FROM tags WHERE id = :id')->execute([':id' => $id]);
    }
}
