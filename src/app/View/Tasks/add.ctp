<?php $this->assign('title', 'タスクの追加'); ?>
<h2>タスクの追加</h2>
<?php
echo $this->Form->create('Task');
echo $this->Form->input('title', array('label' => 'タスク名'));
echo $this->Form->end('保存');
?>
<?php echo $this->Html->link('一覧に戻る', array('action' => 'index')); ?>
