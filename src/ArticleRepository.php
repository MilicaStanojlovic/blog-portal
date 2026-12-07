<?php
/**
 * ArticleRepository — svi upiti vezani za članke.
 *
 * Repository pattern: SQL logika je na jednom mestu, odvojena od template-a.
 */
class ArticleRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Lista objavljenih članaka sa paginacijom (JOIN kategorija da izbegnemo N+1)
    public function getPublished(int $page = 1, int $perPage = 10, ?int $categoryId = null): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT a.id, a.title, a.slug, a.excerpt, a.image, a.views, a.created_at,
                       c.name AS category_name, c.slug AS category_slug,
                       u.name AS author_name
                FROM   articles a
                JOIN   categories c ON c.id = a.category_id
                JOIN   users u      ON u.id = a.author_id
                WHERE  a.status = :status';

        $params = [':status' => 'published'];

        if ($categoryId !== null) {
            $sql .= ' AND a.category_id = :cat';
            $params[':cat'] = $categoryId;
        }

        $sql .= ' ORDER BY a.created_at DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        // LIMIT i OFFSET moraju biti bindovani kao INT
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Ukupan broj objavljenih članaka (za paginaciju)
    public function countPublished(?int $categoryId = null): int
    {
        $sql    = 'SELECT COUNT(*) FROM articles WHERE status = :status';
        $params = [':status' => 'published'];

        if ($categoryId !== null) {
            $sql .= ' AND category_id = :cat';
            $params[':cat'] = $categoryId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // Jedan članak po slug-u (posetioci vide samo published)
    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, c.name AS category_name, c.slug AS category_slug,
                    u.name AS author_name
             FROM   articles a
             JOIN   categories c ON c.id = a.category_id
             JOIN   users u      ON u.id = a.author_id
             WHERE  a.slug = :slug AND a.status = :status'
        );
        $stmt->execute([':slug' => $slug, ':status' => 'published']);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // Povećaj broj pregleda za 1
    public function incrementViews(int $id): void
    {
        $this->db->prepare('UPDATE articles SET views = views + 1 WHERE id = :id')
                 ->execute([':id' => $id]);
    }

    // FULLTEXT pretraga (koristiće EXPLAIN u README-ju)
    public function search(string $query, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        $stmt   = $this->db->prepare(
            'SELECT a.id, a.title, a.slug, a.excerpt, a.image, a.views, a.created_at,
                    c.name AS category_name, c.slug AS category_slug,
                    u.name AS author_name
             FROM   articles a
             JOIN   categories c ON c.id = a.category_id
             JOIN   users u      ON u.id = a.author_id
             WHERE  a.status = :status
               AND  MATCH(a.title, a.body) AGAINST(:q IN BOOLEAN MODE)
             ORDER BY a.created_at DESC
             LIMIT  :limit OFFSET :offset'
        );
        $stmt->bindValue(':status', 'published');
        $stmt->bindValue(':q',      $query . '*');
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // --- Admin metode ---

    public function getAllAdmin(int $page, int $perPage, string $status = '', int $categoryId = 0): array
    {
        $offset = ($page - 1) * $perPage;
        $sql    = 'SELECT a.id, a.title, a.slug, a.status, a.views, a.created_at,
                          c.name AS category_name, u.name AS author_name
                   FROM   articles a
                   JOIN   categories c ON c.id = a.category_id
                   JOIN   users u      ON u.id = a.author_id
                   WHERE  1=1';
        $params = [];
        if ($status !== '') { $sql .= ' AND a.status = :status'; $params[':status'] = $status; }
        if ($categoryId > 0) { $sql .= ' AND a.category_id = :cat'; $params[':cat'] = $categoryId; }
        $sql .= ' ORDER BY a.created_at DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAllAdmin(string $status = '', int $categoryId = 0): int
    {
        $sql    = 'SELECT COUNT(*) FROM articles WHERE 1=1';
        $params = [];
        if ($status !== '') { $sql .= ' AND status = :status'; $params[':status'] = $status; }
        if ($categoryId > 0) { $sql .= ' AND category_id = :cat'; $params[':cat'] = $categoryId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, c.name AS category_name, u.name AS author_name
             FROM   articles a
             JOIN   categories c ON c.id = a.category_id
             JOIN   users u      ON u.id = a.author_id
             WHERE  a.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO articles (category_id, author_id, title, slug, excerpt, body, image, status)
             VALUES (:cat, :author, :title, :slug, :excerpt, :body, :image, :status)'
        );
        $stmt->execute([
            ':cat'     => $data['category_id'],
            ':author'  => $data['author_id'],
            ':title'   => $data['title'],
            ':slug'    => $data['slug'],
            ':excerpt' => $data['excerpt'],
            ':body'    => $data['body'],
            ':image'   => $data['image'] ?: null,
            ':status'  => $data['status'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->db->prepare(
            'UPDATE articles
             SET category_id = :cat, title = :title, slug = :slug,
                 excerpt = :excerpt, body = :body, image = :image,
                 status = :status, updated_at = NOW()
             WHERE id = :id'
        )->execute([
            ':cat'     => $data['category_id'],
            ':title'   => $data['title'],
            ':slug'    => $data['slug'],
            ':excerpt' => $data['excerpt'],
            ':body'    => $data['body'],
            ':image'   => $data['image'] ?: null,
            ':status'  => $data['status'],
            ':id'      => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM article_tag WHERE article_id = :id')->execute([':id' => $id]);
        $this->db->prepare('DELETE FROM articles WHERE id = :id')->execute([':id' => $id]);
    }

    public function setTags(int $articleId, array $tagIds): void
    {
        $this->db->prepare('DELETE FROM article_tag WHERE article_id = :id')->execute([':id' => $articleId]);
        $stmt = $this->db->prepare('INSERT IGNORE INTO article_tag (article_id, tag_id) VALUES (:aid, :tid)');
        foreach ($tagIds as $tagId) {
            $stmt->execute([':aid' => $articleId, ':tid' => $tagId]);
        }
    }
}
