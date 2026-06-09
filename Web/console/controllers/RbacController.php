<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;

class RbacController extends Controller{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // Limpar todos os papéis e permissões para resetar o RBAC
        $auth->removeAll();

        // ==== Definir Permissões ====

        // Artista
        $criarArtista = $auth->createPermission('criarArtista');
        $criarArtista->description = 'Criar um artista';
        $auth->add($criarArtista);

        $updateArtista = $auth->createPermission('updateArtista');
        $updateArtista->description = 'Dar update a um artista';
        $auth->add($updateArtista);

        $eliminarArtista = $auth->createPermission('eliminarArtista');
        $eliminarArtista->description = 'Eliminar um artista';
        $auth->add($eliminarArtista);


        //Compra
        $criarCompra = $auth->createPermission('criarCompra');
        $criarCompra->description = 'Criar uma compra';
        $auth->add($criarCompra);

        $updateCompra = $auth->createPermission('updateCompra');
        $updateCompra->description = 'Dar update a uma compra';
        $auth->add($updateCompra);

        $elimnarCompra = $auth->createPermission('elimnarCompra');
        $elimnarCompra->description = 'Eliminar uma compra';
        $auth->add($elimnarCompra);

        $alterarPrecoPost = $auth->createPermission('alterarPrecoPost');
        $alterarPrecoPost->description = 'Alterar o preço associado a um post';
        $auth->add($alterarPrecoPost);


        //Estatística
        $criarEstatistica = $auth->createPermission('criarEstatistica');
        $criarEstatistica->description = 'Criar uma estatistica';
        $auth->add($criarEstatistica);

        $updateEstatistica = $auth->createPermission('updateEstatistica');
        $updateEstatistica->description = 'Dar update a uma estatistica';
        $auth->add($updateEstatistica);

        $elimnarEstatistica = $auth->createPermission('elimnarEstatistica');
        $elimnarEstatistica->description = 'Eliminar uma estatistica';
        $auth->add($elimnarEstatistica);


        //Faixa
        $criarFaixa = $auth->createPermission('criarFaixa');
        $criarFaixa->description = 'Criar uma faixa';
        $auth->add($criarFaixa);

        $updateFaixa = $auth->createPermission('updateFaixa');
        $updateFaixa->description = 'Dar update a uma faixa';
        $auth->add($updateFaixa);

        $eliminarFaixa = $auth->createPermission('eliminarFaixa');
        $eliminarFaixa->description = 'Eliminar uma faixa';
        $auth->add($eliminarFaixa);

        $ouvirFaixa = $auth->createPermission('ouvirFaixa');
        $ouvirFaixa->description = 'Ouvir faixa de artistas';
        $auth->add($ouvirFaixa);

        $comprarFaixa = $auth->createPermission('comprarFaixa');
        $comprarFaixa->description = 'Comprar uma faixa de um artista';
        $auth->add($comprarFaixa);


        //Fatura
        $criarFatura = $auth->createPermission('criarFatura');
        $criarFatura->description = 'Criar uma fatura';
        $auth->add($criarFatura);

        $updateFatura = $auth->createPermission('updateFatura');
        $updateFatura->description = 'Dar update a uma fatura';
        $auth->add($updateFatura);

        $eliminarFatura = $auth->createPermission('eliminarFatura');
        $eliminarFatura->description = 'Eliminar uma fatura';
        $auth->add($eliminarFatura);


        //Ouvinte
        $criarOuvinte = $auth->createPermission('criarOuvinte');
        $criarOuvinte->description = 'Criar um ouvinte';
        $auth->add($criarOuvinte);

        $updateOuvinte = $auth->createPermission('updateOuvinte');
        $updateOuvinte->description = 'Dar update a um ouvinte';
        $auth->add($updateOuvinte);

        $eliminarOuvinte = $auth->createPermission('eliminarOuvinte');
        $eliminarOuvinte->description = 'Eliminar um ouvinte';
        $auth->add($eliminarOuvinte);


        //Playlist
        $criarPlaylist = $auth->createPermission('criarPlaylist');
        $criarPlaylist->description = 'Criar uma playlist';
        $auth->add($criarPlaylist);

        $updatePlaylist = $auth->createPermission('updatePlaylist');
        $updatePlaylist->description = 'Dar update a uma playlist';
        $auth->add($updatePlaylist);

        $eliminarPlaylist = $auth->createPermission('eliminarPlaylist');
        $eliminarPlaylist->description = 'Eliminar uma playlist';
        $auth->add($eliminarPlaylist);

        $adicionarPlaylist = $auth->createPermission('adicionarPlaylist');
        $adicionarPlaylist->description = 'Adicionar música a uma playlist';
        $auth->add($adicionarPlaylist);


        //Admin
        $criarAdmin = $auth->createPermission('criarAdmin');
        $criarAdmin->description = 'Criar uma admin';
        $auth->add($criarAdmin);

        $updateAdmin = $auth->createPermission('updateAdmin');
        $updateAdmin->description = 'Dar update a uma admin';
        $auth->add($updateAdmin);

