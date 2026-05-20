<!DOCTYPE html>
<html>
<head>
    <?php echo $this->Html->charset(); ?>
    <title>
        <?php echo $this->fetch('title'); ?> | Todo App
    </title>
    <?php
        echo $this->Html->meta('icon');
        echo $this->fetch('meta');
        echo $this->fetch('css');
        echo $this->fetch('script');
    ?>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #f0f2f5; color: #333; margin: 0; padding: 40px; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        header { border-bottom: 2px solid #eef0f2; margin-bottom: 30px; padding-bottom: 10px; }
        h1 { margin: 0; color: #1a73e8; font-size: 24px; }
        
        /* フラッシュメッセージ（通知）のスタイル */
        .message { padding: 15px; margin-bottom: 20px; border-radius: 8px; color: #fff; font-weight: bold; }
        .success { background-color: #34a853; }
        .error { background-color: #ea4335; }
        
        /* テーブルやリンクの基本スタイル */
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        a { color: #1a73e8; text-decoration: none; }
        a:hover { text-decoration: underline; }
        
        /* ボタンのようなリンクスタイル */
        .btn-add { display: inline-block; background: #1a73e8; color: #fff; padding: 8px 16px; border-radius: 6px; margin-bottom: 20px; }
        .btn-add:hover { background: #1765d1; text-decoration: none; }
    </style>
</head>
<body class="<?php echo h($this->params['controller'] . '-' . $this->params['action']); ?>">
    <div class="container">
        <header>
            <h1><?php echo $this->Html->link('My Todo App', array('action' => 'index')); ?></h1>
        </header>
        <main>
            <?php echo $this->Flash->render(); ?>
            <?php echo $this->fetch('content'); ?>
        </main>
        <footer style="margin-top: 40px; font-size: 12px; color: #888; text-align: center;">
            &copy; <?php echo date('Y'); ?> CakePHP Todo Tutorial
        </footer>
    </div>
</body>
</html>