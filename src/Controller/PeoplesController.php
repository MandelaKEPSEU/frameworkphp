<?php

namespace App\Controller;

class PeoplesController extends AppController{
    public function index(){

        $people = $this->Peoples->find();
        $this->set(compact('people'));

        }


    public function add()
    {
        $people = $this->Peoples->newEmptyEntity();

        if ($this->request->is('post')) {
            $people = $this->Peoples->patchEntity(
                $people,
                $this->request->getData()
            );

            if ($this->Peoples->save($people)) {
                $this->Flash->success('Personnes enregistrée!');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('Impossible d\'enregistrer la personne');
        }

        $this->set(compact('people'));
    }
}