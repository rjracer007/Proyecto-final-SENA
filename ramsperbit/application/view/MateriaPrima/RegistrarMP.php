<div class="content-wrapper">
  <section class="content">
    <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <center>
        <div class="box-header with-border">
          <h1>Registro de materia prima</h1>
        </div>
        <h6>Los campos con (*) son obligatorios</h6>
      </center>
        <form role="form" action="<?= URL ?>MateriaPrima/insertar" method="POST" id="registrarMP">
          <div class="box-body">
          <div class="col-md-6">

            <div class="form-group">
              <label>*Código:</label>
              <input maxlength="11" type="text" class="form-control" name="txtcod" placeholder="Introduzca codigo">
              </div>
           <div class="form-group">
              <label>*Nombre:</label>
              <input type="text" required=”required” class="form-control" name="txtnom" placeholder="Introduzca el nombre">
          </div>
             <div class="form-group">
              <label>*Precio:</label>
              <input  type="number" class="form-control" name="txtp" placeholder="Introduzca el precio">
              </div>
               <div class="form-group">
              <label>*Stock mínimo:</label>
              <input type="number" class="form-control" name="smin" placeholder="Introduzca el stock minimo">
              </div>

            </div>



            <div class="col-md-6">


              <label>*Unidad de medida:</label>
              <div class="form-group">
                <div class="col-md-11">
                  <select class="form-control select2" id="txtcat" name="txtuni" style="width: 100%;">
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

   <br><br>

   <label>*Presentación:</label>
       <div class="form-group">
         <div class="col-md-11">
           <select class="form-control select2" id="txtcat" name="txtpre" style="width: 100%;">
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
   <br><br>


                  <div class="form-group">
                    <label for="exampleInputEmail1">*Descripción:</label>
                    <textarea class="form-control" name="txtd" rows="3"></textarea>
                  </div>
                  </div>

          <!-- /.box-body -->
          <div class="col-md-6 col-md-offset-5">
       <div class="box-header with-border">
            <button value="registrar" onclick="" class="btn btn-info" type="button" name="enviar" id="enviar" ><span class="glyphicon glyphicon-ok"></span>Registrar</button>
             <a href="<?php echo URL; ?>MateriaPrima/index" class="btn btn-warning"><span class="glyphicon glyphicon-remove"></span>Cancelar</button></a>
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
            <h4 class="modal-title" id="exampleModalLabel">Registrar Presentación</h4>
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
<script>
$('#enviar').on('click',function(){
  var form = $(this).parents('form');
  swal({
    title: "¿Desea guardar el registro?",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#31b0d5",
    confirmButtonText: "Si!",
    closeOnConfirm: false
  },
  function(isConfirm){
    if(isConfirm){
      setTimeout(function(){
        form.submit();
      },1500);
       swal("Excelente!", "El registro ha sido guardado correctamente", "success");
    }

  });
});
</script>
