<?php

namespace App\Controller;

use FW\Controller\Action;
use App\DAO\AlunosDAO;
use App\Model\AlunosModel;


class AlunosController extends Action{


     public function cadastro(){
        $title = "alunos";
        $title_pagina = "Alunos";

        

        $this->getView()->title = $title;
        $this->getView()->title_pagina = $title_pagina;

        $this->render('../dashboard/cadastro_Aluno', '');
    }

    public function cadastrar(){
        //exibir os valores da variavel
        $nome = $_POST['name'];

        $senha = $_POST['senha'];

        $data_cadastro = date('Y-m-d H:i:s');

        $alunosModel = new AlunosModel();
        $alunosModel->__set("nome", $nome);
        $alunosModel->__set("senha", hash("sha256", $senha));
        $alunosModel->__set("data_cadastro", $data_cadastro);

        $alunosDAO = new AlunosDAO();
        $alunosDAO->inserir($alunosModel);

        // var_dump(md5($senha));
        // var_dump($senha);
        // var_dump(hash("sha256", $senha));
        // var_dump($msn);

        var_dump($alunosModel->__get("nome"));
        var_dump($alunosModel->__get("senha"));
        var_dump($alunosModel->__get("data_cadastro"));
        die();

        //exibir na tela
        echo "funcionou";
        

    }


    public function index(){
        $title = "alunos";
        $title_pagina = "Alunos";

        

        $this->getView()->title = $title;
        $this->getView()->title_pagina = $title_pagina;

        $this->render('index', 'dashboard');
    }
    
     public function contato(){
        $title = "alunos";
        $title_pagina = "Alunos";

        

        $this->getView()->title = $title;
        $this->getView()->title_pagina = $title_pagina;

        $this->render('../contato/index', 'site');
    }
    
    

    public function validaAutenticacao() {

        
    }
}
