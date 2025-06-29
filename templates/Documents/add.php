<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Document $document
 */
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add New Document</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input[type="text"], textarea, select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 14px;
            box-sizing: border-box;
        }
        textarea { height: 80px; resize: vertical; }
        .form-row { display: flex; gap: 20px; }
        .form-row .form-group { flex: 1; }
        .btn { 
            display: inline-block; 
            padding: 12px 24px; 
            background: #007bff; 
            color: white; 
            text-decoration: none; 
            border-radius: 4px; 
            border: none;
            cursor: pointer;
            font-size: 14px;
            margin-right: 10px;
        }
        .btn:hover { background: #0056b3; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #545b62; }
        .actions { text-align: center; margin-top: 30px; }
        .back-link { color: #333; text-decoration: underline; margin-bottom: 20px; display: inline-block; }
        .back-link:hover { color: #000; }
        .section { background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .section h3 { margin-top: 0; color: #495057; }
    </style>
</head>
<body>
    <div class="container">
        <a href="<?= $this->Url->build('/') ?>" class="back-link">← Back to Home</a>
        
        <div class="header">
            <h1>Add New Document</h1>
            <p>Create a new JSON document in your database</p>
        </div>

        <?= $this->Form->create(null, ['novalidate' => true]) ?>
        
        <div class="section">
            <h3>Basic Information</h3>
            <div class="form-group">
                <label for="name">Document Name</label>
                <?= $this->Form->control('name', [
                    'type' => 'text',
                    'placeholder' => 'e.g., My Important Document',
                    'required' => true,
                    'label' => false
                ]) ?>
            </div>
            
            <div class="form-group">
                <label for="title">Title</label>
                <?= $this->Form->control('title', [
                    'type' => 'text',
                    'placeholder' => 'e.g., Complete Guide to Web Development',
                    'required' => true,
                    'label' => false
                ]) ?>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <?= $this->Form->control('description', [
                    'type' => 'textarea',
                    'placeholder' => 'Describe what this document is about...',
                    'required' => true,
                    'label' => false
                ]) ?>
            </div>
        </div>

        <div class="section">
            <h3>Metadata</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="author">Author</label>
                    <?= $this->Form->control('author', [
                        'type' => 'text',
                        'placeholder' => 'e.g., John Smith',
                        'required' => true,
                        'label' => false
                    ]) ?>
                </div>
                
                <div class="form-group">
                    <label for="category">Category</label>
                    <?= $this->Form->control('category', [
                        'type' => 'select',
                        'options' => [
                            'technology' => 'Technology',
                            'business' => 'Business',
                            'education' => 'Education',
                            'personal' => 'Personal',
                            'other' => 'Other'
                        ],
                        'empty' => 'Select a category',
                        'required' => true,
                        'label' => false
                    ]) ?>
                </div>
                
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <?= $this->Form->control('priority', [
                        'type' => 'select',
                        'options' => [
                            1 => '1 - Low',
                            2 => '2 - Medium', 
                            3 => '3 - High'
                        ],
                        'empty' => 'Select priority',
                        'required' => true,
                        'label' => false
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="section">
            <h3>Tags</h3>
            <div class="form-group">
                <label for="tags">Tags (comma-separated)</label>
                <?= $this->Form->control('tags', [
                    'type' => 'text',
                    'placeholder' => 'e.g., php, programming, web-development, tutorial',
                    'label' => false
                ]) ?>
                <small style="color: #666;">Separate multiple tags with commas</small>
            </div>
        </div>

        <div class="actions">
            <?= $this->Form->button('Save Document', ['type' => 'submit', 'class' => 'btn']) ?>
            <a href="<?= $this->Url->build('/') ?>" class="btn btn-secondary">Cancel</a>
        </div>

        <?= $this->Form->end() ?>
    </div>
</body>
</html>
