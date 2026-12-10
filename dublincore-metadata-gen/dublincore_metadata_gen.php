<?php

$caracteresTransformables = [
  'á',
  'é',
  'í',
  'ó',
  'ú',
  'Á',
  'É',
  'Í',
  'Ó',
  'Ú',
  'ñ',
  'Ñ',
  'Ä',
  'Ç',
  'Ë',
  'Ï',
  'Ö',
  'Ü',
  'ä',
  'ç',
  'ë',
  'ï',
  'ö',
  'ü',
  '‘',
  '’',
  '“',
  '”',
  '„',
  '‰',
  '%',
  "$",
  '¥',
  '£',
  '€',
  '#',
  '™',
  '&',
  '<',
  '>',
  '…',
  '÷',
  '÷',
  '×',
  '¿',
  '»',
  '¶',
  '±',
  '«',
  '©',
  '§',
  '¡',
  '®',
  '•',
  '*',
];
$longitudArray = count($caracteresTransformables);
$output = '';

/*variables generales*/
$endTag = '>';
$vContenidoMetadatos = '';
$vContenidoMicroformatos = '';
$vContenidoRDF = '';
$vContenidoMicrodata = '';
$vContenidoRDFa = '';
$vContenidoJSONLD = '';
$vExisteContenido = false;

/*variables de formulario*/
$vTitulo = '';
$vUrl = '';
$vDescripcion = '';

$vKeyw1 = '';
$vKeyw2 = '';
$vKeyw3 = '';
$vKeyw4 = '';
$vKeyw5 = '';

$vIdioma = '';
$vAutor1Nombre = '';
$vAutor1url = '';
$vColaborador1Nombre = '';
$vColaborador1url = '';
$vEditor1Nombre = '';
$vEditor1url = '';
$vDerechos1Nombre = '';
$vDerechos1url = '';
$vFechaCreacion = '';

$vCollection = false; //0
$vDataset = false; //1
$vEvent = false; //2
$vImage = false; //3
$vInteractiveResource = false; //4
$vMovingImage = false; //5
$vPhysicalObject = false; //6
$vService = false; //7
$vSoftware = false; //8
$vSound = false; //9
$vStillImage = false; //10
$vText = false; //11

$vRecurso1Nombre = '';
$vRecurso1url = '';
$vRecurso2Nombre = '';
$vRecurso2url = '';

/*Transforma los caracteres no ascii a números de entidades válidos para xml*/
function funcion($contenidoFormulario)
{
  global $output;
  global $caracteresTransformables;
  global $longitudArray;

  $input = $contenidoFormulario;
  $longitudInput = strlen($input);
  $output = '';

  for ($i = 0; $i < $longitudInput; $i++) {
    $reemplazado = false;

    for ($j = 0; $j < $longitudArray; $j++) {
      if ($input[$i] == $caracteresTransformables[$j]) {
        $output = $output . '&#' . ord($input[$i]) . ';';
        $reemplazado = true;
      }
    }
    if ($reemplazado == false) {
      $output = $output . $input[$i];
    }
  }
}

function getPostValue($name)
{
  return isset($_POST[$name]) ? $_POST[$name] : '';
}

function iniciaVariables()
{
  global $endTag;
  global $vTitulo;
  global $vUrl;
  global $vDescripcion;
  global $vKeyw1;
  global $vKeyw2;
  global $vKeyw3;
  global $vKeyw4;
  global $vKeyw5;
  global $vIdioma;
  global $vAutor1Nombre;
  global $vAutor1url;
  global $vColaborador1Nombre;
  global $vColaborador1url;
  global $vEditor1Nombre;
  global $vEditor1url;
  global $vDerechos1Nombre;
  global $vDerechos1url;
  global $vFechaCreacion;
  global $vCollection;
  global $vDataset;
  global $vEvent;
  global $vImage;
  global $vInteractiveResource;
  global $vMovingImage;
  global $vPhysicalObject;
  global $vService;
  global $vSoftware;
  global $vSound;
  global $vStillImage;
  global $vText;
  global $vRecurso1Nombre;
  global $vRecurso1url;
  global $vRecurso2Nombre;
  global $vRecurso2url;
  global $vContenidoMetadatos;
  global $vContenidoMicroformatos;
  global $vContenidoRDF;
  global $vContenidoMicrodata;
  global $vContenidoRDFa;
  global $vContenidoJSONLD;

  /*inicializa las variables usadas en el script con los datos rellenados con el usuario*/
  if (getPostValue('xhtmlhtml') === 'xhtml') {
    $endTag = ' />';
  }

  $vTitulo = getPostValue('tituloTexto');
  $vUrl = getPostValue('url');
  $vDescripcion = getPostValue('descripcion');
  $vKeyw1 = getPostValue('keyw1');
  $vKeyw2 = getPostValue('keyw2');
  $vKeyw3 = getPostValue('keyw3');
  $vKeyw4 = getPostValue('keyw4');
  $vKeyw5 = getPostValue('keyw5');

  $vIdioma = getPostValue('idioma');

  $vAutor1Nombre = getPostValue('autor1Nombre');
  $vAutor1url = getPostValue('autor1url');
  $vColaborador1Nombre = getPostValue('colaborador1Nombre');
  $vColaborador1url = getPostValue('colaborador1url');
  $vEditor1Nombre = getPostValue('editor1Nombre');
  $vEditor1url = getPostValue('editor1url');
  $vDerechos1Nombre = getPostValue('derechos1Nombre');
  $vDerechos1url = getPostValue('derechos1url');

  $anioCreacion = getPostValue('anioCreacion');
  $mesCreacion = getPostValue('mesCreacion');
  $diaCreacion = getPostValue('diaCreacion');

  if ($anioCreacion !== '' && $mesCreacion !== '' && $diaCreacion !== '') {
    $vFechaCreacion = $anioCreacion . '-' . $mesCreacion . '-' . $diaCreacion;
  }

  $tipoRecurso = isset($_POST['tipoRecurso']) && is_array($_POST['tipoRecurso']) ? $_POST['tipoRecurso'] : [];
  if (count($tipoRecurso) > 0) {
    $contador = count($tipoRecurso);
    for ($i = 0; $i < $contador; $i++) {
      $dato = $tipoRecurso[$i];
      if ($dato === 'Collection') {
        $vCollection = true;
      } elseif ($dato === 'Dataset') {
        $vDataset = true;
      } elseif ($dato === 'Event') {
        $vEvent = true;
      } elseif ($dato === 'Image') {
        $vImage = true;
      } elseif ($dato === 'InteractiveResource') {
        $vInteractiveResource = true;
      } elseif ($dato === 'MovingImage') {
        $vMovingImage = true;
      } elseif ($dato === 'PhysicalObject') {
        $vPhysicalObject = true;
      } elseif ($dato === 'Service') {
        $vService = true;
      } elseif ($dato === 'Software') {
        $vSoftware = true;
      } elseif ($dato === 'Sound') {
        $vSound = true;
      } elseif ($dato === 'StillImage') {
        $vStillImage = true;
      } elseif ($dato === 'Text') {
        $vText = true;
      }
    }
  }

  $vRecurso1Nombre = getPostValue('recurso1Nombre');
  $vRecurso1url = getPostValue('recurso1url');
  $vRecurso2Nombre = getPostValue('recurso2Nombre');
  $vRecurso2url = getPostValue('recurso2url');

  /*cajas de resultado*/
  $vContenidoMetadatos = '';
  $vContenidoMicroformatos = '';
  $vContenidoRDF = '';
  $vContenidoMicrodata = '';
  $vContenidoRDFa = '';
  $vContenidoJSONLD = '';
}

