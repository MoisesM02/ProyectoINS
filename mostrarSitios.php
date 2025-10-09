<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="shortcut icon" href="https://drive.google.com/open?id=1HzBJzHhBEac8Vxx_KiCSk3RJl5TtmNiD" type="image/x-icon">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/testis.css">
    <link rel="icon" type="image/png" href="LoginPTC/images/logoicono.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SV Trips</title>

    <style>
        .card {
  height: 100%;
  border: none;
  border-radius: 8px;
  overflow: hidden;
  position: relative;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Imagen de fondo */
.card.card-image {
  display: flex;
  flex-direction: column;
  justify-content: center; /* centra verticalmente */
  align-items: center; /* centra horizontalmente */
  text-align: center;
}

/* Oscurecer fondo con overlay */
.card-bg {
  background: rgba(0, 0, 0, 0.5);
  height: 100%;
  width: 100%;
}

/* Texto */
.card h3, .card h5, .card p {
  color: #fff;
  margin-bottom: 10px;
}

/* Limitar descripción a cierto número de líneas */
.line-clamp {
  display: -webkit-box;
  -webkit-line-clamp: 3; /* máximo 3 líneas visibles */
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Botón */
.card a.btn {
  background-color: #d9534f;
  border: none;
  margin-top: 10px;
  font-weight: bold;
}

/* Efecto hover */
.card:hover {
  transform: scale(1.03);
  box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}


/* Responsividad */
@media (max-width: 768px) {
  .card.card-image {
    min-height: 300px;
    max-height: none; /* permite que se estiren un poco en móvil */
  }
}

    </style>
</head>
<body> 
<?php include('Tienda/templates/cabecera5.php') ?>
    <input type="hidden" id="category" value="<?php echo $_GET['cat']; ?>">
    <div class="container py-3">
        <div class="row" id="places">
          

        </div>
<!-- Row -->    
    </div>
<!--Container -->

<?php include('includes/footer.php') ?>
<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/fetchPlaces.js"></script>
<script>googleTranslateElementInit()</script> 
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</body>
</html>
