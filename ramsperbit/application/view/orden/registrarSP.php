<div class="content-wrapper">
  <section class="content">
    <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
      <center>
        <div class="box-header with-border">
          <h1>Registro de Orden de Producción</h1>
        </div>
                <h6>Los campos con (*) son obligatorios</h6>
        </center>
        <form role="form" action="<?= URL ?>orden/insertarSP" method="POST">
        <div class="box-body">
        <!--<div class="col-md-6 col-md-offset-3">
          <div class="form-group">
              <label for="exampleInputEmail1">*Código:</label>
              <input type="text" class="form-control" id="exampleInputEmail1" name="txtcod" placeholder="Introduzca el código de la orden">
            </div>
          </div>-->
              <div class="col-md-6 col-md-offset-3">
                <div class="form-group">
                  <label for="exampleInputEmail1">*Fecha Inicio:</label>
                  <div class="input-group">
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                    <input type="date" class="form-control" name="txtfi" value="<?php echo date("Y-m-d");?>">
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-md-offset-3">
                <div class="form-group">
                  <label for="exampleInputEmail1">*Fecha Finalización:</label>
                  <div class="input-group">
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                      <input type="date" class="form-control" name="txtff" value="<?php echo date("Y-m-d");?>">
                </div>
              </div>
            </div>
          <div class="col-md-6 col-md-offset-3">
            <div class="form-group">
              <label>*Identificación del Empleado:</label>
              <div class="input-group">
                <div class="input-group-addon">
                  <i class="fa fa-user-o"></i>
                </div>
                <select class="form-control select2" name="txtid" style="width: 100%;">
                <option>Seleccionar</option>
                  <?php foreach ($empleado as $value):?>
                    <option value="<?=$value['idEmpleado'] ?>"><?= $value["nombres"].' '.$value["apellidos"] ?></option>
                  <?php endforeach; ?>
                </select>
            </div>
            </div>
          </div>
          <div class="col-md-6  col-md-offset-5">
                <div class="box-header with-border">
                   <button value="registrar" class="btn btn-info" type="submit"><span class="glyphicon glyphicon-ok"></span>Registrar</button>
                   <button value="Cancelar" class="btn btn-warning" href="<?= URL ?>orden/indexSP"><span class="glyphicon glyphicon-remove"></span>Cancelar</button>
                </div>
          </div>
        </div>
        </form>
      </div>
</div>
</div>
  </section>
</div>