function generaMetadatos()
{
  global $endTag;
  global $vTitulo;
  global $vUrl;
  global $vDescripcion;
  global $vKeyw1;
  global $vKeyw2;
  global $vKeyw3;
  global $vKeyw4;
  global $vKeyw5;
  global $vIdioma;
  global $vAutor1Nombre;
  global $vAutor1url;
  global $vColaborador1Nombre;
  global $vColaborador1url;
  global $vEditor1Nombre;
  global $vEditor1url;
  global $vDerechos1Nombre;
  global $vDerechos1url;
  global $vFechaCreacion;
  global $vCollection;
  global $vDataset;
  global $vEvent;
  global $vImage;
  global $vInteractiveResource;
  global $vMovingImage;
  global $vPhysicalObject;
  global $vService;
  global $vSoftware;
  global $vSound;
  global $vStillImage;
  global $vText;
  global $vRecurso1Nombre;
  global $vRecurso1url;
  global $vRecurso2Nombre;
  global $vRecurso2url;
  global $vContenidoMetadatos;

  /*con los valores obtenidos en iniciaVariables() genera escribe en una variable el contenido de los metadatos generados*/
  $vContenidoMetadatos = $vContenidoMetadatos . '<link rel="schema.DC" href="http://purl.org/dc/elements/1.1/"' . $endTag . "\n" . "\t";

  /*titulo*/
  if ($vTitulo !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.title" content="' . $vTitulo . '"' . $endTag . "\n" . "\t";
  }

  /*url*/
  /*comentario: para este dato de momento, interpreto que la url actua como identificador*/
  if ($vUrl !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.identifier" content="' . $vUrl . '"' . $endTag . "\n" . "\t";
  }

  /*descripcion*/
  if ($vDescripcion !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.description" content="' . $vDescripcion . '"' . $endTag . "\n" . "\t";
  }

  /*keywords*/
  if ($vKeyw1 !== '' || $vKeyw2 !== '' || $vKeyw3 !== '' || $vKeyw4 !== '' || $vKeyw5 !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.subject" content="';
    if ($vKeyw1 !== '') {
      $vContenidoMetadatos = $vContenidoMetadatos . $vKeyw1;
    }
    if ($vKeyw2 !== '') {
      $vContenidoMetadatos = $vContenidoMetadatos . ', ' . $vKeyw2;
    }
    if ($vKeyw3 !== '') {
      $vContenidoMetadatos = $vContenidoMetadatos . ', ' . $vKeyw3;
    }
    if ($vKeyw4 !== '') {
      $vContenidoMetadatos = $vContenidoMetadatos . ', ' . $vKeyw4;
    }
    if ($vKeyw5 !== '') {
      $vContenidoMetadatos = $vContenidoMetadatos . ', ' . $vKeyw5;
    }
    $vContenidoMetadatos = $vContenidoMetadatos . '"' . $endTag . "\n" . "\t";
  }

  /*idioma*/
  if ($vIdioma !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.language" scheme="ISO639-1" content="' . $vIdioma . '"' . $endTag . "\n" . "\t";
  }

  /*Autor*/
  if ($vAutor1Nombre !== '' && $vAutor1url === '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.creator" content="' . $vAutor1Nombre . '"' . $endTag . "\n" . "\t";
  }
  if ($vAutor1Nombre === '' && $vAutor1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.creator" content="' . $vAutor1url . '"' . $endTag . "\n" . "\t";
  }
  if ($vAutor1Nombre !== '' && $vAutor1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.creator" content="' . $vAutor1url . '"' . $endTag . "\n" . "\t";
  }

  /*colaborador*/
  if ($vColaborador1Nombre !== '' && $vColaborador1url === '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.contributor" content="' . $vColaborador1Nombre . '"' . $endTag . "\n" . "\t";
  }
  if ($vColaborador1Nombre === '' && $vColaborador1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.contributor" content="' . $vColaborador1url . '"' . $endTag . "\n" . "\t";
  }
  if ($vColaborador1Nombre !== '' && $vColaborador1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.contributor" content="' . $vColaborador1url . '"' . $endTag . "\n" . "\t";
  }

  /*editor*/
  if ($vEditor1Nombre !== '' && $vEditor1url === '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.publisher" content="' . $vEditor1Nombre . '"' . $endTag . "\n" . "\t";
  }
  if ($vEditor1Nombre === '' && $vEditor1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.publisher" content="' . $vEditor1url . '"' . $endTag . "\n" . "\t";
  }
  if ($vEditor1Nombre !== '' && $vEditor1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.publisher" content="' . $vEditor1url . '"' . $endTag . "\n" . "\t";
  }

  /*licencia*/
  if ($vDerechos1Nombre !== '' && $vDerechos1url === '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.license" content="' . $vDerechos1Nombre . '"' . $endTag . "\n" . "\t";
  }
  if ($vDerechos1Nombre === '' && $vDerechos1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.license" content="' . $vDerechos1url . '"' . $endTag . "\n" . "\t";
  }
  if ($vDerechos1Nombre !== '' && $vDerechos1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.license" content="' . $vDerechos1url . '"' . $endTag . "\n" . "\t";
  }

  /*type y DCMI Type Vocabulary [DCMITYPE] */
  if ($vCollection) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Collection' . '"' . $endTag . "\n" . "\t";
  }
  if ($vDataset) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Dataset' . '"' . $endTag . "\n" . "\t";
  }
  if ($vEvent) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Event' . '"' . $endTag . "\n" . "\t";
  }
  if ($vImage) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Image' . '"' . $endTag . "\n" . "\t";
  }
  if ($vInteractiveResource) {
    $vContenidoMetadatos =
      $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/InteractiveResource' . '"' . $endTag . "\n" . "\t";
  }
  if ($vMovingImage) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/MovingImage' . '"' . $endTag . "\n" . "\t";
  }
  if ($vPhysicalObject) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/PhysicalObject' . '"' . $endTag . "\n" . "\t";
  }
  if ($vService) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Service' . '"' . $endTag . "\n" . "\t";
  }
  if ($vSoftware) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Software' . '"' . $endTag . "\n" . "\t";
  }
  if ($vSound) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Sound' . '"' . $endTag . "\n" . "\t";
  }
  if ($vStillImage) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/StillImage' . '"' . $endTag . "\n" . "\t";
  }
  if ($vText) {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.type" scheme="DCMITYPE" content="' . 'http://purl.org/dc/dcmitype/Text' . '"' . $endTag . "\n" . "\t";
  }

  /*relacionado1*/
  if ($vRecurso1Nombre !== '' && $vRecurso1url === '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.relation" content="' . $vRecurso1Nombre . '"' . $endTag . "\n" . "\t";
  }
  if ($vRecurso1Nombre === '' && $vRecurso1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.relation" content="' . $vRecurso1url . '"' . $endTag . "\n" . "\t";
  }
  if ($vRecurso1Nombre !== '' && $vRecurso1url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.relation" content="' . $vRecurso1url . '"' . $endTag . "\n" . "\t";
  }

  /*relacionado2*/
  if ($vRecurso2Nombre !== '' && $vRecurso2url === '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.relation" content="' . $vRecurso2Nombre . '"' . $endTag . "\n" . "\t";
  }
  if ($vRecurso2Nombre === '' && $vRecurso2url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.relation" content="' . $vRecurso2url . '"' . $endTag . "\n" . "\t";
  }
  if ($vRecurso2Nombre !== '' && $vRecurso2url !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DC.relation" content="' . $vRecurso2url . '"' . $endTag . "\n" . "\t";
  }

  /*fecha creacion*/
  if ($vFechaCreacion !== '') {
    $vContenidoMetadatos = $vContenidoMetadatos . '<link rel="schema.DCTERMS" href="http://purl.org/dc/terms/" />' . "\n" . "\t";
    $vContenidoMetadatos = $vContenidoMetadatos . '<meta name="DCTERMS.created" scheme="ISO8601" content="' . $vFechaCreacion . '"' . $endTag . "\n" . "\t";
  }
}

