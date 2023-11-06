<?= $this->extend('layouts/base_layout');
$this->section('title') ?> Editar Noticia <?= $this->endSection()?>

<?=$this->section('content')?>
<div class="container">
    <div class="row py-4">
        <div class="col-xl-12 text end">
            <a href="<?= base_url('noticias')?>" class="btn btn-primary">Regresar atras</a>
        </div>

        <div class="row">
            <div class="col-xl-6 m-auto">
                <form action="<?= base_url('noticias/'.$noticia['id_noticia'])?>" method="post">
                  <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                  <div class="row">
                     <div class="col-sm-12">
                          <div class="card shadow">
                            <div class="card-body">
                                <h5 class="card-title">Editar Noticia</h5>
                                <div class="form-group mb-3">
                                    <label class="form-label">Titulo</label>
                                    <input type="text" class="form-control" name="titulo" placeholder="Titulo de la noticia" value="<?php if($noticia['titulo']):echo $noticia['titulo'];else: set_value('titulo'); endif ?>"/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Descripcion</label>
                                    <input type="text" class="form-control" name="descripcion" placeholder="Descripcion de la noticia" value="<?php if($noticia['descripcion']):echo $noticia['descripcion'];else: set_value('descripcion'); endif ?>"/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Autor</label>
                                    <input type="text" class="form-control" name="autor" placeholder="Autor de la noticia" value="<?php if($noticia['autor']):echo $noticia['autor'];else: set_value('autor'); endif ?>"/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Enlace Imagen</label>
                                    <input type="text" class="form-control" name="enlace_imagen" placeholder="Url de imagen " value="<?php if($noticia['enlace_imagen']):echo $noticia['enlace_imagen'];else: set_value('enlace_imagen'); endif ?>"/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Enlace Noticia</label>
                                    <input type="text" class="form-control" name="enlace_noticia" placeholder="Url noticia" value="<?php if($noticia['enlace_noticia']):echo $noticia['enlace_noticia'];else: set_value('enlace_noticia'); endif ?>"/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Id Categoria</label>
                                    <input type="text" class="form-control" name="id_categoria" placeholder=" Id categoria " value="<?php if($noticia['id_categoria']):echo $noticia['id_categoria'];else: set_value('id_categoria'); endif ?>"/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Etiquetas</label>
                                    <input type="text" class="form-control" name="etiquetas" placeholder="Etiquetas " value="<?php if($noticia['etiquetas']):echo $noticia['etiquetas'];else: set_value('etiquetas'); endif ?>"/>
                                </div>
                                <button type="submit" class="btn btn-success">Modificar Noticia</button>
                            </div>
                           </div>
                      </div>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?=$this->endSection()?>