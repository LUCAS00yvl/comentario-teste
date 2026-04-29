<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentários de post</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page-container">
        <h1>Painel Usuário</h1>
        <p>Grative, unindo intenção e necessidade, gerando impacto e valor real.</p>

        <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <h2><?php echo htmlspecialchars($post['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>
                <p><?php echo htmlspecialchars($post['body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
                <div class="actions">
                    <span>Post ID: <?php echo $post['id']; ?></span>
                    <button type="button" class="button" data-post-id="<?php echo $post['id']; ?>" data-post-title="<?php echo htmlspecialchars($post['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">Comentar</button>
                </div>
                <?php $postComments = $_SESSION['comments'][$post['id']] ?? []; ?>
                <?php if (count($postComments) > 0): ?>
                    <div class="comments">
                        <strong>Comentários (<?php echo count($postComments); ?>)</strong>
                        <?php foreach ($postComments as $comment): ?>
                            <div class="comment-item"><?php echo $comment; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="commentModal" class="modal-overlay" aria-hidden="true">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="modal-header">
                <h3 id="modalTitle">Adicionar comentário</h3>
            </div>
            <form class="modal-body" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="post_id" id="modalPostId" value="<?php echo $selectedPostId; ?>">
                <label for="commentText">Seu comentário</label>
                <textarea id="commentText" name="comment" placeholder="Escreva sua mensagem aqui..."></textarea>
                <div class="modal-actions">
                    <button type="button" class="button secondary" id="closeModal">Fechar</button>
                    <button type="submit" class="button">Enviar comentário</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/app.js" defer></script>
</body>
</html>
