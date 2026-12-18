<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once 'admin_lib.php';

function chatApiResponse(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (!isset($_SESSION['user']['k_id'])) {
    chatApiResponse(401, ['error' => 'Bitte melde dich erneut an.']);
}

require_once 'db.php';

$userId = (int) $_SESSION['user']['k_id'];
$isAdmin = isAdminUser($_SESSION['user']);

try {
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS chat_conversations (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            kunde_id INT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_chat_kunde (kunde_id),
            KEY idx_chat_updated (updated_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS chat_messages (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            conversation_id BIGINT UNSIGNED NOT NULL,
            sender_k_id INT NOT NULL,
            nachricht TEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_chat_messages (conversation_id, id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $action = $_SERVER['REQUEST_METHOD'] === 'POST'
        ? (string) ($_POST['action'] ?? '')
        : (string) ($_GET['action'] ?? '');

    if ($action === 'conversations' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        if ($isAdmin) {
            $stmt = $pdo->prepare(
                'SELECT c.id, c.kunde_id,
                        COALESCE(NULLIF(TRIM(CONCAT_WS(\' \', k.vorname, k.nachname)), \'\'), k.email) AS name,
                        (SELECT m.nachricht FROM chat_messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS preview,
                        c.updated_at
                 FROM chat_conversations c
                 INNER JOIN kunde k ON k.k_id = c.kunde_id
                 WHERE c.kunde_id <> :user_id
                 ORDER BY c.updated_at DESC, c.id DESC'
            );
            $stmt->execute(['user_id' => $userId]);
        } else {
            $stmt = $pdo->prepare('INSERT IGNORE INTO chat_conversations (kunde_id) VALUES (:user_id)');
            $stmt->execute(['user_id' => $userId]);

            $stmt = $pdo->prepare(
                'SELECT c.id, c.kunde_id, \'Print3d Support\' AS name,
                        (SELECT m.nachricht FROM chat_messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS preview,
                        c.updated_at
                 FROM chat_conversations c
                 WHERE c.kunde_id = :user_id
                 LIMIT 1'
            );
            $stmt->execute(['user_id' => $userId]);
        }

        chatApiResponse(200, $stmt->fetchAll());
    }

    if ($action === 'messages' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $conversationId = filter_input(INPUT_GET, 'conversation_id', FILTER_VALIDATE_INT);
        if (!$conversationId || $conversationId < 1) {
            chatApiResponse(400, ['error' => 'Ungültiger Chat.']);
        }

        $access = $pdo->prepare(
            'SELECT id FROM chat_conversations WHERE id = :id' . ($isAdmin ? '' : ' AND kunde_id = :user_id')
        );
        $params = ['id' => $conversationId];
        if (!$isAdmin) {
            $params['user_id'] = $userId;
        }
        $access->execute($params);
        if ($access->fetch() === false) {
            chatApiResponse(404, ['error' => 'Chat nicht gefunden.']);
        }

        $stmt = $pdo->prepare(
            'SELECT m.id, m.sender_k_id, m.nachricht,
                    CONCAT_WS(\' \', k.vorname, k.nachname) AS sender_name,
                    DATE_FORMAT(m.created_at, \'%H:%i\') AS time_label
             FROM chat_messages m
             INNER JOIN kunde k ON k.k_id = m.sender_k_id
             WHERE m.conversation_id = :conversation_id
             ORDER BY m.id ASC'
        );
        $stmt->execute(['conversation_id' => $conversationId]);
        $messages = $stmt->fetchAll();
        foreach ($messages as &$message) {
            $message['is_own'] = (int) $message['sender_k_id'] === $userId;
        }
        unset($message);

        chatApiResponse(200, $messages);
    }

    if ($action === 'send' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $csrf = (string) ($_POST['csrf'] ?? '');
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $csrf)) {
            chatApiResponse(403, ['error' => 'Sitzung abgelaufen. Bitte lade die Seite neu.']);
        }

        $conversationId = filter_var($_POST['conversation_id'] ?? null, FILTER_VALIDATE_INT);
        $message = trim((string) ($_POST['message'] ?? ''));
        if (!$conversationId || $conversationId < 1 || $message === '' || mb_strlen($message) > 5000) {
            chatApiResponse(400, ['error' => 'Bitte gib eine gültige Nachricht mit maximal 5000 Zeichen ein.']);
        }

        $access = $pdo->prepare(
            'SELECT id FROM chat_conversations WHERE id = :id' . ($isAdmin ? '' : ' AND kunde_id = :user_id')
        );
        $params = ['id' => $conversationId];
        if (!$isAdmin) {
            $params['user_id'] = $userId;
        }
        $access->execute($params);
        if ($access->fetch() === false) {
            chatApiResponse(404, ['error' => 'Chat nicht gefunden.']);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO chat_messages (conversation_id, sender_k_id, nachricht)
             VALUES (:conversation_id, :sender_id, :message)'
        );
        $stmt->execute([
            'conversation_id' => $conversationId,
            'sender_id' => $userId,
            'message' => $message,
        ]);
        $stmt = $pdo->prepare('UPDATE chat_conversations SET updated_at = CURRENT_TIMESTAMP WHERE id = :id');
        $stmt->execute(['id' => $conversationId]);

        chatApiResponse(200, ['success' => true]);
    }

    chatApiResponse(400, ['error' => 'Ungültige Chat-Anfrage.']);
} catch (PDOException $exception) {
    error_log('Chat API database error: ' . $exception->getMessage());
    chatApiResponse(500, ['error' => 'Die Chats konnten gerade nicht geladen werden. Bitte versuche es später erneut.']);
}
