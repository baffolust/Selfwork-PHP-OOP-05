<!-- 
Selfwork PHP OOP 5
Crea un file chiamato class.php e crea una classe astratta di tipo Categoria , con i relativi figli (ovvero che estendono Category) seguendo questa struttura:
Category
-- Attualita'
-- Sport
-- Gossip
-- Storia

Tutte le classi dovranno avere un metodo astratto chiamato: getMyCategory() che mostri a schermo il valore relativo. -->

<?php

abstract class Category{
    public abstract function getMyCategory();
}

class Attualita extends Category{
    public function getMyCategory(){
        echo "Attualità";
    }
}

class Sport extends Category{
    public function getMyCategory(){
        echo "Sport";
    }
}

class Gossip extends Category{
    public function getMyCategory(){
        echo "Gossip";
    }
}

class Storia extends Category{
    public function getMyCategory(){
        echo "Storia";
    }
}

