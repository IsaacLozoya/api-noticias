<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class NoticiasController extends BaseController
{
    protected $modeloNoticias;

    public function __construct(){
        helper(['form','url','session']);
        $this->session = \Config\Services::session();
        $this->modeloNoticias = model('ModeloNoticias');
    }
    public function index()
    {
        $noticias = $this->modeloNoticias->orderBy('id_noticia','asc')->findall();
        return view('noticias/index',compact('noticias'));
    }

    public function show($id = null){
        $noticia = $this->modeloNoticias->find($id);
        if($noticia){
            return view('noticias/show',compact('noticia'));
        }else{
            return redirect()->to(site_url('/noticias'));
        }

    }

    public function new(){
        return view('noticias/new');

    }

    public function create(){
        $this->modeloNoticias->save([
            'titulo'=> $this->request->getVar('titulo'),
            'descripcion'=> $this->request->getVar('descripcion'),
            'autor'=> $this->request->getVar('autor'),
            'enlace_imagen'=> $this->request->getVar('enlace_imagen'),
            'enlace_noticia'=> $this->request->getVar('enlace_noticia'),
            'id_categoria'=> $this->request->getVar('id_categoria'),
            'etiquetas'=> $this->request->getVar('etiquetas')
        ]);

        session()->setFlashdata('success','Se agregó una nueva noticia');
        return redirect()->to(site_url('/noticias'));

    }

    public function edit($id = null){
        $noticia = $this->modeloNoticias->find($id);
        if($noticia){
        return view('noticias/edit',compact('noticia'));
        }else{
            session()->setFlashdata('failed','Noticia no encontrada');
            return redirect()->to('/noticias');

        }
    }

    public function update($id = null){
        $this->modeloNoticias->save([
            'id_noticia' => $id,
            'titulo'=> $this->request->getVar('titulo'),
            'descripcion'=> $this->request->getVar('descripcion'),
            'autor'=> $this->request->getVar('autor'),
            'enlace_imagen'=> $this->request->getVar('enlace_imagen'),
            'enlace_noticia'=> $this->request->getVar('enlace_noticia'),
            'id_categoria'=> $this->request->getVar('id_categoria'),
            'etiquetas'=> $this->request->getVar('etiquetas')
        ]);

        session()->setFlashdata('success','Se actualizó la noticia');
        return redirect()->to(site_url('/noticias'));

    }

    public function delete($id = null){
        $this->modeloNoticias->delete($id);
        session()->setFlashdata('success','Noticia Eliminada');
        return redirect()->to(base_url('/noticias'));

    }

}
