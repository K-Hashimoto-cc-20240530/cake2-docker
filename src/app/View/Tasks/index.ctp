<h2>タスク一覧</h2>
<table>
    <tr>
        <th>ID</th>
        <th>タイトル</th>
        <th>作成日</th>
    </tr>
    <?php foreach ($tasks as $task): ?>
    <tr>
        <td><?php echo h($task['Task']['id']); ?></td>
        <td><?php echo h($task['Task']['title']); ?></td>
        <td><?php echo h($task['Task']['created']); ?></td>
    </tr>
    <?php endforeach; ?>
    <?php unset($task); ?>
</table>
