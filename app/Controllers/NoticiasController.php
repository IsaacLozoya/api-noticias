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
        $noticias = $this->modeloNoticias->orderBy('id_noticia','desc')->findall();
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

    }

    public function delete($id = null){

    }

}
