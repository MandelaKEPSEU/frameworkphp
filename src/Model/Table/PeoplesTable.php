<?php

namespace App\Model\Table;

use Cake\ORM\Table;

class PeoplesTable extends Table {

    public function initialize(array $c) : void {
        parent::initialize($c);

        $this->setTable('peoples');
        $this->setPrimaryKey('id');

        //on lui demande de gérer created et modified
        $this->addBehavior('Timestamp');
    } 
}