        $eliminarAdmin = $auth->createPermission('eliminarAdmin');
        $eliminarAdmin->description = 'Eliminar um admin';
        $auth->add($eliminarAdmin);

        $acederBackend = $auth->createPermission('acederBackend');
        $acederBackend->description = 'Aceder ao backend';
        $auth->add($acederBackend);

        $acederFrontend = $auth->createPermission('acederFrontend');
        $acederFrontend->description = 'Aceder ao frontend';
        $auth->add($acederFrontend);


        //Acessos
        $acessoNotificacoes = $auth->createPermission('acessoNotificacoes');
        $acessoNotificacoes->description = 'Acessar notificações';
        $auth->add($acessoNotificacoes);

        $acessoPerfil = $auth->createPermission('acessoPerfil');
        $acessoPerfil->description = 'Acessar ao perfil';
        $auth->add($acessoPerfil);

        $acessoCompra = $auth->createPermission('acessoCompra');
        $acessoCompra->description = 'Acessar a uma compra';
        $auth->add($acessoCompra);

        $acessoEstatistica = $auth->createPermission('acessoEstatistica');
        $acessoEstatistica->description = 'Acessar as estattisticas';
        $auth->add($acessoEstatistica);

        $acessoCarrinho = $auth->createPermission('acessoCarrinho');
        $acessoCarrinho->description = 'Acessar ao carrinho de compra';
        $auth->add($acessoCarrinho);

        $acessoFatura = $auth->createPermission('acessoFatura');
        $acessoFatura->description = 'Acessar as faturas';
        $auth->add($acessoFatura);

        $acessoPlaylist = $auth->createPermission('acessoPlaylist');
        $acessoPlaylist->description = 'Acessar as playlists';
        $auth->add($acessoPlaylist);

        $acessoHistorico = $auth->createPermission('acessoHistorico');
        $acessoHistorico->description = 'Acessar ao historio de compras, faturas, e faixa';
        $auth->add($acessoHistorico);


        // ==== Definir Papéis ====

        // Ouvinte
        $ouvinte = $auth->createRole('ouvinte');
        $auth->add($ouvinte);

        $auth->addChild($ouvinte, $criarCompra);
        $auth->addChild($ouvinte, $acederFrontend);
        $auth->addChild($ouvinte, $updateCompra);
        $auth->addChild($ouvinte, $elimnarCompra);
        $auth->addChild($ouvinte, $updateOuvinte);
        $auth->addChild($ouvinte, $criarFatura);
        $auth->addChild($ouvinte, $updateFatura);
        $auth->addChild($ouvinte, $eliminarFatura);
        $auth->addChild($ouvinte, $ouvirFaixa);
        $auth->addChild($ouvinte, $comprarFaixa);
        $auth->addChild($ouvinte, $criarPlaylist);
        $auth->addChild($ouvinte, $updatePlaylist);
        $auth->addChild($ouvinte, $eliminarPlaylist);
        $auth->addChild($ouvinte, $adicionarPlaylist);
        $auth->addChild($ouvinte, $acessoCarrinho);
        $auth->addChild($ouvinte, $acessoFatura);
        $auth->addChild($ouvinte, $acessoCompra);
        $auth->addChild($ouvinte, $acessoPerfil);
        $auth->addChild($ouvinte, $acessoNotificacoes);
        $auth->addChild($ouvinte, $acessoHistorico);
        $auth->addChild($ouvinte, $acessoPlaylist);


        // Artista
        $artista = $auth->createRole('artista');
        $auth->add($artista);

        // Herda permissões do Ouvinte
        $auth->addChild($artista, $ouvinte);

        // Permissões exclusivas do Artista
        $auth->addChild($artista, $criarFaixa);
        $auth->addChild($artista, $updateArtista);
        $auth->addChild($artista, $updateFaixa);
        $auth->addChild($artista, $eliminarFaixa);
        $auth->addChild($artista, $alterarPrecoPost);
        $auth->addChild($artista, $acessoEstatistica);
        $auth->addChild($artista, $criarEstatistica);
        $auth->addChild($artista, $updateEstatistica);
        $auth->addChild($artista, $elimnarEstatistica);


        // Admin
        $admin = $auth->createRole('admin');
        $auth->add($admin);

        // Admin herda permissões do Artista
        // $auth->addChild($admin, $artista);

        // Permissões exclusivas do Admin
        $auth->addChild($admin, $acederBackend);
        $auth->addChild($admin, $criarArtista);
        $auth->addChild($admin, $eliminarArtista);
        $auth->addChild($admin, $criarOuvinte);
        $auth->addChild($admin, $eliminarOuvinte);
        $auth->addChild($admin, $criarAdmin);
        $auth->addChild($admin, $updateAdmin);
        $auth->addChild($admin, $eliminarAdmin);


        // ==== Atribuir Papéis a Utilizadores ====

        // Substituir pelos IDs reais dos utilizadores no banco de dados
        $auth->assign($admin, 1);   // Admin (ID 1)
        $auth->assign($artista, 2); // Artista (ID 2)
        $auth->assign($ouvinte, 3); // Ouvinte (ID 3)

        echo "RBAC configurado com sucesso.\n";
    }
}