function generaMicroformatos()
{
  global $endTag;
  global $vTitulo;
  global $vUrl;
  global $vDescripcion;
  global $vKeyw1;
  global $vKeyw2;
  global $vKeyw3;
  global $vKeyw4;
  global $vKeyw5;
  global $vIdioma;
  global $vAutor1Nombre;
  global $vAutor1url;
  global $vColaborador1Nombre;
  global $vColaborador1url;
  global $vEditor1Nombre;
  global $vEditor1url;
  global $vDerechos1Nombre;
  global $vDerechos1url;
  global $vFechaCreacion;
  global $vCollection;
  global $vDataset;
  global $vEvent;
  global $vImage;
  global $vInteractiveResource;
  global $vMovingImage;
  global $vPhysicalObject;
  global $vService;
  global $vSoftware;
  global $vSound;
  global $vStillImage;
  global $vText;
  global $vRecurso1Nombre;
  global $vRecurso1url;
  global $vRecurso2Nombre;
  global $vRecurso2url;
  global $vContenidoMicroformatos;

  /*con los valores obtenidos en iniciaVariables() genera escribe en una variable el contenido de los microformatos generados*/
  $vContenidoMicroformatos = '';
  //$vContenidoMicroformatos = $vContenidoMicroformatos . '<div class="dublincore">' . "\n"
  $vContenidoMicroformatos = $vContenidoMicroformatos . '<dl class="dublincore">' . "\n";

  /*titulo*/
  if ($vTitulo !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Título:</dt><dd class="title">' . $vTitulo . '</dd>' . "\n";
  }

  /*url -> identificador*/
  if ($vUrl !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Dirección:</dt><dd><a href="' . $vUrl . '" class="identifier">' . $vUrl . '</a></dd>' . "\n";
  }

  /*descripcion*/
  if ($vDescripcion !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Descripción:</dt><dd class="description">' . $vDescripcion . '</dd>' . "\n";
  }

  /*keywords*/
  if ($vKeyw1 !== '' || $vKeyw2 !== '' || $vKeyw3 !== '' || $vKeyw4 !== '' || $vKeyw5 !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Palabras clave:</dt><dd class="subject">';
    if ($vKeyw1 !== '') {
      $vContenidoMicroformatos = $vContenidoMicroformatos . $vKeyw1;
    }
    if ($vKeyw2 !== '') {
      $vContenidoMicroformatos = $vContenidoMicroformatos . ', ' . $vKeyw2;
    }
    if ($vKeyw3 !== '') {
      $vContenidoMicroformatos = $vContenidoMicroformatos . ', ' . $vKeyw3;
    }
    if ($vKeyw4 !== '') {
      $vContenidoMicroformatos = $vContenidoMicroformatos . ', ' . $vKeyw4;
    }
    if ($vKeyw5 !== '') {
      $vContenidoMicroformatos = $vContenidoMicroformatos . ', ' . $vKeyw5;
    }
    $vContenidoMicroformatos = $vContenidoMicroformatos . '</dd>' . "\n";
  }

  /*idioma*/
  if ($vIdioma !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Código de idioma:</dt><dd class="language">' . $vIdioma . '</dd>' . "\n";
  }

  /*Autor*/
  if ($vAutor1Nombre !== '' && $vAutor1url === '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Autor/a:</dt><dd class="creator">' . $vAutor1Nombre . '</dd>' . "\n";
  }
  if ($vAutor1Nombre === '' && $vAutor1url !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Autor/a:</dt><dd><a href="' . $vAutor1url . '" class="creator">' . $vAutor1url . '</a></dd>' . "\n";
  }
  if ($vAutor1Nombre !== '' && $vAutor1url !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Autor/a:</dt><dd><a href="' . $vAutor1url . '" class="creator">' . $vAutor1Nombre . '</a></dd>' . "\n";
  }

  /*colaborador*/
  if ($vColaborador1Nombre !== '' && $vColaborador1url === '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Colaborador/a:</dt><dd class="contributor">' . $vColaborador1Nombre . '</dd>' . "\n";
  }
  if ($vColaborador1Nombre === '' && $vColaborador1url !== '') {
    $vContenidoMicroformatos =
      $vContenidoMicroformatos . "\t" . '<dt>Colaborador/a:</dt><dd><a href="' . $vColaborador1url . '" class="contributor">' . $vColaborador1url . '</a></dd>' . "\n";
  }
  if ($vColaborador1Nombre !== '' && $vColaborador1url !== '') {
    $vContenidoMicroformatos =
      $vContenidoMicroformatos . "\t" . '<dt>Colaborador/a:</dt><dd><a href="' . $vColaborador1url . '" class="contributor">' . $vColaborador1Nombre . '</a></dd>' . "\n";
  }

  /*editor*/
  if ($vEditor1Nombre !== '' && $vEditor1url === '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Editor/a:</dt><dd class="publisher">' . $vEditor1Nombre . '</dd>' . "\n";
  }
  if ($vEditor1Nombre === '' && $vEditor1url !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Editor/a:</dt><dd><a href="' . $vEditor1url . '" class="publisher">' . $vEditor1url . '</a></dd>' . "\n";
  }
  if ($vEditor1Nombre !== '' && $vEditor1url !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Editor/a:</dt><dd><a href="' . $vEditor1url . '" class="publisher">' . $vEditor1Nombre . '</a></dd>' . "\n";
  }

  /*licencia*/
  if ($vDerechos1Nombre !== '' && $vDerechos1url === '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Derechos:</dt><dd class="license">' . $vDerechos1Nombre . '</dd>' . "\n";
  }
  if ($vDerechos1Nombre === '' && $vDerechos1url !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Derechos:</dt><dd><a href="' . $vDerechos1url . '" class="license">' . $vDerechos1url . '</a></dd>' . "\n";
  }
  if ($vDerechos1Nombre !== '' && $vDerechos1url !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Derechos:</dt><dd><a href="' . $vDerechos1url . '" class="license">' . $vDerechos1Nombre . '</a></dd>' . "\n";
  }

  /*fecha creacion*/
  if ($vFechaCreacion !== '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Fecha de creación:</dt><dd class="created">' . $vFechaCreacion . '</dd>' . "\n";
  }

  /*relacionado1*/
  if ($vRecurso1Nombre !== '' && $vRecurso1url === '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Recurso relacionado:</dt><dd class="relation">' . $vRecurso1Nombre . '</dd>' . "\n";
  }
  if ($vRecurso1Nombre === '' && $vRecurso1url !== '') {
    $vContenidoMicroformatos =
      $vContenidoMicroformatos . "\t" . '<dt>Recurso relacionado:</dt><dd><a href="' . $vRecurso1url . '" class="relation">' . $vRecurso1url . '</a></dd>' . "\n";
  }
  if ($vRecurso1Nombre !== '' && $vRecurso1url !== '') {
    $vContenidoMicroformatos =
      $vContenidoMicroformatos . "\t" . '<dt>Recurso relacionado:</dt><dd><a href="' . $vRecurso1url . '" class="relation">' . $vRecurso1Nombre . '</a></dd>' . "\n";
  }

  /*relacionado2*/
  if ($vRecurso2Nombre !== '' && $vRecurso2url === '') {
    $vContenidoMicroformatos = $vContenidoMicroformatos . "\t" . '<dt>Recurso relacionado:</dt><dd class="relation">' . $vRecurso2Nombre . '</dd>' . "\n";
  }
  if ($vRecurso2Nombre === '' && $vRecurso2url !== '') {
    $vContenidoMicroformatos =
      $vContenidoMicroformatos . "\t" . '<dt>Recurso relacionado:</dt><dd><a href="' . $vRecurso2url . '" class="relation">' . $vRecurso2url . '</a></dd>' . "\n";
  }
  if ($vRecurso2Nombre !== '' && $vRecurso2url !== '') {
    $vContenidoMicroformatos =
      $vContenidoMicroformatos . "\t" . '<dt>Recurso relacionado:</dt><dd><a href="' . $vRecurso2url . '" class="relation">' . $vRecurso2Nombre . '</a></dd>' . "\n";
  }

  $vContenidoMicroformatos = $vContenidoMicroformatos . '</dl>';
  //$vContenidoMicroformatos = $vContenidoMicroformatos . "\n" . '</div>'
}

