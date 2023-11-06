<?= $this->extend('layouts/base_layout');
$this->section('title') ?> Detalles Noticia <?= $this->endSection()?>

<?=$this->section('content')?>
<div class="container">
    <div class="row py-4">
        <div class="col-xl-12 text end">
            <a href="<?= base_url('noticias')?>" class="btn btn-primary">Regresar atras</a>
        </div>

        <div class="row">
            <div class="col-xl-6 m-auto">
                  <div class="row">
                     <div class="col-sm-12">
                          <div class="card shadow">
                            <div class="card-body">
                                <h5 class="card-title">Detalles de la Noticia </h5>
                                <div class="form-group mb-3">
                                    <label class="form-label">ID</label>
                                    <input type="text" class="form-control" name="id noticia" disabled placeholder="ID" value="<?php echo trim($noticia['id_noticia'])?>" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Titulo</label>
                                    <input type="text" class="form-control" name="titulo" disabled placeholder="Titulo de la noticia" value="<?php echo trim($noticia['titulo'])?>" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Descripcion</label>
                                    <input type="text" class="form-control" name="descripcion" disabled placeholder="Descripcion de la noticia" value="<?php echo trim($noticia['descripcion'])?>" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Autor</label>
                                    <input type="text" class="form-control" name="autor" disabled placeholder="Autor de la noticia" value="<?php echo trim($noticia['autor'])?>" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Enlace Imagen</label>
                                    <input type="text" class="form-control" name="enlace_imagen" disabled placeholder="Url de imagen " value="<?php echo trim($noticia['enlace_imagen'])?>" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Enlace Noticia</label>
                                    <input type="text" class="form-control" name="enlace_noticia" disabled placeholder="Url noticia" value="<?php echo trim($noticia['enlace_noticia'])?>" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Id Categoria</label>
                                    <input type="text" class="form-control" name="id_categoria" disabled placeholder=" Id categoria " value="<?php echo trim($noticia['id_categoria'])?>" />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Etiquetas</label>
                                    <input type="text" class="form-control" name="etiquetas" disabled placeholder="Etiquetas " value="<?php echo trim($noticia['etiquetas'])?>" />
                                </div>
                            </div>
                           </div>
                      </div>
                 </div>
            </div>
        </div>
    </div>
</div>

<?=$this->endSection()?>