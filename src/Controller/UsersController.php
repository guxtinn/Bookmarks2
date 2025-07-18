<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class UsersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // $this->loadComponent('RequestHandler'); // REMOVIDO, pois não existe mais no CakePHP 5
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Flash');
    }

    /**
     * Permite acesso a login e cadastro sem estar logado
     */
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'add']);
    }

    /**
     * Login de usuário
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();

        if ($result->isValid()) {
            return $this->redirect($this->request->getQuery('redirect', ['controller' => 'Bookmarks', 'action' => 'index']));
        }

        if ($this->request->is('post')) {
            $this->Flash->error('Email ou senha incorretos.');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        $result = $this->Authentication->getResult();
        if ($result->isValid()) {
            $this->Authentication->logout();
            return $this->redirect(['action' => 'login']);
        }
    }

    /**
     * Cadastro de novo usuário
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());

            if ($this->Users->save($user)) {
                $this->Flash->success(__('Usuário registrado com sucesso!'));

                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error(__('Erro ao registrar o usuário.'));
        }
        $this->set(compact('user'));
    }

    public function index()
    {
        $users = $this->Users->find('all');
        $this->set(compact('users'));
    }
}
