<?php
App::uses('AppModel', 'Model');

/**
 * Task Model
 */
class Task extends AppModel {
    // バリデーションルールの定義
    public $validate = array(
        'title' => array(
            'rule' => 'notBlank',
            'message' => 'タイトルを入力してください'
        )
    );
}