<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once 'admin_lib.php';

$isAdmin = isAdminUser($_SESSION['user']);
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style1.css">
    <title>Chat | Print3d</title>
</head>
<body>
  <?php include 'header.php'; ?>

    <main class="chat-page" aria-label="Nachrichten">
        <aside class="chat-sidebar">
            <div class="chat-sidebar-header">
                <h1><?= $isAdmin ? 'Alle Chats' : 'Nachrichten' ?></h1>
                <button class="chat-icon-button" type="button" aria-label="Neue Nachricht"><i class="bi bi-pencil-square" aria-hidden="true"></i></button>
            </div>
            <label class="chat-search" for="chat-search-input">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input id="chat-search-input" type="search" placeholder="Suchen..." autocomplete="off">
            </label>
            <div class="chat-list" id="chat-list" aria-live="polite">
                <p class="chat-empty" id="chat-empty">Chats werden geladen...</p>
            </div>
        </aside>

        <section
            class="chat-main"
            id="chat-main"
            data-is-admin="<?= $isAdmin ? 'true' : 'false' ?>"
            data-csrf="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>"
            hidden
            aria-hidden="true"
        >
            <header class="chat-main-header">
                <div class="chat-main-user">
                    <span class="chat-avatar" id="chat-main-avatar">P3</span>
                    <div><strong id="chat-main-name">Print3d Support</strong><span id="chat-main-status">Nachrichten werden gespeichert</span></div>
                </div>
                <button class="chat-icon-button" type="button" aria-label="Weitere Optionen"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
            </header>
            <p class="chat-error" id="chat-error" role="alert" hidden></p>
            <div class="chat-messages" id="chat-messages" aria-live="polite"></div>
            <form class="chat-composer" id="chat-form">
                <button class="chat-icon-button" type="button" aria-label="Datei anhängen"><i class="bi bi-paperclip" aria-hidden="true"></i></button>
                <input id="chat-input" type="text" placeholder="Nachricht schreiben..." autocomplete="off" maxlength="5000" required>
                <button class="chat-send" type="submit" aria-label="Nachricht senden"><i class="bi bi-send-fill" aria-hidden="true"></i></button>
            </form>
        </section>
    </main>

   <?php include 'footer.php'; ?>
</body>
</html>
