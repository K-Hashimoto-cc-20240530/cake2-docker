<?php
App::uses('AppController', 'Controller');

class TasksController extends AppController {
    // 使用するレイアウトファイルを指定 (app/View/Layouts/my_layout.ctp)
    public $layout = 'my_layout';

    // index アクション: タスク一覧を表示
    public function index() {
        // モデルから全データを取得
        $tasks = $this->Task->find('all');
        
        // ビューにデータを渡す
        $this->set('tasks', $tasks);
    }

    // view アクション: 特定のタスク詳細を表示
    public function view($id = null) {
        if (!$this->Task->exists($id)) {
            throw new NotFoundException(__('タスクが見つかりません'));
        }
        $this->set('task', $this->Task->findById($id));
    }

    // add アクション: 新規登録
    public function add() {
        if ($this->request->is('post')) {
            $this->Task->create();
            if ($this->Task->save($this->request->data)) {
                $this->Flash->success(__('タスクを保存しました。'));
                return $this->redirect(array('action' => 'index'));
            }
            $this->Flash->error(__('保存に失敗しました。'));
        }
    }

    // edit アクション: 編集
    public function edit($id = null) {
        if (!$this->Task->exists($id)) {
            throw new NotFoundException(__('タスクが見つかりません'));
        }

        if ($this->request->is(array('post', 'put'))) {
            if ($this->Task->save($this->request->data)) {
                $this->Flash->success(__('タスクを更新しました。'));
                return $this->redirect(array('action' => 'index'));
            }
            $this->Flash->error(__('更新に失敗しました。'));
        } else {
            // 初期表示用データの取得
            $this->request->data = $this->Task->findById($id);
        }
    }

    // delete アクション: 削除
    public function delete($id = null) {
        // GETでのアクセスを禁止し、POSTまたはDELETEのみ受け付ける
        $this->request->allowMethod('post', 'delete');

        if (!$this->Task->exists($id)) {
            throw new NotFoundException(__('タスクが見つかりません'));
        }

        if ($this->Task->delete($id)) {
            $this->Flash->success(__('タスクを削除しました。'));
        } else {
            $this->Flash->error(__('削除に失敗しました。'));
        }

        return $this->redirect(array('action' => 'index'));
    }
}