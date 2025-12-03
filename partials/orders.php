<?php

$rows = ordered($_SESSION['user_id']);

?>
<h1>Orders for <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></h1>

<table class="table">
    <thead>
        <tr>
            <th>Purchase Date</th>
            <th>Title</th>
            <th>Genre</th>
            <th>Format</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($rows) > 0): ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['purchase_date']) ?></td>
                    <td><?= htmlspecialchars($r['title']) ?></td>
                    <td><?= htmlspecialchars($r['genre']) ?></td>
                    <td><?= htmlspecialchars($r['format']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>