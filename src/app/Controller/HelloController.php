<?php
App::uses('AppController', 'Controller');
/**
 * Tasks Controller
 */
class HelloController extends AppController {

/**
 * Scaffold
 *
 * @var mixed
 */
	public $scaffold;

	public function index() {
        // ここで画面（View）に渡すデータをセットできます
        $this->set('title_for_layout', '初めてのCakePHP2');
    }

}
