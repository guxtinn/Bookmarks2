<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class BookmarksController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Flash');
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        // proteja ações se quiser (exemplo abaixo deixa index acessível)
        $this->Authentication->addUnauthenticatedActions(['index']);
    }

    public function add()
    {
        $bookmark = $this->Bookmarks->newEmptyEntity();
        if ($this->request->is('post')) {
            $bookmark = $this->Bookmarks->patchEntity($bookmark, $this->request->getData());
            $bookmark->user_id = $this->Authentication->getIdentity()->id; // se usar Auth
            if ($this->Bookmarks->save($bookmark)) {
                $this->Flash->success('Bookmark salvo com sucesso.');
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Erro ao salvar o bookmark.');
        }

        $tags = $this->Bookmarks->Tags->find('list')->toArray();
        $this->set(compact('bookmark', 'tags'));
    }


    public function edit($id = null)
    {
        $bookmark = $this->Bookmarks->get($id, [
            'contain' => ['Tags'],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $bookmark = $this->Bookmarks->patchEntity($bookmark, $this->request->getData());
            if ($this->Bookmarks->save($bookmark)) {
                $this->Flash->success(__('Bookmark atualizado com sucesso.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Erro ao atualizar o bookmark.'));
        }

        $tags = $this->Bookmarks->Tags->find('list')->toArray();
        $this->set(compact('bookmark', 'tags'));
    }

    public function index()
    {
        $bookmarks = $this->Bookmarks->find('all', [
            'contain' => ['Users', 'Tags']
        ]);
        $this->set(compact('bookmarks'));
    }

    public function tags(...$tags)
    {
        $bookmarks = $this->Bookmarks
            ->find('tagged', ['tags' => $tags])
            ->contain(['Users', 'Tags']);
        $this->set(compact('bookmarks', 'tags'));
    }
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $bookmark = $this->Bookmarks->get($id);

        if ($this->Bookmarks->delete($bookmark)) {
            $this->Flash->success(__('Bookmark excluído com sucesso.'));
        } else {
            $this->Flash->error(__('Erro ao excluir o bookmark.'));
        }

        return $this->redirect(['action' => 'index']);
    }

}
