<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Ejemplo de App en Laravel</h1>

    <section>
        <h2>Registrarse</h2>
        <form action="/registrar" method="post">
            @csrf
            <input type="text" placeholder="Nombre" name="nombre">
            <input type="text" placeholder="E-Mail" name="correo">
            <input type="password" placeholder="Contraseña" name="contrasenya">
            <button type="submit">Enviar Formulario</button>
        </form>
    </section>
</body>
</html>