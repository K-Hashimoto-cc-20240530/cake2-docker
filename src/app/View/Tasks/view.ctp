<?php $this->assign('title', 'タスク詳細: ' . $task['Task']['title']); ?>
<h2>タスク詳細</h2>
<p><strong>ID:</strong> <?php echo h($task['Task']['id']); ?></p>
<p><strong>タイトル:</strong> <?php echo h($task['Task']['title']); ?></p>
<p><strong>作成日時:</strong> <?php echo h($task['Task']['created']); ?></p>
<p><strong>更新日時:</strong> <?php echo h($task['Task']['modified']); ?></p>

<?php echo $this->Html->link('一覧に戻る', array('action' => 'index')); ?>