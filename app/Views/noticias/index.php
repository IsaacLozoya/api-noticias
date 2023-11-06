<?= $this->extend('layouts/base_layout'); ?>

<?php $this->section('title'); ?> Listado de Noticias <?php $this->endSection(); ?>

<?= $this->section('content'); ?>

<div class="container">
    <div class="row py-4">
        <div class="col-xl-12 text-end">
            <a href="<?= base_url('noticias/new') ?>" class="btn btn-primary">Nueva Noticia</a>
        </div>
    </div>
</div>

<div class="row py-2">
    <div class="col-xl-12">
        <?php 
        if(session()->getFlashdata('success')):?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="btn-close" data-bs-dismiss="alert">&times;</button>
                <?php echo session()->getFlashdata('success')?>
            </div>
        <?php elseif(session()->getFlashdata('failed')):?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="btn-close" data-bs-dismiss="alert">&times;</button>
                <?php echo session()->getFlashdata('failed')?>
            </div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Noticias</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Id Noticia</th>
                                <th>Título</th>
                                <th>Descripción</th>
                                <th>Autor</th>
                                <th>Fecha Publicación</th>
                                <th>Enlace Imagen</th>
                                <th>Enlace Noticia</th>
                                <th>Id Categoría</th>
                                <th>Etiquetas</th>
                                <th >Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($noticias) > 0) : ?>
                                <?php foreach ($noticias as $noticia) : ?>
                                    <tr>
                                        <td><?= $noticia['id_noticia'] ?></td>
                                        <td class="desbordes"><?= $noticia['titulo'] ?></td>
                                        <td class="desbordes"><?= $noticia['descripcion'] ?></td>
                                        <td><?= $noticia['autor'] ?></td>
                                        <td class="desbordes"><?= $noticia['fecha_publicacion'] ?></td>
                                        <td class="desbordes"><?= $noticia['enlace_imagen'] ?></td>
                                        <td class="desbordes"><?= $noticia['enlace_noticia'] ?></td>
                                        <td><?= $noticia['id_categoria'] ?></td>
                                        <td><?= $noticia['etiquetas'] ?></td>
                                        <td class="align-self-stretch">
                                            <a href="<?= base_url('noticias/' . $noticia['id_noticia']) ?>" class="btn btn-sm btn-info mx-1" title="Mostrar"><i class="bi bi-info-square"></i></a>
                                            <a href="<?= base_url('noticias/edit/' . $noticia['id_noticia']) ?>" class="btn btn-sm btn-success mx-1" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                            <form class="display-none" method="post" action="<?=base_url('noticias/'.$noticia['id_noticia']) ?>" id="deleteNoticia<?=$noticia['id_noticia']?>">
                                            <input type="hidden" name="_method" value="DELETE"/>
                                                <a href="javascript:void(0)" onclick="deleteNoticia('deleteNoticia<?=$noticia['id_noticia']?>')" class="btn btn-sm btn-danger" title="Eliminar"><i class="bi bi-trash"></i></a>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="10">
                                        <h6 class="text-danger text-center">No se encontraron Noticias</h6>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function deleteNoticia(formId){
        let confirm = window.confirm('¿Seguro que quiere eliminar la noticia?');
        if(confirm){
            document.getElementById(formId).submit();
        }
    }
</script>
<style>
    .desbordes {
        max-width: 200px;
        overflow: auto;
        text-overflow: clip;
        white-space: nowrap;
    }
</style>

<?= $this->endSection(); ?>