function escapeHTMLValue($value)
{
  return htmlspecialchars($value, ENT_QUOTES, 'ISO-8859-1');
}

function generaMicrodata()
{
  global $vTitulo, $vUrl, $vDescripcion, $vKeyw1, $vKeyw2, $vKeyw3, $vKeyw4, $vKeyw5;
  global $vIdioma, $vAutor1Nombre, $vAutor1url, $vColaborador1Nombre, $vColaborador1url;
  global $vEditor1Nombre, $vEditor1url, $vDerechos1Nombre, $vDerechos1url, $vFechaCreacion;
  global $vCollection, $vDataset, $vEvent, $vImage, $vInteractiveResource, $vMovingImage;
  global $vPhysicalObject, $vService, $vSoftware, $vSound, $vStillImage, $vText;
  global $vRecurso1Nombre, $vRecurso1url, $vRecurso2Nombre, $vRecurso2url, $vContenidoMicrodata;

  $vContenidoMicrodata = '<div itemscope';
  if ($vUrl !== '') {
    $vContenidoMicrodata .= ' itemid="' . escapeHTMLValue($vUrl) . '"';
  }
  $vContenidoMicrodata .= '>' . "\n";
  if ($vTitulo !== '') {
    $vContenidoMicrodata .= "\t" . '<span itemprop="http://purl.org/dc/elements/1.1/title">' . escapeHTMLValue($vTitulo) . '</span>' . "\n";
  }
  if ($vUrl !== '') {
    $vContenidoMicrodata .= "\t" . '<a itemprop="http://purl.org/dc/elements/1.1/identifier" href="' . escapeHTMLValue($vUrl) . '">' . escapeHTMLValue($vUrl) . '</a>' . "\n";
  }
  if ($vDescripcion !== '') {
    $vContenidoMicrodata .= "\t" . '<span itemprop="http://purl.org/dc/elements/1.1/description">' . escapeHTMLValue($vDescripcion) . '</span>' . "\n";
  }
  foreach ([$vKeyw1, $vKeyw2, $vKeyw3, $vKeyw4, $vKeyw5] as $keyword) {
    if ($keyword !== '') {
      $vContenidoMicrodata .= "\t" . '<span itemprop="http://purl.org/dc/elements/1.1/subject">' . escapeHTMLValue($keyword) . '</span>' . "\n";
    }
  }
  if ($vIdioma !== '') {
    $vContenidoMicrodata .= "\t" . '<span itemprop="http://purl.org/dc/elements/1.1/language">' . escapeHTMLValue($vIdioma) . '</span>' . "\n";
  }

  $people = [['creator', $vAutor1Nombre, $vAutor1url], ['contributor', $vColaborador1Nombre, $vColaborador1url], ['publisher', $vEditor1Nombre, $vEditor1url]];
  foreach ($people as $person) {
    $name = $person[1];
    $url = $person[2];
    if ($name !== '' || $url !== '') {
      $label = $name !== '' ? $name : $url;
      $vContenidoMicrodata .= "\t" . '<span itemprop="http://purl.org/dc/elements/1.1/' . $person[0] . '">';
      if ($url !== '') {
        $vContenidoMicrodata .= '<a href="' . escapeHTMLValue($url) . '">' . escapeHTMLValue($label) . '</a>';
      } else {
        $vContenidoMicrodata .= escapeHTMLValue($label);
      }
      $vContenidoMicrodata .= '</span>' . "\n";
    }
  }
  if ($vDerechos1Nombre !== '' || $vDerechos1url !== '') {
    $rights = $vDerechos1Nombre !== '' ? $vDerechos1Nombre : $vDerechos1url;
    $vContenidoMicrodata .= "\t" . '<span itemprop="http://purl.org/dc/elements/1.1/rights">';
    if ($vDerechos1url !== '') {
      $vContenidoMicrodata .= '<a href="' . escapeHTMLValue($vDerechos1url) . '">' . escapeHTMLValue($rights) . '</a>';
    } else {
      $vContenidoMicrodata .= escapeHTMLValue($rights);
    }
    $vContenidoMicrodata .= '</span>' . "\n";
  }
  if ($vFechaCreacion !== '') {
    $vContenidoMicrodata .=
      "\t" . '<time itemprop="http://purl.org/dc/terms/created" datetime="' . escapeHTMLValue($vFechaCreacion) . '">' . escapeHTMLValue($vFechaCreacion) . '</time>' . "\n";
  }

  $typeNames = [
    'Collection' => $vCollection,
    'Dataset' => $vDataset,
    'Event' => $vEvent,
    'Image' => $vImage,
    'InteractiveResource' => $vInteractiveResource,
    'MovingImage' => $vMovingImage,
    'PhysicalObject' => $vPhysicalObject,
    'Service' => $vService,
    'Software' => $vSoftware,
    'Sound' => $vSound,
    'StillImage' => $vStillImage,
    'Text' => $vText,
  ];
  foreach ($typeNames as $name => $selected) {
    if ($selected) {
      $vContenidoMicrodata .= "\t" . '<span itemprop="http://purl.org/dc/elements/1.1/type">http://purl.org/dc/dcmitype/' . $name . '</span>' . "\n";
    }
  }
  foreach ([[$vRecurso1Nombre, $vRecurso1url], [$vRecurso2Nombre, $vRecurso2url]] as $relation) {
    if ($relation[0] !== '' || $relation[1] !== '') {
      $vContenidoMicrodata .= "\t" . '<a itemprop="http://purl.org/dc/elements/1.1/relation"';
      if ($relation[1] !== '') {
        $vContenidoMicrodata .= ' href="' . escapeHTMLValue($relation[1]) . '"';
      }
      $vContenidoMicrodata .= '>' . escapeHTMLValue($relation[0] !== '' ? $relation[0] : $relation[1]) . '</a>' . "\n";
    }
  }
  $vContenidoMicrodata .= '</div>';
}

