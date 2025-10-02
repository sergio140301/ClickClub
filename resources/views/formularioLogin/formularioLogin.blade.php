<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
 
<body>
 
    <div class="container">
        <img src="img/LOGO-NEGRO-SINFONDO.png" alt="" style="height: 699px; margin-right: 240px;" >
        <div class="form-content">
            <h1>TE ESTABAMOS <br>
                 ESPERANDO</h1>
            <h2 id="title">Registro</h2>
 
            <form>
                <div class="input-group">
                    <div class="input-field" id="nameInput">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" placeholder="Nombre">
                    </div>
 
                    <div class="input-field" id="telInput">
                        <i class="fa-sharp fa-solid fa-phone"></i>
                        <input type="tel" placeholder="Teléfono">
                    </div>
 
                    <div class="input-field">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" placeholder="Correo">
                    </div>
 
                    <div class="input-field">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" placeholder="Contraseña">
                    </div>
                    <p>¿Olvidaste tu constraseña? <a href="#">Click aqui</a> </p>
 
                </div>
 
                <div class="btn-field">
                    <button id="signUp" type="button">Registro</button>
                   
 
                    <button id="signIn" type="button" class="disable">Iniciar Sesion</button>
                </div>
            </form>
            <p>Al registarte, aceptas los <strong>Términos de servicio</strong> <br>
                 y la <strong>Politica de privacidad</strong>, incluida la politica <br>
                  de <strong>Uso de cookies.</strong></p>
 
        </div>
 
    </div>
 
    <script src="script.js"></script>
 
 
</body>
 
</html>