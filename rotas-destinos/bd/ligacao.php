<?php
$caminhoBd = __DIR__ . "/rotas.sqlite";
$bd = new PDO("sqlite:" . $caminhoBd);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);