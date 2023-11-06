<?= $this->extend('layouts/base_layout');
$this->section('title') ?> Crear Nueva Noticia <?= $this->endSection()?>

<?=$this->section('content')?>
<div class="container">
    <div class="row py-4">
        <div class="col-xl-12 text end">
            <a href="<?= base_url('noticias')?>" class="btn btn-primary">Regresar atras</a>
        </div>

        <div class="row">
            <div class="col-xl-6 m-auto">
                <form action="<?= base_url('noticias')?>" method="post">
                  <?= csrf_field() ?>

                  <div class="row">
                     <div class="col-sm-12">
                          <div class="card shadow">
                            <div class="card-body">
                                <h5 class="card-title">Crear Noticia</h5>
                                <div class="form-group mb-3">
                                    <label class="form-label">Titulo</label>
                                    <input type="text" class="form-control" name="titulo" placeholder="Titulo de la noticia" required/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Descripcion</label>
                                    <input type="text" class="form-control" name="descripcion" placeholder="Descripcion de la noticia" required/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Autor</label>
                                    <input type="text" class="form-control" name="autor" placeholder="Autor de la noticia" required/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Enlace Imagen</label>
                                    <input type="text" class="form-control" name="enlace_imagen" placeholder="Url de imagen " required/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Enlace Noticia</label>
                                    <input type="text" class="form-control" name="enlace_noticia" placeholder="Url noticia" required/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Id Categoria</label>
                                    <input type="text" class="form-control" name="id_categoria" placeholder=" Id categoria " required />
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Etiquetas</label>
                                    <input type="text" class="form-control" name="etiquetas" placeholder="Etiquetas " required/>
                                </div>
                                <button type="submit" class="btn btn-success">Guardar Noticia</button>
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