function generaRDFa()
{
  global $vTitulo, $vUrl, $vDescripcion, $vKeyw1, $vKeyw2, $vKeyw3, $vKeyw4, $vKeyw5;
  global $vIdioma, $vAutor1Nombre, $vAutor1url, $vColaborador1Nombre, $vColaborador1url;
  global $vEditor1Nombre, $vEditor1url, $vDerechos1Nombre, $vDerechos1url, $vFechaCreacion;
  global $vCollection, $vDataset, $vEvent, $vImage, $vInteractiveResource, $vMovingImage;
  global $vPhysicalObject, $vService, $vSoftware, $vSound, $vStillImage, $vText;
  global $vRecurso1Nombre, $vRecurso1url, $vRecurso2Nombre, $vRecurso2url, $vContenidoRDFa;

  $vContenidoRDFa = '<div prefix="dc: http://purl.org/dc/elements/1.1/ dcterms: http://purl.org/dc/terms/ dcmitype: http://purl.org/dc/dcmitype/"';
  if ($vUrl !== '') {
    $vContenidoRDFa .= ' resource="' . escapeHTMLValue($vUrl) . '"';
  }
  $vContenidoRDFa .= '>' . "\n";
  if ($vTitulo !== '') {
    $vContenidoRDFa .= "\t" . '<span property="dc:title">' . escapeHTMLValue($vTitulo) . '</span>' . "\n";
  }
  if ($vUrl !== '') {
    $vContenidoRDFa .= "\t" . '<a property="dc:identifier" href="' . escapeHTMLValue($vUrl) . '">' . escapeHTMLValue($vUrl) . '</a>' . "\n";
  }
  if ($vDescripcion !== '') {
    $vContenidoRDFa .= "\t" . '<span property="dc:description">' . escapeHTMLValue($vDescripcion) . '</span>' . "\n";
  }
  foreach ([$vKeyw1, $vKeyw2, $vKeyw3, $vKeyw4, $vKeyw5] as $keyword) {
    if ($keyword !== '') {
      $vContenidoRDFa .= "\t" . '<span property="dc:subject">' . escapeHTMLValue($keyword) . '</span>' . "\n";
    }
  }
  if ($vIdioma !== '') {
    $vContenidoRDFa .= "\t" . '<span property="dc:language">' . escapeHTMLValue($vIdioma) . '</span>' . "\n";
  }

  $people = [['creator', $vAutor1Nombre, $vAutor1url], ['contributor', $vColaborador1Nombre, $vColaborador1url], ['publisher', $vEditor1Nombre, $vEditor1url]];
  foreach ($people as $person) {
    $name = $person[1];
    $url = $person[2];
    if ($name !== '' || $url !== '') {
      $label = $name !== '' ? $name : $url;
      $vContenidoRDFa .=
        "\t" . '<a property="dc:' . $person[0] . '"' . ($url !== '' ? ' href="' . escapeHTMLValue($url) . '"' : '') . '>' . escapeHTMLValue($label) . '</a>' . "\n";
    }
  }
  if ($vDerechos1Nombre !== '' || $vDerechos1url !== '') {
    $rights = $vDerechos1Nombre !== '' ? $vDerechos1Nombre : $vDerechos1url;
    $vContenidoRDFa .=
      "\t" . '<a property="dc:rights"' . ($vDerechos1url !== '' ? ' href="' . escapeHTMLValue($vDerechos1url) . '"' : '') . '>' . escapeHTMLValue($rights) . '</a>' . "\n";
  }
  if ($vFechaCreacion !== '') {
    $vContenidoRDFa .= "\t" . '<time property="dcterms:created" datetime="' . escapeHTMLValue($vFechaCreacion) . '">' . escapeHTMLValue($vFechaCreacion) . '</time>' . "\n";
  }

  $typeNames = [
    'Collection' => $vCollection,
    'Dataset' => $vDataset,
    'Event' => $vEvent,
    'Image' => $vImage,
    'InteractiveResource' => $vInteractiveResource,
    'MovingImage' => $vMovingImage,
    'PhysicalObject' => $vPhysicalObject,
    'Service' => $vService,
    'Software' => $vSoftware,
    'Sound' => $vSound,
    'StillImage' => $vStillImage,
    'Text' => $vText,
  ];
  foreach ($typeNames as $name => $selected) {
    if ($selected) {
      $vContenidoRDFa .= "\t" . '<span property="dc:type" resource="http://purl.org/dc/dcmitype/' . $name . '">http://purl.org/dc/dcmitype/' . $name . '</span>' . "\n";
    }
  }
  foreach ([[$vRecurso1Nombre, $vRecurso1url], [$vRecurso2Nombre, $vRecurso2url]] as $relation) {
    if ($relation[0] !== '' || $relation[1] !== '') {
      $vContenidoRDFa .=
        "\t" .
        '<a property="dc:relation"' .
        ($relation[1] !== '' ? ' href="' . escapeHTMLValue($relation[1]) . '"' : '') .
        '>' .
        escapeHTMLValue($relation[0] !== '' ? $relation[0] : $relation[1]) .
        '</a>' .
        "\n";
    }
  }
  $vContenidoRDFa .= '</div>';
}

