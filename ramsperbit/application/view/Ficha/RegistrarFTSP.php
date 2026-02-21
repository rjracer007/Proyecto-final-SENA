<div class="content-wrapper">
  <section class="content">
    <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <center>
        <div class="box-header with-border">
          <h1>Registro de Ficha tecnica</h1>
        </div>
        <h6>Los campos con (*) son obligatorios</h6>
      </center>
        <form role="form" action="<?= URL ?>Ficha/insertarSP" method="POST">
          <div class="box-body">
          <div class="col-md-6">

            <div class="form-group">
              <label>*Codigo de ficha tecnica:</label>
              <input maxlength="11" type="text" class="form-control" name="cod" placeholder="Introduzca codigo">
              </div>
           <div class="form-group">
              <label>*Nombre:</label>
              <input type="text" required=”required” class="form-control" name="nom" placeholder="Introduzca el nombre">
          </div>
             <div class="form-group">
              <label>*Descripcion:</label>
              <textarea input type="text" name="des" class="form-control" rows="3"></textarea>
              </div>
              <div class="form-group">
                 <label>*Lugar de elaboracion:</label>
                 <input type="text" required=”required” class="form-control" name="le" placeholder="Introduzca el nombre">
                 </div>
                 <div class="form-group">
                    <label>*Informacion del contacto:</label>
                    <input type="text" required=”required” class="form-control" name="info" placeholder="Introduzca el nombre">
                </div>


            </div>



            <div class="col-md-6">
              <div class="panel panel-info">
                <div class="panel-heading">
                <h3 class="panel-title"> <h3 class="panel-title"><span class="glyphicon glyphicon-list-alt"></span>  Composiciones:</h3></h3>
                </div>
                <div class="panel-body">
                  <div class="form-group">
                     <label>*Nombre cientifico:</label>
                     <input type="text" required=”required” class="form-control" name="nomc" placeholder="Introduzca el nombre">
                 </div>
                 <label>*Forma farmaceutica:</label>
                 <div class="form-group">
                     <select class="form-control select2"  name="formf" style="width: 100%;">
                     <option>Seleccionar</option>
                     <option>Aerosol</option>
                     <option>Capsula para infusion</option>
                     <option>Capsula</option>
                     <option>Crema</option>
                     <option>Emulsiòn</option>
                     <option>Gel</option>
                     <option>Jarabe</option>
                     <option>Lociòn</option>
                     <option>Pasta</option>
                     <option>Polvo</option>
                     <option>Pomada</option>
                     <option>Soluciòn inhalataria</option>
                     <option>Tabletas</option>
                     <option>Tabletas efervecentes</option>
                     <option>Tabletas masticables</option>
                     <option>Ungüento</option>
                     </select>

               </div>

                 <label>*Unidad de medida:</label>
                 <div class="form-group">
                   <div class="col-md-10">
                     <select class="form-control select2" id="txtcat" name="uni" style="width: 100%;">
                     <option>Seleccionar</option>
                       <?php foreach ($medi as $value):?>
                       <option value="<?=$value['codUnidad_medida'] ?>"><?=$value['nombreu']?></option>
                       <?php endforeach; ?>
                     </select>
                   </div>
                   <div class="col-md-1">
                    <a href="#registroU" data-toggle="modal"><button class="btn btn-success"><span class="glyphicon glyphicon-plus"></span></button></a>
                  </div>
               </div>
               <label>*Presentación:</label>
                   <div class="form-group">
                     <div class="col-md-10">
                       <select class="form-control select2" id="pre" name="pre" style="width: 100%;">
                       <option>Seleccionar</option>
                         <?php foreach ($present as $value):?>
                         <option value="<?=$value['codPresentacion'] ?>"><?=$value['descripcionp']?></option>
                         <?php endforeach; ?>
                       </select>
                     </div>
                     <div class="col-md-1">
                      <a href="#registroP"  data-toggle="modal"><button class="btn btn-success"><span class="glyphicon glyphicon-plus"></span></button></a>
                    </div>
                 </div>



                    </div>
              </div>



                  <div class="form-group">
                    <label for="exampleInputEmail1">*Recomendaciones:</label>
                    <textarea class="form-control" name="reco" rows="3"></textarea>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">*Procedimientos:</label>
                    <textarea class="form-control" name="pro" rows="3"></textarea>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">*Usos:</label>
                    <textarea class="form-control" name="uso" rows="3"></textarea>
                  </div>
                  </div>

          <!-- /.box-body -->
          <div class="col-md-6 col-md-offset-5">
       <div class="box-header with-border">
            <button value="registrar" onclick="" class="btn btn-info" type="submit" ><span class="glyphicon glyphicon-ok"></span>Registrar</button>
             <a href="<?php echo URL; ?>Ficha/indexSP" class="btn btn-warning"><span class="glyphicon glyphicon-remove"></span>Cancelar</button></a>
           </div>
         </div>
           </div>
       </form>
   </div>
 </div>
  <form  action="<?= URL ?>medida/insertar2" method="POST" id="modalM">
    <div class="modal fade" id="registroU" tabindex="-1" data-target=".bs-example-modal-lg"  role="dialog" aria-labelledby="exampleModalLabel" >
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="exampleModalLabel">Registrar Unidad de Medida</h4>
          </div>
            <div class="modal-body">

              <label class="">*Nombre</label>
              <input type="text" class="form-control"  name="txtnom">
              <br>
              <label class="">*Abreviatura</label>
              <input type="text" class="form-control"  name="txtabr">
              <br>
            <div class="modal-footer" >
              <button  class="btn btn-success col-md-offset-2" style="background: #3B82DF" type="submit"><span class="glyphicon glyphicon-ok"></span>Registrar</button>
              <button type="button" class="btn btn-warning" data-dismiss="modal" ><span class="glyphicon glyphicon-remove"></span>Cancelar</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>

  <form  action="<?= URL ?>MateriaPrima/insertarP" method="POST" id="modalP">
    <div class="modal fade" id="registroP" tabindex="-1" data-target=".bs-example-modal-lg"  role="dialog" aria-labelledby="exampleModalLabel" >
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="exampleModalLabel">Registrar Presentacion</h4>
          </div>
            <div class="modal-body">
              <!--Formulario Baja-->
              <label class="">Descripción</label>
              <input type="text" class="form-control" id="txtdes" name="txtdes">
              <br>
            <div class="modal-footer" >
              <button  class="btn btn-success col-md-offset-2" style="background: #3B82DF" type="submit" onclick="AlertaMP()" id="btn-con"><span class="glyphicon glyphicon-ok"></span>Registrar</button>
              <button type="button" class="btn btn-warning" data-dismiss="modal" ><span class="glyphicon glyphicon-remove"></span>Cancelar</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>

</section>
</div>
