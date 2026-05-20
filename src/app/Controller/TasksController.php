<?php
App::uses('AppController', 'Controller');

class TasksController extends AppController {
    // index アクション: タスク一覧を表示
    public function index() {
        // モデルから全データを取得
        $tasks = $this->Task->find('all');
        
        // ビューにデータを渡す
        $this->set('tasks', $tasks);
    }
}