<?php
/**
 * @var \App\View\AppView $this
 * @var array $highPriorityDocs
 * @var array $techDocs
 * @var array $phpDocs
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Documents'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Add Document'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="documents demo content">
            <h3><?= __('MongoDB-like Functionality Demo') ?></h3>
            
            <p>This demo shows how MySQL JSON columns can provide MongoDB-like functionality in CakePHP.</p>
            
            <div class="query-section">
                <h4>1. High Priority Documents (priority = 3)</h4>
                <p><strong>Query:</strong> <code>find('byJsonField', ['path' => '$.metadata.priority', 'value' => 3])</code></p>
                <?php if (!empty($highPriorityDocs)): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Priority</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($highPriorityDocs as $doc): ?>
                                    <?php $data = json_decode($doc->data, true); ?>
                                    <tr>
                                        <td><?= h($doc->name) ?></td>
                                        <td><?= h($data['title'] ?? '') ?></td>
                                        <td><?= h($data['metadata']['author'] ?? '') ?></td>
                                        <td><?= h($data['metadata']['priority'] ?? '') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No high priority documents found.</p>
                <?php endif; ?>
            </div>

            <div class="query-section">
                <h4>2. Technology Documents (category = 'technology')</h4>
                <p><strong>Query:</strong> <code>find('byJsonField', ['path' => '$.metadata.category', 'value' => 'technology'])</code></p>
                <?php if (!empty($techDocs)): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Tags</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($techDocs as $doc): ?>
                                    <?php 
                                    $data = json_decode($doc->data, true);
                                    $tags = $doc->tags ? json_decode($doc->tags, true) : [];
                                    ?>
                                    <tr>
                                        <td><?= h($doc->name) ?></td>
                                        <td><?= h($data['title'] ?? '') ?></td>
                                        <td><?= h($data['metadata']['category'] ?? '') ?></td>
                                        <td><?= h(implode(', ', $tags)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No technology documents found.</p>
                <?php endif; ?>
            </div>

            <div class="query-section">
                <h4>3. PHP-related Documents (contains 'php' tag)</h4>
                <p><strong>Query:</strong> <code>find('byJsonContains', ['field' => 'tags', 'value' => 'php'])</code></p>
                <?php if (!empty($phpDocs)): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Tags</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($phpDocs as $doc): ?>
                                    <?php 
                                    $data = json_decode($doc->data, true);
                                    $tags = $doc->tags ? json_decode($doc->tags, true) : [];
                                    ?>
                                    <tr>
                                        <td><?= h($doc->name) ?></td>
                                        <td><?= h($data['description'] ?? '') ?></td>
                                        <td><?= h(implode(', ', $tags)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No PHP documents found.</p>
                <?php endif; ?>
            </div>

            <div class="comparison-section">
                <h4>MongoDB vs MySQL JSON Comparison</h4>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Operation</th>
                                <th>MongoDB</th>
                                <th>MySQL JSON</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Find by nested field</td>
                                <td><code>db.documents.find({"metadata.priority": 3})</code></td>
                                <td><code>JSON_EXTRACT(data, '$.metadata.priority') = 3</code></td>
                            </tr>
                            <tr>
                                <td>Find in array</td>
                                <td><code>db.documents.find({tags: "php"})</code></td>
                                <td><code>JSON_CONTAINS(tags, '"php"')</code></td>
                            </tr>
                            <tr>
                                <td>Update nested field</td>
                                <td><code>db.documents.updateOne({}, {$set: {"metadata.priority": 4}})</code></td>
                                <td><code>UPDATE SET data = JSON_SET(data, '$.metadata.priority', 4)</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.query-section {
    margin: 20px 0;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.comparison-section {
    margin: 30px 0;
    padding: 15px;
    background-color: #f8f9fa;
    border-radius: 5px;
}

code {
    background-color: #f4f4f4;
    padding: 2px 4px;
    border-radius: 3px;
}
</style>
