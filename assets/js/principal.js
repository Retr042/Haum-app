$(document).ready(function()
{

      $("#btn_enviar").click(function()
   {
        
       $("#div_msg").empty();

           var usuario = $("#txt_user").val();

           var pswd= $("#txt_pswd").val();

     
        var datos =
          {
          "usuario": usuario,
          "password": pswd
           };
        console.log(datos);

        if(usuario == '' || pswd == '')
         {
          var text = "<p class = 'alert alert-danger'> Campo Vacio </p>"

          $("#div_msg").append(text);
         };

   });
});