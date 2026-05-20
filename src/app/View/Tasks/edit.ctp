<?php $this->assign('title', 'タスクの編集'); ?>
<h2>タスクの編集</h2>
<?php
echo $this->Form->create('Task');
echo $this->Form->input('id', array('type' => 'hidden')); // 編集にはIDが必要
echo $this->Form->input('title', array('label' => 'タスク名'));
echo $this->Form->end('更新');
?>
<?php echo $this->Html->link('一覧に戻る', array('action' => 'index')); ?>
