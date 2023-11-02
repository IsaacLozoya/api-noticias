<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ModeloNoticias;

class ControladorNoticias extends ResourceController
{
    /**
     * Return an array of resource objects, themselves in array format
     *
     * @return mixed
     */
    public function index()
    {
        $modeloNoticias = new ModeloNoticias();
        $datos['noticias'] = $modeloNoticias->findall();
        return $this->respond($datos);
    }

    /**
     * Return the properties of a resource object
     *
     * @return mixed
     */
    public function show($id = null)
    {
        $modeloNoticias = new ModeloNoticias();
        $noticia = $modeloNoticias->getWhere(['id_noticia' => $id])->getResult();
        if($noticia){
            return $this->respond($noticia);
        }else{
            return $this->failNotFound('Recurso no encontrado con el identificador',$id);
        }
    }

    /**
     * Return a new resource object, with default properties
     *
     * @return mixed
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters
     *
     * @return mixed
     */
    public function create()
    {
        $modeloNoticias = new ModeloNoticias();
        $datos = [
            'titulo' => $this->request->getVar('titulo'),
            'descripcion' => $this->request->getVar('descripcion'),
            'autor' => $this->request->getVar('autor'),
            'enlace_imagen' => $this->request->getVar('enlace_imagen'),
            'enlace_noticia' => $this->request->getVar('enlace_noticia'),
            'id_categoria' => $this->request->getVar('id_categoria'),
            'etiquetas' => $this->request->getVar('etiquetas')
        ];
        $modeloNoticias->insert($datos);
        
        $respuesta = [
            'estatus' => 201,
            'error' => null,
            'mensaje' => ['Correcto' => 'Recurso almacenado correctamente']
        ];

        return $this->respondCreated($respuesta,201);

    }

    /**
     * Return the editable properties of a resource object
     *
     * @return mixed
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties
     *
     * @return mixed
     */
    public function update($id = null)
    {
        $modeloNoticias = new ModeloNoticias();

        $datosSolicitud = $this->request->getJSON();

        $datosActualizar = [
            'titulo' => $datosSolicitud->titulo,
            'descripcion' => $datosSolicitud->descripcion,
            'autor' => $datosSolicitud->autor,
            'enlace_imagen' => $datosSolicitud->enlace_imagen,
            'enlace_noticia' => $datosSolicitud->enlace_noticia,
            'id_categoria' => $datosSolicitud->id_categoria,
            'etiquetas' => $datosSolicitud->etiquetas
        ];

        $modeloNoticias->update($id,$datosActualizar);

        $respuesta = [
            'estatus' => 200,
            'error' => null,
            'mensaje' => ['Correcto' => 'Recurso Actualizado correctamente']
        ];

        return $this->respond($respuesta);        
    }

    /**
     * Delete the designated resource object from the model
     *
     * @return mixed
     */
    public function delete($id = null)
    {
        $modeloNoticias = new ModeloNoticias();

        $noticia = $modeloNoticias->find($id);

        if($noticia){
            $modeloNoticias->delete($id);
            $respuesta = [
                'estatus' => 200,
                'error' => null,
                'mensaje' => ['Correcto' => 'Recurso Eliminado correctamente']
            ];
    
            return $this->respondDeleted($respuesta);
        }else{
            return $this->failNotFound('No se encontro la noticia con el identificador '.$id);
        }
    }
}
