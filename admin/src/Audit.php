<?php

declare(strict_types=1);

namespace Portfolio\Cms;

final class Audit
{
    public static function record(string $event, ?int $postId, array $context = []): void
    {
        try {
            $statement = Database::connection()->prepare(
                'INSERT INTO cms_audit_log (user_id, event, post_id, context_json) VALUES (:user_id, :event, :post_id, :context_json)'
            );
            $statement->execute([
                'user_id' => Auth::id(),
                'event' => $event,
                'post_id' => $postId,
                'context_json' => $context === [] ? null : json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            ]);
        } catch (\Throwable) {
            // Auditoria não pode derrubar logout nem a resposta principal.
        }
    }
}
