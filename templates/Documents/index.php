<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Document> $documents
 */
$this->disableAutoLayout();
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Documents</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; }
        .back-link { color: #333; text-decoration: underline; margin-bottom: 20px; display: inline-block; }
        .back-link:hover { color: #000; }
        .document-card { 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            padding: 20px; 
            margin: 20px 0; 
            background: #f9f9f9; 
        }
        .document-title { color: #333; margin: 0 0 10px 0; }
        .document-meta { color: #666; font-size: 14px; }
        .tags { margin-top: 10px; }
        .tag { 
            background: #007bff; 
            color: white; 
            padding: 4px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
            margin-right: 5px; 
        }
        .actions { text-align: center; margin-bottom: 30px; }
        .btn { 
            display: inline-block; 
            padding: 5px 10px; 
            background: none !important; 
            color: #333 !important; 
            text-decoration: underline; 
            border-radius: 0; 
            margin: 0 15px; 
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            font-weight: normal;
        }
        .btn:hover { 
            background: none !important; 
            color: #000 !important;
            text-decoration: underline;
            outline: none !important;
            box-shadow: none !important;
        }
        .btn:focus, .btn:active {
            background: none !important;
            color: #000 !important;
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
            text-decoration: underline;
        }
        .btn-success { 
            background: none !important; 
            color: #333 !important; 
        }
        .btn-success:hover { 
            background: none !important; 
            color: #000 !important; 
        }
        .stats { background: #e9ecef; padding: 15px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .no-documents { text-align: center; color: #666; padding: 40px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="<?= $this->Url->build('/') ?>" class="back-link">← Back to Home</a>
        
        <div class="header">
            <h1>All Documents</h1>
            <p>Complete list of documents in your database</p>
        </div>

        <div class="stats">
            <strong>Total Documents: <?= count($documents) ?></strong>
        </div>

        <div class="actions">
            <?= $this->Html->link('Add New Document', ['action' => 'add'], ['class' => 'btn btn-success']) ?>
            <?= $this->Html->link('Demo MongoDB Features', ['action' => 'demo'], ['class' => 'btn']) ?>
        </div>
        
        <?php if (!empty($documents)): ?>
            <?php foreach ($documents as $document): ?>
                <?php 
                $data = json_decode($document->data, true);
                $tags = $document->tags ? json_decode($document->tags, true) : [];
                ?>
                <div class="document-card">
                    <h3 class="document-title"><?= h($document->name) ?></h3>
                    <p><strong>Title:</strong> <?= h($data['title'] ?? 'No title') ?></p>
                    <p><strong>Description:</strong> <?= h($data['description'] ?? 'No description') ?></p>
                    <div class="document-meta">
                        <p><strong>Author:</strong> <?= h($data['metadata']['author'] ?? 'Unknown') ?></p>
                        <p><strong>Category:</strong> <?= h($data['metadata']['category'] ?? 'Uncategorized') ?></p>
                        <p><strong>Priority:</strong> <?= h($data['metadata']['priority'] ?? 1) ?></p>
                        <p><strong>Created:</strong> <?= $document->created->format('Y-m-d H:i:s') ?></p>
                        <p><strong>Modified:</strong> <?= $document->modified->format('Y-m-d H:i:s') ?></p>
                    </div>
                    <?php if (!empty($tags)): ?>
                        <div class="tags">
                            <strong>Tags:</strong>
                            <?php foreach ($tags as $tag): ?>
                                <span class="tag"><?= h($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-documents">
                <h3>No documents found</h3>
                <p>Start by creating your first document!</p>
                <?= $this->Html->link('Add Your First Document', ['action' => 'add'], ['class' => 'btn btn-success']) ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
