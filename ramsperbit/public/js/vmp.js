$(document).ready(function(){
  jQuery.validator.setDefaults({
    debug: true,
    success: "valid"
  });

     $('#registrarMP').validate({
       rules:{
         txtcod:{
           cod:true,
           required: true,
           maxlength: 11,

         },

         txtnom:{
           required: true,
           maxlength: 45,

         },
         txtp:{
           Precio:true,
           required: true,

         },
         smin:{

           required: true,
           maxlength: 45,

         },
         txtuni:{
           uni: true,
           required: true,

         },
         txtpre:{
           pre: true,
           required: true

         },
       },
       submitHandler: function (form) {
         form.submit();
       },

       highlight: function (element) {
         $(element).parent().removeClass('has-success').addClass('has-error');
       },

       success: function (element) {
         $(element).parent().removeClass('has-error').addClass('has-success');
       },
       messages:{
         txtcod:{
           required: "Este campo es requerido",
           maxlength: "Máximo 11 carácteres",

         },
         txtnom:{
           required: "Este campo es requerido",
           maxlength: "Máximo 45 carácteres",

         },
         txtp:{
           required: "Este campo es requerido",
           maxlength: "Máximo 11 carácteres",

         },

         smin:{
           required: "Este campo es requerido",
           maxlength: "Máximo 11 carácteres",

         },

         txtuni:{

           required: "Este campo es requerido",

         },
         txtpre:{

           required: "Este campo es requerido",

         },


       },
     });
     jQuery.validator.addMethod("Precio", function (value, element) {
       return this.optional(element) || /^[0-9]+$/.test(value);
     }, 'Solo se admiten números');
     jQuery.validator.addMethod("cod", function (value, element) {
       return this.optional(element) || /^[0-9]+$/.test(value);
     }, 'Solo se admiten números');




    });
