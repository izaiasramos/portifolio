<?php

declare(strict_types=1);

namespace Portfolio\Cms;

use InvalidArgumentException;
use PDO;
use RuntimeException;

final class PostRepository
{
    public function all(?string $status = null): array
    {
        $sql = 'SELECT * FROM cms_posts';
        $params = [];
        if ($status !== null) {
            $sql .= ' WHERE status = :status';
            $params['status'] = $status;
        }
        $sql .= ' ORDER BY COALESCE(published_at, created_at) DESC, id DESC';
        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function published(): array
    {
        return $this->all('published');
    }

    public function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM cms_posts WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $post = $statement->fetch();
        return is_array($post) ? $post : null;
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM cms_posts WHERE slug = :slug LIMIT 1');
        $statement->execute(['slug' => $slug]);
        $post = $statement->fetch();
        return is_array($post) ? $post : null;
    }

    public function save(array $data, ?int $id, int $userId): int
    {
        if ($id !== null && $id < 1) {
            throw new InvalidArgumentException('ID de post inválido.');
        }

        return Database::transaction(function (PDO $pdo) use ($data, $id, $userId): int {
            $existing = $id !== null ? $this->find($id) : null;
            if ($id !== null && $existing === null) {
                throw new RuntimeException('Post não encontrado.');
            }

            if ($existing !== null) {
                $revision = $pdo->prepare('INSERT INTO cms_revisions (post_id, user_id, action, snapshot_json) VALUES (:post_id, :user_id, :action, :snapshot)');
                $revision->execute([
                    'post_id' => $id,
                    'user_id' => $userId,
                    'action' => 'save',
                    'snapshot' => json_encode($existing, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                ]);
            }

            $columns = [
                'slug', 'status', 'title', 'seo_title', 'meta_description', 'hero_summary', 'category_label',
                'index_summary', 'content_html', 'reading_minutes', 'author_name', 'og_title', 'og_description',
                'og_image', 'twitter_title', 'twitter_description', 'twitter_image', 'wa_intent_nav', 'wa_intent_cta',
                'cta_title', 'cta_body', 'cta_secondary_href', 'cta_secondary_label', 'lead_magnet_enabled',
                'lead_magnet_type', 'lead_magnet_icon', 'lead_magnet_title', 'lead_magnet_description',
                'lead_magnet_button_label', 'related_json', 'faq_json', 'noindex', 'published_at', 'modified_at',
            ];
            $params = [];
            foreach ($columns as $column) {
                $params[$column] = $data[$column] ?? null;
            }
            $params['updated_by'] = $userId;

            if ($existing === null) {
                $params['created_by'] = $userId;
                $names = array_merge($columns, ['created_by', 'updated_by']);
                $sql = 'INSERT INTO cms_posts (' . implode(', ', $names) . ') VALUES (:' . implode(', :', $names) . ')';
                $pdo->prepare($sql)->execute($params);
                $id = (int) $pdo->lastInsertId();
            } else {
                $sets = array_map(static fn (string $column): string => $column . ' = :' . $column, $columns);
                $sets[] = 'updated_by = :updated_by';
                $params['id'] = $id;
                $pdo->prepare('UPDATE cms_posts SET ' . implode(', ', $sets) . ' WHERE id = :id')->execute($params);
            }

            Audit::record('post_saved', $id, ['status' => $data['status']]);
            return (int) $id;
        });
    }

    public function updateGeneratedHash(int $id, string $hash): void
    {
        $statement = Database::connection()->prepare('UPDATE cms_posts SET generated_hash = :hash WHERE id = :id');
        $statement->execute(['hash' => $hash, 'id' => $id]);
    }
}