function generaJSONLD()
{
  global $vTitulo, $vUrl, $vDescripcion, $vKeyw1, $vKeyw2, $vKeyw3, $vKeyw4, $vKeyw5;
  global $vIdioma, $vAutor1Nombre, $vAutor1url, $vColaborador1Nombre, $vColaborador1url;
  global $vEditor1Nombre, $vEditor1url, $vDerechos1Nombre, $vDerechos1url, $vFechaCreacion;
  global $vCollection, $vDataset, $vEvent, $vImage, $vInteractiveResource, $vMovingImage;
  global $vPhysicalObject, $vService, $vSoftware, $vSound, $vStillImage, $vText;
  global $vRecurso1Nombre, $vRecurso1url, $vRecurso2Nombre, $vRecurso2url, $vContenidoJSONLD;

  $data = ['@context' => ['dc' => 'http://purl.org/dc/elements/1.1/', 'dcterms' => 'http://purl.org/dc/terms/', 'dcmitype' => 'http://purl.org/dc/dcmitype/']];
  if ($vUrl !== '') {
    $data['@id'] = $vUrl;
    $data['dc:identifier'] = $vUrl;
  }
  if ($vTitulo !== '') {
    $data['dc:title'] = $vTitulo;
  }
  if ($vDescripcion !== '') {
    $data['dc:description'] = $vDescripcion;
  }
  $subjects = [];
  foreach ([$vKeyw1, $vKeyw2, $vKeyw3, $vKeyw4, $vKeyw5] as $keyword) {
    if ($keyword !== '') {
      $subjects[] = $keyword;
    }
  }
  if (count($subjects) > 0) {
    $data['dc:subject'] = $subjects;
  }
  if ($vIdioma !== '') {
    $data['dc:language'] = $vIdioma;
  }
  $people = [['dc:creator', $vAutor1Nombre, $vAutor1url], ['dc:contributor', $vColaborador1Nombre, $vColaborador1url], ['dc:publisher', $vEditor1Nombre, $vEditor1url]];
  foreach ($people as $person) {
    if ($person[1] !== '' || $person[2] !== '') {
      $data[$person[0]] = $person[1] !== '' ? $person[1] : $person[2];
    }
  }
  if ($vDerechos1Nombre !== '' || $vDerechos1url !== '') {
    $data['dc:rights'] = $vDerechos1Nombre !== '' ? $vDerechos1Nombre : $vDerechos1url;
  }
  if ($vFechaCreacion !== '') {
    $data['dcterms:created'] = $vFechaCreacion;
  }

  $types = [];
  $typeNames = [
    'Collection' => $vCollection,
    'Dataset' => $vDataset,
    'Event' => $vEvent,
    'Image' => $vImage,
    'InteractiveResource' => $vInteractiveResource,
    'MovingImage' => $vMovingImage,
    'PhysicalObject' => $vPhysicalObject,
    'Service' => $vService,
    'Software' => $vSoftware,
    'Sound' => $vSound,
    'StillImage' => $vStillImage,
    'Text' => $vText,
  ];
  foreach ($typeNames as $name => $selected) {
    if ($selected) {
      $types[] = 'http://purl.org/dc/dcmitype/' . $name;
    }
  }
  if (count($types) > 0) {
    $data['dc:type'] = $types;
  }

  $relations = [];
  foreach ([[$vRecurso1Nombre, $vRecurso1url], [$vRecurso2Nombre, $vRecurso2url]] as $relation) {
    if ($relation[0] !== '' || $relation[1] !== '') {
      $relations[] = $relation[0] !== '' ? $relation[0] : $relation[1];
    }
  }
  if (count($relations) > 0) {
    $data['dc:relation'] = $relations;
  }

  $json = json_encode($data);
  if ($json === false) {
    $json = '{}';
  }
  $vContenidoJSONLD = '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
}

