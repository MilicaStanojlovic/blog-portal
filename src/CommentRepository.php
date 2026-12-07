<?php
/**
 * CommentRepository — upiti za komentare.
 */
class CommentRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Vidljivi komentari za jedan članak
    public function getForArticle(int $articleId): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.body, c.created_at, c.user_id,
                    u.name AS author_name
             FROM   comments c
             JOIN   users u ON u.id = c.user_id
             WHERE  c.article_id = :aid AND c.is_hidden = 0
             ORDER BY c.created_at ASC'
        );
        $stmt->execute([':aid' => $articleId]);
        return $stmt->fetchAll();
    }

    public function create(int $articleId, int $userId, string $body): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO comments (article_id, user_id, body) VALUES (:aid, :uid, :body)'
        );
        $stmt->execute([':aid' => $articleId, ':uid' => $userId, ':body' => $body]);
        return (int) $this->db->lastInsertId();
    }

    // Korisnik briše samo svoj komentar
    public function deleteOwn(int $commentId, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM comments WHERE id = :id AND user_id = :uid'
        );
        $stmt->execute([':id' => $commentId, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    // Admin: sakrij komentar
    public function hide(int $commentId): void
    {
        $this->db->prepare('UPDATE comments SET is_hidden = 1 WHERE id = :id')
                 ->execute([':id' => $commentId]);
    }

    // Admin: trajno brisanje
    public function delete(int $commentId): void
    {
        $this->db->prepare('DELETE FROM comments WHERE id = :id')
                 ->execute([':id' => $commentId]);
    }

    // Admin: ponovo prikaži komentar
    public function unhide(int $commentId): void
    {
        $this->db->prepare('UPDATE comments SET is_hidden = 0 WHERE id = :id')
                 ->execute([':id' => $commentId]);
    }

    // Admin: lista svih komentara sa filterom
    public function getAllAdmin(int $page, int $perPage, string $filter = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $sql    = 'SELECT c.id, c.body, c.created_at, c.is_hidden,
                          u.name AS author_name,
                          a.title AS article_title, a.slug AS article_slug
                   FROM   comments c
                   JOIN   users u    ON u.id = c.user_id
                   JOIN   articles a ON a.id = c.article_id';
        if ($filter === 'hidden')  $sql .= ' WHERE c.is_hidden = 1';
        if ($filter === 'visible') $sql .= ' WHERE c.is_hidden = 0';
        $sql .= ' ORDER BY c.created_at DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAdmin(string $filter = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM comments';
        if ($filter === 'hidden')  $sql .= ' WHERE is_hidden = 1';
        if ($filter === 'visible') $sql .= ' WHERE is_hidden = 0';
        return (int)$this->db->query($sql)->fetchColumn();
    }
}
