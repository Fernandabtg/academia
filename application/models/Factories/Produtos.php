<?php

namespace Factories;

use Doctrine\Common\Collections\ArrayCollection;

class Produtos extends Base
{
    public function __construct($id = null)
    {
        parent::__construct($id);

        if ($id !== null) {
            $name       = $this->CI->input->post('name');
            $valor      = $this->CI->input->post('valor');
            $descricao  = $this->CI->input->post('descricao');
            $estoque    = $this->CI->input->post('estoque');

            if ($name !== null) {
                $this->object->setName($name);
            }

            if ($descricao !== null) {
                $this->object->setDescricao($descricao);
            }

            if ($valor !== null) {
                $this->object->setPreco($valor);
            }

            if ($estoque !== null) {
                $this->object->setEstoque($estoque);
            }

            $newImage = $this->uploadImage("picture", "getPicture");
            if ($newImage !== null) {
                $this->object->setPicture($newImage);
            }
		
		
        }

        $name       = $this->CI->input->post('name') or $this->throwAException('Nome Inválido', 101);
        $valor      = $this->CI->input->post('valor');
        $descricao  = $this->CI->input->post('descricao');
        $estoque    = $this->CI->input->post('estoque');

        $this->object->setName($name)
                     ->setPicture($this->uploadImage("picture", "getPicture"))
                     ->setDescricao($descricao)
                     ->setPreco($valor)
                     ->setEstoque($estoque)
                     ->setStatus(\Entities\Base::ACTIVED);

	
    }

}
