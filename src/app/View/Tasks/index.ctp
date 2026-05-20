<?php $this->assign('title', 'タスク一覧'); ?>
<h2>タスク一覧</h2>
<?php echo $this->Html->link('新規タスク追加', array('action' => 'add')); ?>
<table>
    <tr>
        <th>ID</th>
        <th>タイトル</th>
        <th>作成日</th>
        <th>操作</th>
    </tr>
    <?php foreach ($tasks as $task): ?>
    <tr>
        <td><?php echo h($task['Task']['id']); ?></td>
        <td><?php echo h($task['Task']['title']); ?></td>
        <td><?php echo h($task['Task']['created']); ?></td>
        <td>
            <?php echo $this->Html->link('詳細', array('action' => 'view', $task['Task']['id'])); ?>
            <?php echo $this->Html->link('編集', array('action' => 'edit', $task['Task']['id'])); ?>
            <?php echo $this->Form->postLink(
                '削除',
                array('action' => 'delete', $task['Task']['id']),
                array('confirm' => '本当に削除しますか？')
            ); ?>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php unset($task); ?>
</table>
