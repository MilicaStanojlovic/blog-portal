<?php
/**
 * CategoryRepository — CRUD za kategorije.
 */
class CategoryRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE slug = :slug');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $slug): void
    {
        $this->db->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)')
                 ->execute([':name' => $name, ':slug' => $slug]);
    }

    public function update(int $id, string $name, string $slug): void
    {
        $this->db->prepare('UPDATE categories SET name = :name, slug = :slug WHERE id = :id')
                 ->execute([':name' => $name, ':slug' => $slug, ':id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM categories WHERE id = :id')
                 ->execute([':id' => $id]);
    }
}