function generaRDF()
{
  global $endTag;
  global $vTitulo;
  global $vUrl;
  global $vDescripcion;
  global $vKeyw1;
  global $vKeyw2;
  global $vKeyw3;
  global $vKeyw4;
  global $vKeyw5;
  global $vIdioma;
  global $vAutor1Nombre;
  global $vAutor1url;
  global $vColaborador1Nombre;
  global $vColaborador1url;
  global $vEditor1Nombre;
  global $vEditor1url;
  global $vDerechos1Nombre;
  global $vDerechos1url;
  global $vFechaCreacion;
  global $vCollection;
  global $vDataset;
  global $vEvent;
  global $vImage;
  global $vInteractiveResource;
  global $vMovingImage;
  global $vPhysicalObject;
  global $vService;
  global $vSoftware;
  global $vSound;
  global $vStillImage;
  global $vText;
  global $vRecurso1Nombre;
  global $vRecurso1url;
  global $vRecurso2Nombre;
  global $vRecurso2url;
  global $vContenidoRDF;
  global $output;

  /*con los valores obtenidos en iniciaVariables() genera escribe en una variable el contenido del fichero RDF generado*/
  $vContenidoRDF = '';
  $vContenidoRDF =
    '<?xml version="1.0" encoding="utf-8"?>' .
    "\n" .
    '<rdf:RDF xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"' .
    "\n" .
    "\t" .
    'xmlns:rdfs="http://www.w3.org/2000/01/rdf-schema#"' .
    "\n" .
    "\t" .
    'xmlns:dc="http://purl.org/dc/elements/1.1/"';

  if ($vFechaCreacion !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . 'xmlns:dcterms="http://purl.org/dc/terms/"';
  }

  if (
    $vCollection ||
    $vDataset ||
    $vEvent ||
    $vImage ||
    $vInteractiveResource ||
    $vMovingImage ||
    $vPhysicalObject ||
    $vService ||
    $vSoftware ||
    $vSound ||
    $vStillImage ||
    $vText
  ) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . 'xmlns:dcmitype="http://purl.org/dc/dcmitype/"';
  }

  $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . 'xmlns:admin="http://webns.net/mvcb/"';
  $vContenidoRDF = $vContenidoRDF . '>' . "\n" . "\n";

  /*url*/
  if ($vUrl === '') {
    $vContenidoRDF = $vContenidoRDF . '<rdf:Description>';
  } else {
    $vContenidoRDF = $vContenidoRDF . '<rdf:Description rdf:about="' . $vUrl . '">';
  }

  /*titulo*/
  funcion($vTitulo);
  if ($output !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:title>' . $output . '</dc:title>';
  }

  /*descripcion*/
  funcion($vDescripcion);
  if ($output !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:description>' . $output . '</dc:description>';
  }

  /*Palabras clave*/
  if ($vKeyw1 !== '' || $vKeyw2 !== '' || $vKeyw3 !== '' || $vKeyw4 !== '' || $vKeyw5 !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:subject>';
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . "\t" . '<rdf:Bag>';

    funcion($vKeyw1);
    if ($output !== '') {
      $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . "\t" . "\t" . '<rdf:li>' . $output . '</rdf:li>';
    }
    funcion($vKeyw2);
    if ($output !== '') {
      $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . "\t" . "\t" . '<rdf:li>' . $output . '</rdf:li>';
    }
    funcion($vKeyw3);
    if ($output !== '') {
      $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . "\t" . "\t" . '<rdf:li>' . $output . '</rdf:li>';
    }
    funcion($vKeyw4);
    if ($output !== '') {
      $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . "\t" . "\t" . '<rdf:li>' . $output . '</rdf:li>';
    }
    funcion($vKeyw5);
    if ($output !== '') {
      $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . "\t" . "\t" . '<rdf:li>' . $output . '</rdf:li>';
    }
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . "\t" . '</rdf:Bag>';
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '</dc:subject>';
  }

  /*idioma*/
  funcion($vIdioma);
  if ($output !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:language>' . $output . '</dc:language>';
  }

  /*autor*/
  funcion($vAutor1Nombre);
  if ($output !== '' && $vAutor1url === '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:creator rdfs:Literal="' . $output . '" />';
  }
  if ($output === '' && $vAutor1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:creator dc:source="' . $vAutor1url . '" />';
  }
  if ($output !== '' && $vAutor1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:creator dc:source="' . $vAutor1url . '" rdfs:Literal="' . $output . '" />';
  }

  /*colaborador*/
  funcion($vColaborador1Nombre);
  if ($output !== '' && $vColaborador1url === '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:contributor rdfs:Literal="' . $output . '" />';
  }
  if ($output === '' && $vColaborador1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:contributor dc:source="' . $vColaborador1url . '" />';
  }
  if ($output !== '' && $vColaborador1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:contributor dc:source="' . $vColaborador1url . '" rdfs:Literal="' . $output . '" />';
  }

  /*Editor*/
  funcion($vEditor1Nombre);
  if ($output !== '' && $vEditor1url === '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:publisher rdfs:Literal="' . $output . '" />';
  }
  if ($output === '' && $vEditor1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:publisher dc:source="' . $vEditor1url . '" />';
  }
  if ($output !== '' && $vEditor1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:publisher dc:source="' . $vEditor1url . '" rdfs:Literal="' . $output . '" />';
  }

  /*licencia*/
  funcion($vDerechos1Nombre);
  if ($output !== '' && $vEditor1url === '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:license rdfs:Literal="' . $output . '" />';
  }
  if ($output === '' && $vEditor1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:license dc:source="' . $vDerechos1url . '" />';
  }
  if ($output !== '' && $vEditor1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:license dc:source="' . $vDerechos1url . '" rdfs:Literal="' . $output . '" />';
  }

  /*fecha*/
  if ($vFechaCreacion !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dcterms:Created><dcterms:W3CDTF><rdf:value>' . $vFechaCreacion . '</rdf:value></dcterms:W3CDTF></dcterms:Created>';
  }

  /*type*/
  if ($vCollection) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Collection" />';
  }
  if ($vDataset) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Dataset" />';
  }
  if ($vEvent) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Event" />';
  }
  if ($vImage) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Image" />';
  }
  if ($vInteractiveResource) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/InteractiveResource" />';
  }
  if ($vMovingImage) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/MovingImage" />';
  }
  if ($vPhysicalObject) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/PhysicalObject" />';
  }
  if ($vService) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Service" />';
  }
  if ($vSoftware) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Software" />';
  }
  if ($vSound) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Sound" />';
  }
  if ($vStillImage) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/StillImage"/>';
  }
  if ($vText) {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:type rdfs:value="http://purl.org/dc/dcmitype/Text" />';
  }

  /*RelacionadoCon1*/
  funcion($vRecurso1Nombre);
  if ($output !== '' && $vRecurso1url === '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:relation rdfs:Literal="' . $output . '" />';
  }
  if ($output === '' && $vRecurso1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:relation dc:source="' . $vRecurso1url . '" />';
  }
  if ($output !== '' && $vRecurso1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:relation dc:source="' . $vRecurso1url . '" rdfs:Literal="' . $output . '" />';
  }

  /*RelacionadoCon2*/
  funcion($vRecurso2Nombre);
  if ($output !== '' && $vRecurso1url === '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:relation rdfs:Literal="' . $output . '" />';
  }
  if ($output === '' && $vRecurso1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:relation dc:source="' . $vRecurso2url . '" />';
  }
  if ($output !== '' && $vRecurso1url !== '') {
    $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<dc:relation dc:source="' . $vRecurso2url . '" rdfs:Literal="' . $output . '" />';
  }

  $vContenidoRDF = $vContenidoRDF . "\n" . "\t" . '<admin:generatorAgent rdf:resource="http://www.webposible.com/utilidades/dublincore-metadata-gen/" />';
  $vContenidoRDF = $vContenidoRDF . "\n" . '</rdf:Description>';
  $vContenidoRDF = $vContenidoRDF . "\n" . '</rdf:RDF>';
}

/* Comprobar si llegan datos y en caso contrario terminar. */
if (isset($_POST['generate'])) {
  iniciaVariables();
  generaMetadatos();
  generaMicroformatos();
  generaRDF();
  generaMicrodata();
  generaRDFa();
  generaJSONLD();
}

?>
